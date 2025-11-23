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

// Admin Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [App\Http\Controllers\AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [App\Http\Controllers\AdminAuthController::class, 'login'])->name('admin.login.store');
});

// Admin Logout (Authenticated only)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [App\Http\Controllers\AdminAuthController::class, 'logout'])->name('admin.logout');
});

// Protected Admin Routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/id-reader', [App\Http\Controllers\Admin\IdReaderController::class, 'index'])->name('admin.id-reader');
    Route::post('/id-reader', [App\Http\Controllers\Admin\IdReaderController::class, 'store'])->name('admin.id-reader.store');
    Route::post('/id-reader/ocr', [App\Http\Controllers\Admin\OcrController::class, 'processImage'])->name('admin.id-reader.ocr');
    Route::get('/id-reader/check-config', [App\Http\Controllers\Admin\OcrConfigController::class, 'check'])->name('admin.id-reader.check-config');
    Route::get('/id-reader/diagnose', [App\Http\Controllers\Admin\SetupHelperController::class, 'diagnose'])->name('admin.id-reader.diagnose');
    Route::get('/id-reader/setup', [App\Http\Controllers\Admin\SetupHelperController::class, 'showInstructions'])->name('admin.id-reader.setup');

    // Users
    Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
    Route::get('/users/create', [App\Http\Controllers\Admin\UserController::class, 'create'])->name('admin.users.create');
    Route::post('/users', [App\Http\Controllers\Admin\UserController::class, 'store'])->name('admin.users.store');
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

    // Roles
    Route::resource('roles', App\Http\Controllers\Admin\RoleController::class)->names([
        'index' => 'admin.roles.index',
        'create' => 'admin.roles.create',
        'store' => 'admin.roles.store',
        'show' => 'admin.roles.show',
        'edit' => 'admin.roles.edit',
        'update' => 'admin.roles.update',
        'destroy' => 'admin.roles.destroy',
    ]);

    // Document Templates
    Route::resource('templates', App\Http\Controllers\Admin\DocumentTemplateController::class)->names([
        'index' => 'admin.templates.index',
        'create' => 'admin.templates.create',
        'store' => 'admin.templates.store',
        'show' => 'admin.templates.show',
        'edit' => 'admin.templates.edit',
        'update' => 'admin.templates.update',
        'destroy' => 'admin.templates.destroy',
    ]);

    // Generate document for user
    Route::post('templates/{template}/generate/{user}', [App\Http\Controllers\Admin\DocumentTemplateController::class, 'generate'])->name('admin.templates.generate');

    // Cards
    Route::resource('cards', App\Http\Controllers\Admin\CardController::class)->names([
        'index' => 'admin.cards.index',
        'create' => 'admin.cards.create',
        'store' => 'admin.cards.store',
        'show' => 'admin.cards.show',
        'edit' => 'admin.cards.edit',
        'update' => 'admin.cards.update',
        'destroy' => 'admin.cards.destroy',
    ]);
    Route::post('cards/{card}/add-balance', [App\Http\Controllers\Admin\CardController::class, 'addBalance'])->name('admin.cards.add-balance');
    Route::get('users/{user}/card', [App\Http\Controllers\Admin\CardController::class, 'getByUser'])->name('admin.users.card');

    // Workflow Routes
    // Administrative Officer
    Route::prefix('workflow/administrative-officer')->name('admin.workflow.administrative-officer.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\Workflow\AdministrativeOfficerController::class, 'index'])->name('index');
        Route::get('/{documentRequest}', [App\Http\Controllers\Admin\Workflow\AdministrativeOfficerController::class, 'show'])->name('show');
        Route::post('/{documentRequest}/claim', [App\Http\Controllers\Admin\Workflow\AdministrativeOfficerController::class, 'claim'])->name('claim');
        Route::post('/{documentRequest}/approve', [App\Http\Controllers\Admin\Workflow\AdministrativeOfficerController::class, 'approve'])->name('approve');
        Route::post('/{documentRequest}/return', [App\Http\Controllers\Admin\Workflow\AdministrativeOfficerController::class, 'return'])->name('return');
    });

    // Head of Division
    Route::prefix('workflow/head-of-division')->name('admin.workflow.head-of-division.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\Workflow\HeadOfDivisionController::class, 'index'])->name('index');
        Route::get('/{documentRequest}', [App\Http\Controllers\Admin\Workflow\HeadOfDivisionController::class, 'show'])->name('show');
        Route::post('/{documentRequest}/approve', [App\Http\Controllers\Admin\Workflow\HeadOfDivisionController::class, 'approve'])->name('approve');
        Route::post('/{documentRequest}/return', [App\Http\Controllers\Admin\Workflow\HeadOfDivisionController::class, 'return'])->name('return');
    });

    // Secretary
    Route::prefix('workflow/secretary')->name('admin.workflow.secretary.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\Workflow\SecretaryController::class, 'index'])->name('index');
        Route::get('/{documentRequest}', [App\Http\Controllers\Admin\Workflow\SecretaryController::class, 'show'])->name('show');
        Route::get('/{documentRequest}/view-document', [App\Http\Controllers\Admin\Workflow\SecretaryController::class, 'viewDocument'])->name('view-document');
        Route::post('/{documentRequest}/finalize', [App\Http\Controllers\Admin\Workflow\SecretaryController::class, 'finalize'])->name('finalize');
        Route::get('/{documentRequest}/capture-document', [App\Http\Controllers\Admin\Workflow\SecretaryController::class, 'captureDocument'])->name('capture-document');
        Route::post('/{documentRequest}/return', [App\Http\Controllers\Admin\Workflow\SecretaryController::class, 'return'])->name('return');
        Route::get('/{documentRequest}/print', [App\Http\Controllers\Admin\Workflow\SecretaryController::class, 'print'])->name('print');
        Route::post('/{documentRequest}/save-printed', [App\Http\Controllers\Admin\Workflow\SecretaryController::class, 'savePrintedDocument'])->name('save-printed');
    });
});

