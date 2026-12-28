<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ProfileStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function showProfile(Request $request, User $user, ProfileStats $stats): View
    {
        abort_unless($user->hasPublicPage(), 404);

        $stats->record($request, $user);

        return view('frontend.bio', compact('user'));
    }

    public function openLink(Request $request, User $user, string $link, ProfileStats $stats): RedirectResponse
    {
        abort_unless($user->hasPublicPage(), 404);

        // Only an address the owner saved can be a target.
        $target = collect($user->activeLinks())->firstWhere('id', $link);
        abort_unless($target !== null, 404);

        $stats->record($request, $user, $link);

        return redirect()->away($target['url']);
    }
}
