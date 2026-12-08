<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Support\Countries;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        Seo::set(['title' => 'Profile', 'noindex' => true]);

        return view('account.profile', ['countries' => Countries::withDialCodes()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190', Rule::unique('users')->ignore($user->id)],
            'country' => ['nullable', Rule::in(Countries::codes())],
            'phone' => ['nullable', 'string', 'max:32', 'phone:country,INTERNATIONAL'],
            'company' => ['nullable', 'string', 'max:120'],
        ]);
        $emailChanged = mb_strtolower($data['email']) !== $user->email;
        $user->fill(['name' => $data['name'], 'email' => mb_strtolower($data['email'])]);
        $user->forceFill(['phone' => $data['phone'] ?? null, 'country' => $data['country'] ?? null, 'company' => $data['company'] ?? null]);
        if ($emailChanged) {
            $user->email_verified_at = null;
        }
        $user->save();
        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }

        return back()->with('success', $emailChanged ? 'Profile saved. Please confirm your new email address.' : 'Profile saved.');
    }

    public function password(Request $request): RedirectResponse
    {
        $request->validate(['current_password' => ['required', 'current_password'], 'password' => ['required', 'confirmed', Password::defaults()]]);
        $request->user()->forceFill(['password' => Hash::make($request->input('password'))])->save();

        return back()->with('success', 'Password changed.');
    }
}
