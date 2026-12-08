<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Accounts\ClaimGuestData;
use App\Support\Seo;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VerificationController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('account.dashboard');
        }
        Seo::set(['title' => 'Verify your email', 'noindex' => true]);

        return view('auth.verify-email');
    }

    public function verify(EmailVerificationRequest $request, ClaimGuestData $claim): RedirectResponse
    {
        $request->fulfill();
        $claim->handle($request->user());

        return redirect()->route('account.dashboard')->with('success', 'Thanks — your email address is confirmed.');
    }

    public function send(Request $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->user()->sendEmailVerificationNotification();
        }

        return back()->with('success', 'A new verification link has been sent.');
    }
}
