<?php

namespace Tests;

use App\Notifications\RegistrationCode;
use Illuminate\Support\Facades\Notification;
use Illuminate\Testing\TestResponse;

trait RegistersAccounts
{
    /** Submits the form and returns the code that was mailed. */
    protected function requestCode(array $data = []): string
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Ada',
            'surname' => 'Lovelace',
            'email' => 'ada@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'terms' => '1',
            ...$data,
        ])->assertRedirect('/register/code');

        $code = '';
        Notification::assertSentOnDemand(RegistrationCode::class, function (RegistrationCode $mail) use (&$code) {
            $code = $mail->code;

            return (bool) $mail->toMail((object) [])->render();
        });

        return $code;
    }

    protected function register(array $data = []): TestResponse
    {
        return $this->post('/register/code', ['code' => $this->requestCode($data)]);
    }
}
