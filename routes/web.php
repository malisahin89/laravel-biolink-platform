<?php

use App\Http\Controllers\Admin\LegalPageController;
use App\Http\Controllers\Admin\SiteController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Dashboard\BioLinkController;
use App\Http\Controllers\Dashboard\EmailChangeController;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\SecurityController;
use App\Http\Controllers\Dashboard\StatsController;
use App\Http\Controllers\Frontend\NotFoundController;
use App\Http\Controllers\Frontend\PageController;
use App\Support\LegalPages;
use App\Support\ReservedUsernames;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('frontend.index');
})->name('index');

Route::view('/terms', 'legal.page', ['page' => 'terms'])->name('terms');
Route::view('/privacy', 'legal.page', ['page' => 'privacy'])->name('privacy');

Route::prefix('admin')->middleware(['auth', 'auth.session', 'active'])->group(function () {
    Route::middleware('member')->group(function () {
        Route::get('/', HomeController::class)->name('dashboard.index');

        // profil
        Route::redirect('/profile', '/admin/profile/edit')->name('dashboard.profile.index');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('dashboard.profile.edit');
        Route::put('/profile/update', [ProfileController::class, 'update'])->middleware('throttle:20,1,profile')->name('dashboard.profile.update');
        Route::delete('/profile/photo', [ProfileController::class, 'destroyPhoto'])->name('dashboard.profile.photo.destroy');
        Route::get('/stats', StatsController::class)->name('dashboard.stats');

        Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('dashboard.profile.photo.update');
        // biolink
        Route::get('/biolink', [BioLinkController::class, 'edit'])->name('dashboard.profile.biolink');
        Route::put('/biolink/update', [BioLinkController::class, 'update'])->name('dashboard.profile.biolink.update');
    });

    // Outside "member": administrators change their address too.
    Route::get('/email/confirm/{user}/{hash}', [EmailChangeController::class, 'confirm'])->middleware('signed')->whereNumber('user')->name('dashboard.email.confirm');
    Route::delete('/email/pending', [EmailChangeController::class, 'destroy'])->name('dashboard.email.cancel');

    Route::get('/security', [SecurityController::class, 'edit'])->name('dashboard.security');
    Route::middleware('throttle:6,1,sensitive')->group(function () {
        Route::put('/security/password', [SecurityController::class, 'updatePassword'])->name('dashboard.security.password');
        Route::put('/security/email', [SecurityController::class, 'updateEmail'])->middleware('admin')->name('dashboard.security.email');
        Route::delete('/account', [SecurityController::class, 'destroy'])->middleware('member')->name('dashboard.account.destroy');
    });

    Route::middleware('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
        Route::put('/users/{user}', [UserController::class, 'update'])->middleware('can:manage,user')->name('admin.users.update');
        Route::middleware(['throttle:30,1,moderation', 'can:manage,user'])->group(function () {
            Route::delete('/users/{user}/content', [UserController::class, 'removeContent'])->name('admin.users.content');
            Route::post('/users/{user}/password-reset', [UserController::class, 'sendPasswordReset'])->name('admin.users.password-reset');
        });
        Route::middleware(['throttle:10,1,admin', 'can:manage,user'])->group(function () {
            Route::put('/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.role');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
        });
        Route::get('/site', [SiteController::class, 'stats'])->name('admin.site');
        Route::post('/cache-clear', [SiteController::class, 'clearCache'])->middleware('throttle:6,1,cache')->name('admin.cache.clear');
        Route::prefix('legal')->whereIn('page', array_keys(LegalPages::TITLES))->group(function () {
            Route::get('/', [LegalPageController::class, 'index'])->name('admin.legal.index');
            Route::get('/{page}', [LegalPageController::class, 'edit'])->name('admin.legal.edit');
            Route::put('/{page}', [LegalPageController::class, 'update'])->name('admin.legal.update');
            Route::delete('/{page}', [LegalPageController::class, 'destroy'])->name('admin.legal.reset');
        });
        Route::get('/logs', [SiteController::class, 'logs'])->name('admin.logs');
    });
});

// Profile pages. They match any single segment, so they stay below every other route.
// Old "@username" addresses have been shared and printed as QR codes, so they keep working.
Route::get('/@{user}', fn (string $user) => redirect('/'.$user, 301))->where('user', ReservedUsernames::PATTERN);
Route::get('/@{user}/link/{link}', fn (string $user, string $link) => redirect('/'.$user.'/link/'.$link, 301))
    ->where(['user' => ReservedUsernames::PATTERN, 'link' => '[A-Za-z0-9]+']);

$notFound = fn (Request $request) => app(NotFoundController::class)($request);

Route::get('/{user}', [PageController::class, 'showProfile'])
    ->where('user', ReservedUsernames::PATTERN)->middleware('throttle:60,1,views')->missing($notFound)->name('showprofile');
Route::get('/{user}/link/{link}', [PageController::class, 'openLink'])
    ->where('user', ReservedUsernames::PATTERN)->middleware('throttle:30,1,clicks')->missing($notFound)->name('showprofile.link');

Route::fallback(NotFoundController::class);
