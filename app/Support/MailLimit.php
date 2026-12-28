<?php

namespace App\Support;

use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Limits mail by recipient. The route limits count the sender, so on their own
 * they do not stop one address from being flooded from several places.
 */
class MailLimit
{
    public const PER_HOUR = 5;

    public const MESSAGE = 'Bu adrese çok fazla e-posta gönderildi. Bir saat sonra tekrar dene.';

    /** Counts one mail of the given kind; false when the address has had enough. */
    public static function allow(string $kind, string $email): bool
    {
        return (bool) RateLimiter::attempt("mail:{$kind}:".sha1(Str::lower($email)), self::PER_HOUR, fn () => true, 3600);
    }
}
