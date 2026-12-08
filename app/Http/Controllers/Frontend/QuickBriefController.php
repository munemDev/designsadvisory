<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\BriefReceived;
use App\Models\Brief;
use App\Models\BriefAnswer;
use App\Notifications\StaffAlert;
use App\Services\Leads\LeadRecorder;
use App\Support\Countries;
use App\Support\GuestToken;
use App\Support\Seo;
use App\Support\Tracking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

/**
 * Six-question brief started from the homepage banner: company, slogan, industry,
 * five words, email and optional phone. One question per screen, submitted once at the end.
 * It creates a normal submitted Brief, so it shows up in Admin → Briefs like any other.
 */
class QuickBriefController extends Controller
{
    public const INDUSTRIES = [
        'Accounting & Finance', 'Adventure & Outdoor', 'Agriculture & Farming', 'Art & Photography', 'Attorney & Legal', 'Automotive',
        'Aviation & Marine', 'Business & Consulting', 'Children', 'Church & Religious', 'Cleaning Services', 'Communications',
        'Community & Foundations', 'Computer & Networking', 'Construction', 'Education', 'Entertainment', 'Fashion & Beauty',
        'Food & Beverage', 'Healthcare', 'Home Services', 'Hospitality', 'Insurance', 'Marketing & Advertising', 'Media',
        'Nonprofit', 'Real Estate', 'Retail', 'Sports & Fitness', 'Technology', 'Travel', 'Other',
    ];

    /** Answer to the homepage banner popup: a brand-new business, or one that already trades. */
    public const STAGES = ['new' => 'New business', 'existing' => 'Existing business'];

    public function show(Request $request): View
    {
        Seo::set(['title' => 'Project brief', 'description' => 'Answer six quick questions and our designers will start on your logo.', 'noindex' => true]);

        return view('brief.quick', [
            'name' => mb_substr(trim((string) $request->query('name', '')), 0, 60),
            'stage' => array_key_exists((string) $request->query('stage'), self::STAGES) ? (string) $request->query('stage') : '',
            'industries' => self::INDUSTRIES,
            'countries' => Countries::withDialCodes(),
        ]);
    }

    public function store(Request $request, LeadRecorder $leads): RedirectResponse
    {
        $data = $request->validate([
            'company' => ['required', 'string', 'max:60'],
            'slogan' => ['nullable', 'string', 'max:80'],
            'industry' => ['nullable', Rule::in(self::INDUSTRIES)],
            'keywords' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'country' => ['nullable', Rule::in(array_keys(Countries::LIST))],
            'phone' => ['nullable', 'string', 'max:32'],
            'stage' => ['nullable', Rule::in(array_keys(self::STAGES))],
            'website' => ['prohibited'], // honeypot
        ], [
            'company.required' => 'Please enter your company or business name.',
            'email.required' => 'Please enter your email address so we can send your concepts.',
        ]);

        $phone = $leads->normalizePhone($data['phone'] ?? null, $data['country'] ?? null);
        $owner = $request->user() ? ['user_id' => $request->user()->id, 'guest_token' => GuestToken::get()] : ['guest_token' => GuestToken::get()];

        $brief = DB::transaction(function () use ($data, $phone, $owner) {
            $brief = Brief::create([
                'business_name' => $data['company'],
                'status' => 'submitted', 'submitted_at' => now(),
                'current_step' => 1, 'furthest_step' => 1,
                'contact_email' => mb_strtolower($data['email']), 'contact_phone' => $phone, 'country' => $data['country'] ?? null,
                'tracking' => Tracking::current() ?: null,
            ] + $owner);

            $answers = [
                ['business', 'business_name', $data['company']],
                ['business', 'stage', isset($data['stage']) ? self::STAGES[$data['stage']] : null],
                ['business', 'slogan', $data['slogan'] ?? null],
                ['business', 'industry', $data['industry'] ?? null],
                ['business', 'keywords', $data['keywords'] ?? null],
                ['contact', 'email', mb_strtolower($data['email'])],
                ['contact', 'phone', $phone],
                ['contact', 'country', $data['country'] ?? null],
                ['meta', 'source', 'quick-brief'],
            ];
            foreach ($answers as [$step, $field, $value]) {
                if ($value !== null && $value !== '') {
                    BriefAnswer::create(['brief_id' => $brief->id, 'step_key' => $step, 'field' => $field, 'value' => $value]);
                }
            }

            return $brief;
        });

        StaffAlert::send('New quick brief for '.$brief->business_name, [
            'Business: '.$brief->business_name.(isset($data['stage']) ? ' ('.self::STAGES[$data['stage']].')' : ''),
            'Slogan: '.($data['slogan'] ?? '—').' · Industry: '.($data['industry'] ?? '—'),
            'Five words: '.($data['keywords'] ?? '—'),
            'Email: '.$brief->contact_email.' · Phone: '.($brief->contact_phone ?: '—'),
        ], route('admin.briefs.show', $brief));
        try {
            Mail::to($brief->contact_email)->queue(new BriefReceived($brief));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()->route('quick-brief.thanks', $brief);
    }

    public function thanks(Brief $brief): View
    {
        $this->authorize('view', $brief);
        Seo::set(['title' => 'Thank you', 'description' => 'Your logo brief has been received. Choose how you would like to continue.', 'noindex' => true]);

        return view('brief.quick-thanks', ['brief' => $brief]);
    }
}
