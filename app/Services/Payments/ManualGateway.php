<?php

namespace App\Services\Payments;

use App\Models\Order;
use Illuminate\Http\Request;

/**
 * Default gateway when no online payment credentials are configured.
 * The order stays `pending` / `unpaid`; staff send a payment link and record the payment in Admin.
 * Nothing here ever marks an order as paid.
 */
class ManualGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'manual';
    }

    public function isConfigured(): bool
    {
        return true;
    }

    public function start(Order $order): ?string
    {
        $order->payments()->create([
            'gateway' => 'manual', 'status' => 'pending', 'amount_cents' => $order->total_cents, 'currency' => $order->currency,
            'payload' => ['note' => 'Awaiting offline payment link from staff'],
        ]);
        $order->update(['payment_status' => 'pending']);

        return null;
    }

    public function handleWebhook(Request $request): int
    {
        return 404;
    }
}
