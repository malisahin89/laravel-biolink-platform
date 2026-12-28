<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('users:role {email} {role : user or admin}')]
#[Description('Set the role of an account')]
class SetUserRole extends Command
{
    public function handle(): int
    {
        $role = UserRole::tryFrom((string) $this->argument('role'));
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user || ! $role) {
            $this->error($user ? 'Role must be one of: '.implode(', ', array_column(UserRole::cases(), 'value')) : 'No user has that email address.');

            return self::FAILURE;
        }

        $user->forceFill(['role' => $role])->save();
        $this->info("{$user->email} is now: {$role->value}");

        return self::SUCCESS;
    }
}
