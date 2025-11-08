<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class FeedbackController extends AdminController
{
    /**
     * Display all feedback.
     */
    public function index()
    {
        // TODO: Fetch feedback from database
        $feedback = [];
        return view('admin.feedback.index', compact('feedback'));
    }

    /**
     * Store feedback (from frontend).
     */
    public function store(Request $request)
    {
        // TODO: Store feedback
        return response()->json(['success' => true, 'message' => 'Feedback submitted successfully']);
    }

    /**
     * Show a specific feedback.
     */
    public function show($id)
    {
        // TODO: Fetch specific feedback
        return view('admin.feedback.show', compact('id'));
    }
}

