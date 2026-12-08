<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\Payments\GatewayManager;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Return pages from an off-site payment page. These NEVER mark an order as paid — only a
 * signature-verified webhook does (see StripeGateway::handleWebhook). They show the current status.
 */
class PaymentController extends Controller
{
    public function success(Request $request, Order $order): View|RedirectResponse
    {
        $this->guard($request, $order);
        Seo::set(['title' => 'Payment status', 'noindex' => true]);

        return view('checkout.status', ['order' => $order, 'returned' => 'success', 'confirmationUrl' => CheckoutController::confirmationUrl($order)]);
    }

    public function failed(Request $request, Order $order): View
    {
        $this->guard($request, $order);
        Seo::set(['title' => 'Payment not completed', 'noindex' => true]);

        return view('checkout.status', ['order' => $order, 'returned' => 'failed', 'confirmationUrl' => CheckoutController::confirmationUrl($order)]);
    }

    public function webhook(Request $request, string $driver, GatewayManager $gateways): Response
    {
        $gateway = $gateways->get($driver);
        abort_unless($gateway && $gateway->isConfigured(), 404);

        return response('', $gateway->handleWebhook($request));
    }

    /** Only the browser that placed the order (or its signed-in owner / staff) can see its status. */
    private function guard(Request $request, Order $order): void
    {
        $inSession = in_array($order->id, (array) session('orders.access', []), true);
        $owner = $request->user() && ($request->user()->id === $order->user_id || $request->user()->isStaff());
        abort_unless($inSession || $owner, 404);
    }
}
