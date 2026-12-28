<?php

namespace App\Http\Requests\Dashboard;

use App\Models\User;
use App\Support\ReservedUsernames;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $fields = ['name', 'surname', 'username', 'email', 'bio', ...array_keys(User::SOCIALS)];
        $clean = [];

        // Tags are removed before validation, so a value such as "<b></b>" fails "required".
        foreach ($fields as $field) {
            if (is_string($this->input($field))) {
                $clean[$field] = trim(strip_tags($this->input($field))) ?: null;
            }
        }

        if (is_string($this->input('phone'))) {
            $phone = preg_replace('/[\s()_-]/', '', $this->input('phone'));
            // The input mask leaves the bare country code behind when no number is typed.
            $clean['phone'] = in_array($phone, ['', '+90'], true) ? null : $phone;
        }

        $this->merge($clean);
    }

    public function rules(): array
    {
        $handle = ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9._-]+$/'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'regex:/^[a-zA-Z0-9][a-zA-Z0-9._-]{2,254}$/', Rule::unique('users')->ignore($this->user()->id),
                // Checked on change only, so that saving the rest of the profile keeps working.
                function (string $attribute, mixed $value, Closure $fail) {
                    if ($value !== $this->user()->username && ReservedUsernames::has($value)) {
                        $fail('Bu kullanıcı adı site tarafından kullanılıyor, başka bir ad seç.');
                    }
                }],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($this->user()->id)],
            'phone' => ['nullable', 'string', 'regex:/^\+\d{10,15}$/'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'show_email' => ['sometimes', 'boolean'],
            // Changing the address takes over the account, so the password is asked again.
            'current_password' => $this->changesEmail() ? ['required', 'current_password'] : ['exclude'],
            ...array_fill_keys(array_keys(User::SOCIALS), $handle),
        ];
    }

    public function changesEmail(): bool
    {
        return $this->input('email') !== $this->user()->email;
    }

    public function attributes(): array
    {
        return [
            'name' => 'Ad',
            'surname' => 'Soyad',
            'username' => 'Kullanıcı adı',
            'email' => 'E-posta',
            'phone' => 'Telefon',
            'bio' => 'Biyografi',
            ...array_map(fn (array $social) => $social['label'], User::SOCIALS),
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute alanı zorunludur.',
            'current_password.required' => 'E-postayı değiştirmek için şifreni yaz.',
            'current_password.current_password' => 'Mevcut şifre yanlış.',
            'max' => ':attribute en fazla :max karakter olabilir.',
            'email.email' => 'Geçerli bir e-posta adresi girin.',
            'email.unique' => 'Bu e-posta adresi zaten kayıtlı.',
            'username.unique' => 'Bu kullanıcı adı zaten kullanılıyor.',
            'username.regex' => 'Kullanıcı adı en az 3 karakter olmalı; harf veya rakamla başlamalı ve yalnızca harf, rakam, nokta, tire, alt çizgi içerebilir.',
            'phone.regex' => 'Telefon numarasını +90 (555) 555 55 55 biçiminde girin.',
            'regex' => ':attribute kullanıcı adı yalnızca harf, rakam, nokta, tire ve alt çizgi içerebilir.',
        ];
    }
}
