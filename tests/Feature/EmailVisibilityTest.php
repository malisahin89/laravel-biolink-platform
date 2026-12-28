<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmailVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function user(array $attributes = []): User
    {
        return User::factory()->create(['links' => [], 'email' => 'ada@example.com', ...$attributes]);
    }

    private function profileData(User $user, array $extra = []): array
    {
        return [...$user->only('name', 'surname', 'username', 'email'), ...$extra];
    }

    public function test_email_is_shown_by_default(): void
    {
        $user = $this->user();

        $this->assertTrue($user->fresh()->show_email);
        $this->get('/@'.$user->username)->assertOk()->assertSee('mailto:ada@example.com', false);
    }

    public function test_user_can_hide_and_show_the_email_again(): void
    {
        $user = $this->user();

        $this->actingAs($user)->put('/admin/profile/update', $this->profileData($user, ['show_email' => '0']))
            ->assertSessionHasNoErrors();

        $this->assertFalse($user->fresh()->show_email);
        $this->get('/@'.$user->username)->assertOk()->assertDontSee('ada@example.com');

        $this->put('/admin/profile/update', $this->profileData($user, ['show_email' => '1']))
            ->assertSessionHasNoErrors();

        $this->assertTrue($user->fresh()->show_email);
    }

    public function test_setting_is_kept_when_the_field_is_not_sent(): void
    {
        $user = $this->user(['show_email' => false]);

        $this->actingAs($user)->put('/admin/profile/update', $this->profileData($user))
            ->assertSessionHasNoErrors();

        $this->assertFalse($user->fresh()->show_email);
    }

    public function test_edit_form_reflects_the_setting(): void
    {
        $this->actingAs($this->user(['show_email' => false]))
            ->get('/admin/profile/edit')
            ->assertSee('name="show_email" value="1"', false)
            ->assertDontSee('checked>', false);
    }
}
