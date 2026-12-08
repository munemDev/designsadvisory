<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportRequest;
use App\Notifications\SupportReplied;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class SupportController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'open');

        return view('admin.support.index', ['tickets' => SupportRequest::with(['user', 'order'])->when($status !== 'all', fn ($q) => $q->where('status', $status))->latest()->paginate(25)->withQueryString(), 'status' => $status]);
    }

    public function show(SupportRequest $ticket): View
    {
        return view('admin.support.show', ['ticket' => $ticket->load(['user', 'order'])]);
    }

    public function update(Request $request, SupportRequest $ticket): RedirectResponse
    {
        $data = $request->validate(['reply' => ['nullable', 'string', 'max:5000'], 'status' => ['required', Rule::in(['open', 'answered', 'closed'])]]);
        $replied = filled($data['reply'] ?? null) && $data['reply'] !== $ticket->reply;
        $ticket->update($data);
        if ($replied) {
            try {
                $ticket->user->notify(new SupportReplied($ticket));
            } catch (Throwable $e) {
                report($e);
            }
        }

        return back()->with('success', 'Ticket updated'.($replied ? ' and the customer has been emailed.' : '.'));
    }
}
