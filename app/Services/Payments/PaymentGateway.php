<?php

namespace App\Services\Payments;

use App\Models\Order;
use Illuminate\Http\Request;

interface PaymentGateway
{
    public function key(): string;

    /** Whether the gateway has credentials and may be offered at checkout. */
    public function isConfigured(): bool;

    /**
     * Begin payment for an order. Returns a redirect URL to an off-site payment page,
     * or null when payment is collected offline (manual gateway).
     */
    public function start(Order $order): ?string;

    /** Verify and apply a webhook. Must reject unsigned/invalid payloads. Returns HTTP status code. */
    public function handleWebhook(Request $request): int;
}
