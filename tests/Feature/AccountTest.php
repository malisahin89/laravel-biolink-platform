<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use App\Notifications\ConfirmNewEmail;
use App\Notifications\ResetPasswordLink as ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function user(array $attributes = []): User
    {
        return User::factory()->create(['links' => [], ...$attributes]);
    }

    private function link(array $attributes = []): array
    {
        return ['id' => '01hzzzzzzzzzzzzzzzzzzzzzzz', 'title' => 'Blog', 'url' => 'https://blog.example', 'active' => true, ...$attributes];
    }

    public function test_password_change_needs_the_current_password(): void
    {
        $user = $this->user();
        $data = ['password' => 'new-password-1', 'password_confirmation' => 'new-password-1'];

        $this->actingAs($user)->put('/admin/security/password', [...$data, 'current_password' => 'wrong'])
            ->assertSessionHasErrors('current_password');

        $this->put('/admin/security/password', [...$data, 'current_password' => 'password'])
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('new-password-1', $user->fresh()->password));
        $this->get('/admin')->assertOk();
    }

    public function test_forgotten_password_can_be_reset(): void
    {
        Notification::fake();
        $user = $this->user();

        $this->post('/password/email', ['email' => 'nobody@example.com'])->assertSessionHas('status');
        Notification::assertNothingSent();

        $this->post('/password/email', ['email' => $user->email])->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $this->get('/password/reset/'.$notification->token.'?email='.urlencode($user->email))->assertOk();
            $notification->toMail($user)->render();

            $this->post('/password/reset', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'new-password-1',
                'password_confirmation' => 'new-password-1',
            ])->assertRedirect('/admin');

            return true;
        });

        $this->assertTrue(Hash::check('new-password-1', $user->fresh()->password));
    }

    public function test_email_changes_only_after_confirmation(): void
    {
        Notification::fake();
        $user = $this->user(['email' => 'old@example.com']);
        $data = [...$user->only('name', 'surname', 'username'), 'email' => 'new@example.com'];
        $resetToken = Password::createToken($user);

        $this->actingAs($user)->put('/admin/profile/update', $data)->assertSessionHasErrors('current_password');
        $this->put('/admin/profile/update', [...$data, 'current_password' => 'password'])->assertSessionHasNoErrors();

        $this->assertSame('old@example.com', $user->fresh()->email);

        Notification::assertSentTo(new AnonymousNotifiable, ConfirmNewEmail::class, function (ConfirmNewEmail $notification) use ($user) {
            $url = $notification->toMail(new AnonymousNotifiable)->viewData['url'];

            $this->actingAs($this->user())->get($url)->assertForbidden();
            $this->actingAs($user->fresh())->get($url)->assertRedirect('/admin/profile/edit');

            return true;
        });

        $this->assertSame('new@example.com', $user->fresh()->email);
        $this->assertNull($user->fresh()->pending_email);
        $this->assertFalse(Password::tokenExists($user->fresh(), $resetToken));
    }

    public function test_disabled_accounts_are_locked_out_and_hidden(): void
    {
        $user = $this->user(['status' => 'banned', 'links' => [$this->link()]]);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)->get('/admin')->assertRedirect('/login');
        $this->assertGuest();

        $this->get('/'.$user->username)->assertNotFound();
        $this->get('/'.$user->username.'/link/'.$this->link()['id'])->assertNotFound();
    }

    public function test_account_deletion_needs_the_password_and_removes_the_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile_photos/me.webp', 'x');
        $user = $this->user(['profile_image' => 'me.webp']);

        $this->actingAs($user)->delete('/admin/account', ['delete_password' => 'wrong'])
            ->assertSessionHasErrors('delete_password');
        $this->assertModelExists($user);

        $this->delete('/admin/account', ['delete_password' => 'password'])->assertRedirect('/');

        $this->assertModelMissing($user);
        $this->assertGuest();
        Storage::disk('public')->assertMissing('profile_photos/me.webp');
    }

    public function test_photo_can_be_removed(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile_photos/me.webp', 'x');
        $user = $this->user(['profile_image' => 'me.webp']);

        $this->actingAs($user)->delete('/admin/profile/photo')->assertSessionHas('success');

        $this->assertNull($user->fresh()->profile_image);
        Storage::disk('public')->assertMissing('profile_photos/me.webp');
    }

    public function test_hidden_links_are_not_shown_or_opened(): void
    {
        $user = $this->user();

        $this->actingAs($user)->put('/admin/biolink/update', ['links' => [$this->link(['active' => '0'])]])
            ->assertSessionHasNoErrors();

        $this->assertFalse($user->fresh()->links[0]['active']);
        $this->get('/'.$user->username)->assertOk()->assertDontSee('blog.example');
        $this->get('/'.$user->username.'/link/'.$this->link()['id'])->assertNotFound();
    }

    public function test_views_and_clicks_of_visitors_are_counted(): void
    {
        $user = $this->user(['links' => [$this->link()]]);
        $page = '/'.$user->username;

        $this->get($page)->assertOk();
        $this->get($page)->assertOk();
        $this->get($page.'/link/'.$this->link()['id'])->assertRedirect('https://blog.example');
        $this->actingAs($user)->get($page)->assertOk();

        $this->assertDatabaseHas('profile_stats', ['user_id' => $user->id, 'link_id' => '', 'hits' => 2]);
        $this->assertDatabaseHas('profile_stats', ['user_id' => $user->id, 'link_id' => $this->link()['id'], 'hits' => 1]);
        $this->get('/admin/stats')->assertOk()->assertSee(now()->format('d.m.Y'));
    }

    public function test_members_cannot_reach_the_admin_screens(): void
    {
        $member = $this->user();

        foreach (['/admin/users', '/admin/users/'.$member->username, '/admin/site', '/admin/logs'] as $uri) {
            $this->actingAs($member)->get($uri)->assertNotFound();
        }
    }

    public function test_admin_account_has_no_profile_or_public_page(): void
    {
        $admin = $this->user(['role' => 'admin', 'name' => null, 'surname' => null]);

        $this->get('/'.$admin->username)->assertNotFound();

        foreach (['/admin', '/admin/profile/edit', '/admin/biolink', '/admin/stats'] as $uri) {
            $this->actingAs($admin)->get($uri)->assertRedirect('/admin/site');
        }

        $this->get('/admin/site')->assertOk();
        $this->get('/admin/security')->assertOk()->assertDontSee('Hesabımı sil');
        $this->delete('/admin/account', ['delete_password' => 'password'])->assertRedirect('/admin/site');
        $this->assertModelExists($admin);
    }

    public function test_only_admins_can_clear_the_cache(): void
    {
        Artisan::shouldReceive('call')->once()->with('optimize:clear')->andReturn(0);

        $this->actingAs($this->user())->post('/admin/cache-clear')->assertNotFound();

        $this->actingAs($this->user(['role' => 'admin']))->post('/admin/cache-clear')->assertSessionHas('success');
        $this->assertDatabaseHas('admin_logs', ['target' => 'site']);
    }

    public function test_admin_manages_accounts_and_sees_the_log(): void
    {
        $admin = $this->user();
        $this->artisan('users:role', ['email' => $admin->email, 'role' => 'admin'])->assertSuccessful();
        $member = $this->user();
        $url = '/admin/users/'.$member->username;

        $this->actingAs($admin->fresh())->get('/admin/users?q='.$member->username)->assertOk()->assertSee($member->email);
        $this->put($url, ['status' => 'banned'])->assertSessionHas('success');
        $this->assertSame(UserStatus::Banned, $member->fresh()->status);

        $this->put($url.'/role', ['role' => 'admin', 'admin_password' => 'wrong'])->assertSessionHasErrors('admin_password');
        $this->put($url.'/role', ['role' => 'admin', 'admin_password' => 'password'])->assertSessionHas('success');
        $this->assertSame(UserRole::Admin, $member->fresh()->role);

        // Nobody can act on their own account from here.
        $this->put('/admin/users/'.$admin->username, ['status' => 'banned'])->assertForbidden();
        $this->delete('/admin/users/'.$admin->username, ['admin_password' => 'password'])->assertForbidden();

        $this->get('/'.$member->username);
        $this->get('/admin/site')->assertOk();
        $this->get($url)->assertOk();

        $this->delete($url, ['admin_password' => 'password'])->assertRedirect('/admin/users');
        $this->assertModelMissing($member);
        $this->get('/admin/logs')->assertOk()->assertSee('Hesap silindi');
    }
}
