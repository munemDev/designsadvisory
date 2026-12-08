<?php

namespace App\Mail;

use App\Http\Controllers\Frontend\CheckoutController;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentConfirmed extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Payment confirmed — order '.$this->order->reference);
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.payment-confirmed', with: ['order' => $this->order, 'url' => CheckoutController::confirmationUrl($this->order)]);
    }
}
