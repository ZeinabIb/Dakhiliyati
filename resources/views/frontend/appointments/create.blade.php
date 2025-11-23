@extends('frontend.layout')

@section('title', __('common.schedule_appointment'))

@section('content')
<div class="card">
    <div class="card-title">{{ __('common.schedule_appointment_for_pickup') }}</div>
    <form method="POST" action="{{ route('frontend.appointments.store') }}">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <div>
                <label>{{ __('common.appointment_date') }}</label>
                <input type="date" name="appointment_date" required>
            </div>
            <div>
                <label>{{ __('common.preferred_time') }}</label>
                <select name="appointment_time" required>
                    <option value="">{{ __('common.select_time') }}</option>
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
                <label>{{ __('common.purpose') }}</label>
                <input type="text" name="purpose" placeholder="{{ __('common.pickup_birth_certificate') }}" required>
            </div>
            <div style="grid-column: 1 / -1;">
                <label>{{ __('common.additional_notes') }}</label>
                <textarea name="notes" rows="3" placeholder="{{ __('common.any_special_requests') }}"></textarea>
            </div>
        </div>

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: space-between;">
            <a href="{{ route('frontend.appointments.index') }}" class="btn btn-secondary">{{ __('common.cancel') }}</a>
            <button type="submit" class="btn btn-primary">{{ __('common.schedule_appointment') }}</button>
        </div>
    </form>
</div>
@endsection

