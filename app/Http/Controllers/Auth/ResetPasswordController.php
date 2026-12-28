<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ResetPasswordController extends Controller
{
    use ResetsPasswords;

    /**
     * Where to redirect users after resetting their password.
     *
     * @var string
     */
    protected $redirectTo = '/admin';

    protected function rules()
    {
        return [
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    protected function validationErrorMessages()
    {
        return [
            'required' => 'Bu alan zorunludur.',
            'email.email' => 'Geçerli bir e-posta adresi yaz.',
            'password.min' => 'Şifre en az :min karakter olmalı.',
            'password.confirmed' => 'Şifreler eşleşmiyor.',
        ];
    }

    protected function sendResetFailedResponse(Request $request, $response)
    {
        throw ValidationException::withMessages([
            'email' => ['Link geçersiz veya süresi dolmuş. Yeni bir link iste.'],
        ]);
    }
}
