<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateProfilePhotoRequest;
use App\Http\Requests\Dashboard\UpdateProfileRequest;
use App\Notifications\ConfirmNewEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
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

        $message = 'Profil güncellendi.';

        if ($request->changesEmail()) {
            // The address is replaced only after its owner confirms it.
            $email = $request->validated('email');
            $user->forceFill(['pending_email' => $email])->save();

            Notification::route('mail', $email)->notify(new ConfirmNewEmail($user->id, $email));

            $message = 'Profil güncellendi. Yeni e-posta adresine onay linki gönderdik.';
        }

        return redirect()->route('dashboard.profile.edit')->with('success', $message);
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
