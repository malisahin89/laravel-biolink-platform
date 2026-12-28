<?php

namespace App\Http\Requests\Dashboard;

use App\Models\User;
use App\Support\ReleasedUsernames;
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

        // Text is stored as typed; Blade escapes it on output.
        foreach ($fields as $field) {
            if (is_string($this->input($field))) {
                // A browser sends a line break as two characters, but the field counts it as one.
                $value = trim(str_replace("\r\n", "\n", $this->input($field)));
                $clean[$field] = $value === '' ? null : $value;
            }
        }

        if (is_string($this->input('phone'))) {
            $phone = preg_replace('/[\s().-]/', '', $this->input('phone'));
            // "00" stands for "+", and a Turkish mobile number is often typed without its country code.
            $phone = preg_replace(['/^00/', '/^0?(5\d{9})$/'], ['+', '+90$1'], $phone);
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
                    if ($value === $this->user()->username) {
                        return;
                    }

                    if (ReservedUsernames::has($value)) {
                        $fail('Bu kullanıcı adı site tarafından kullanılıyor, başka bir ad seç.');
                    } elseif (ReleasedUsernames::isHeld($value, $this->user()->id)) {
                        $fail('Bu kullanıcı adı yakın zamanda bırakıldı, henüz alınamaz.');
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
            'phone.regex' => 'Telefon numarasını ülke koduyla yaz, örneğin +90 555 555 55 55.',
            'regex' => ':attribute kullanıcı adı yalnızca harf, rakam, nokta, tire ve alt çizgi içerebilir.',
        ];
    }
}
