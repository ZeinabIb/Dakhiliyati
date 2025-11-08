<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;

class DigitalCardController extends FrontendController
{
    /**
     * Show digital card request page.
     */
    public function request()
    {
        return view('frontend.digital-card.request');
    }

    /**
     * Store digital card request.
     */
    public function store(Request $request)
    {
        // TODO: Implement digital card request storage
        return redirect()->route('frontend.dashboard')->with('success', 'Digital card request submitted successfully');
    }
}

