<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class VerifyCodeRequest extends FormRequest
{
    public function rules(): array
    {
        return ['code' => ['required', 'string']];
    }

    public function messages(): array
    {
        return ['code.required' => 'Bu alan zorunludur.'];
    }
}
