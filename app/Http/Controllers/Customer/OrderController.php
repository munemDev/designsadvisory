<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        Seo::set(['title' => 'Your orders', 'noindex' => true]);

        return view('account.orders', ['orders' => Order::where('user_id', $request->user()->id)->with('items')->latest()->paginate(10)]);
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);
        Seo::set(['title' => 'Order '.$order->reference, 'noindex' => true]);

        return view('account.order', ['order' => $order->load(['items', 'assets', 'design', 'brief', 'payments'])]);
    }
}
