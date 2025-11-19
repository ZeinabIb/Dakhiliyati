@extends('frontend.layout')

@section('title', 'Request Digital Card')

@section('content')
@if(isset($card) && $card)
<!-- User already has a card - Show management options -->
<div class="card">
    <div class="card-title">Manage Your Digital Card</div>
    <p style="color: #64748b; margin-bottom: 2rem;">You already have a digital card. Manage your card settings below.</p>
    
    <!-- Card Status -->
    <div style="background: {{ $card->isFrozen() ? '#fef3c7' : '#d1fae5' }}; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem; border-left: 4px solid {{ $card->isFrozen() ? '#f59e0b' : '#10b981' }};">
        <div style="display: flex; align-items: center; justify-content: space-between;">
            <div>
                <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">Card Status</div>
                <div style="color: #64748b; font-size: 0.875rem;">
                    @if($card->isFrozen())
                        <span style="color: #f59e0b; font-weight: 600;">🔒 Frozen</span> - Your card is currently frozen and cannot be used for payments
                    @else
                        <span style="color: #10b981; font-weight: 600;">✓ Active</span> - Your card is active and ready to use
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
                    🔓 Unfreeze Card
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('frontend.digital-card.freeze') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn" style="width: 100%; background: #f59e0b; color: white; padding: 1rem; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;" onclick="return confirm('Are you sure you want to freeze your card? You will not be able to use it for payments until you unfreeze it.')">
                    🔒 Freeze Card
                </button>
            </form>
        @endif
        
        <a href="{{ route('frontend.digital-card.show') }}" class="btn" style="width: 100%; background: #6366f1; color: white; padding: 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; text-align: center; display: block;">
            👁️ View Card Details
        </a>
    </div>
</div>
@else
<!-- User doesn't have a card - Show request form -->
<div class="card">
    <div class="card-title">Request Digital Dakhiliyati Card</div>
    <p style="color: #64748b; margin-bottom: 2rem;">Request your digital identity card that you can use for online services and verification.</p>
    
    <!-- User Information (Auto-filled) -->
    <div style="background: #f1f5f9; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;">
        <h4 style="margin: 0 0 1rem 0; color: #1a202c;">Your Information (Auto-filled from your account)</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Full Name</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $user->name ?? 'N/A' }} {{ $user->surname ?? '' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">ID Number</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $user->id_number ?? 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Email Address</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $user->email ?? 'N/A' }}</div>
            </div>
            @if(isset($user->phone) && $user->phone)
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Phone Number</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $user->phone }}</div>
            </div>
            @endif
        </div>
    </div>
    
    <form method="POST" action="{{ route('frontend.digital-card.store') }}" id="cardRequestForm">
        @csrf
        
        <!-- Pickup Option -->
        <div style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1a202c;">Pickup Option</label>
            <div style="display: grid; gap: 1rem;">
                <label style="display: flex; align-items: start; gap: 0.75rem; padding: 1rem; background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.borderColor='#6366f1'" onmouseout="this.style.borderColor='#e2e8f0'">
                    <input type="radio" name="pickup_option" value="appointment" id="pickupAppointment" style="margin-top: 0.25rem; cursor: pointer;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">📅 Schedule an Appointment</div>
                        <div style="color: #64748b; font-size: 0.875rem;">Choose a specific date and time to pick up your card</div>
                    </div>
                </label>
                <label style="display: flex; align-items: start; gap: 0.75rem; padding: 1rem; background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s;" onmouseover="this.style.borderColor='#6366f1'" onmouseout="this.style.borderColor='#e2e8f0'">
                    <input type="radio" name="pickup_option" value="anytime" id="pickupAnytime" checked style="margin-top: 0.25rem; cursor: pointer;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">🚶 Go Anytime</div>
                        <div style="color: #64748b; font-size: 0.875rem;">Visit during business hours and wait in line</div>
                    </div>
                </label>
            </div>
            @error('pickup_option')
                <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
            @enderror
        </div>

        <!-- Appointment Details (shown only when appointment is selected) -->
        <div id="appointmentDetails" style="display: none; margin-bottom: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
            <h4 style="margin: 0 0 1rem 0; color: #1a202c; font-size: 1rem;">Appointment Details</h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1a202c;">Appointment Date</label>
                    <input type="date" name="appointment_date" id="appointmentDate" min="{{ date('Y-m-d', strtotime('+1 day')) }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
                    @error('appointment_date')
                        <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1a202c;">Preferred Time</label>
                    <select name="appointment_time" id="appointmentTime" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 6px;">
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
                    @error('appointment_time')
                        <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Terms & Conditions -->
        <div style="margin-top: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.75rem; color: #1a202c;">Terms & Conditions</h3>
            <ul style="color: #64748b; font-size: 0.875rem; list-style: none; padding-left: 0;">
                <li style="margin-bottom: 0.5rem;">✓ Digital card will be created immediately upon request</li>
                <li style="margin-bottom: 0.5rem;">✓ Card contains a 16-digit number, expiry date (month/year), and CVV for payments</li>
                <li style="margin-bottom: 0.5rem;">✓ Digital card can be used for online services and verification</li>
                <li>✓ Physical card pickup available at your scheduled appointment or anytime during business hours</li>
            </ul>
        </div>

        @error('error')
            <div style="background: #fee2e2; border-radius: 8px; padding: 1rem; margin-top: 1rem; border-left: 4px solid #ef4444; color: #991b1b;">
                {{ $message }}
            </div>
        @enderror

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">Submit Request</button>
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
                alert('Please select an appointment date.');
                return false;
            }
            if (!appointmentTime.value) {
                e.preventDefault();
                alert('Please select an appointment time.');
                return false;
            }
        }
    });
    });
</script>
@endpush
@endif
@endsection

