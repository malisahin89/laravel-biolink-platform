<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function stats(): View
    {
        $zone = config('app.display_timezone');
        $since = today($zone)->subDays(29);
        // The same moment, as timestamps are stored.
        $sinceStored = $since->copy()->utc();
        $recent = fn () => DB::table('profile_stats')->where('date', '>=', $since->toDateString());

        // One value per day, including the days without any activity.
        $days = collect(range(0, 29))->map(fn (int $offset) => $since->copy()->addDays($offset));
        $series = fn (Collection $values) => $days->map(fn ($day) => [
            'date' => $day->format('d.m'),
            'value' => (int) ($values[$day->toDateString()] ?? 0),
        ]);
        $hits = fn (string $operator) => $recent()
            ->where('link_id', $operator, '')
            ->groupBy('date')
            ->selectRaw('date, sum(hits) as total')
            ->get()
            ->mapWithKeys(fn (object $row) => [substr($row->date, 0, 10) => $row->total]);
        $signups = User::where('role', UserRole::User)
            ->where('created_at', '>=', $sinceStored)
            ->pluck('created_at')
            ->countBy(fn ($date) => $date->timezone($zone)->toDateString());

        return view('dashboard.admin.site', [
            'trends' => [
                'Yeni kayıt' => $series($signups),
                'Görüntülenme' => $series($hits('=')),
                'Tıklama' => $series($hits('!=')),
            ],
            // Label, value and, where the user list can show the same accounts, its filter.
            'totals' => [
                ['Kullanıcı', User::where('role', UserRole::User)->count(), ['role' => 'user']],
                ['Yeni (30 gün)', User::where('role', UserRole::User)->where('created_at', '>=', $sinceStored)->count(), ['role' => 'user', 'recent' => 1]],
                ['Görüntülenme (30 gün)', (int) $recent()->where('link_id', '')->sum('hits'), null],
                ['Tıklama (30 gün)', (int) $recent()->where('link_id', '!=', '')->sum('hits'), null],
                ['Kapalı hesap', User::where('status', '!=', UserStatus::Active)->count(), ['status' => 'closed']],
                ['Admin', User::where('role', UserRole::Admin)->count(), ['role' => 'admin']],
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
        // A site that runs from cached config and routes gets them built again.
        $rebuild = app()->configurationIsCached() || app()->routesAreCached();

        // Clears the application, config, route, view and event caches.
        if (Artisan::call('optimize:clear') !== 0 || ($rebuild && Artisan::call('optimize') !== 0)) {
            return back()->withErrors(['cache' => 'Önbellek temizlenemedi.']);
        }

        AdminLog::create(['actor' => $request->user()->username, 'target' => 'site', 'action' => 'Önbellek temizlendi']);

        return back()->with('success', 'Önbellek temizlendi.');
    }

    public function logs(): View
    {
        $logs = AdminLog::latest('id')->paginate(30);

        // Current usernames of the accounts that still exist.
        $targets = User::whereKey($logs->pluck('target_id')->filter())->pluck('username', 'id');

        return view('dashboard.admin.logs', compact('logs', 'targets'));
    }
}
