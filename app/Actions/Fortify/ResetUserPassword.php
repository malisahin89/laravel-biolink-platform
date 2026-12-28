<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\ResetsUserPasswords;

class ResetUserPassword implements ResetsUserPasswords
{
    /** @param  array<string, mixed>  $input */
    public function reset(User $user, array $input): void
    {
        Validator::make($input, ['password' => ['required', 'string', 'min:8', 'confirmed']], [
            'required' => 'Bu alan zorunludur.',
            'password.min' => 'Şifre en az :min karakter olmalı.',
            'password.confirmed' => 'Şifreler eşleşmiyor.',
        ])->validate();

        // A change of address that was waiting may have been asked for by someone else.
        $user->forceFill(['password' => $input['password'], 'pending_email' => null])->save();
    }
}
