<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\User;
use App\Support\ProfileStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const PASSWORD_MESSAGES = [
        'admin_password.required' => 'Onaylamak için şifreni yaz.',
        'admin_password.current_password' => 'Şifre yanlış.',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        // "closed" covers every status but active.
        $status = in_array($request->query('status'), [...User::STATUSES, 'closed'], true) ? $request->query('status') : '';
        $role = in_array($request->query('role'), User::ROLES, true) ? $request->query('role') : '';
        $recent = $request->boolean('recent');

        $users = User::query()
            ->when($status === 'closed', fn ($query) => $query->where('status', '!=', 'active'))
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
            'manageable' => $request->user()->canManage($user),
            'stats' => $stats->summary($user),
            'history' => AdminLog::where('target_id', $user->id)->latest('id')->limit(10)->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->canManage($user), 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(User::STATUSES)],
            'status_reason' => ['nullable', 'string', 'max:200'],
        ], ['status_reason.max' => 'En fazla :max karakter yazabilirsin.']);

        // An active account has nothing to explain.
        $reason = $data['status'] === 'active' ? null : ($data['status_reason'] ?? null);

        if ($user->status !== $data['status'] || $user->status_reason !== $reason) {
            AdminLog::record($request->user(), $user, "Durum: {$user->status} → {$data['status']}".($reason ? " ({$reason})" : ''));
            $user->forceFill(['status' => $data['status'], 'status_reason' => $reason])->save();
        }

        return back()->with('success', $user->username.' güncellendi.');
    }

    /** Removes one piece of public content and leaves the account open. */
    public function removeContent(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->canManage($user), 403);

        $item = (string) $request->validate(['item' => ['required', 'string', 'max:40']])['item'];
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
        abort_unless($request->user()->canManage($user), 403);

        if (Password::sendResetLink(['email' => $user->email]) !== Password::RESET_LINK_SENT) {
            return back()->withErrors(['reset' => 'Bağlantı gönderilemedi. Biraz sonra tekrar dene.']);
        }

        AdminLog::record($request->user(), $user, 'Şifre sıfırlama bağlantısı gönderildi');

        return back()->with('success', 'Şifre sıfırlama bağlantısı gönderildi.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->canManage($user), 403);

        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
            'admin_password' => ['required', 'current_password'],
        ], self::PASSWORD_MESSAGES);

        if ($user->role !== $data['role']) {
            AdminLog::record($request->user(), $user, "Rol: {$user->role} → {$data['role']}");
            $user->forceFill(['role' => $data['role']])->save();
        }

        return back()->with('success', $user->username.' rolü güncellendi.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->canManage($user), 403);

        $request->validate(['admin_password' => ['required', 'current_password']], self::PASSWORD_MESSAGES);

        AdminLog::record($request->user(), $user, 'Hesap silindi');
        $user->deleteAccount();

        return redirect()->route('admin.users.index')->with('success', $user->username.' silindi.');
    }
}
