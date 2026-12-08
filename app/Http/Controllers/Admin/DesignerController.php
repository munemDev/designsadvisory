<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Designer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DesignerController extends Controller
{
    public function index(): View
    {
        return view('admin.designers.index', ['designers' => Designer::with('user')->withCount('orders')->latest()->paginate(25)]);
    }

    public function update(Request $request, Designer $designer): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(['active', 'paused', 'removed'])]]);
        $designer->update($data);
        $designer->user->forceFill(['is_active' => $data['status'] !== 'removed'])->save();

        return back()->with('success', 'Designer updated.');
    }
}
