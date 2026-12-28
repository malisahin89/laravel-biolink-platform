<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\AccountExists;
use App\Notifications\RegistrationCode;
use App\Support\MailLimit;
use App\Support\ReleasedUsernames;
use App\Support\ReservedUsernames;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * The account is created only after the code sent to the address has been typed in,
 * so a mistyped address leaves nothing behind. An address that already has an account
 * gets a notice instead of a code, and the screens look the same.
 */
class RegisterController extends Controller implements HasMiddleware
{
    private const SESSION_KEY = 'registration';

    private const MAX_ATTEMPTS = 5;

    /**
     * Get the middleware that should be assigned to the controller.
     *
     * @return list<string>
     */
    public static function middleware(): array
    {
        return ['guest'];
    }

    public function showRegistrationForm(Request $request): View
    {
        // Coming back to fix the address keeps what was already typed.
        if (! $request->old() && $pending = $request->session()->get(self::SESSION_KEY)) {
            $request->session()->flashInput(Arr::only($pending, ['name', 'surname', 'email']));
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $this->validator($request->all())->validate();

        $this->sendCode($request, [
            ...Arr::only($data, ['name', 'surname', 'email']),
            'password' => Hash::make($data['password']),
        ]);

        return redirect()->route('register.code');
    }

    public function showCodeForm(Request $request): View|RedirectResponse
    {
        $pending = $request->session()->get(self::SESSION_KEY);

        return $pending
            ? view('auth.register-code', ['email' => $pending['email']])
            : redirect()->route('register');
    }

    public function resend(Request $request): RedirectResponse
    {
        if (! $pending = $request->session()->get(self::SESSION_KEY)) {
            return redirect()->route('register');
        }

        $this->sendCode($request, $pending);

        return redirect()->route('register.code')->with('resent', true);
    }

    public function verify(Request $request): RedirectResponse
    {
        $code = $request->validate(['code' => ['required', 'string']], ['code.required' => 'Bu alan zorunludur.'])['code'];

        if (! $pending = $request->session()->get(self::SESSION_KEY)) {
            return redirect()->route('register');
        }

        if ($pending['attempts'] >= self::MAX_ATTEMPTS || now()->timestamp > $pending['expires_at']) {
            return back()->withErrors(['code' => 'Bu kod artık geçerli değil. Yeni kod iste.']);
        }

        if (! Hash::check(trim($code), $pending['code'])) {
            $request->session()->put(self::SESSION_KEY.'.attempts', $pending['attempts'] + 1);

            return back()->withErrors(['code' => 'Kod hatalı.']);
        }

        $request->session()->forget(self::SESSION_KEY);

        // Someone else may have taken the address while the code was waiting.
        if (User::where('email', $pending['email'])->exists()) {
            return redirect()->route('register')->withErrors(['email' => 'Bu e-posta adresi zaten kayıtlı.']);
        }

        $user = $this->create($pending);

        event(new Registered($user));
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/admin');
    }

    private function sendCode(Request $request, array $pending): void
    {
        if (! MailLimit::allow('register', $pending['email'])) {
            throw ValidationException::withMessages(['email' => MailLimit::MESSAGE, 'code' => MailLimit::MESSAGE]);
        }

        $taken = User::where('email', $pending['email'])->exists();
        // For a taken address nothing can be typed in: the stored code is never sent.
        $code = $taken ? Str::random(40) : (string) random_int(100000, 999999);

        $request->session()->put(self::SESSION_KEY, [
            ...$pending,
            'code' => Hash::make($code),
            'expires_at' => now()->addMinutes(RegistrationCode::EXPIRES_IN_MINUTES)->timestamp,
            'attempts' => 0,
        ]);

        Notification::route('mail', $pending['email'])->notify($taken ? new AccountExists : new RegistrationCode($code));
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
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ], [
            'required' => 'Bu alan zorunludur.',
            'email.email' => 'Geçerli bir e-posta adresi yaz.',
            'password.min' => 'Şifre en az 8 karakter olmalı.',
            'password.confirmed' => 'Şifreler eşleşmiyor.',
            'max' => 'En fazla :max karakter yazabilirsin.',
            'terms.accepted' => 'Devam etmek için koşulları kabul etmelisin.',
        ]);
    }

    /** Creates the account of an address that has just been verified. */
    private function create(array $data): User
    {
        $user = new User([
            'name' => $data['name'],
            'surname' => $data['surname'],
            'username' => $this->generateUniqueUsername(Str::slug($data['name'].$data['surname'])),
            'links' => [],
            'email' => $data['email'],
            'password' => $data['password'], // already hashed
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }

    private function generateUniqueUsername($baseUsername)
    {
        // A name without any Latin letter or digit leaves the slug empty.
        // Long names are cut, leaving room in the column for the counter.
        $baseUsername = Str::limit($baseUsername, 50, '') ?: 'user';
        $username = $baseUsername;
        $counter = 1;

        while (strlen($username) < 3 || ReservedUsernames::has($username) || ReleasedUsernames::isHeld($username) || User::where('username', $username)->exists()) {
            $username = $baseUsername.'-'.$counter;
            $counter++;
        }

        return $username;
    }
}
