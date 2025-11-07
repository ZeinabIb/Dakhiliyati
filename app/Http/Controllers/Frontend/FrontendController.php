<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

abstract class FrontendController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        // Add frontend middleware here if needed
    }
}

