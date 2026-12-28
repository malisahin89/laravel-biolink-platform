<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateProfilePhotoRequest;
use App\Http\Requests\Dashboard\UpdateProfileRequest;
use App\Support\MailLimit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('dashboard.profile.edit', ['user' => $request->user()]);
    }

    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        // A form without the checkbox leaves show_email out, which keeps the stored value.
        $user->update($request->safe()->except('email', 'current_password'));

        $redirect = redirect()->route('dashboard.profile.edit');

        if (! $request->changesEmail()) {
            return $redirect->with('success', 'Profil güncellendi.');
        }

        return $user->requestEmailChange($request->validated('email'))
            ? $redirect->with('success', 'Profil güncellendi. Yeni e-posta adresine onay linki gönderdik.')
            : $redirect->withErrors(['email' => MailLimit::MESSAGE]);
    }

    public function destroyPhoto(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($previous = $user->profile_image) {
            $user->update(['profile_image' => null]);
            Storage::disk('public')->delete('profile_photos/'.$previous);
        }

        return back()->with('success', 'Profil fotoğrafı kaldırıldı.');
    }

    public function updatePhoto(UpdateProfilePhotoRequest $request): RedirectResponse
    {
        $user = $request->user();
        $previous = $user->profile_image;
        $filename = 'profile_'.Str::ulid().'.webp';

        // GD holds 4 bytes a pixel: the largest accepted photo does not fit in PHP's default 128 MB.
        $limit = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($limit > 0 && $limit < 512 * 1024 * 1024) {
            ini_set('memory_limit', '512M');
        }

        $encoded = ImageManager::usingDriver(Driver::class)
            ->decodePath($request->file('profile_photo')->getPathname())
            ->coverDown(800, 800)
            ->encodeUsingFormat(Format::WEBP, quality: 80);

        Storage::disk('public')->put('profile_photos/'.$filename, (string) $encoded);

        $user->update(['profile_image' => $filename]);

        // The old photo is removed only after the new one has been stored.
        if ($previous) {
            Storage::disk('public')->delete('profile_photos/'.$previous);
        }

        return back()->with('success', 'Profil fotoğrafı güncellendi.');
    }
}
