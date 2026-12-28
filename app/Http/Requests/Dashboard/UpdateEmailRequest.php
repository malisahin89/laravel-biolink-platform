<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmailRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            // No "unique" rule: it would tell who has an account.
            'email' => ['required', 'string', 'email', 'max:255'],
            'email_password' => ['required', 'current_password'],
        ];
    }
}
