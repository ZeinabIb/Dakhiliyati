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

// Language switching (public)
Route::get('/language/{locale}', [App\Http\Controllers\Frontend\LanguageController::class, 'switch'])->name('frontend.language.switch');

// Protected routes (require authentication)
Route::middleware(['auth', \App\Http\Middleware\SetLocale::class])->group(function () {
    Route::get('/', [App\Http\Controllers\Frontend\DashboardController::class, 'index'])->name('frontend.dashboard');

    // Profile
    Route::get('/profile', [App\Http\Controllers\Frontend\ProfileController::class, 'index'])->name('frontend.profile');
    Route::put('/profile', [App\Http\Controllers\Frontend\ProfileController::class, 'update'])->name('frontend.profile.update');

    // Documents
    Route::get('/documents/request', [App\Http\Controllers\Frontend\DocumentController::class, 'request'])->name('frontend.documents.request');
    Route::post('/documents/request', [App\Http\Controllers\Frontend\DocumentController::class, 'store'])->name('frontend.documents.store');
    Route::get('/documents/criminal-record', [App\Http\Controllers\Frontend\DocumentController::class, 'requestCriminalRecord'])->name('frontend.documents.criminal-record');
    Route::post('/documents/criminal-record', [App\Http\Controllers\Frontend\DocumentController::class, 'storeCriminalRecord'])->name('frontend.documents.criminal-record.store');
    Route::get('/documents/history', [App\Http\Controllers\Frontend\DocumentController::class, 'history'])->name('frontend.documents.history');
    Route::get('/documents/{documentRequest}', [App\Http\Controllers\Frontend\DocumentController::class, 'show'])->name('frontend.documents.show');
    Route::get('/documents/{documentRequest}/print', [App\Http\Controllers\Frontend\DocumentController::class, 'print'])->name('frontend.documents.print');
    Route::post('/documents/{documentRequest}/save-printed', [App\Http\Controllers\Frontend\DocumentController::class, 'savePrintedDocument'])->name('frontend.documents.save-printed');

    // Appointments
    Route::get('/appointments', [App\Http\Controllers\Frontend\AppointmentController::class, 'index'])->name('frontend.appointments.index');
    Route::get('/appointments/create', [App\Http\Controllers\Frontend\AppointmentController::class, 'create'])->name('frontend.appointments.create');
    Route::post('/appointments', [App\Http\Controllers\Frontend\AppointmentController::class, 'store'])->name('frontend.appointments.store');

    // Digital Card
    Route::get('/digital-card/request', [App\Http\Controllers\Frontend\DigitalCardController::class, 'request'])->name('frontend.digital-card.request');
    Route::post('/digital-card/request', [App\Http\Controllers\Frontend\DigitalCardController::class, 'store'])->name('frontend.digital-card.store');
    Route::get('/digital-card/show', [App\Http\Controllers\Frontend\DigitalCardController::class, 'show'])->name('frontend.digital-card.show');
    Route::post('/digital-card/freeze', [App\Http\Controllers\Frontend\DigitalCardController::class, 'freeze'])->name('frontend.digital-card.freeze');
    Route::post('/digital-card/unfreeze', [App\Http\Controllers\Frontend\DigitalCardController::class, 'unfreeze'])->name('frontend.digital-card.unfreeze');

    // Family Members
    Route::resource('family-members', App\Http\Controllers\Frontend\FamilyMemberController::class)->names([
        'index' => 'frontend.family-members.index',
        'create' => 'frontend.family-members.create',
        'store' => 'frontend.family-members.store',
        'show' => 'frontend.family-members.show',
        'edit' => 'frontend.family-members.edit',
        'update' => 'frontend.family-members.update',
        'destroy' => 'frontend.family-members.destroy',
    ]);
    Route::post('/family-members/lookup', [App\Http\Controllers\Frontend\FamilyMemberController::class, 'lookupByIdNumber'])->name('frontend.family-members.lookup');
});
