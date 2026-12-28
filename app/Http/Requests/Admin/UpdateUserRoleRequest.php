<?php

namespace App\Http\Requests\Admin;

use App\Enums\UserRole;
use Illuminate\Validation\Rule;

class UpdateUserRoleRequest extends ConfirmAdminPasswordRequest
{
    public function rules(): array
    {
        return ['role' => ['required', Rule::enum(UserRole::class)], ...parent::rules()];
    }
}
