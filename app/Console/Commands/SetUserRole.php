<?php

namespace App\Console\Commands;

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
        $role = $this->argument('role');
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user || ! in_array($role, User::ROLES, true)) {
            $this->error($user ? 'Role must be one of: '.implode(', ', User::ROLES) : 'No user has that email address.');

            return self::FAILURE;
        }

        $user->forceFill(['role' => $role])->save();
        $this->info("{$user->email} is now: {$role}");

        return self::SUCCESS;
    }
}
