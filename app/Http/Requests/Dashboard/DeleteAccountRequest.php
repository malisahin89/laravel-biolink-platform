<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class DeleteAccountRequest extends FormRequest
{
    public function rules(): array
    {
        return ['delete_password' => ['required', 'current_password']];
    }

    public function messages(): array
    {
        return [
            'delete_password.required' => 'Silmek için şifreni yaz.',
            'delete_password.current_password' => 'Şifre yanlış.',
        ];
    }
}
