<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(UserStatus::class)],
            'status_reason' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return ['status_reason.max' => 'En fazla :max karakter yazabilirsin.'];
    }
}
