<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\ReservedUsernames;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('users:check-usernames')]
#[Description('List members whose page cannot be reached because of their username. Run after adding routes')]
class CheckUsernames extends Command
{
    public function handle(): int
    {
        $broken = User::where('role', UserRole::User)->lazyById()
            ->filter(fn (User $user) => ReservedUsernames::has($user->username)
                || preg_match('/^'.ReservedUsernames::PATTERN.'$/', $user->username) !== 1)
            ->map(fn (User $user) => [$user->id, $user->username])
            ->values()
            ->all();

        if ($broken === []) {
            $this->info('All usernames are reachable.');

            return self::SUCCESS;
        }

        $this->table(['User', 'Username'], $broken);

        return self::FAILURE;
    }
}
