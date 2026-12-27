<?php

namespace App\Notifications;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketReply extends Notification
{
    public function __construct(private readonly TicketMessage $message) {}

    /**
     * @return array<int, string>
     */
    public function via(Ticket $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(Ticket $notifiable): MailMessage
    {
        $with = ['name' => $notifiable->name, 'site' => config('site.name'), 'number' => $notifiable->number, 'subject' => $notifiable->subject];

        return (new MailMessage)
            ->subject(__('ticket.reply.subject', $with))
            ->greeting(__('ticket.reply.greeting', $with))
            ->lines(preg_split('/\R+/', trim($this->message->body)))
            ->action(__('ticket.reply.answer'), $notifiable->url())
            ->salutation(config('site.name'));
    }
}
