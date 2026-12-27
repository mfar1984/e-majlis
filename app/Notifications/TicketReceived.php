<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketReceived extends Notification
{
    /**
     * @return array<int, string>
     */
    public function via(Ticket $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(Ticket $notifiable): MailMessage
    {
        $with = ['site' => config('site.name'), 'number' => $notifiable->number];

        // Tiada teks daripada borang di sini, supaya borang itu tidak boleh dipakai untuk menghantar iklan kepada orang lain.
        return (new MailMessage)
            ->subject(__('ticket.received.subject', $with))
            ->greeting(__('ticket.received.greeting', $with))
            ->line(__('ticket.received.line', $with))
            ->action(__('ticket.open'), $notifiable->url())
            ->line(__('ticket.received.ignore', $with))
            ->salutation(config('site.name'));
    }
}
