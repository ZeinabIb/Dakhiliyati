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

        return view('admin.dashboard', compact('citizensCount'));
    }
}

