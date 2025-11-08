<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;

class DocumentController extends FrontendController
{
    /**
     * Show document request form.
     */
    public function request()
    {
        return view('frontend.documents.request');
    }

    /**
     * Store document request.
     */
    public function store(Request $request)
    {
        // TODO: Implement document request storage
        return redirect()->route('frontend.documents.history')->with('success', 'Document request submitted successfully');
    }

    /**
     * Display document history.
     */
    public function history()
    {
        // TODO: Fetch user's document requests
        $documents = [];
        return view('frontend.documents.history', compact('documents'));
    }
}

