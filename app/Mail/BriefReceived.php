<?php

namespace App\Mail;

use App\Models\Brief;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BriefReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Brief $brief) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your logo brief has been received');
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.brief-received', with: ['brief' => $this->brief]);
    }
}
