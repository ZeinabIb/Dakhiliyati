<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class DocumentTrackingController extends AdminController
{
    /**
     * Display all document requests.
     */
    public function index()
    {
        // TODO: Fetch document requests from database
        $documents = [];
        return view('admin.documents.index', compact('documents'));
    }

    /**
     * Show a specific document request.
     */
    public function show($id)
    {
        // TODO: Fetch specific document request
        return view('admin.documents.show', compact('id'));
    }

    /**
     * Update document status.
     */
    public function updateStatus(Request $request, $id)
    {
        // TODO: Update document status
        return redirect()->route('admin.documents.index')->with('success', 'Document status updated');
    }
}

