<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ReservedUsernames;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends Controller implements HasMiddleware
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/admin';

    /**
     * Get the middleware that should be assigned to the controller.
     *
     * @return list<string>
     */
    public static function middleware(): array
    {
        return ['guest'];
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ], [
            'required' => 'Bu alan zorunludur.',
            'email.email' => 'Geçerli bir e-posta adresi yaz.',
            'email.unique' => 'Bu e-posta adresi zaten kayıtlı.',
            'password.min' => 'Şifre en az 8 karakter olmalı.',
            'password.confirmed' => 'Şifreler eşleşmiyor.',
            'max' => 'En fazla :max karakter yazabilirsin.',
            'terms.accepted' => 'Devam etmek için koşulları kabul etmelisin.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @return User
     */
    protected function create(array $data)
    {
        $baseUsername = Str::slug($data['name'].$data['surname']);
        $username = $this->generateUniqueUsername($baseUsername);

        return User::create([
            'name' => $data['name'],
            'surname' => $data['surname'],
            'username' => $username,
            'links' => [],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    private function generateUniqueUsername($baseUsername)
    {
        // A name without any Latin letter or digit leaves the slug empty.
        $baseUsername = $baseUsername ?: 'user';
        $username = $baseUsername;
        $counter = 1;

        while (strlen($username) < 3 || ReservedUsernames::has($username) || User::where('username', $username)->exists()) {
            $username = $baseUsername.'-'.$counter;
            $counter++;
        }

        return $username;
    }
}
