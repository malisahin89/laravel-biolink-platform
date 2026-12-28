<?php

namespace App\Support;

use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProfileStats
{
    /** Counts a page view, or a link click when a link id is given. */
    public function record(Request $request, User $user, string $linkId = ''): void
    {
        // The owner's own visits and obvious crawlers are not counted.
        if ($request->user()?->is($user) || preg_match('/bot|crawl|spider|preview/i', (string) $request->userAgent())) {
            return;
        }

        DB::table('profile_stats')->upsert(
            [['user_id' => $user->id, 'link_id' => $linkId, 'date' => today(config('app.display_timezone'))->toDateString(), 'hits' => 1]],
            ['user_id', 'link_id', 'date'],
            ['hits' => DB::raw('hits + 1')],
        );
    }

    /**
     * @return array{views: int, clicks: int, links: Collection<string, int>, days: Collection<int, array{date: CarbonInterface, views: int, clicks: int}>}
     */
    public function summary(User $user, int $period = 30): array
    {
        $rows = DB::table('profile_stats')
            ->where('user_id', $user->id)
            ->where('date', '>=', today(config('app.display_timezone'))->subDays($period - 1)->toDateString())
            ->get(['link_id', 'date', 'hits']);

        [$views, $clicks] = $rows->partition(fn (object $row) => $row->link_id === '');

        return [
            'views' => (int) $views->sum('hits'),
            'clicks' => (int) $clicks->sum('hits'),
            'links' => $clicks->groupBy('link_id')->map(fn (Collection $group) => (int) $group->sum('hits')),
            'days' => $rows->groupBy(fn (object $row) => substr($row->date, 0, 10))
                ->sortKeysDesc()
                ->map(fn (Collection $group, string $date) => [
                    'date' => CarbonImmutable::parse($date),
                    'views' => (int) $group->where('link_id', '')->sum('hits'),
                    'clicks' => (int) $group->where('link_id', '!=', '')->sum('hits'),
                ])
                ->values(),
        ];
    }
}
