<?php

namespace App\Http\Controllers\Frontend;

class HomeController extends FrontendController
{
    /**
     * Display the frontend home page.
     */
    public function index()
    {
        return view('frontend.home');
    }
}

