<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminAuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
        // If already authenticated as admin/moi-user, redirect to admin dashboard
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->hasRole('admin') || $user->hasRole('moi-user') || $user->hasRole('super-admin')) {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('auth.admin-login');
    }

    /**
     * Handle admin login (username and password only)
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        Log::info('Admin login attempt - Username: ' . $validated['username']);

        // Find user by username
        $user = User::where('username', $validated['username'])->first();

        if (!$user) {
            Log::warning('Admin login failed - User not found: ' . $validated['username']);
            return back()->withErrors([
                'username' => 'Invalid credentials.',
            ])->withInput($request->only('username'));
        }

        // Check if user has admin or moi-user role (both can access admin panel)
        if (!$user->hasRole('admin') && !$user->hasRole('moi-user') && !$user->hasRole('super-admin')) {
            Log::warning('Admin login failed - User does not have required role: ' . $validated['username']);
            return back()->withErrors([
                'username' => 'You do not have permission to access the admin panel.',
            ])->withInput($request->only('username'));
        }

        // Verify password
        if (!Hash::check($validated['password'], $user->password)) {
            Log::warning('Admin login failed - Invalid password for user: ' . $validated['username']);
            return back()->withErrors([
                'password' => 'Invalid credentials.',
            ])->withInput($request->only('username'));
        }

        // Login the user
        Auth::login($user, $request->has('remember'));
        Log::info('Admin login successful - User ID: ' . $user->id . ', Username: ' . $user->username);

        // Redirect to admin dashboard
        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}

