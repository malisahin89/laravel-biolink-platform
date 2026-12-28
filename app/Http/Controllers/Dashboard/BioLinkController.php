<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateBioLinksRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BioLinkController extends Controller
{
    public function edit(Request $request): View
    {
        return view('dashboard.profile.biolink', ['user' => $request->user()]);
    }

    public function update(UpdateBioLinksRequest $request): RedirectResponse
    {
        $request->user()->update(['links' => $request->links()]);

        return back()->with('success', 'Linkler güncellendi.');
    }
}
