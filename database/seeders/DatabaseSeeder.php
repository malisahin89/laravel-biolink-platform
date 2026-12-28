<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    private const PASSWORD = 'PASSWORD';

    /**
     * The owner's account with its public page, and the administrator.
     * Accounts that already exist are left as they are.
     */
    public function run(): void
    {
        $this->account('malisahin89@gmail.com', [
            'name' => 'MUHAMMET ALİ',
            'surname' => 'ŞAHİN',
            'username' => 'malisahin',
            'show_email' => true,
            'phone' => '+909999999999',
            'bio' => 'Software Dev. | PHP | .NET | RPA | MIS',
            'github' => 'malisahin89',
            'facebook' => 'malisahin89',
            'x' => 'malisahin89',
            'linkedin' => 'muhammetalisahin',
            'instagram' => 'malisahin89',
            'youtube' => 'bilisimarsivi',
            'links' => [
                ['id' => '01MAX1H38HDD43MZ3D20RV5B64', 'title' => 'Web', 'url' => 'https://malisahin.com', 'active' => true],
                ['id' => '01MAX1H38HDD43MZ3D20RV5B65', 'title' => 'Codepen', 'url' => 'https://codepen.io/SahinBey', 'active' => true],
            ],
        ]);

        $this->account('admin@malisahin.com', ['username' => 'admin', 'links' => []], UserRole::Admin);
    }

    /** @param  array<string, mixed>  $attributes */
    private function account(string $email, array $attributes, UserRole $role = UserRole::User): void
    {
        if (User::where('email', $email)->exists()) {
            return;
        }

        (new User)->forceFill([...$attributes, 'email' => $email, 'email_verified_at' => now(), 'password' => self::PASSWORD, 'role' => $role])->save();
    }
}
