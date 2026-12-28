<?php

namespace App\Providers;

use App\Actions\Fortify\AuthenticateUser;
use App\Actions\Fortify\ResetUserPassword;
use App\Http\Responses\PasswordResetFailed;
use App\Http\Responses\PasswordResetSucceeded;
use App\Http\Responses\ResetLinkRequested;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\FailedPasswordResetResponse;
use Laravel\Fortify\Contracts\PasswordResetResponse;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Only the screens in routes/auth.php exist.
        Fortify::ignoreRoutes();
    }

    public function boot(): void
    {
        Fortify::authenticateUsing(app(AuthenticateUser::class));
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);

        Fortify::loginView('auth.login');
        Fortify::requestPasswordResetLinkView('auth.passwords.email');
        Fortify::resetPasswordView(fn (Request $request) => view('auth.passwords.reset', [
            'token' => $request->route('token'),
            'email' => $request->query('email'),
        ]));

        // Both outcomes answer the same way, so the form does not reveal who has an account.
        $this->app->bind(SuccessfulPasswordResetLinkRequestResponse::class, ResetLinkRequested::class);
        $this->app->bind(FailedPasswordResetLinkRequestResponse::class, ResetLinkRequested::class);
        $this->app->bind(PasswordResetResponse::class, PasswordResetSucceeded::class);
        $this->app->bind(FailedPasswordResetResponse::class, PasswordResetFailed::class);
    }
}
