<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
|
| Here is where you can register frontend routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/home', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('frontend.home');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\Frontend\DashboardController::class, 'index'])->name('frontend.dashboard');

    // Profile
    Route::get('/profile', [App\Http\Controllers\Frontend\ProfileController::class, 'index'])->name('frontend.profile');
    Route::put('/profile', [App\Http\Controllers\Frontend\ProfileController::class, 'update'])->name('frontend.profile.update');

    // Documents
    Route::get('/documents/request', [App\Http\Controllers\Frontend\DocumentController::class, 'request'])->name('frontend.documents.request');
    Route::post('/documents/request', [App\Http\Controllers\Frontend\DocumentController::class, 'store'])->name('frontend.documents.store');
    Route::get('/documents/history', [App\Http\Controllers\Frontend\DocumentController::class, 'history'])->name('frontend.documents.history');

    // Appointments
    Route::get('/appointments', [App\Http\Controllers\Frontend\AppointmentController::class, 'index'])->name('frontend.appointments.index');
    Route::get('/appointments/create', [App\Http\Controllers\Frontend\AppointmentController::class, 'create'])->name('frontend.appointments.create');
    Route::post('/appointments', [App\Http\Controllers\Frontend\AppointmentController::class, 'store'])->name('frontend.appointments.store');

    // Digital Card
    Route::get('/digital-card/request', [App\Http\Controllers\Frontend\DigitalCardController::class, 'request'])->name('frontend.digital-card.request');
    Route::post('/digital-card/request', [App\Http\Controllers\Frontend\DigitalCardController::class, 'store'])->name('frontend.digital-card.store');
    Route::get('/digital-card/show', [App\Http\Controllers\Frontend\DigitalCardController::class, 'show'])->name('frontend.digital-card.show');
});
