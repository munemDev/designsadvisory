<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\SkipBriefRequest;
use App\Mail\BriefReceived;
use App\Models\Brief;
use App\Models\BriefAnswer;
use App\Models\BriefStep;
use App\Models\ColorPalette;
use App\Models\Industry;
use App\Models\Package;
use App\Models\PortfolioItem;
use App\Notifications\StaffAlert;
use App\Services\Briefs\BriefStepValidator;
use App\Services\Leads\LeadRecorder;
use App\Support\Countries;
use App\Support\GuestToken;
use App\Support\Seo;
use App\Support\Tracking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

/**
 * Custom logo design brief: a multi-step, draft-persisted questionnaire.
 * Answers are saved on every step (server-side draft), so customers can leave and resume.
 * "Skip brief" collects contact details only and hands the project to a designer.
 */
class BriefController extends Controller
{
    public function __construct(private BriefStepValidator $validator) {}

    public function landing(Request $request): View
    {
        Seo::set(['title' => 'Custom Logo Design — Start Your Brief', 'description' => 'Tell us about your business in a few short steps and a professional designer will create original logo concepts for you.',
            'breadcrumbs' => [['Home', route('home')], ['Custom logo design']]]);

        return view('brief.landing', [
            'steps' => BriefStep::active()->get(),
            'package' => $request->query('package') ? Package::active()->where('slug', $request->query('package'))->first() : null,
            'drafts' => $this->ownedDrafts(),
        ]);
    }

