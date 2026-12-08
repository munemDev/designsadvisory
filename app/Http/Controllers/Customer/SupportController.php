<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\StaffAlert;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function index(Request $request): View
    {
        Seo::set(['title' => 'Support', 'noindex' => true]);

        return view('account.support', [
            'tickets' => $request->user()->supportRequests()->with('order')->latest()->paginate(10),
            'orders' => Order::where('user_id', $request->user()->id)->latest()->get(['id', 'reference']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:5000'],
            'order_id' => ['nullable', Rule::exists('orders', 'id')->where('user_id', $request->user()->id)],
        ]);
        $ticket = $request->user()->supportRequests()->create($data + ['status' => 'open']);
        StaffAlert::send('Support request #'.$ticket->id.': '.$ticket->subject, ['From: '.$request->user()->email, $ticket->message], route('admin.support.show', $ticket));

        return back()->with('success', 'Your request (#'.$ticket->id.') has been sent. We usually reply within one working day.');
    }
}
