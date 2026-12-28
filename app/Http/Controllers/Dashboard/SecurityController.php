<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\DeleteAccountRequest;
use App\Http\Requests\Dashboard\UpdatePasswordRequest;
use App\Support\MailLimit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SecurityController extends Controller
{
    public function edit(): View
    {
        return view('dashboard.security');
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        // Other sessions are signed out by the auth.session middleware, as the hash changes.
        $request->user()->forceFill([
            'password' => $request->validated('password'),
            'remember_token' => Str::random(60),
            'pending_email' => null,
        ])->save();

        // A reset link asked for earlier must not undo this change.
        Password::deleteToken($request->user());

        $request->session()->regenerate();

        return back()->with('success', 'Şifren değiştirildi.');
    }

    /** Members change their address on the profile screen, which administrators do not have. */
    public function updateEmail(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($request->user()->id)],
            'email_password' => ['required', 'current_password'],
        ]);

        return $request->user()->requestEmailChange($data['email'])
            ? back()->with('success', 'Yeni e-posta adresine onay linki gönderdik.')
            : back()->withErrors(['email' => MailLimit::MESSAGE]);
    }

    public function destroy(DeleteAccountRequest $request): RedirectResponse
    {
        $user = $request->user();

        Auth::logout();
        $user->deleteAccount();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
}
