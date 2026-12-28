<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AccountExists;
use App\Notifications\ConfirmNewEmail;
use App\Notifications\EmailChanged;
use App\Notifications\RegistrationCode;
use App\Support\MailLimit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Tests\RegistersAccounts;
use Tests\TestCase;

class HardeningTest extends TestCase
{
    use RefreshDatabase, RegistersAccounts;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function user(array $attributes = []): User
    {
        return User::factory()->create(['links' => [], ...$attributes]);
    }

    private function profile(User $user, array $changes = []): array
    {
        return [...$user->only('name', 'surname', 'username', 'email'), ...$changes];
    }

    public function test_long_names_give_a_username_that_fits_the_column(): void
    {
        $this->register(['name' => str_repeat('a', 200), 'surname' => str_repeat('b', 200)])->assertRedirect('/admin');

        $this->assertSame(50, strlen(User::sole()->username));
    }

    public function test_line_breaks_count_once_and_text_is_stored_as_typed(): void
    {
        $user = $this->user();
        $bio = str_repeat("123456789\r\n", 99).'1234567890';

        $this->actingAs($user)->put('/admin/profile/update', $this->profile($user, ['bio' => $bio]))
            ->assertSessionHasNoErrors();

        $this->put('/admin/profile/update', $this->profile($user, ['bio' => 'Ben <3 PHP severim', 'phone' => '0532 461 39 63']))
            ->assertSessionHasNoErrors();

        $this->assertSame('Ben <3 PHP severim', $user->fresh()->bio);
        $this->assertSame('+905324613963', $user->fresh()->phone);
    }

    public function test_password_change_cancels_earlier_reset_links_and_pending_addresses(): void
    {
        $user = $this->user();
        $user->forceFill(['pending_email' => 'other@example.com'])->save();
        $token = Password::createToken($user);

        $this->actingAs($user)->put('/admin/security/password', [
            'current_password' => 'password',
            'password' => 'another-password',
            'password_confirmation' => 'another-password',
        ])->assertSessionHasNoErrors();

        $this->assertFalse(Password::tokenExists($user->fresh(), $token));
        $this->assertNull($user->fresh()->pending_email);
    }

    public function test_messages_are_turkish(): void
    {
        foreach (range(1, 5) as $attempt) {
            $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong']);
        }

        $this->followingRedirects()->from('/login')
            ->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong'])
            ->assertSee('Çok fazla deneme');
    }

    public function test_registration_does_not_reveal_an_existing_account(): void
    {
        $this->user(['email' => 'ada@example.com']);
        Notification::fake();

        $this->post('/register', [
            'name' => 'Ada', 'surname' => 'Lovelace', 'email' => 'ada@example.com',
            'password' => 'secret-password', 'password_confirmation' => 'secret-password', 'terms' => '1',
        ])->assertRedirect('/register/code')->assertSessionHasNoErrors();

        Notification::assertSentOnDemand(AccountExists::class, fn (AccountExists $mail) => (bool) $mail->toMail((object) [])->render());
        Notification::assertSentOnDemandTimes(RegistrationCode::class, 0);
        $this->assertSame(1, User::count());
    }

    public function test_one_address_cannot_be_flooded_with_mail(): void
    {
        Notification::fake();
        $user = $this->user();
        $this->actingAs($user);

        foreach (range(1, MailLimit::PER_HOUR + 1) as $attempt) {
            $response = $this->put('/admin/profile/update', $this->profile($user, ['email' => 'victim@example.com', 'current_password' => 'password']));
        }

        $response->assertSessionHasErrors('email');
        Notification::assertSentOnDemandTimes(ConfirmNewEmail::class, MailLimit::PER_HOUR);
    }

    public function test_a_released_username_is_kept_for_its_owner(): void
    {
        $owner = $this->user(['username' => 'ada']);
        $other = $this->user();

        $this->actingAs($owner)->put('/admin/profile/update', $this->profile($owner, ['username' => 'countess']))
            ->assertSessionHasNoErrors();

        $this->actingAs($other)->put('/admin/profile/update', $this->profile($other, ['username' => 'ADA']))
            ->assertSessionHasErrors('username');

        $this->actingAs($owner->fresh())->put('/admin/profile/update', $this->profile($owner->fresh(), ['username' => 'ada']))
            ->assertSessionHasNoErrors();

        $owner->fresh()->deleteAccount();
        $this->actingAs($other)->put('/admin/profile/update', $this->profile($other, ['username' => 'ada']))
            ->assertSessionHasErrors('username');

        $this->travel(91)->days();
        $this->put('/admin/profile/update', $this->profile($other, ['username' => 'ada']))->assertSessionHasNoErrors();
    }

    public function test_administrators_change_their_address_and_the_old_one_is_told(): void
    {
        Notification::fake();
        $admin = $this->user(['email' => 'old@example.com']);
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->get('/admin/security')->assertOk()->assertSee('E-posta değiştir');
        $this->put('/admin/security/email', ['email' => 'new@example.com', 'email_password' => 'password'])
            ->assertSessionHasNoErrors();

        $this->get(URL::temporarySignedRoute('dashboard.email.confirm', now()->addHour(), [
            'user' => $admin->id, 'hash' => sha1('new@example.com'),
        ]))->assertRedirect('/admin/security');

        $this->assertSame('new@example.com', $admin->fresh()->email);
        Notification::assertSentOnDemand(EmailChanged::class, fn (EmailChanged $mail, array $channels, object $to) => $to->routes['mail'] === 'old@example.com' && (bool) $mail->toMail($to)->render());
    }

    public function test_admin_search_matches_a_full_name(): void
    {
        $admin = $this->user();
        $admin->forceFill(['role' => 'admin'])->save();
        $member = $this->user(['name' => 'Ada', 'surname' => 'Lovelace']);

        $this->actingAs($admin)->get('/admin/users?q=ada+lovelace')->assertOk()->assertSee($member->email);
    }

    public function test_legal_and_error_pages_render(): void
    {
        $this->get('/terms')->assertOk();
        $this->get('/privacy')->assertOk();

        foreach ([403, 419, 500, 503] as $code) {
            $this->assertStringContainsString((string) $code, view("errors.{$code}")->render());
        }
    }
}
