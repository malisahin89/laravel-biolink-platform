<?php

namespace Tests\Feature;

use App\Models\AdminLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LegalPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();

        return $admin;
    }

    public function test_default_texts_fill_in_their_values(): void
    {
        $this->get('/terms')->assertOk()->assertSee('90 gün')->assertDontSee('{{', false);
        $this->get('/privacy')->assertOk()->assertSee('Veri sorumlusu')->assertDontSee('{{', false);
    }

    public function test_an_administrator_edits_a_text_and_returns_to_the_default(): void
    {
        $this->actingAs($this->admin())->get('/admin/legal')->assertOk()->assertSee('Gizlilik');
        $this->get('/admin/legal/terms')->assertOk()->assertSee('## 1. Taraflar');

        $this->put('/admin/legal/terms', ['body' => "## Yeni başlık\r\n\r\nSüre {{kullanici_adi_gun}} gün. <script>alert(1)</script>\r\n\r\n[x](javascript:alert(2))"])
            ->assertSessionHasNoErrors();

        $this->get('/terms')->assertSee('<h2>Yeni başlık</h2>', false)->assertSee('Süre 90 gün.')
            ->assertDontSee('<script>alert', false)->assertDontSee('javascript:alert', false);

        $this->delete('/admin/legal/terms')->assertSessionHas('success');
        $this->get('/terms')->assertSee('Taraflar ve kapsam');
        $this->assertSame(2, AdminLog::count());
    }

    public function test_only_administrators_can_edit(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/legal/terms')->assertNotFound();
        $this->put('/admin/legal/terms', ['body' => 'x'])->assertNotFound();
        $this->actingAs($this->admin())->get('/admin/legal/other')->assertNotFound();
        $this->put('/admin/legal/terms', ['body' => ''])->assertSessionHasErrors('body');
    }
}
