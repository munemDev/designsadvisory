<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $q = User::query()->latest();
        if ($r = $request->query('role')) {
            $q->where('role', $r);
        }
        if ($t = trim((string) $request->query('q'))) {
            $q->where(fn ($w) => $w->where('name', 'like', "%$t%")->orWhere('email', 'like', "%$t%"));
        }

        return view('admin.users.index', ['users' => $q->paginate(25)->withQueryString(), 'roles' => User::ROLES]);
    }

    /** Invite a staff member: account is created with a random password and a set-password email. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'manager'])],
        ]);
        $user = User::create(['name' => $data['name'], 'email' => mb_strtolower($data['email']), 'password' => Hash::make(Str::random(40))]);
        $user->forceFill(['role' => $data['role'], 'is_active' => true, 'email_verified_at' => now()])->save();
        Password::sendResetLink(['email' => $user->email]);

        return back()->with('success', $user->email.' was invited as '.$data['role'].'.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', Rule::in(User::ROLES)], 'is_active' => ['nullable', 'boolean']]);
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot change your own role or deactivate yourself.');
        }
        if ($user->isAdmin() && ($data['role'] !== 'admin' || ! $request->boolean('is_active')) && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return back()->with('error', 'At least one active admin is required.');
        }
        $user->forceFill(['role' => $data['role'], 'is_active' => $request->boolean('is_active')])->save();

        return back()->with('success', 'User updated.');
    }
}
