<?php

namespace App\Listeners;

use App\Events\OrderPaid;
use App\Mail\PaymentConfirmed;
use App\Notifications\StaffAlert;
use Illuminate\Support\Facades\Mail;
use Throwable;

/** Runs after a verified webhook or a staff-recorded payment marks an order as paid. */
class HandleOrderPaid
{
    public function handle(OrderPaid $event): void
    {
        $order = $event->order->fresh(['design', 'items']);
        if (! $order?->isPaid()) {
            return;
        }
        $order->design?->update(['status' => 'purchased']);
        StaffAlert::send('Payment confirmed for '.$order->reference.' ('.$order->total().')', ['The order can now be scheduled.'], route('admin.orders.show', $order));
        try {
            Mail::to($order->customer_email)->queue(new PaymentConfirmed($order));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
