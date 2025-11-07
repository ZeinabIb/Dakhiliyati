<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class UserController extends AdminController
{
    /**
     * Display all users with citizen role.
     */
    public function citizens()
    {
        $citizenRole = Role::where('slug', 'citizen')->first();
        
        if (!$citizenRole) {
            \Log::warning('Citizen role not found in database');
            $citizens = collect([]);
        } else {
            $citizens = User::whereHas('roles', function ($query) use ($citizenRole) {
                $query->where('roles.id', $citizenRole->id);
            })->latest()->paginate(15);
            
            \Log::info('Citizens query result: ' . $citizens->total() . ' total citizens found');
        }

        return view('admin.users.citizens', compact('citizens'));
    }

    /**
     * Show a specific citizen.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Update a citizen.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'surname' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'id_number' => 'nullable|string|max:255|unique:users,id_number,' . $user->id,
            'gender' => 'nullable|string|max:255',
            'marital_status' => 'nullable|string|max:255',
            'husband_name' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:255',
            'neighborhood' => 'nullable|string|max:255',
            'governorate' => 'nullable|string|max:255',
            'district' => 'nullable|string|max:255',
            'date_of_issue' => 'nullable|date',
            'blood_type' => 'nullable|string|max:10',
        ]);

        $user->update($validated);

        return redirect()->route('admin.users.citizens')->with('success', 'Citizen updated successfully');
    }

    /**
     * Delete a citizen.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users.citizens')->with('success', 'Citizen deleted successfully');
    }
}
