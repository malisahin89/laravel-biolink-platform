<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_creates_both_accounts_once_and_the_public_page_works(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(2, User::count());
        $this->assertTrue(User::where('username', 'admin')->firstOrFail()->isAdmin());
        $this->assertTrue(Hash::check('PASSWORD', User::where('username', 'malisahin')->value('password')));
        $this->get('/malisahin')->assertOk()->assertSee('/malisahin/link/01MAX1H38HDD43MZ3D20RV5B65');
    }
}
