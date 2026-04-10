<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\EmailConfigurationController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', function () {
        if (! auth()->check()) {
            return redirect()->route('admin.login');
        }

        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        return redirect()->route('admin.dashboard');
    })->name('index');

    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [AdminAuthController::class, 'showForgotPasswordForm'])->name('password.request');
        Route::post('/forgot-password', [AdminAuthController::class, 'sendResetLink'])->name('password.email');
    });

    Route::middleware(['auth', 'role:admin'])->group(function (): void {
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/edit-profile', [AdminAuthController::class, 'editProfile'])->name('edit-profile');
        Route::put('/edit-profile', [AdminAuthController::class, 'updateProfile'])->name('edit-profile.update');
        Route::get('/email-configuration', [EmailConfigurationController::class, 'edit'])->name('email-configuration.edit');
        Route::put('/email-configuration', [EmailConfigurationController::class, 'update'])->name('email-configuration.update');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});
