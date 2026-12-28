<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent instead of a registration code, so that the form does not reveal who has an account. */
class AccountExists extends Notification
{
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Zaten bir hesabın var')
            ->view('emails.action', [
                'intro' => 'Bu adresle kaydolunmak istendi ama zaten bir hesabın var. Şifreni hatırlamıyorsan giriş sayfasından sıfırlayabilirsin.',
                'action' => 'Giriş yap',
                'url' => route('login'),
            ]);
    }
}
