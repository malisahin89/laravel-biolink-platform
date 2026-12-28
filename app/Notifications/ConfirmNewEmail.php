<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\URL;

class ConfirmNewEmail extends Notification implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    public const EXPIRES_IN_MINUTES = 60;

    public function __construct(public int $userId, public string $email) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Yeni e-posta adresini onayla')
            ->view('emails.action', [
                'intro' => 'Hesabının e-posta adresi olarak bu adresi kullanmak için aşağıdaki linke tıkla.',
                'action' => 'Adresi onayla',
                'url' => URL::temporarySignedRoute('dashboard.email.confirm', now()->addMinutes(self::EXPIRES_IN_MINUTES), [
                    'user' => $this->userId,
                    'hash' => sha1($this->email),
                ]),
                'minutes' => self::EXPIRES_IN_MINUTES,
            ]);
    }
}
