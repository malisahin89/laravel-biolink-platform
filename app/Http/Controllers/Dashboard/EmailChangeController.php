<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Notifications\EmailChanged;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

class EmailChangeController extends Controller
{
    public function confirm(Request $request, int $user, string $hash): RedirectResponse
    {
        $account = $request->user();
        $email = $account->pending_email;

        // The link only works for its own account and for the address still waiting.
        abort_unless($account->id === $user && $email && hash_equals(sha1($email), $hash), 403);

        $redirect = redirect()->route($account->isAdmin() ? 'dashboard.security' : 'dashboard.profile.edit');

        if (User::where('email', $email)->whereKeyNot($account->id)->exists()) {
            $account->forceFill(['pending_email' => null])->save();

            return $redirect->withErrors(['email' => 'Bu e-posta adresi zaten kayıtlı.']);
        }

        // A reset link sent to the old address must stop working.
        Password::deleteToken($account);

        $previous = $account->email;

        $account->forceFill(['email' => $email, 'pending_email' => null, 'email_verified_at' => now()])->save();

        Notification::route('mail', $previous)->notify(new EmailChanged($email));

        return $redirect->with('success', 'E-posta adresin değiştirildi.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->user()->forceFill(['pending_email' => null])->save();

        return back()->with('success', 'E-posta değişikliği iptal edildi.');
    }
}
