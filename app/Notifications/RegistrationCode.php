<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RegistrationCode extends Notification
{
    public const EXPIRES_IN_MINUTES = 10;

    public function __construct(public string $code) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Kayıt kodun')
            ->view('emails.code', ['code' => $this->code, 'minutes' => self::EXPIRES_IN_MINUTES]);
    }
}
