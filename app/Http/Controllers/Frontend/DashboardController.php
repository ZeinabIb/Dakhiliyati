<?php

namespace App\Http\Controllers\Frontend;

use App\Models\DocumentRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends FrontendController
{
    /**
     * Display the frontend dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $card = $user->card;
        
        // Get recent document requests (last 5)
        $recentRequests = DocumentRequest::where('user_id', $user->id)
            ->with('template')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('frontend.dashboard', compact('card', 'recentRequests'));
    }
}

