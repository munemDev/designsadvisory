<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\SavedLogoDesign;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DesignController extends Controller
{
    public function index(Request $request): View
    {
        Seo::set(['title' => 'Saved designs', 'noindex' => true]);

        return view('account.designs', ['designs' => SavedLogoDesign::where('user_id', $request->user()->id)->latest('updated_at')->paginate(12)]);
    }

    public function destroy(SavedLogoDesign $design): RedirectResponse
    {
        $this->authorize('update', $design);
        abort_if($design->orders()->exists(), 422, 'Designs attached to an order cannot be deleted.');
        $design->delete();

        return back()->with('success', 'Design deleted.');
    }
}
