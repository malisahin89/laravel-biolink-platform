<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\VerifyCodeRequest;
use App\Models\User;
use App\Notifications\AccountExists;
use App\Notifications\RegistrationCode;
use App\Support\MailLimit;
use App\Support\ReleasedUsernames;
use App\Support\ReservedUsernames;
use Illuminate\Auth\Events\Registered;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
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
            $request->session()->flashInput(Arr::only($pending, ['name', 'surname', 'username', 'email']));
        }

        return view('auth.register');
    }

    /** Tells the form, while it is being filled in, why a username cannot be used. */
    public function checkUsername(Request $request): JsonResponse
    {
        $form = new RegisterRequest;
        $validator = Validator::make($request->only('username'), ['username' => $form->rules()['username']], $form->messages());

        return response()->json(['error' => $validator->errors()->first('username') ?: null]);
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->sendCode($request, [
            ...Arr::only($data, ['name', 'surname', 'username', 'email']),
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

    public function verify(VerifyCodeRequest $request): RedirectResponse
    {
        $code = $request->validated('code');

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

        // Another registration can take the address or the username at any moment, also
        // between the check and the insert. The insert then fails and both are looked at again.
        for ($attempt = 1; ; $attempt++) {
            if (User::where('email', $pending['email'])->exists()) {
                return redirect()->route('register')->withErrors(['email' => 'Bu e-posta adresi zaten kayıtlı.']);
            }

            // A chosen username is never swapped for another one behind the member's back.
            if (isset($pending['username']) && (User::where('username', $pending['username'])->exists() || ReleasedUsernames::isHeld($pending['username']))) {
                return redirect()->route('register')
                    ->withInput(Arr::only($pending, ['name', 'surname', 'username', 'email']))
                    ->withErrors(['username' => 'Bu kullanıcı adı az önce alındı, başka bir ad seç.']);
            }

            try {
                $user = $this->create($pending);
                break;
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt === self::MAX_ATTEMPTS) {
                    throw $exception;
                }
            }
        }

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

    /** Creates the account of an address that has just been verified. */
    private function create(array $data): User
    {
        $user = new User([
            'name' => $data['name'],
            'surname' => $data['surname'],
            'username' => $data['username'] ?? $this->generateUniqueUsername(Str::slug($data['name'].$data['surname'])),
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

        // The base is a slug, so it holds no LIKE wildcard.
        $taken = User::where('username', 'like', $baseUsername.'%')->pluck('username')
            ->merge(ReleasedUsernames::heldStartingWith($baseUsername))
            ->merge(ReservedUsernames::all())
            ->map(fn (string $name) => Str::lower($name))
            ->flip();

        while (strlen($username) < 3 || $taken->has(Str::lower($username))) {
            $username = $baseUsername.'-'.$counter;
            $counter++;
        }

        return $username;
    }
}
