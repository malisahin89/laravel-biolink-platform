<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ConfirmAdminPasswordRequest;
use App\Http\Requests\Admin\RemoveContentRequest;
use App\Http\Requests\Admin\UpdateUserRoleRequest;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Models\AdminLog;
use App\Models\User;
use App\Support\ProfileStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        // "closed" covers every status but active.
        $status = (string) $request->query('status');
        $status = $status === 'closed' || UserStatus::tryFrom($status) ? $status : '';
        $role = UserRole::tryFrom((string) $request->query('role'))->value ?? '';
        $recent = $request->boolean('recent');

        $users = User::query()
            ->when($status === 'closed', fn ($query) => $query->where('status', '!=', UserStatus::Active))
            ->when($status !== '' && $status !== 'closed', fn ($query) => $query->where('status', $status))
            ->when($role !== '', fn ($query) => $query->where('role', $role))
            ->when($recent, fn ($query) => $query->where('created_at', '>=', today(config('app.display_timezone'))->subDays(29)->utc()))
            // Every word has to match somewhere, so that "Ada Lovelace" finds both columns.
            ->when($search !== '', function ($query) use ($search) {
                foreach (preg_split('/\s+/u', $search) as $word) {
                    $term = '%'.addcslashes($word, '%_\\').'%';

                    $query->where(fn ($query) => $query
                        ->where('name', 'like', $term)
                        ->orWhere('surname', 'like', $term)
                        ->orWhere('username', 'like', $term)
                        ->orWhere('email', 'like', $term));
                }
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('dashboard.admin.users', compact('users', 'search', 'status', 'role', 'recent'));
    }

    public function show(Request $request, User $user, ProfileStats $stats): View
    {
        return view('dashboard.admin.user', [
            'account' => $user,
            'manageable' => $request->user()->can('manage', $user),
            'stats' => $stats->summary($user),
            'history' => AdminLog::where('target_id', $user->id)->latest('id')->limit(10)->get(),
        ]);
    }

    public function update(UpdateUserStatusRequest $request, User $user): RedirectResponse
    {
        $data = $request->validated();
        $status = UserStatus::from($data['status']);

        // An active account has nothing to explain.
        $reason = $status === UserStatus::Active ? null : ($data['status_reason'] ?? null);

        if ($user->status !== $status || $user->status_reason !== $reason) {
            AdminLog::record($request->user(), $user, "Durum: {$user->status->value} → {$status->value}".($reason ? " ({$reason})" : ''));
            $user->forceFill(['status' => $status, 'status_reason' => $reason])->save();
        }

        return back()->with('success', $user->username.' güncellendi.');
    }

    /** Removes one piece of public content and leaves the account open. */
    public function removeContent(RemoveContentRequest $request, User $user): RedirectResponse
    {
        $item = (string) $request->validated('item');
        [$type, $key] = array_pad(explode(':', $item, 2), 2, null);

        if ($type === 'photo' && $user->profile_image) {
            $photo = $user->profile_image;
            $user->forceFill(['profile_image' => null])->save();
            Storage::disk('public')->delete('profile_photos/'.$photo);
            $removed = 'Profil fotoğrafı kaldırıldı';
        } elseif ($type === 'bio' && filled($user->bio)) {
            $user->forceFill(['bio' => null])->save();
            $removed = 'Bio kaldırıldı';
        } elseif ($type === 'social' && isset(User::SOCIALS[$key]) && filled($user->{$key})) {
            $user->forceFill([$key => null])->save();
            $removed = User::SOCIALS[$key]['label'].' hesabı kaldırıldı';
        } elseif ($type === 'link' && $link = collect($user->links)->firstWhere('id', $key)) {
            $user->forceFill(['links' => collect($user->links)->reject(fn (array $row) => ($row['id'] ?? null) === $key)->values()->all()])->save();
            $removed = 'Link kaldırıldı: '.Str::limit($link['url'], 180);
        } else {
            return back()->withErrors(['item' => 'Kaldırılacak içerik bulunamadı.']);
        }

        AdminLog::record($request->user(), $user, $removed);

        return back()->with('success', $removed.'.');
    }

    /** The owner chooses the new password; the admin never sees or sets it. */
    public function sendPasswordReset(Request $request, User $user): RedirectResponse
    {
        if (Password::sendResetLink(['email' => $user->email]) !== Password::RESET_LINK_SENT) {
            return back()->withErrors(['reset' => 'Bağlantı gönderilemedi. Biraz sonra tekrar dene.']);
        }

        AdminLog::record($request->user(), $user, 'Şifre sıfırlama bağlantısı gönderildi');

        return back()->with('success', 'Şifre sıfırlama bağlantısı gönderildi.');
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user): RedirectResponse
    {
        $role = UserRole::from($request->validated('role'));

        if ($user->role !== $role) {
            AdminLog::record($request->user(), $user, "Rol: {$user->role->value} → {$role->value}");
            $user->forceFill(['role' => $role])->save();
        }

        return back()->with('success', $user->username.' rolü güncellendi.');
    }

    public function destroy(ConfirmAdminPasswordRequest $request, User $user): RedirectResponse
    {
        AdminLog::record($request->user(), $user, 'Hesap silindi');
        $user->deleteAccount();

        return redirect()->route('admin.users.index')->with('success', $user->username.' silindi.');
    }
}
