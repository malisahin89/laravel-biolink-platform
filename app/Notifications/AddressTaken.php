<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Sent instead of a confirmation link, so that the form does not reveal who has an account. */
class AddressTaken extends Notification implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 30;

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Bu adresin zaten bir hesabı var')
            ->view('emails.action', [
                'intro' => 'Bu adres başka bir hesaba eklenmek istendi ama zaten bir hesabı var. Bir şey yapmana gerek yok.',
                'action' => 'Giriş yap',
                'url' => route('login'),
            ]);
    }
}