    public function create(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'business_name' => ['nullable', 'string', 'max:60'],
            'package' => ['nullable', 'string', Rule::exists('packages', 'slug')->where('is_active', true)],
        ]);
        $brief = DB::transaction(function () use ($data, $request) {
            $brief = Brief::create([
                'business_name' => $data['business_name'] ?? null,
                'package_id' => isset($data['package']) ? Package::where('slug', $data['package'])->value('id') : null,
                'status' => 'draft', 'current_step' => 1, 'furthest_step' => 1,
                'tracking' => Tracking::current() ?: null,
            ] + $this->owner($request));
            if (! empty($data['business_name'])) {
                BriefAnswer::create(['brief_id' => $brief->id, 'step_key' => 'business', 'field' => 'business_name', 'value' => $data['business_name']]);
            }

            return $brief;
        });

        return redirect()->route('brief.step', [$brief, 1]);
    }

    public function step(Brief $brief, int $step): View|RedirectResponse
    {
        $this->authorize('update', $brief);
        if (! $brief->isEditable()) {
            return redirect()->route('brief.thanks', $brief);
        }
        $steps = BriefStep::active()->get();
        $current = $steps->firstWhere('number', $step);
        if (! $current) {
            abort(404);
        }
        // Customers can revisit any earlier step, but not jump ahead of where they have been.
        if ($step > $brief->furthest_step) {
            return redirect()->route('brief.step', [$brief, $brief->furthest_step]);
        }
        $brief->update(['current_step' => $step]);
        Seo::set(['title' => 'Logo brief — '.$current->title, 'noindex' => true]);

        return view('brief.step', [
            'brief' => $brief->load(['attachments', 'package']),
            'steps' => $steps,
            'step' => $current,
            'answers' => $brief->answerMap(),
            'options' => $this->optionsFor($current),
        ]);
    }

    public function saveStep(Request $request, Brief $brief, int $step): RedirectResponse
    {
        $this->authorize('update', $brief);
        abort_unless($brief->isEditable(), 409, 'This brief has already been submitted.');
        $steps = BriefStep::active()->get();
        $current = $steps->firstWhere('number', $step) ?? abort(404);
        $intent = $request->input('intent', 'next'); // next | back | draft
        $isLast = $current->is($steps->last());

        // "Back" and "Save draft" keep partial answers without enforcing required fields.
        $clean = $this->validator->validate($current, $request->all(), $intent !== 'next');

        DB::transaction(function () use ($brief, $current, $clean, $request, $step, $intent, $steps) {
            foreach ($clean as $field => $value) {
                BriefAnswer::updateOrCreate(['brief_id' => $brief->id, 'field' => $field], ['step_key' => $current->key, 'value' => $value]);
            }
            foreach ($current->fields as $f) {
                if ($f['type'] === 'files') {
                    $this->storeFiles($brief, (array) $request->file($f['name'], []), $f['max_items'] ?? 5);
                }
            }
            $updates = [];
            if ($current->key === 'business' && ! empty($clean['business_name'])) {
                $updates['business_name'] = $clean['business_name'];
            }
            if ($current->key === 'contact') {
                $updates += [
                    'contact_name' => $clean['full_name'] ?? null, 'contact_email' => isset($clean['email']) ? mb_strtolower($clean['email']) : null,
                    'contact_phone' => app(LeadRecorder::class)->normalizePhone($clean['phone'] ?? null, $clean['country'] ?? null), 'country' => $clean['country'] ?? null,
                ];
            }
            if ($intent === 'next') {
                $next = $steps->firstWhere('number', '>', $step)?->number;
                $updates['furthest_step'] = max($brief->furthest_step, $next ?? $step);
            }
            if ($updates) {
                $brief->update($updates);
            }
        });

        if ($request->filled('remove_attachment')) {
            $att = $brief->attachments()->whereKey((int) $request->input('remove_attachment'))->first();
            if ($att) {
                Storage::disk('local')->delete($att->path);
                $att->delete();
            }

            return redirect()->route('brief.step', [$brief, $step])->with('success', 'File removed.');
        }

        return match (true) {
            $intent === 'draft' => redirect()->route('brief.step', [$brief, $step])->with('success', 'Draft saved. You can come back to this brief from this browser'.(auth()->check() ? ' or your account' : '').' at any time.'),
            $intent === 'back' => redirect()->route('brief.step', [$brief, $steps->where('number', '<', $step)->last()?->number ?? 1]),
            $isLast => redirect()->route('brief.review', $brief),
            default => redirect()->route('brief.step', [$brief, $steps->firstWhere('number', '>', $step)->number]),
        };
    }

    public function skip(Brief $brief): View|RedirectResponse
    {
        $this->authorize('update', $brief);
        if (! $brief->isEditable()) {
            return redirect()->route('brief.thanks', $brief);
        }
        Seo::set(['title' => 'Skip the brief', 'noindex' => true]);

        return view('brief.skip', ['brief' => $brief, 'answers' => $brief->answerMap()]);
    }

    public function storeSkip(SkipBriefRequest $request, Brief $brief): RedirectResponse
    {
        abort_unless($brief->isEditable(), 409);
        $data = $request->validated();

        $leads = app(LeadRecorder::class);
        DB::transaction(function () use ($brief, $data, $request, $leads) {
            $phone = $leads->normalizePhone($data['phone'] ?? null, $data['country']);
            foreach (['full_name', 'email', 'country', 'preferred_channel', 'phone', 'notes', 'sms_consent', 'email_consent'] as $f) {
                BriefAnswer::updateOrCreate(['brief_id' => $brief->id, 'field' => $f], ['step_key' => 'contact', 'value' => $f === 'phone' ? $phone : ($data[$f] ?? null)]);
            }
            if (! empty($data['business_name'])) {
                BriefAnswer::updateOrCreate(['brief_id' => $brief->id, 'field' => 'business_name'], ['step_key' => 'business', 'value' => $data['business_name']]);
            }
            $brief->update([
                'status' => 'submitted', 'submitted_at' => now(), 'skipped_at_step' => $brief->current_step,
                'business_name' => $data['business_name'] ?? $brief->business_name,
                'contact_name' => $data['full_name'], 'contact_email' => mb_strtolower($data['email']), 'contact_phone' => $phone, 'country' => $data['country'],
            ]);
            $leads->recordConsents($data, $request, 'brief:'.$brief->id, $data['email'], $phone);
        });

        $this->afterSubmit($brief->fresh(), true);

        return $this->nextAfterSubmit($brief);
    }

    public function review(Brief $brief): View|RedirectResponse
    {
        $this->authorize('update', $brief);
        if (! $brief->isEditable()) {
            return redirect()->route('brief.thanks', $brief);
        }
        $steps = BriefStep::active()->get();
        $answers = $brief->answerMap();
        $incomplete = $steps->first(fn ($s) => ! $this->validator->isComplete($s, $answers));
        Seo::set(['title' => 'Review your brief', 'noindex' => true]);

        return view('brief.review', [
            'brief' => $brief->load(['attachments', 'package']), 'steps' => $steps, 'answers' => $answers, 'incomplete' => $incomplete,
            'labels' => $this->labelsFor($steps, $answers),
        ]);
    }

    public function submit(Request $request, Brief $brief): RedirectResponse
    {
        $this->authorize('update', $brief);
        abort_unless($brief->isEditable(), 409);
        $request->validate(['confirm' => ['accepted']], ['confirm.accepted' => 'Please confirm the brief is ready to send.']);
        $steps = BriefStep::active()->get();
        $answers = $brief->answerMap();
        if ($incomplete = $steps->first(fn ($s) => ! $this->validator->isComplete($s, $answers))) {
            return redirect()->route('brief.step', [$brief, $incomplete->number])->with('error', 'A few required answers are missing on this step.');
        }

        DB::transaction(function () use ($brief, $answers, $request) {
            $brief->update(['status' => 'submitted', 'submitted_at' => now()]);
            app(LeadRecorder::class)->recordConsents($answers, $request, 'brief:'.$brief->id, (string) $brief->contact_email, $brief->contact_phone);
        });
        $this->afterSubmit($brief->fresh(), false);

        return $this->nextAfterSubmit($brief);
    }

    public function thanks(Brief $brief): View
    {
        $this->authorize('view', $brief);
        Seo::set(['title' => 'Brief received', 'noindex' => true]);

        return view('brief.thanks', ['brief' => $brief->load('package'), 'order' => \App\Models\Order::where('brief_id', $brief->id)->latest()->first()]);
    }

    // ------------------------------------------------------------------ helpers
    private function afterSubmit(Brief $brief, bool $skipped): void
    {
        StaffAlert::send(($skipped ? 'Skipped brief' : 'New logo brief').' from '.$brief->contact_name, [
            'Business: '.($brief->business_name ?: '—'),
            'Email: '.$brief->contact_email.' · Phone: '.($brief->contact_phone ?: '—'),
            'Package: '.($brief->package?->name ?: 'Not chosen yet'),
            $skipped ? 'The customer skipped the questionnaire at step '.$brief->skipped_at_step.' — please contact them to collect details.' : 'All steps completed.',
        ], route('admin.briefs.show', $brief));
        try {
            Mail::to($brief->contact_email)->queue(new BriefReceived($brief));
        } catch (Throwable $e) {
            report($e);
        }
    }

    private function nextAfterSubmit(Brief $brief): RedirectResponse
    {
        // A chosen package continues to checkout with the brief attached; otherwise the customer picks one later.
        if ($brief->package_id && $brief->package?->is_active) {
            return redirect()->route('checkout.show', ['package' => $brief->package, 'brief' => $brief->uuid])
                ->with('success', 'Your brief has been sent to our design team. Complete your order below to get started.');
        }

        return redirect()->route('brief.thanks', $brief);
    }

    private function storeFiles(Brief $brief, array $files, int $max): void
    {
        $existing = $brief->attachments()->count();
        foreach (array_slice($files, 0, max(0, $max - $existing)) as $file) {
            $brief->attachments()->create([
                'path' => $file->store('briefs/'.$brief->uuid, 'local'),
                'original_name' => mb_substr($file->getClientOriginalName(), 0, 190),
                'mime' => $file->getMimeType() ?? 'application/octet-stream',
                'size' => $file->getSize(),
            ]);
        }
    }

    private function optionsFor(BriefStep $step): array
    {
        $out = [];
        foreach ($step->fields as $f) {
            $out[$f['name']] = match ($f['type']) {
                'palettes' => ColorPalette::where('is_active', true)->orderBy('sort_order')->get(),
                'portfolio' => PortfolioItem::published()->whereHas('category', fn ($q) => $q->where('slug', 'logo'))->orderBy('sort_order')->limit(18)->get(),
                'country' => Countries::withDialCodes(),
                default => $this->validator->options($f),
            };
        }

        return $out;
    }

    /** Human-readable answers for the review screen. */
    private function labelsFor(Collection $steps, array $answers): array
    {
        $out = [];
        foreach ($steps as $s) {
            foreach ($s->fields as $f) {
                if ($f['type'] === 'files' || ! $this->validator->isVisible($f, $answers)) {
                    continue;
                }
                $v = $answers[$f['name']] ?? null;
                $opts = in_array($f['type'], ['select', 'cards', 'cards-multi', 'chips', 'radio'], true) ? $this->validator->options($f) : [];
                $out[$s->number][] = [$f['label'], match (true) {
                    $v === null || $v === '' || $v === [] => null,
                    $f['type'] === 'checkbox' => $v ? 'Yes' : 'No',
                    $f['type'] === 'country' => Countries::name($v),
                    $f['type'] === 'palettes' => ColorPalette::whereIn('slug', (array) $v)->pluck('name')->implode(', '),
                    $f['type'] === 'portfolio' => PortfolioItem::whereIn('id', (array) $v)->pluck('title')->implode(', '),
                    $f['type'] === 'colors' => implode(', ', (array) $v),
                    is_array($v) => collect($v)->map(fn ($x) => $opts[$x] ?? $x)->implode(', '),
                    default => $opts[$v] ?? (string) $v,
                }];
            }
        }

        return $out;
    }

    private function owner(Request $request): array
    {
        return $request->user() ? ['user_id' => $request->user()->id, 'guest_token' => GuestToken::get()] : ['guest_token' => GuestToken::get()];
    }

    private function ownedDrafts(): Collection
    {
        $q = Brief::where('status', 'draft')->latest('updated_at')->limit(3);
        if (auth()->check()) {
            return $q->where('user_id', auth()->id())->get();
        }
        $token = GuestToken::peek();

        return $token ? $q->where('guest_token', $token)->whereNull('user_id')->get() : collect();
    }
}
