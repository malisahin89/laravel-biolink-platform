<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Bu alan zorunludur.',
            'current_password.current_password' => 'Mevcut şifre yanlış.',
            'password.min' => 'Şifre en az :min karakter olmalı.',
            'password.confirmed' => 'Şifreler eşleşmiyor.',
            'password.different' => 'Yeni şifre eskisinden farklı olmalı.',
        ];
    }
}
