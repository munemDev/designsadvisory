<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        Seo::set(['title' => 'Your account', 'noindex' => true]);
        $u = $request->user();

        return view('account.dashboard', [
            'designs' => \App\Models\SavedLogoDesign::where('user_id', $u->id)->latest('updated_at')->limit(4)->get(),
            'orders' => \App\Models\Order::where('user_id', $u->id)->latest()->limit(5)->get(),
            'briefs' => \App\Models\Brief::where('user_id', $u->id)->latest('updated_at')->limit(3)->get(),
            'openTickets' => $u->supportRequests()->where('status', 'open')->count(),
        ]);
    }
}
