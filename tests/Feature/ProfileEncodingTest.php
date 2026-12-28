<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileEncodingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_profile_and_links_are_stored_unescaped_and_escaped_once_on_output(): void
    {
        $user = User::factory()->create(['links' => []]);

        $this->actingAs($user)->put('/admin/profile/update', [
            'name' => 'Ada',
            'surname' => "O'Brien",
            'username' => 'ada',
            'email' => "o'brien@example.com",
            'current_password' => 'password',
            'bio' => 'R&D <script>alert(1)</script>',
        ])->assertSessionHasNoErrors();

        $this->put('/admin/biolink/update', [
            'links' => [['title' => 'Q&A', 'url' => 'https://example.com/?a=1&b=2']],
        ])->assertSessionHas('success');

        $user->refresh();
        $this->assertSame("O'Brien", $user->surname);
        $this->assertSame("o'brien@example.com", $user->pending_email);
        $this->assertSame('R&D <script>alert(1)</script>', $user->bio);
        $this->assertSame('Q&A', $user->links[0]['title']);
        $this->assertSame('https://example.com/?a=1&b=2', $user->links[0]['url']);

        $this->get('/ada/link/'.$user->links[0]['id'])->assertRedirect('https://example.com/?a=1&b=2');

        $this->get('/ada')
            ->assertSee('Ada O&#039;Brien', false)
            ->assertDontSee('<script>alert(1)', false)
            ->assertDontSee('&amp;amp;', false)
            ->assertDontSee('&amp;#039;', false);
    }

    public function test_command_only_lists_changes_until_applied(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['surname' => 'O&amp;#039;Brien', 'links' => []]);

        $this->artisan('users:decode-entities')->assertSuccessful();

        $this->assertSame('O&amp;#039;Brien', $user->fresh()->surname);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_command_decodes_stored_values_and_keeps_a_backup(): void
    {
        Storage::fake('local');
        $user = User::factory()->create([
            'surname' => 'O&amp;#039;Brien',
            'bio' => 'R&amp;D &copy;',
            'links' => [['title' => 'Q&amp;A', 'url' => 'https://example.com/?a=1&amp;b=2']],
        ]);
        $updatedAt = $user->updated_at;

        $this->artisan('users:decode-entities', ['--apply' => true])->assertSuccessful();

        $user->refresh();
        $this->assertSame("O'Brien", $user->surname);
        // Only what htmlspecialchars() produces is reversed.
        $this->assertSame('R&D &copy;', $user->bio);
        $this->assertSame([['title' => 'Q&A', 'url' => 'https://example.com/?a=1&b=2']], $user->links);
        $this->assertEquals($updatedAt, $user->updated_at);

        [$backup] = Storage::disk('local')->allFiles('backups');
        $this->assertSame('O&amp;#039;Brien', Storage::disk('local')->json($backup)[$user->id]['surname']);
    }

    public function test_command_does_not_create_duplicate_emails(): void
    {
        Storage::fake('local');
        User::factory()->create(['email' => "o'brien@example.com"]);
        $escaped = User::factory()->create(['email' => 'o&#039;brien@example.com']);

        $this->artisan('users:decode-entities', ['--apply' => true])->assertSuccessful();

        $this->assertSame('o&#039;brien@example.com', $escaped->fresh()->email);
    }
}
