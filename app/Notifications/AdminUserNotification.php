<?php

namespace Azuriom\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminUserNotification extends Notification
{
    /**
     * Create a new notification instance.
     */
    public function __construct(
        protected AlertNotification $notification,
    ) {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['alert', 'mail'];
    }

    public function toAlert(object $notifiable): AlertNotification
    {
        return $this->notification;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage())
            ->subject(trans('mail.notification.subject', ['name' => site_name()]))
            ->line(trans('mail.notification.line', ['content' => $this->notification->content()]));
    }
}
