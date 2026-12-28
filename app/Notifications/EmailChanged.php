<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Tells the previous address that it no longer belongs to the account. */
class EmailChanged extends Notification
{
    public function __construct(public string $newEmail) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Hesabının e-posta adresi değişti')
            ->view('emails.changed', ['email' => $this->newEmail]);
    }
}
