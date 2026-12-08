<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\BriefAttachment;
use App\Models\BriefStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BriefController extends Controller
{
    public const STATUSES = ['draft', 'submitted', 'in_review', 'info_requested', 'in_progress', 'completed', 'cancelled'];

    public function index(Request $request): View
    {
        $q = Brief::query()->with('package')->latest('updated_at');
        if ($s = $request->query('status')) {
            $q->where('status', $s);
        } else {
            $q->where('status', '!=', 'draft');
        }

        return view('admin.briefs.index', ['briefs' => $q->paginate(25)->withQueryString(), 'statuses' => self::STATUSES]);
    }

    public function show(Brief $brief): View
    {
        return view('admin.briefs.show', ['brief' => $brief->load(['answers', 'attachments', 'package', 'user']), 'steps' => BriefStep::active()->get(), 'statuses' => self::STATUSES,
            'orders' => \App\Models\Order::where('brief_id', $brief->id)->get()]);
    }

    public function update(Request $request, Brief $brief): RedirectResponse
    {
        $brief->update($request->validate(['status' => ['required', Rule::in(self::STATUSES)]]));

        return back()->with('success', 'Brief status updated.'.($brief->status === 'info_requested' ? ' The customer can now edit their brief again from the same link.' : ''));
    }

    public function attachment(Brief $brief, BriefAttachment $attachment): StreamedResponse
    {
        abort_unless($attachment->brief_id === $brief->id && Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
