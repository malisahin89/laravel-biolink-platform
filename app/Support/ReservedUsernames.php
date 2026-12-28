<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Profile pages live at /{username}, so a username must not collide with an address of the site.
 * The list is built from the registered routes and the public directory; new ones are picked up by themselves.
 */
class ReservedUsernames
{
    /** Pattern of the {user} segment of the public routes. */
    public const PATTERN = '[A-Za-z0-9][A-Za-z0-9._-]*';

    /** Addresses that do not exist yet but are likely to be needed. */
    private const PLANNED = [
        'about', 'admin', 'api', 'blog', 'contact', 'dashboard', 'help', 'kvkk', 'logout', 'pricing',
        'privacy', 'root', 'settings', 'support', 'terms', 'www',
    ];

    public static function has(string $username): bool
    {
        return in_array(Str::lower($username), self::all(), true);
    }

    /** @return list<string> */
    public static function all(): array
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->map(fn ($route) => Str::before($route->uri(), '/'));

        $files = collect(scandir(public_path()) ?: []);

        // /404 or /500 must never turn out to be somebody's page.
        $errorCodes = collect(array_keys(Response::$statusTexts))
            ->filter(fn (int $code) => $code >= 400)
            ->map(fn (int $code) => (string) $code);

        return $routes->merge($files)->merge($errorCodes)->merge(self::PLANNED)
            ->map(fn (string $segment) => Str::lower($segment))
            // Parameters, dot files and the root address can never equal a username.
            ->filter(fn (string $segment) => preg_match('/^'.self::PATTERN.'$/', $segment) === 1)
            ->unique()
            ->values()
            ->all();
    }
}
