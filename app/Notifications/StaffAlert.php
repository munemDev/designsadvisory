<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Generic internal alert (new brief, order, designer application, support request). */
class StaffAlert extends Notification implements ShouldQueue
{
    use Queueable;

    /** @param array<int, string> $lines */
    public function __construct(public string $subject, public array $lines, public ?string $url = null, public string $action = 'Open in admin') {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $m = (new MailMessage)->subject($this->subject);
        foreach ($this->lines as $line) {
            $m->line($line);
        }

        return $this->url ? $m->action($this->action, $this->url) : $m;
    }

    /** Send to the brand inbox without letting a mail failure break the request that already saved data. */
    public static function send(string $subject, array $lines, ?string $url = null): void
    {
        try {
            \Illuminate\Support\Facades\Notification::route('mail', config('brand.email'))->notify(new self($subject, $lines, $url));
        } catch (\Throwable $e) {
            report($e);
        }
    }
}
