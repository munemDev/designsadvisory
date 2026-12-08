<?php

namespace App\Notifications;

use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewLeadNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Lead $lead) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $l = $this->lead;

        return (new MailMessage)
            ->subject('New '.$l->type.' enquiry from '.$l->name)
            ->line('Name: '.$l->name)
            ->line('Email: '.$l->email)
            ->line('Phone: '.($l->phone ?: '—').' · Preferred: '.($l->preferred_contact ?: '—'))
            ->line('Service: '.($l->service ?: '—').' · Package: '.($l->package?->name ?: '—'))
            ->line('Message: '.$l->message)
            ->action('Open in admin', route('admin.leads.show', $l));
    }
}
