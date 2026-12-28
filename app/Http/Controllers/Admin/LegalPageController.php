<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminLog;
use App\Support\LegalPages;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalPageController extends Controller
{
    public function index(): View
    {
        return view('dashboard.admin.legal-pages');
    }

    public function edit(string $page): View
    {
        return view('dashboard.admin.legal-page', [
            'page' => $page,
            'title' => LegalPages::TITLES[$page],
            'body' => LegalPages::body($page),
            'changedAt' => LegalPages::changedAt($page),
        ]);
    }

    public function update(Request $request, string $page): RedirectResponse
    {
        // A browser sends a line break as two characters.
        $request->merge(['body' => str_replace("\r\n", "\n", (string) $request->input('body'))]);

        $body = $request->validate(['body' => ['required', 'string', 'max:50000']], [], ['body' => 'Metin'])['body'];

        // Saving the text as it is would only move its date.
        if (trim($body) !== trim(LegalPages::body($page))) {
            LegalPages::save($page, $body);
            $this->log($request, $page, 'güncellendi');
        }

        return back()->with('success', 'Metin kaydedildi.');
    }

    public function destroy(Request $request, string $page): RedirectResponse
    {
        LegalPages::reset($page);
        $this->log($request, $page, 'varsayılana döndürüldü');

        return back()->with('success', 'Varsayılan metne dönüldü.');
    }

    private function log(Request $request, string $page, string $what): void
    {
        AdminLog::create(['actor' => $request->user()->username, 'target' => 'site', 'action' => LegalPages::TITLES[$page].' '.$what]);
    }
}
