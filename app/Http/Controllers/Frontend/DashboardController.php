<?php

namespace App\Http\Controllers\Frontend;

class DashboardController extends FrontendController
{
    /**
     * Display the frontend dashboard.
     */
    public function index()
    {
        return view('frontend.dashboard');
    }
}

