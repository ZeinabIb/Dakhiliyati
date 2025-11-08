<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;

class AppointmentController extends FrontendController
{
    /**
     * Display appointments page.
     */
    public function index()
    {
        // TODO: Fetch user's appointments
        $appointments = [];
        return view('frontend.appointments.index', compact('appointments'));
    }

    /**
     * Show create appointment form.
     */
    public function create()
    {
        return view('frontend.appointments.create');
    }

    /**
     * Store appointment.
     */
    public function store(Request $request)
    {
        // TODO: Implement appointment storage
        return redirect()->route('frontend.appointments.index')->with('success', 'Appointment scheduled successfully');
    }
}

