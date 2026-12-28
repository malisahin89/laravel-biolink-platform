<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\ResetPasswordLink;
use App\Support\MailLimit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class SignInTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_short_password_keeps_the_reset_link_usable(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post('/password/reset', ['token' => $token, 'email' => $user->email, 'password' => 'short', 'password_confirmation' => 'short'])
            ->assertSessionHasErrors(['password' => 'Şifre en az 8 karakter olmalı.']);

        $this->assertTrue(Password::tokenExists($user->fresh(), $token));
        $this->assertGuest();
    }

    public function test_a_wrong_reset_token_changes_nothing(): void
    {
        $user = User::factory()->create();

        $this->post('/password/reset', ['token' => 'wrong', 'email' => $user->email, 'password' => 'new-password-1', 'password_confirmation' => 'new-password-1'])
            ->assertSessionHasErrors(['email' => 'Link geçersiz veya süresi dolmuş. Yeni bir link iste.']);

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
        $this->assertGuest();
    }

    public function test_reset_mail_is_limited_per_address_without_saying_so(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        foreach (range(1, MailLimit::PER_HOUR + 1) as $attempt) {
            $this->travel(2)->minutes();
            $this->post('/password/email', ['email' => $user->email])->assertSessionHas('status')->assertSessionHasNoErrors();
        }

        Notification::assertSentToTimes($user, ResetPasswordLink::class, MailLimit::PER_HOUR);
    }
}
