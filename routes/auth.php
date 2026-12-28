<?php

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Middleware\LimitResetMail;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;

// Sign-in and password reset are handled by Fortify, at the addresses the site has always had.
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/password/reset', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/password/email', [PasswordResetLinkController::class, 'store'])->middleware(['throttle:5,1,reset', LimitResetMail::class])->name('password.email');
    Route::get('/password/reset/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/password/reset', [NewPasswordController::class, 'store'])->middleware('throttle:5,1,reset')->name('password.update');
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1,register')->name('register.post');
Route::get('/register/username', [RegisterController::class, 'checkUsername'])->middleware('throttle:60,1,username')->name('register.username');
Route::get('/register/code', [RegisterController::class, 'showCodeForm'])->name('register.code');
Route::post('/register/code', [RegisterController::class, 'verify'])->middleware('throttle:10,1,register-code')->name('register.verify');
Route::post('/register/resend', [RegisterController::class, 'resend'])->middleware('throttle:3,1,register-resend')->name('register.resend');
