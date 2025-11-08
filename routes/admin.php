<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin panel routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "admin" middleware group. Make something great!
|
*/

Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/id-reader', [App\Http\Controllers\Admin\IdReaderController::class, 'index'])->name('admin.id-reader');
Route::post('/id-reader', [App\Http\Controllers\Admin\IdReaderController::class, 'store'])->name('admin.id-reader.store');
Route::post('/id-reader/ocr', [App\Http\Controllers\Admin\OcrController::class, 'processImage'])->name('admin.id-reader.ocr');
Route::get('/id-reader/check-config', [App\Http\Controllers\Admin\OcrConfigController::class, 'check'])->name('admin.id-reader.check-config');
Route::get('/id-reader/diagnose', [App\Http\Controllers\Admin\SetupHelperController::class, 'diagnose'])->name('admin.id-reader.diagnose');
Route::get('/id-reader/setup', [App\Http\Controllers\Admin\SetupHelperController::class, 'showInstructions'])->name('admin.id-reader.setup');

// Users
Route::get('/users/citizens', [App\Http\Controllers\Admin\UserController::class, 'citizens'])->name('admin.users.citizens');
Route::get('/users/citizens/{user}', [App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.citizens.show');
Route::put('/users/citizens/{user}', [App\Http\Controllers\Admin\UserController::class, 'update'])->name('admin.users.citizens.update');
Route::delete('/users/citizens/{user}', [App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.citizens.destroy');

// Documents
Route::get('/documents', [App\Http\Controllers\Admin\DocumentTrackingController::class, 'index'])->name('admin.documents.index');
Route::get('/documents/{id}', [App\Http\Controllers\Admin\DocumentTrackingController::class, 'show'])->name('admin.documents.show');
Route::put('/documents/{id}/status', [App\Http\Controllers\Admin\DocumentTrackingController::class, 'updateStatus'])->name('admin.documents.update-status');

// Feedback
Route::get('/feedback', [App\Http\Controllers\Admin\FeedbackController::class, 'index'])->name('admin.feedback.index');
Route::get('/feedback/{id}', [App\Http\Controllers\Admin\FeedbackController::class, 'show'])->name('admin.feedback.show');
Route::post('/feedback', [App\Http\Controllers\Admin\FeedbackController::class, 'store'])->name('admin.feedback.store');

