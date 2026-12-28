<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;

/** The one answer for unknown addresses, whether or not they looked like a username. */
class NotFoundController extends Controller
{
    private const MAX_PER_MINUTE = 10;

    public function __invoke(Request $request): Response
    {
        $key = 'not-found:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, self::MAX_PER_MINUTE)) {
            return response()->view('errors.429', [], 429);
        }

        RateLimiter::hit($key, 60);

        return response()->view('errors.404', [], 404);
    }
}
