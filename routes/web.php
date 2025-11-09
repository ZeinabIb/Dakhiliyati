<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file is kept for backward compatibility. Frontend routes are now
| in routes/frontend.php and admin routes are in routes/admin.php
|
*/

// Redirect root to frontend home
Route::get('/', function () {
    return redirect()->route('frontend.home');
});

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/register', [App\Http\Controllers\AuthController::class, 'showRegisterForm'])->name('auth.register');
    Route::post('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('auth.register.store');
    // Login route - using 'login' name for Laravel auth middleware compatibility
    Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->name('auth.login.store');
});

Route::get('/check-id-number', [App\Http\Controllers\AuthController::class, 'checkIdNumber'])->name('auth.check-id');

// Logout (Authenticated only)
Route::middleware('auth')->group(function () {
    Route::get('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('auth.logout.get');
    Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('auth.logout');
});
