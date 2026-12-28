<?php

namespace App\Http\Responses;

use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Contracts\FailedPasswordResetResponse;

class PasswordResetFailed implements FailedPasswordResetResponse
{
    public function toResponse($request): never
    {
        throw ValidationException::withMessages(['email' => 'Link geçersiz veya süresi dolmuş. Yeni bir link iste.']);
    }
}
