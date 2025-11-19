@extends('frontend.layout')

@section('title', 'My Profile')

@section('content')
<style>
    .profile-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
    }
    
    .profile-section-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #1a202c;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .profile-section-title svg {
        width: 20px;
        height: 20px;
        color: #6366f1;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.25rem;
    }
    
    .info-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .info-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .info-value {
        font-size: 0.9375rem;
        font-weight: 500;
        color: #1a202c;
        padding: 0.5rem 0.75rem;
        background: #f8fafc;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }
    
    .info-value input,
    .info-value select {
        width: 100%;
        padding: 0.5rem 0.75rem;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        font-size: 0.9375rem;
        background: white;
    }
    
    .read-only {
        background: #f1f5f9;
        color: #64748b;
        cursor: not-allowed;
    }
</style>

@if(session('success'))
    <div style="background: #d1fae5; border-radius: 8px; padding: 1rem; margin-bottom: 1.5rem; border-left: 4px solid #10b981; color: #065f46;">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('frontend.profile.update') }}" id="profileForm">
    @csrf
    @method('PUT')
    
    <!-- Profile Photo Section -->
    <div class="profile-section">
        <div class="profile-section-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Profile Photo
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: start;">
            <div>
                @if($profilePhoto)
                    <div style="margin-bottom: 1rem;">
                        <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Current Profile Photo</div>
                        <img id="currentProfilePhoto" src="{{ $profilePhoto }}" alt="Profile Photo" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    </div>
                @else
                    <div style="background: #fef3c7; border-radius: 8px; padding: 1rem; margin-bottom: 1rem; border-left: 4px solid #f59e0b;">
                        <div style="color: #92400e; font-weight: 600;">No profile photo uploaded</div>
                    </div>
                @endif
                
                <div>
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #1a202c;">Upload New Profile Photo</label>
                    <input type="file" id="profilePhotoInput" accept="image/*" capture="user" style="display: none;">
                    <button type="button" id="uploadPhotoBtn" class="btn btn-secondary" style="margin-bottom: 1rem;">
                        📷 Upload Photo
                    </button>
                    <div id="photoPreview" style="display: none; margin-top: 1rem;">
                        <img id="previewImg" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #e2e8f0;">
                    </div>
                    <input type="hidden" name="profile_photo" id="profilePhotoBase64">
                    @error('profile_photo')
                        <div style="color: #ef4444; margin-top: 0.5rem; font-size: 0.875rem;">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            @if($faceImage)
            <div>
                <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Your Registered Face (for comparison)</div>
                <img src="{{ $faceImage }}" alt="Face Image" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 2px solid #e2e8f0;">
                <div style="margin-top: 0.5rem; font-size: 0.875rem; color: #64748b;">
                    Your uploaded profile photo will be compared with this image to verify your identity.
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Personal Information (Read-only from ID Card) -->
    <div class="profile-section">
        <div class="profile-section-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
            </svg>
            Personal Information (from ID Card)
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Name (الاسم)</div>
                <div class="info-value read-only">{{ $user->name ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Surname (الشهرة)</div>
                <div class="info-value read-only">{{ $user->surname ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Father's Name (اسم الأب)</div>
                <div class="info-value read-only">{{ $user->father_name ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Mother's Name (اسم الأم)</div>
                <div class="info-value read-only">{{ $user->mother_name ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Place of Birth (محل الولادة)</div>
                <div class="info-value read-only">{{ $user->place_of_birth ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Date of Birth (تاريخ الولادة)</div>
                <div class="info-value read-only">{{ $user->date_of_birth ? $user->date_of_birth->format('M d, Y') : 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">ID Number (رقم الهوية)</div>
                <div class="info-value read-only" style="background: #ede9fe; color: #6366f1; font-weight: 600;">{{ $user->id_number ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Gender (الجنس)</div>
                <div class="info-value read-only">{{ $user->gender ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Marital Status (الوضع العائلي)</div>
                <div class="info-value read-only">{{ $user->marital_status ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Husband's Name (اسم الزوج)</div>
                <div class="info-value read-only">{{ $user->husband_name ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Registration Number (رقم السجل)</div>
                <div class="info-value read-only">{{ $user->registration_number ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Blood Type (فئة الدم)</div>
                <div class="info-value read-only">{{ $user->blood_type ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <!-- Address Information (from ID Card - Read-only) -->
    <div class="profile-section">
        <div class="profile-section-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            Address Information (from ID Card)
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Neighborhood (المحلة أو القرية)</div>
                <div class="info-value read-only">{{ $user->neighborhood ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Governorate (المحافظة)</div>
                <div class="info-value read-only">{{ $user->governorate ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">District (القضاء)</div>
                <div class="info-value read-only">{{ $user->district ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Date of Issue (تاريخ الإصدار)</div>
                <div class="info-value read-only">{{ $user->date_of_issue ? $user->date_of_issue->format('M d, Y') : 'N/A' }}</div>
            </div>
        </div>
    </div>

    <!-- Residence Information (Editable) -->
    <div class="profile-section">
        <div class="profile-section-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            Current Residence Information
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Place of Residence</div>
                <div class="info-value">
                    <input type="text" name="place_of_residence" value="{{ old('place_of_residence', $user->place_of_residence) }}" placeholder="Enter place of residence">
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">Street</div>
                <div class="info-value">
                    <input type="text" name="street" value="{{ old('street', $user->street) }}" placeholder="Enter street name">
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">Building</div>
                <div class="info-value">
                    <input type="text" name="building" value="{{ old('building', $user->building) }}" placeholder="Enter building name/number">
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">City</div>
                <div class="info-value">
                    <input type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="Enter city">
                </div>
            </div>
            <div class="info-item">
                <div class="info-label">Country</div>
                <div class="info-value">
                    <select name="country">
                        <option value="Lebanon" {{ old('country', $user->country ?? 'Lebanon') == 'Lebanon' ? 'selected' : '' }}>Lebanon</option>
                        <option value="Other" {{ old('country', $user->country) == 'Other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Information -->
    <div class="profile-section">
        <div class="profile-section-title">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
            </svg>
            Account Information
        </div>
        
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Username</div>
                <div class="info-value read-only">{{ $user->username ?? 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Email</div>
                <div class="info-value read-only">{{ $user->email ?? 'N/A' }}</div>
            </div>
        </div>
    </div>

    <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const profilePhotoInput = document.getElementById('profilePhotoInput');
    const uploadPhotoBtn = document.getElementById('uploadPhotoBtn');
    const photoPreview = document.getElementById('photoPreview');
    const previewImg = document.getElementById('previewImg');
    const profilePhotoBase64 = document.getElementById('profilePhotoBase64');
    const form = document.getElementById('profileForm');

    // Handle photo upload
    uploadPhotoBtn.addEventListener('click', function() {
        profilePhotoInput.click();
    });

    profilePhotoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const base64 = e.target.result;
                previewImg.src = base64;
                profilePhotoBase64.value = base64;
                photoPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
});
</script>
@endpush
@endsection
