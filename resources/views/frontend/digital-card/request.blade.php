@extends('frontend.layout')

@section('title', __('common.request_digital_card'))

@section('content')
@if(isset($card) && $card)
<!-- User already has a card - Show management options -->
<div class="card">
    <div class="card-title">{{ __('common.manage_your_digital_card') }}</div>
    <p style="color: #64748b; margin-bottom: 2rem;">{{ __('common.you_already_have_card') }}</p>
    
    <!-- Card Status -->
    <div style="background: {{ $card->isFrozen() ? '#fef3c7' : '#d1fae5' }}; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem; border-left: 4px solid {{ $card->isFrozen() ? '#f59e0b' : '#10b981' }};">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">{{ __('common.card_status') }}</div>
                <div style="color: #64748b; font-size: 0.875rem;">
                    @if($card->isFrozen())
                        <span style="color: #f59e0b; font-weight: 600;">🔒 {{ __('common.frozen') }}</span> - {{ __('common.card_frozen_message') }}
                    @else
                        <span style="color: #10b981; font-weight: 600;">✓ {{ __('common.active') }}</span> - {{ __('common.card_active_message') }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Card Management Actions -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-bottom: 2rem;">
        @if($card->isFrozen())
            <form method="POST" action="{{ route('frontend.digital-card.unfreeze') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn" style="width: 100%; background: #10b981; color: white; padding: 1rem; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
                    🔓 {{ __('common.unfreeze_card') }}
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('frontend.digital-card.freeze') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn" style="width: 100%; background: #f59e0b; color: white; padding: 1rem; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;" onclick="return confirm('{{ __('common.freeze_confirm') }}')">
                    🔒 {{ __('common.freeze_card') }}
                </button>
            </form>
        @endif
        
        <a href="{{ route('frontend.digital-card.show') }}" class="btn" style="width: 100%; background: #6366f1; color: white; padding: 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; text-align: center; display: block;">
            👁️ {{ __('common.view_card_details') }}
        </a>
    </div>
</div>
@else
<!-- User doesn't have a card - Show request form -->
<div class="card">
    <div class="card-title">{{ __('common.request_digital_card') }}</div>
    <p style="color: #64748b; margin-bottom: 2rem;">{{ __('common.request_digital_card_message') }}</p>
    
    <!-- User Information (Auto-filled) -->
    <div style="background: #f1f5f9; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;">
        <h4 style="margin: 0 0 1rem 0; color: #1a202c;">{{ __('common.your_information') }}</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">{{ __('common.full_name') }}</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $user->name ?? 'N/A' }} {{ $user->surname ?? '' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">{{ __('common.id_number') }}</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $user->id_number ?? 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">{{ __('common.email_address') }}</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $user->email ?? 'N/A' }}</div>
            </div>
            @if(isset($user->phone) && $user->phone)
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">{{ __('common.phone_number') }}</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $user->phone }}</div>
            </div>
            @endif
        </div>
    </div>
    
    <form method="POST" action="{{ route('frontend.digital-card.store') }}" id="cardRequestForm">
        @csrf
        
        <!-- Pickup Option -->
        <div style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1a202c;">{{ __('common.pickup_option') }}</label>
            <div style="display: grid; gap: 1rem;">
                <label style="display: flex; align-items: start; gap: 0.75rem; padding: 1rem; background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.borderColor='#6366f1'" onmouseout="this.style.borderColor='#e2e8f0'">
                    <input type="radio" name="pickup_option" value="appointment" id="pickupAppointment" style="margin-top: 0.25rem; cursor: pointer;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">📅 {{ __('common.schedule_appointment') }}</div>
                        <div style="color: #64748b; font-size: 0.875rem;">{{ __('common.schedule_appointment_desc') }}</div>
                    </div>
                </label>
                <label style="display: flex; align-items: start; gap: 0.75rem; padding: 1rem; background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.borderColor='#6366f1'" onmouseout="this.style.borderColor='#e2e8f0'">
                    <input type="radio" name="pickup_option" value="anytime" id="pickupAnytime" checked style="margin-top: 0.25rem; cursor: pointer;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">🚶 {{ __('common.go_anytime') }}</div>
                        <div style="color: #64748b; font-size: 0.875rem;">{{ __('common.go_anytime_desc') }}</div>
                    </div>
                </label>
            </div>
            @error('pickup_option')
                <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Appointment Details (shown only when appointment is selected) -->
        <div id="appointmentDetails" style="display: none; margin-bottom: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
            <h4 style="margin: 0 0 1rem 0; color: #1a202c; font-size: 1rem;">{{ __('common.appointment_details') }}</h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1a202c;">{{ __('common.appointment_date') }}</label>
                    <input type="date" name="appointment_date" id="appointmentDate" min="{{ date('Y-m-d', strtotime('+1 day')) }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
                    @error('appointment_date')
                        <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1a202c;">{{ __('common.preferred_time') }}</label>
                    <select name="appointment_time" id="appointmentTime" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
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
                    @error('appointment_time')
                        <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Terms & Conditions -->
        <div style="margin-top: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.75rem; color: #1a202c;">{{ __('common.terms_conditions') }}</h3>
            <ul style="color: #64748b; font-size: 0.875rem; list-style: none; padding-left: 0;">
                <li style="margin-bottom: 0.5rem;">✓ {{ __('common.terms_1') }}</li>
                <li style="margin-bottom: 0.5rem;">✓ {{ __('common.terms_2') }}</li>
                <li style="margin-bottom: 0.5rem;">✓ {{ __('common.terms_3') }}</li>
                <li>✓ {{ __('common.terms_4') }}</li>
            </ul>
        </div>

        @error('error')
            <div style="background: #fee2e2; border-radius: 8px; padding: 1rem; margin-top: 1rem; border-left: 4px solid #ef4444; color: #991b1b;">
                {{ $message }}
            </div>
        @enderror

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">{{ __('common.submit_request') }}</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const pickupAppointment = document.getElementById('pickupAppointment');
    const pickupAnytime = document.getElementById('pickupAnytime');
    const appointmentDetails = document.getElementById('appointmentDetails');
    const appointmentDate = document.getElementById('appointmentDate');
    const appointmentTime = document.getElementById('appointmentTime');
    const form = document.getElementById('cardRequestForm');

    // Toggle appointment details
    pickupAppointment.addEventListener('change', function() {
        if (this.checked) {
            appointmentDetails.style.display = 'block';
            appointmentDate.setAttribute('required', 'required');
            appointmentTime.setAttribute('required', 'required');
        }
    });

    pickupAnytime.addEventListener('change', function() {
        if (this.checked) {
            appointmentDetails.style.display = 'none';
            appointmentDate.removeAttribute('required');
            appointmentTime.removeAttribute('required');
            appointmentDate.value = '';
            appointmentTime.value = '';
        }
    });

    // Form validation
    form.addEventListener('submit', function(e) {
        if (pickupAppointment.checked) {
            if (!appointmentDate.value) {
                e.preventDefault();
                alert('{{ __('common.select_appointment_date') }}');
                return false;
            }
            if (!appointmentTime.value) {
                e.preventDefault();
                alert('{{ __('common.select_appointment_time') }}');
                return false;
            }
        }
    });
    });
</script>
@endpush
@endif
@endsection

