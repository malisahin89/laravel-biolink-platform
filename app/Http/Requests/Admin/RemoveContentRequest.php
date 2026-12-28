<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RemoveContentRequest extends FormRequest
{
    public function rules(): array
    {
        return ['item' => ['required', 'string', 'max:40']];
    }
}
