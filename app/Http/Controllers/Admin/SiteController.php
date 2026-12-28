<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function stats(): View
    {
        $since = today()->subDays(29);
        $recent = fn () => DB::table('profile_stats')->where('date', '>=', $since->toDateString());

        return view('dashboard.admin.site', [
            'totals' => [
                'Kullanıcı' => User::where('role', 'user')->count(),
                'Yeni (30 gün)' => User::where('role', 'user')->where('created_at', '>=', $since)->count(),
                'Görüntülenme (30 gün)' => (int) $recent()->where('link_id', '')->sum('hits'),
                'Tıklama (30 gün)' => (int) $recent()->where('link_id', '!=', '')->sum('hits'),
                'Kapalı hesap' => User::where('status', '!=', 'active')->count(),
                'Admin' => User::where('role', 'admin')->count(),
            ],
            'top' => $recent()
                ->where('link_id', '')
                ->join('users', 'users.id', '=', 'profile_stats.user_id')
                ->groupBy('users.id', 'users.username')
                ->selectRaw('users.username, sum(hits) as views')
                ->orderByDesc('views')
                ->limit(10)
                ->get(),
        ]);
    }

    public function clearCache(Request $request): RedirectResponse
    {
        // Clears the application, config, route, view and event caches.
        if (Artisan::call('optimize:clear') !== 0) {
            return back()->withErrors(['cache' => 'Önbellek temizlenemedi.']);
        }

        AdminLog::create(['actor' => $request->user()->username, 'target' => 'site', 'action' => 'Önbellek temizlendi']);

        return back()->with('success', 'Önbellek temizlendi.');
    }

    public function logs(): View
    {
        return view('dashboard.admin.logs', ['logs' => AdminLog::latest('id')->paginate(30)]);
    }
}
