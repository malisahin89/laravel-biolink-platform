<?php

namespace App\Http\Requests\Auth;

use App\Support\ReleasedUsernames;
use App\Support\ReservedUsernames;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            // Left empty, one is made from the name and surname.
            'username' => ['nullable', 'string', 'regex:/^[a-zA-Z0-9][a-zA-Z0-9._-]{2,254}$/', 'unique:users',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (ReservedUsernames::has($value)) {
                        $fail('Bu kullanıcı adı site tarafından kullanılıyor, başka bir ad seç.');
                    } elseif (ReleasedUsernames::isHeld($value)) {
                        $fail('Bu kullanıcı adı yakın zamanda bırakıldı, henüz alınamaz.');
                    }
                }],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Bu alan zorunludur.',
            'username.unique' => 'Bu kullanıcı adı zaten kullanılıyor.',
            'username.regex' => 'Kullanıcı adı en az 3 karakter olmalı; harf veya rakamla başlamalı ve yalnızca harf, rakam, nokta, tire, alt çizgi içerebilir.',
            'email.email' => 'Geçerli bir e-posta adresi yaz.',
            'password.min' => 'Şifre en az 8 karakter olmalı.',
            'password.confirmed' => 'Şifreler eşleşmiyor.',
            'max' => 'En fazla :max karakter yazabilirsin.',
            'terms.accepted' => 'Devam etmek için koşulları kabul etmelisin.',
        ];
    }
}
