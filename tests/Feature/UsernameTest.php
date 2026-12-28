<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\ReservedUsernames;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class UsernameTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_routes_and_public_files_are_reserved_automatically(): void
    {
        foreach (['login', 'Register', 'admin', 'password', 'up', 'storage', 'favicon.ico', 'robots.txt', '404', '429', '500'] as $name) {
            $this->assertTrue(ReservedUsernames::has($name), $name);
        }

        $this->assertFalse(ReservedUsernames::has('newpage'));

        Route::get('/newpage/{id}', fn () => null);

        $this->assertTrue(ReservedUsernames::has('newpage'));
    }

    public function test_a_reserved_username_cannot_be_chosen(): void
    {
        $user = User::factory()->create(['links' => []]);

        $this->actingAs($user)->put('/admin/profile/update', [...$user->only('name', 'surname', 'email'), 'username' => 'Login'])
            ->assertSessionHasErrors('username');
    }

    public function test_registration_avoids_reserved_and_too_short_names(): void
    {
        foreach ([['Log', 'In', 'login-1'], ['A', 'B', 'ab-1']] as [$name, $surname, $username]) {
            $this->post('/register', [
                'name' => $name,
                'surname' => $surname,
                'email' => strtolower($name).'@example.com',
                'password' => 'secret-password',
                'password_confirmation' => 'secret-password',
                'terms' => '1',
            ])->assertRedirect('/admin');

            $this->assertDatabaseHas('users', ['username' => $username]);
            $this->post('/logout');
        }
    }

    public function test_old_addresses_redirect_and_site_routes_still_win(): void
    {
        $this->get('/@ada')->assertMovedPermanently()->assertRedirect('/ada');
        $this->get('/@ada/link/abc')->assertMovedPermanently()->assertRedirect('/ada/link/abc');
        $this->get('/login')->assertOk()->assertViewIs('auth.login');
    }

    public function test_command_reports_unreachable_pages(): void
    {
        User::factory()->create(['username' => 'ada']);
        $this->artisan('users:check-usernames')->assertSuccessful();

        User::factory()->create(['username' => 'login']);
        $this->artisan('users:check-usernames')->assertFailed();
    }
}
