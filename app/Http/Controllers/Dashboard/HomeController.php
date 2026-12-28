<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $steps = [
            ['Profil fotoğrafı ekle', filled($user->profile_image), route('dashboard.profile.edit').'#fotograf'],
            ['Kendini birkaç cümleyle anlat', filled($user->bio), route('dashboard.profile.edit').'#kisisel'],
            ['Bir sosyal hesap bağla', $user->socialCount() > 0, route('dashboard.profile.edit').'#sosyal'],
            ['İlk linkini ekle', filled($user->links), route('dashboard.profile.biolink')],
        ];

        return view('dashboard.home', [
            'user' => $user,
            'steps' => $steps,
            'completed' => count(array_filter(array_column($steps, 1))),
        ]);
    }
}
