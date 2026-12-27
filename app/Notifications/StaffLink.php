<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StaffLink extends Notification
{
    public function __construct(private readonly string $url, private readonly bool $isNew) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $key = $this->isNew ? 'admin.mail.invite' : 'admin.mail.reset';
        $with = ['name' => $notifiable->name, 'site' => config('site.name'), 'days' => config('admin.invitation_days')];

        return (new MailMessage)
            ->subject(__("$key.subject", $with))
            ->greeting(__('admin.mail.greeting', $with))
            ->line(__("$key.line", $with))
            ->action(__("$key.action", $with), $this->url)
            ->line(__('admin.mail.expires', $with));
    }
}
