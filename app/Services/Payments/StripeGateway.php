<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session as CheckoutSession;
use Stripe\Exception\SignatureVerificationException;
use Stripe\StripeClient;
use Stripe\Webhook;
use UnexpectedValueException;

/**
 * Stripe Checkout via the official SDK. INACTIVE until STRIPE_SECRET and STRIPE_WEBHOOK_SECRET are set
 * (use test-mode keys first). An order is only marked paid from a signature-verified webhook.
 */
class StripeGateway implements PaymentGateway
{
    public function key(): string
    {
        return 'stripe';
    }

    public function isConfigured(): bool
    {
        return filled(config('services.stripe.secret')) && filled(config('services.stripe.webhook_secret'));
    }

    public function start(Order $order): ?string
    {
        $client = new StripeClient(config('services.stripe.secret'));
        $lines = $order->items->map(fn ($i) => [
            'quantity' => $i->quantity,
            'price_data' => ['currency' => strtolower($order->currency), 'unit_amount' => $i->unit_price_cents, 'product_data' => ['name' => $i->name]],
        ])->all();
        if ($order->tax_cents > 0) {
            $lines[] = ['quantity' => 1, 'price_data' => ['currency' => strtolower($order->currency), 'unit_amount' => $order->tax_cents, 'product_data' => ['name' => 'Tax']]];
        }
        $session = $client->checkout->sessions->create([
            'mode' => 'payment',
            'line_items' => $lines,
            'customer_email' => $order->customer_email,
            'client_reference_id' => $order->reference,
            'metadata' => ['order_reference' => $order->reference],
            'success_url' => route('payment.success', $order).'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('payment.failed', $order),
        ], ['idempotency_key' => 'order-'.$order->uuid]);

        $order->payments()->create([
            'gateway' => 'stripe', 'gateway_reference' => $session->id, 'status' => 'pending',
            'amount_cents' => $order->total_cents, 'currency' => $order->currency, 'payload' => ['session' => $session->id],
        ]);
        $order->update(['payment_status' => 'pending']);

        return $session->url;
    }

    public function handleWebhook(Request $request): int
    {
        if (! $this->isConfigured()) {
            return 404;
        }
        try {
            $event = Webhook::constructEvent($request->getContent(), (string) $request->header('Stripe-Signature'), config('services.stripe.webhook_secret'));
        } catch (SignatureVerificationException|UnexpectedValueException $e) {
            Log::warning('Stripe webhook rejected', ['error' => $e->getMessage()]);

            return 400;
        }

        if (in_array($event->type, ['checkout.session.completed', 'checkout.session.async_payment_succeeded', 'checkout.session.async_payment_failed', 'checkout.session.expired'], true)) {
            /** @var CheckoutSession $s */
            $s = $event->data->object;
            DB::transaction(function () use ($s, $event) {
                $payment = Payment::where('gateway', 'stripe')->where('gateway_reference', $s->id)->lockForUpdate()->first();
                if (! $payment) {
                    return;
                }
                $order = $payment->order()->lockForUpdate()->first();
                $paid = $s->payment_status === 'paid' && (int) $s->amount_total === (int) $order->total_cents;
                if ($paid && $event->type !== 'checkout.session.async_payment_failed') {
                    $payment->update(['status' => 'succeeded', 'payload' => ['event' => $event->id, 'payment_intent' => $s->payment_intent]]);
                    if (! $order->isPaid()) {
                        $order->update(['payment_status' => 'paid', 'paid_at' => now()]);
                        event(new \App\Events\OrderPaid($order));
                    }
                } elseif (in_array($event->type, ['checkout.session.async_payment_failed', 'checkout.session.expired'], true)) {
                    $payment->update(['status' => $event->type === 'checkout.session.expired' ? 'cancelled' : 'failed', 'payload' => ['event' => $event->id]]);
                    if (! $order->isPaid()) {
                        $order->update(['payment_status' => 'failed']);
                    }
                }
            });
        }

        return 200;
    }
}
