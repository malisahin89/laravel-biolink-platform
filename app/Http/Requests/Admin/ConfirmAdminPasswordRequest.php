<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** For actions an administrator confirms with their own password. */
class ConfirmAdminPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return ['admin_password' => ['required', 'current_password']];
    }

    public function messages(): array
    {
        return [
            'admin_password.required' => 'Onaylamak için şifreni yaz.',
            'admin_password.current_password' => 'Şifre yanlış.',
        ];
    }
}
