@extends('frontend.layout')

@section('title', 'Schedule Appointment')

@section('content')
<div class="card">
    <div class="card-title">Schedule Appointment for Pickup</div>
    <form method="POST" action="{{ route('frontend.appointments.store') }}">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <div>
                <label>Appointment Date</label>
                <input type="date" name="appointment_date" required>
            </div>
            <div>
                <label>Preferred Time</label>
                <select name="appointment_time" required>
                    <option value="">Select time</option>
                    <option value="09:00">9:00 AM</option>
                    <option value="10:00">10:00 AM</option>
                    <option value="11:00">11:00 AM</option>
                    <option value="12:00">12:00 PM</option>
                    <option value="13:00">1:00 PM</option>
                    <option value="14:00">2:00 PM</option>
                    <option value="15:00">3:00 PM</option>
                    <option value="16:00">4:00 PM</option>
                </select>
            </div>
            <div style="grid-column: 1 / -1;">
                <label>Purpose</label>
                <input type="text" name="purpose" placeholder="e.g., Pickup birth certificate" required>
            </div>
            <div style="grid-column: 1 / -1;">
                <label>Additional Notes</label>
                <textarea name="notes" rows="3" placeholder="Any special requests or notes..."></textarea>
            </div>
        </div>

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between;">
            <a href="{{ route('frontend.appointments.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Schedule Appointment</button>
        </div>
    </form>
</div>
@endsection

