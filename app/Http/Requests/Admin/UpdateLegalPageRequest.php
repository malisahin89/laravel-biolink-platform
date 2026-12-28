<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLegalPageRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // A browser sends a line break as two characters.
        $this->merge(['body' => str_replace("\r\n", "\n", (string) $this->input('body'))]);
    }

    public function rules(): array
    {
        return ['body' => ['required', 'string', 'max:50000']];
    }

    public function attributes(): array
    {
        return ['body' => 'Metin'];
    }
}
