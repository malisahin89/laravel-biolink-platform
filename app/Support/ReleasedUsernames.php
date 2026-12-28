<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Shared links and printed QR codes point at a username. After it is given up,
 * only its previous owner can take it for a while.
 */
class ReleasedUsernames
{
    public const HOLD_DAYS = 90;

    public static function hold(string $username, ?int $ownerId): void
    {
        // Nothing is kept longer than the hold, as the privacy notice says.
        DB::table('released_usernames')->where('released_at', '<=', now()->subDays(self::HOLD_DAYS))->delete();

        DB::table('released_usernames')->updateOrInsert(
            ['username' => Str::lower($username)],
            ['user_id' => $ownerId, 'released_at' => now()],
        );
    }

    public static function isHeld(string $username, ?int $userId = null): bool
    {
        return DB::table('released_usernames')
            ->where('username', Str::lower($username))
            ->where('released_at', '>', now()->subDays(self::HOLD_DAYS))
            ->when($userId, fn ($query) => $query->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', '!=', $userId)))
            ->exists();
    }
}
