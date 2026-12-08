<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Accounts\ClaimGuestData;
use App\Services\Leads\LeadRecorder;
use App\Support\Seo;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        Seo::set(['title' => 'Sign in', 'noindex' => true]);

        return view('auth.login');
    }

    public function login(Request $request, ClaimGuestData $claim): RedirectResponse
    {
        $credentials = $request->validate(['email' => ['required', 'email'], 'password' => ['required', 'string']]);
        if (! Auth::attempt(['email' => mb_strtolower($credentials['email']), 'password' => $credentials['password'], 'is_active' => true], $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => 'These details do not match an active account.']);
        }
        $request->session()->regenerate();
        $user = $request->user();
        $user->forceFill(['last_login_at' => now()])->save();
        $claim->handle($user);

        return redirect()->intended($user->isStaff() ? route('admin.dashboard') : ($user->role === 'designer' ? route('designer.dashboard') : route('account.dashboard')));
    }

    public function showRegister(): View
    {
        Seo::set(['title' => 'Create an account', 'noindex' => true]);

        return view('auth.register');
    }

    public function register(Request $request, ClaimGuestData $claim, LeadRecorder $leads): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'terms' => ['accepted'],
            'email_consent' => ['nullable', 'boolean'],
        ], ['terms.accepted' => 'Please accept the terms and privacy policy.']);

        $user = User::create(['name' => $data['name'], 'email' => mb_strtolower($data['email']), 'password' => Hash::make($data['password'])]);
        $user->forceFill(['role' => 'customer', 'is_active' => true])->save();
        $leads->recordConsents($data, $request, 'register:'.$user->id, $user->email, null);
        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();
        $claim->handle($user);

        return redirect()->route('verification.notice')->with('success', 'Welcome! Please confirm your email address — we have sent you a link.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
