<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Role;

class DashboardController extends AdminController
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        $citizenRole = Role::where('slug', 'citizen')->first();
        $citizensCount = 0;
        
        if ($citizenRole) {
            $citizensCount = User::whereHas('roles', function ($query) use ($citizenRole) {
                $query->where('roles.id', $citizenRole->id);
            })->count();
        }

        // Get pending workflow requests based on user's position
        $user = auth()->user();
        $pendingWorkflowRequests = 0;
        
        if ($user && $user->position) {
            $pendingWorkflowRequests = \App\Models\DocumentRequest::whereHas('workflowSteps', function ($query) use ($user) {
                $query->where('step_name', $user->position)
                    ->where('assigned_to_position', $user->position)
                    ->where(function ($q) use ($user) {
                        $q->where(function ($subQ) {
                            $subQ->where('status', 'pending')
                                 ->whereNull('assigned_to_user_id');
                        })->orWhere(function ($subQ) use ($user) {
                            $subQ->where('status', 'in_progress')
                                 ->where('assigned_to_user_id', $user->id);
                        });
                    });
            })->count();
        }

        return view('admin.dashboard', compact('citizensCount', 'pendingWorkflowRequests'));
    }
}

