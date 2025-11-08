<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;

class ProfileController extends FrontendController
{
    /**
     * Display user profile.
     */
    public function index()
    {
        return view('frontend.profile.index');
    }

    /**
     * Update user profile.
     */
    public function update(Request $request)
    {
        // TODO: Implement profile update
        return redirect()->route('frontend.profile')->with('success', 'Profile updated successfully');
    }
}

