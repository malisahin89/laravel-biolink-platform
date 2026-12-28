<?php

namespace App\Http\Middleware;

use App\Http\Responses\ResetLinkRequested;
use App\Support\MailLimit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LimitResetMail
{
    /** Over the limit the answer stays the same, and nothing is sent. */
    public function handle(Request $request, Closure $next): Response
    {
        $email = $request->input('email');

        if (is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) && ! MailLimit::allow('reset', $email)) {
            return (new ResetLinkRequested)->toResponse($request);
        }

        return $next($request);
    }
}
