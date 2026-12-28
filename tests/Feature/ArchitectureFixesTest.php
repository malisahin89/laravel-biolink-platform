<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AddressTaken;
use App\Notifications\ConfirmNewEmail;
use App\Notifications\RegistrationCode;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Tests\RegistersAccounts;
use Tests\TestCase;

class ArchitectureFixesTest extends TestCase
{
    use RefreshDatabase, RegistersAccounts;

    public function test_changing_to_a_taken_address_does_not_reveal_it(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'taken@example.com']);
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        $this->actingAs($admin)->put('/admin/security/email', ['email' => 'taken@example.com', 'email_password' => 'password'])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        Notification::assertSentOnDemand(AddressTaken::class, fn (AddressTaken $mail) => (bool) $mail->toMail((object) [])->render());
        Notification::assertSentOnDemandTimes(ConfirmNewEmail::class, 0);
    }

    public function test_registration_survives_a_username_taken_in_the_meantime(): void
    {
        $code = $this->requestCode();
        $raced = false;

        User::creating(function () use (&$raced) {
            if (! $raced) {
                $raced = true;
                User::withoutEvents(fn () => User::factory()->create(['username' => 'adalovelace']));
            }
        });

        $this->post('/register/code', ['code' => $code])->assertRedirect('/admin');

        $this->assertSame('adalovelace-1', User::where('email', 'ada@example.com')->value('username'));
    }

    public function test_mail_is_queued_and_statistics_are_indexed_by_date(): void
    {
        $this->assertInstanceOf(ShouldQueue::class, new RegistrationCode('123456'));
        $this->assertTrue(Schema::hasIndex('profile_stats', ['date']));
    }
}
