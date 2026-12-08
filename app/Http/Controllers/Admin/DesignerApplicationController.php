<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Designer;
use App\Models\DesignerApplication;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DesignerApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        return view('admin.applications.index', [
            'applications' => DesignerApplication::when($status !== 'all', fn ($q) => $q->where('status', $status))->latest()->paginate(25)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(DesignerApplication $application): View
    {
        return view('admin.applications.show', ['app' => $application->load('reviewer')]);
    }

    /** Approve: create (or reuse) a designer account and email a set-password link. No payouts are handled here. */
    public function approve(Request $request, DesignerApplication $application): RedirectResponse
    {
        abort_unless($application->status === 'pending', 422, 'Only pending applications can be approved.');
        $notes = $request->validate(['admin_notes' => ['nullable', 'string', 'max:5000']])['admin_notes'] ?? null;

        $user = DB::transaction(function () use ($application, $request, $notes) {
            $user = User::where('email', $application->email)->first();
            if ($user && $user->isStaff()) {
                abort(422, 'That email belongs to a staff account.');
            }
            if (! $user) {
                $user = User::create(['name' => $application->full_name, 'email' => $application->email, 'password' => Hash::make(Str::random(40))]);
            }
            $user->forceFill(['role' => 'designer', 'is_active' => true, 'phone' => $application->phone, 'country' => $application->country])->save();
            Designer::updateOrCreate(['user_id' => $user->id], ['specialties' => $application->specialties, 'portfolio_url' => $application->portfolio_url, 'status' => 'active']);
            $application->update(['status' => 'approved', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now(), 'user_id' => $user->id, 'admin_notes' => $notes ?? $application->admin_notes]);

            return $user;
        });
        Password::sendResetLink(['email' => $user->email]);

        return back()->with('success', 'Approved. '.$user->name.' has a designer account and was emailed a link to set a password.');
    }

    public function reject(Request $request, DesignerApplication $application): RedirectResponse
    {
        abort_unless($application->status === 'pending', 422);
        $application->update(['status' => 'rejected', 'reviewed_by' => $request->user()->id, 'reviewed_at' => now()]
            + $request->validate(['admin_notes' => ['nullable', 'string', 'max:5000']]));

        return back()->with('success', 'Application marked as not successful.');
    }

    public function file(DesignerApplication $application, int $index): StreamedResponse
    {
        $file = $application->files[$index] ?? abort(404);
        abort_unless(Storage::disk('local')->exists($file['path']), 404);

        return Storage::disk('local')->download($file['path'], $file['name']);
    }
}
