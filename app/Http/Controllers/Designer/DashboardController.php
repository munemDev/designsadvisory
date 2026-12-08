<?php

namespace App\Http\Controllers\Designer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Approved designers see only orders assigned to them (no customer payment data, no payouts). */
class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        Seo::set(['title' => 'Designer workspace', 'noindex' => true]);
        $designer = $request->user()->designer;
        abort_unless($designer && $designer->status === 'active', 403, 'Your designer profile is not active yet.');

        return view('designer.dashboard', ['designer' => $designer, 'orders' => Order::where('designer_id', $designer->id)->with('items')->latest()->paginate(15)]);
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);
        Seo::set(['title' => 'Order '.$order->reference, 'noindex' => true]);

        return view('designer.order', ['order' => $order->load(['items', 'brief.answers', 'brief.attachments', 'design'])]);
    }
}
