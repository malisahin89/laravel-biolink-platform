<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::toMailUsing(fn (object $user, string $token) => (new MailMessage)
            ->subject('Şifre sıfırlama')
            ->view('emails.action', [
                'intro' => 'Yeni şifre belirlemek için aşağıdaki linke tıkla.',
                'action' => 'Şifreyi sıfırla',
                'url' => route('password.reset', ['token' => $token, 'email' => $user->getEmailForPasswordReset()]),
                'minutes' => config('auth.passwords.users.expire'),
            ]));
    }
}
