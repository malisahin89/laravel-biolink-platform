<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use App\Notifications\AddressTaken;
use App\Notifications\ConfirmNewEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccessRulesTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => UserRole::Admin])->save();

        return $admin;
    }

    public function test_the_profile_screen_does_not_reveal_a_taken_address(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'taken@example.com']);
        $user = User::factory()->create(['username' => 'member']);

        $this->actingAs($user)->put('/admin/profile/update', [
            'name' => 'Ada', 'surname' => 'Lovelace', 'username' => 'member',
            'email' => 'taken@example.com', 'current_password' => 'password',
        ])->assertSessionHasNoErrors()->assertSessionHas('success');

        $this->assertSame($user->email, $user->fresh()->email);
        Notification::assertSentOnDemand(AddressTaken::class);
        Notification::assertSentOnDemandTimes(ConfirmNewEmail::class, 0);
    }

    public function test_an_admin_cannot_manage_their_own_account(): void
    {
        $admin = $this->admin();
        $url = '/admin/users/'.$admin->username;
        $this->actingAs($admin);

        $this->put($url, ['status' => 'banned'])->assertForbidden();
        $this->put($url.'/role', ['role' => 'user', 'admin_password' => 'password'])->assertForbidden();
        $this->delete($url.'/content', ['item' => 'bio'])->assertForbidden();
        $this->post($url.'/password-reset')->assertForbidden();
        $this->delete($url, ['admin_password' => 'password'])->assertForbidden();
    }

    public function test_unknown_status_and_role_are_refused(): void
    {
        $member = User::factory()->create();
        $url = '/admin/users/'.$member->username;
        $this->actingAs($this->admin());

        $this->put($url, ['status' => 'deleted'])->assertSessionHasErrors('status');
        $this->put($url.'/role', ['role' => 'owner', 'admin_password' => 'password'])->assertSessionHasErrors('role');
        $this->get('/admin/users?status=nope&role=nope')->assertOk()->assertSee($member->email);

        $this->assertSame(UserStatus::Active, $member->fresh()->status);
        $this->assertSame(UserRole::User, $member->fresh()->role);
    }

    public function test_the_role_command_refuses_unknown_roles_and_addresses(): void
    {
        $user = User::factory()->create();

        $this->artisan('users:role', ['email' => $user->email, 'role' => 'owner'])
            ->expectsOutput('Role must be one of: user, admin')->assertFailed();
        $this->artisan('users:role', ['email' => 'nobody@example.com', 'role' => 'admin'])
            ->expectsOutput('No user has that email address.')->assertFailed();

        $this->assertSame(UserRole::User, $user->fresh()->role);
    }
}
