<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;

class UserController extends AdminController
{
    /**
     * Display all users.
     */
    public function index()
    {
        $users = User::with('roles')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Display all users with citizen role.
     */
    public function citizens()
    {
        $citizenRole = Role::where('slug', 'citizen')->first();
        
        if (!$citizenRole) {
            \Log::warning('Citizen role not found in database');
            $citizens = \Illuminate\Pagination\LengthAwarePaginator::make([], 0, 15);
        } else {
            $citizens = User::whereHas('roles', function ($query) use ($citizenRole) {
                $query->where('roles.id', $citizenRole->id);
            })
            ->with('roles')
            ->latest()
            ->paginate(15)
            ->withPath(route('admin.users.citizens'));
            
            \Log::info('Citizens query result: ' . $citizens->total() . ' total citizens found, ' . $citizens->count() . ' on current page');
            \Log::info('Current page: ' . $citizens->currentPage() . ', First item: ' . $citizens->firstItem() . ', Last item: ' . $citizens->lastItem());
        }

        return view('admin.users.citizens', compact('citizens'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'username' => 'nullable|string|max:255|unique:users,username',
            'password' => 'required|string|min:8|confirmed',
            'roles' => 'required|array|min:1',
            'roles.*' => 'exists:roles,id',
            // Optional ID Card fields
            'surname' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date',
            'id_number' => 'nullable|string|max:255|unique:users,id_number',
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

        // Hash password
        $validated['password'] = bcrypt($validated['password']);

        // If surname is not provided, use the full name for both name and surname
        if (empty($validated['surname'])) {
            $validated['surname'] = $validated['name'];
        }

        // Extract roles before creating user
        $roles = $validated['roles'];
        unset($validated['roles']);

        // Create user
        $user = User::create($validated);

        // Assign roles
        $user->roles()->attach($roles);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully with ' . count($roles) . ' role(s).');
    }

    /**
     * Show a specific citizen.
     */
    public function show(User $user)
    {
        $user->load('card');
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

        return redirect()->route('admin.users.citizens')->with('success', 'Record deleted successfully');
    }
}
