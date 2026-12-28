<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsMember
{
    /** Administrators have no profile page, so the profile screens send them to theirs. */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()->isAdmin()) {
            return redirect()->route('admin.site');
        }

        return $next($request);
    }
}
