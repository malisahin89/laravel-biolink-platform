<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\RegistersAccounts;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase, RegistersAccounts;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_no_account_exists_until_the_code_is_entered(): void
    {
        $code = $this->requestCode();

        $this->assertSame(0, User::count());
        $this->get('/register/code')->assertOk()->assertSee('ada@example.com');
        $this->get('/register')->assertOk()->assertSee('value="ada@example.com"', false);

        $this->post('/register/code', ['code' => '000000'])->assertSessionHasErrors('code');
        $this->post('/register/code', ['code' => $code])->assertRedirect('/admin');

        $this->assertNotNull(User::sole()->email_verified_at);
        $this->assertAuthenticated();
    }

    public function test_fixing_a_mistyped_address_replaces_the_old_code(): void
    {
        $old = $this->requestCode(['email' => 'ada@exmaple.com']);
        $new = $this->requestCode();

        if ($old !== $new) {
            $this->post('/register/code', ['code' => $old])->assertSessionHasErrors('code');
        }

        $this->post('/register/code', ['code' => $new])->assertRedirect('/admin');
        $this->assertSame('ada@example.com', User::sole()->email);
    }

    public function test_code_stops_working_after_too_many_attempts_or_too_long(): void
    {
        $code = $this->requestCode();

        foreach (range(1, 5) as $attempt) {
            $this->post('/register/code', ['code' => 'wrong']);
        }
        $this->post('/register/code', ['code' => $code])->assertSessionHasErrors('code');

        $code = $this->requestCode();
        $this->travel(11)->minutes();
        $this->post('/register/code', ['code' => $code])->assertSessionHasErrors('code');

        $this->assertSame(0, User::count());
    }

    public function test_the_chosen_username_is_used(): void
    {
        $code = $this->requestCode(['username' => 'countess']);
        $this->post('/register/code', ['code' => $code])->assertRedirect('/admin');

        $this->assertSame('countess', User::sole()->username);
    }

    public function test_taken_reserved_or_malformed_usernames_are_refused(): void
    {
        User::factory()->create(['username' => 'countess']);

        foreach (['countess', 'admin', 'a b'] as $username) {
            $this->post('/register', ['username' => $username])->assertSessionHasErrors('username');
        }
    }

    public function test_the_form_can_ask_whether_a_username_is_free(): void
    {
        User::factory()->create(['username' => 'countess']);

        $this->getJson('/register/username?username=countess')->assertExactJson(['error' => 'Bu kullanıcı adı zaten kullanılıyor.']);
        $this->getJson('/register/username?username=ada')->assertExactJson(['error' => null]);
    }

    public function test_a_username_taken_before_the_code_is_entered_is_not_swapped(): void
    {
        $code = $this->requestCode(['username' => 'countess']);
        User::factory()->create(['username' => 'countess']);

        $this->post('/register/code', ['code' => $code])->assertRedirect('/register')->assertSessionHasErrors('username');

        $this->assertSame(1, User::count());
    }
}
