<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticateUser
{
    /** Null when the address or the password is wrong. */
    public function __invoke(Request $request): ?User
    {
        $credentials = $request->only('email', 'password');
        $provider = Auth::createUserProvider('users');
        $user = $provider->retrieveByCredentials($credentials);

        if (! $user instanceof User || ! $provider->validateCredentials($user, $credentials)) {
            return null;
        }

        // Checked after the password, so only the owner learns the account is closed.
        if (! $user->isActive()) {
            throw ValidationException::withMessages(['email' => 'Hesabın kapatılmış. Destek ile iletişime geç.']);
        }

        $provider->rehashPasswordIfRequired($user, $credentials);

        return $user;
    }
}
