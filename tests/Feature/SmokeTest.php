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
        return [['/'], ['/login'], ['/register'], ['/password/reset'], ['/up']];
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
            '/admin/profile/edit',
            '/admin/biolink',
            '/admin/stats',
            '/admin/security',
        ]);
    }

    public function test_cache_cannot_be_cleared_by_visiting_a_link(): void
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
            'email' => $user->email,
            'phone' => '+90 (532) 461 39 63',
        ])->assertRedirect('/admin/profile/edit');

        // A second update in the same process used to die on a redeclared function.
        $this->put('/admin/profile/update', [
            'name' => 'Grace',
            'surname' => 'Hopper',
            'username' => 'grace',
            'email' => $user->email,
            'phone' => '+90 (532) 461 39 63',
        ])->assertRedirect('/admin/profile/edit');

        $this->assertDatabaseHas('users', ['id' => $user->id, 'username' => 'grace', 'phone' => '+905324613963']);
    }

    public function test_profile_photo_is_converted_to_webp(): void
    {
        Storage::fake('public');
        $user = $this->user();
        $user->update(['profile_image' => 'old.webp']);
        Storage::disk('public')->put('profile_photos/old.webp', 'old');

        $this->actingAs($user)->put('/admin/profile/photo', [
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

        [$link] = $user->fresh()->links;
        $this->assertSame(['Blog', 'https://example.com', true], [$link['title'], $link['url'], $link['active']]);
        $this->get('/'.$user->username)->assertOk()->assertSee('/link/'.$link['id'], false);
    }

    public function test_old_profile_address_redirects_to_the_editor(): void
    {
        $this->actingAs($this->user())->get('/admin/profile')->assertRedirect('/admin/profile/edit');
    }

    public function test_links_must_be_web_addresses_and_complete(): void
    {
        $user = $this->user();

        $this->actingAs($user)->put('/admin/biolink/update', [
            'links' => [['title' => 'Kötü', 'url' => 'javascript://%0aalert(1)'], ['title' => 'Eksik', 'url' => '']],
        ])->assertSessionHasErrors(['links.0.url', 'links.1.url']);

        $this->assertSame([], $user->fresh()->links);
    }

    public function test_link_order_is_kept_and_all_links_can_be_removed(): void
    {
        $user = $this->user();

        $this->actingAs($user)->put('/admin/biolink/update', [
            'links' => [3 => ['title' => 'B', 'url' => 'https://b.example'], 1 => ['title' => 'A', 'url' => 'https://a.example']],
        ])->assertSessionHasNoErrors();

        $this->assertSame(['B', 'A'], array_column($user->fresh()->links, 'title'));

        $this->put('/admin/biolink/update')->assertSessionHasNoErrors();

        $this->assertSame([], $user->fresh()->links);
    }

    public function test_tag_only_name_is_rejected_and_empty_phone_mask_is_ignored(): void
    {
        $user = $this->user();
        $data = [...$user->only('surname', 'username', 'email'), 'phone' => '+90 (   )'];

        $this->actingAs($user)->put('/admin/profile/update', [...$data, 'name' => '<b></b>'])
            ->assertSessionHasErrors('name');

        $this->put('/admin/profile/update', [...$data, 'name' => 'Ada'])->assertSessionHasNoErrors();

        $this->assertNull($user->fresh()->phone);
    }

    public function test_each_social_link_uses_its_own_handle(): void
    {
        $user = User::factory()->create(['links' => [], 'github' => 'gh-handle', 'x' => 'x-handle']);

        $this->get('/'.$user->username)
            ->assertSee('https://github.com/gh-handle')
            ->assertSee('https://x.com/x-handle')
            ->assertDontSee('https://facebook.com/');
    }

    public function test_unknown_urls_return_404_then_429(): void
    {
        foreach (range(1, 10) as $i) {
            $this->get('/missing')->assertNotFound();
        }

        $this->get('/missing')->assertStatus(429);
    }

    public function test_misses_are_limited_without_blocking_real_pages(): void
    {
        $user = $this->user();

        // Single and nested segments share one limit.
        foreach (range(1, 5) as $i) {
            $this->get('/nobody')->assertNotFound();
            $this->get('/a/b/c')->assertNotFound();
        }

        $this->get('/nobody')->assertStatus(429);
        $this->get('/a/b/c')->assertStatus(429);
        $this->get('/'.$user->username)->assertOk();
    }
}
