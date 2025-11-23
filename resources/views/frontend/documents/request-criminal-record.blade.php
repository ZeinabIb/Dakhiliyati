@extends('frontend.layout')

@section('title', __('common.request_document') . ' - ' . __('common.criminal_record'))

@section('content')
<div class="card">
    <div class="card-title">استخراج {{ __('common.criminal_record') }}</div>
    
    <!-- Instructions Section -->
    <div style="background: #f8fafc; border-radius: 12px; padding: 1.5rem; margin-bottom: 2rem; border-left: 4px solid #6366f1;">
        <h3 style="margin: 0 0 1rem 0; color: #1a202c; font-size: 1.25rem;">📋 Instructions & Information</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div>
                <div style="font-weight: 600; color: #64748b; margin-bottom: 0.5rem; font-size: 0.875rem;">Fee</div>
                <div style="font-size: 1.5rem; font-weight: 700; color: #6366f1;">${{ number_format($fee, 2) }} <span style="font-size: 0.875rem; color: #64748b;">{{ $instructions['currency'] }}</span></div>
            </div>
            <div>
                <div style="font-weight: 600; color: #64748b; margin-bottom: 0.5rem; font-size: 0.875rem;">Approximate Time</div>
                <div style="font-size: 1.125rem; font-weight: 600; color: #1a202c;">{{ $instructions['approximate_time'] }}</div>
            </div>
            <div style="grid-column: 1 / -1;">
                <div style="font-weight: 600; color: #64748b; margin-bottom: 0.5rem; font-size: 0.875rem;">Requirements</div>
                <ul style="margin: 0; padding-left: 1.5rem; color: #1a202c;">
                    @foreach($instructions['requirements'] as $requirement)
                        <li style="margin-bottom: 0.25rem;">{{ $requirement }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <!-- Request For Selection -->
    @if($familyMembers->count() > 0)
    <div style="background: #f8fafc; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem; border-left: 4px solid #6366f1;">
        <h4 style="margin: 0 0 1rem 0; color: #1a202c;">Request Document For</h4>
        <div style="margin-bottom: 1rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1a202c;">Select Person</label>
            <select name="family_member_id" id="familyMemberSelect" style="width: 100%; padding: 0.75rem; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 1rem;">
                <option value="">Myself ({{ $user->name }})</option>
                @foreach($familyMembers as $member)
                    <option value="{{ $member->id }}">{{ $member->full_name }} @if($member->relationship)({{ $member->relationship }})@endif</option>
                @endforeach
            </select>
        </div>
    </div>
    @endif

    <!-- User Information (Auto-filled) -->
    <div style="background: #f1f5f9; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;" id="personInfo">
        <h4 style="margin: 0 0 1rem 0; color: #1a202c;">Information (Auto-filled)</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Name</div>
                <div style="font-weight: 600; color: #1a202c;" id="infoName">{{ $user->name ?? 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Surname</div>
                <div style="font-weight: 600; color: #1a202c;" id="infoSurname">{{ $user->surname ?? 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">ID Number</div>
                <div style="font-weight: 600; color: #1a202c;" id="infoIdNumber">{{ $user->id_number ?? 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Governorate</div>
                <div style="font-weight: 600; color: #1a202c;" id="infoGovernorate">{{ $user->governorate ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <!-- Payment Card Balance -->
    @if($card)
        <div style="background: {{ $canPay['can_pay'] ? '#d1fae5' : '#fee2e2' }}; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; border-left: 4px solid {{ $canPay['can_pay'] ? '#10b981' : '#ef4444' }};">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Card Balance</div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: #1a202c;">${{ number_format($card->amount, 2) }}</div>
                </div>
                <div>
                    @if($canPay['can_pay'])
                        <span style="background: #10b981; color: white; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">✓ Sufficient Balance</span>
                    @else
                        <span style="background: #ef4444; color: white; padding: 0.5rem 1rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">✗ Insufficient Balance</span>
                    @endif
                </div>
            </div>
        </div>
    @else
        <div style="background: #fef3c7; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; border-left: 4px solid #f59e0b;">
            <div style="color: #92400e; font-weight: 600;">⚠️ You do not have a digital card. Please request one first.</div>
        </div>
    @endif

    <form method="POST" action="{{ route('frontend.documents.criminal-record.store') }}" id="criminalRecordForm">
        @csrf
        
        <!-- Profile Photo (Auto-used) -->
        <div style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1a202c;">Profile Photo</label>
            
            @if($savedPhoto)
                <div style="background: #d1fae5; border-radius: 8px; padding: 1.5rem; border-left: 4px solid #10b981;">
                    <div style="display: flex; gap: 1.5rem; align-items: center;">
                        <div>
                            <img src="{{ $savedPhoto }}" alt="Profile Photo" style="max-width: 150px; max-height: 150px; border-radius: 8px; border: 2px solid #10b981;">
                        </div>
                        <div style="flex: 1;">
                            <div style="font-weight: 700; color: #065f46; margin-bottom: 0.5rem; font-size: 1.125rem;">✓ We will use your profile photo</div>
                            <div style="color: #047857; font-size: 0.875rem;">
                                Your profile photo from your account will be automatically used for this document request. No need to upload a new photo.
                            </div>
                            <div style="margin-top: 0.75rem; padding: 0.75rem; background: white; border-radius: 6px; font-size: 0.875rem; color: #64748b;">
                                💡 To change your profile photo, please update it in your <a href="{{ route('frontend.profile') }}" style="color: #6366f1; font-weight: 600;">Profile Section</a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div style="background: #fee2e2; border-radius: 8px; padding: 1.5rem; border-left: 4px solid #ef4444;">
                    <div style="color: #991b1b; font-weight: 600; margin-bottom: 0.5rem;">⚠️ No profile photo found</div>
                    <div style="color: #991b1b; font-size: 0.875rem; margin-bottom: 1rem;">
                        Please upload a profile photo in your <a href="{{ route('frontend.profile') }}" style="color: #dc2626; font-weight: 600;">Profile Section</a> first.
                    </div>
                </div>
            @endif
        </div>

        <!-- Payment Type -->
        <div style="margin-bottom: 2rem;">
            <label style="display: block; margin-bottom: 0.75rem; font-weight: 600; color: #1a202c;">Payment Type</label>
            <div style="background: #f8fafc; border-radius: 8px; padding: 1rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="radio" name="payment_type" value="online" checked style="cursor: pointer;">
                    <span style="font-weight: 600; color: #1a202c;">Online Payment (Dakhiliyati Digital Card)</span>
                </label>
                <div style="margin-top: 0.5rem; padding-left: 1.5rem; color: #64748b; font-size: 0.875rem;">
                    Amount: ${{ number_format($fee, 2) }} will be deducted from your card balance
                </div>
            </div>
            @error('payment_type')
                <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
            @enderror
            @error('payment')
                <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
            @enderror
        </div>

        @error('error')
            <div style="background: #fee2e2; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; border-left: 4px solid #ef4444; color: #991b1b;">
                {{ $message }}
            </div>
        @enderror

        <!-- Submit Button -->
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 1rem;">
            <a href="{{ route('frontend.documents.request') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" {{ !$canPay['can_pay'] || !$card ? 'disabled' : '' }}>
                Submit Request & Pay ${{ number_format($fee, 2) }}
            </button>
        </div>
    </form>
</div>

@if($familyMembers->count() > 0)
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const familyMemberSelect = document.getElementById('familyMemberSelect');
    const familyMembers = @json($familyMembersData ?? []);
    const userData = {
        name: '{{ $user->name }}',
        surname: '{{ $user->surname ?? '' }}',
        id_number: '{{ $user->id_number ?? '' }}',
        governorate: '{{ $user->governorate ?? '' }}',
    };

    familyMemberSelect.addEventListener('change', function() {
        const selectedId = this.value;
        let selectedData = userData; // Default to user data

        if (selectedId) {
            const selectedMember = familyMembers.find(m => m.id == selectedId);
            if (selectedMember) {
                selectedData = selectedMember;
            }
        }

        // Update displayed information
        document.getElementById('infoName').textContent = selectedData.name || 'N/A';
        document.getElementById('infoSurname').textContent = selectedData.surname || 'N/A';
        document.getElementById('infoIdNumber').textContent = selectedData.id_number || 'N/A';
        document.getElementById('infoGovernorate').textContent = selectedData.governorate || 'N/A';
    });
});
</script>
@endpush
@endif
@endsection

