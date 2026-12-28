<?php

namespace Tests\Feature;

use App\Models\AdminLog;
use App\Models\User;
use App\Notifications\ResetPasswordLink as ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminModerationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_removes_single_pieces_of_content(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('profile_photos/me.webp', 'x');
        $member = User::factory()->create([
            'profile_image' => 'me.webp',
            'bio' => 'Spam bio',
            'github' => 'spammer',
            'links' => [
                ['id' => 'a', 'title' => 'Bad', 'url' => 'https://bad.example'],
                ['id' => 'b', 'title' => 'Good', 'url' => 'https://good.example'],
            ],
        ]);
        $url = '/admin/users/'.$member->username;
        $this->actingAs($this->admin());

        $this->get($url)->assertOk()->assertSee('Spam bio')->assertSee('https://github.com/spammer');

        foreach (['photo', 'bio', 'social:github', 'link:a'] as $item) {
            $this->delete($url.'/content', ['item' => $item])->assertSessionHas('success');
        }
        $this->delete($url.'/content', ['item' => 'social:password'])->assertSessionHasErrors('item');

        $member->refresh();
        $this->assertNull($member->profile_image);
        $this->assertNull($member->bio);
        $this->assertNull($member->github);
        $this->assertSame(['b'], array_column($member->links, 'id'));
        Storage::disk('public')->assertMissing('profile_photos/me.webp');
        $this->assertSame(4, AdminLog::where('target_id', $member->id)->count());
        $this->get('/admin/logs')->assertOk()->assertSee($url);
    }

    public function test_members_cannot_remove_content_or_send_reset_links(): void
    {
        $other = User::factory()->create(['bio' => 'Hello']);
        $this->actingAs(User::factory()->create());

        $this->delete('/admin/users/'.$other->username.'/content', ['item' => 'bio'])->assertNotFound();
        $this->post('/admin/users/'.$other->username.'/password-reset')->assertNotFound();
        $this->assertSame('Hello', $other->fresh()->bio);
    }

    public function test_closing_reason_is_kept_until_the_account_is_reopened(): void
    {
        $member = User::factory()->create();
        $url = '/admin/users/'.$member->username;
        $this->actingAs($this->admin());

        $this->put($url, ['status' => 'banned', 'status_reason' => 'Spam'])->assertSessionHas('success');
        $this->assertSame('Spam', $member->fresh()->status_reason);
        $this->get($url)->assertSee('Spam');

        $this->put($url, ['status' => 'active', 'status_reason' => 'Spam']);
        $this->assertNull($member->fresh()->status_reason);
    }

    public function test_user_list_filters_and_site_trends(): void
    {
        $banned = User::factory()->create(['status' => 'banned']);
        $old = User::factory()->create(['created_at' => now()->subDays(60)]);
        $this->actingAs($this->admin());

        $this->get('/admin/users?status=closed')->assertSee($banned->email)->assertDontSee($old->email);
        $this->get('/admin/users?recent=1&role=user')->assertSee($banned->email)->assertDontSee($old->email);
        $this->get('/admin/site')->assertOk()->assertSee('status=closed')->assertSee(now()->format('d.m').': 1');
    }

    public function test_admin_sends_a_password_reset_link(): void
    {
        Notification::fake();
        $member = User::factory()->create();

        $this->actingAs($this->admin())->post('/admin/users/'.$member->username.'/password-reset')->assertSessionHas('success');

        Notification::assertSentTo($member, ResetPassword::class);
    }
}
