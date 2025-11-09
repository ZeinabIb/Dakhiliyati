<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Support\Facades\Auth;

class HomeController extends FrontendController
{
    /**
     * Display the frontend home page.
     */
    public function index()
    {
        // If user is authenticated, redirect to dashboard
        if (Auth::check()) {
            return redirect()->route('frontend.dashboard');
        }
        
        return view('frontend.home');
    }
}

