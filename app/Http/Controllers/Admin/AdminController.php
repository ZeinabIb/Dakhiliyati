<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

abstract class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Add admin middleware here if needed
        // $this->middleware('auth');
        // $this->middleware('admin');
    }
}

