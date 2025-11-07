<?php

namespace App\Http\Controllers\Admin;

class DashboardController extends AdminController
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        return view('admin.dashboard');
    }
}

