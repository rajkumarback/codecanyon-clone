<?php

use App\Http\Controllers\Auth\FrontendAuthController;
use App\Http\Controllers\FrontendController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FrontendController::class, 'home'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [FrontendAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [FrontendAuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [FrontendAuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [FrontendAuthController::class, 'register'])->name('register.submit');
    Route::get('/forgot-password', [FrontendAuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [FrontendAuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [FrontendAuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [FrontendAuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware(['auth', 'role:user,author'])->group(function (): void {
    Route::get('/dashboard', [FrontendController::class, 'dashboard'])->name('dashboard');
});

Route::post('/logout', [FrontendAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
