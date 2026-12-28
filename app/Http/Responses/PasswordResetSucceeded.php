<?php

namespace App\Http\Responses;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\PasswordResetResponse;

/** Signs the owner in: the link proved that the address is theirs. */
class PasswordResetSucceeded implements PasswordResetResponse
{
    public function toResponse($request): RedirectResponse
    {
        Auth::login(User::where('email', $request->input('email'))->firstOrFail());
        $request->session()->regenerate();

        return redirect('/admin');
    }
}
