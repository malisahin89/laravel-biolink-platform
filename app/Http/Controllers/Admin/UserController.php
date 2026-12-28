<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\User;
use App\Support\ProfileStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $term = '%'.addcslashes($search, '%_\\').'%';

                $query->where(fn ($query) => $query
                    ->where('name', 'like', $term)
                    ->orWhere('surname', 'like', $term)
                    ->orWhere('username', 'like', $term)
                    ->orWhere('email', 'like', $term));
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('dashboard.admin.users', compact('users', 'search'));
    }

    public function show(Request $request, User $user, ProfileStats $stats): View
    {
        return view('dashboard.admin.user', [
            'account' => $user,
            'manageable' => $request->user()->canManage($user),
            'stats' => $stats->summary($user),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->canManage($user), 403);

        $data = $request->validate(['status' => ['required', Rule::in(User::STATUSES)]]);

        if ($user->status !== $data['status']) {
            AdminLog::record($request->user(), $user, "Durum: {$user->status} → {$data['status']}");
            $user->forceFill($data)->save();
        }

        return back()->with('success', $user->username.' güncellendi.');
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
