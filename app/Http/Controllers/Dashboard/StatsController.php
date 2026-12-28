<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Support\ProfileStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StatsController extends Controller
{
    public function __invoke(Request $request, ProfileStats $stats): View
    {
        return view('dashboard.stats', [
            'links' => $request->user()->links ?? [],
            'stats' => $stats->summary($request->user()),
        ]);
    }
}
