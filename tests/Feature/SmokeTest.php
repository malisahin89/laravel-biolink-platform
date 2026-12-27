<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function user(): User
    {
        return User::factory()->create(['links' => []]);
    }

    #[DataProvider('publicPages')]
    public function test_public_pages_render(string $uri): void
    {
        $this->get($uri)->assertOk();
    }

    public static function publicPages(): array
    {
        return [['/'], ['/login'], ['/register'], ['/up']];
    }

    #[DataProvider('dashboardPages')]
    public function test_dashboard_pages_render(string $uri): void
    {
        $this->actingAs($this->user())->get($uri)->assertOk();
    }

    public static function dashboardPages(): array
    {
        return array_map(fn (string $uri) => [$uri], [
            '/admin',
            '/admin/profile',
            '/admin/profile/edit',
            '/admin/biolink',
            '/admin/blade/login',
            '/admin/blade/sign-up',
            '/admin/blade/reset-password',
            '/admin/blade/two-step-verification',
        ]);
    }

    public function test_cache_clear_endpoint_no_longer_exists(): void
    {
        $this->actingAs($this->user())->get('/admin/cache-clear')->assertNotFound();
    }

    public function test_guests_are_redirected_from_the_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_user_can_register_log_out_and_log_in(): void
    {
        $this->post('/register', [
            'name' => 'Ada',
            'surname' => 'Lovelace',
            'email' => 'ada@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'terms' => '1',
        ])->assertRedirect('/admin');

        $this->assertDatabaseHas('users', ['username' => 'adalovelace']);

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $this->post('/login', ['email' => 'ada@example.com', 'password' => 'secret-password'])
            ->assertRedirect('/admin');
        $this->assertAuthenticated();
    }

    public function test_profile_can_be_updated(): void
    {
        $user = $this->user();

        $this->actingAs($user)->put('/admin/profile/update', [
            'name' => 'Grace',
            'surname' => 'Hopper',
            'username' => 'grace',
            'email' => 'grace@example.com',
            'phone' => '+90 (532) 461 39 63',
        ])->assertRedirect('/admin/profile');

        // A second update in the same process used to die on a redeclared function.
        $this->put('/admin/profile/update', [
            'name' => 'Grace',
            'surname' => 'Hopper',
            'username' => 'grace',
            'email' => 'grace@example.com',
            'phone' => '+90 (532) 461 39 63',
        ])->assertRedirect('/admin/profile');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'username' => 'grace', 'phone' => '+905324613963']);
    }

    public function test_profile_photo_is_converted_to_webp(): void
    {
        Storage::fake('public');
        $user = $this->user();
        $user->update(['profile_image' => 'old.webp']);
        Storage::disk('public')->put('profile_photos/old.webp', 'old');

        $this->actingAs($user)->put('/admin/dashboard/profile/photo', [
            'profile_photo' => UploadedFile::fake()->image('me.png', 40, 40),
        ])->assertSessionHas('success');

        $path = 'profile_photos/'.$user->fresh()->profile_image;
        Storage::disk('public')->assertExists($path);
        Storage::disk('public')->assertMissing('profile_photos/old.webp');
        $this->assertSame('image/webp', Storage::disk('public')->mimeType($path));
    }

    public function test_bio_links_are_saved_and_shown_publicly(): void
    {
        $user = $this->user();

        $this->actingAs($user)->put('/admin/biolink/update', [
            'links' => [['title' => 'Blog', 'url' => 'https://example.com'], ['title' => '', 'url' => '']],
        ])->assertSessionHas('success');

        $this->assertSame([['title' => 'Blog', 'url' => 'https://example.com']], $user->fresh()->links);
        $this->get('/@'.$user->username)->assertOk()->assertSee('https://example.com');
    }

    public function test_unknown_urls_return_404_then_429(): void
    {
        foreach (range(1, 10) as $i) {
            $this->get('/missing')->assertNotFound();
        }

        $this->get('/missing')->assertStatus(429);
    }
}
