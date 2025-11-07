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
