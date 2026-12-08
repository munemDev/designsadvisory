<?php

namespace App\Services\Payments;

class GatewayManager
{
    /** The gateway used at checkout: Stripe when fully configured, otherwise manual (pending payment). */
    public function active(): PaymentGateway
    {
        $stripe = app(StripeGateway::class);

        return config('services.payments.driver') === 'stripe' && $stripe->isConfigured() ? $stripe : app(ManualGateway::class);
    }

    public function get(string $key): ?PaymentGateway
    {
        return match ($key) {
            'stripe' => app(StripeGateway::class),
            'manual' => app(ManualGateway::class),
            default => null,
        };
    }
}
