@extends('admin.layout')

@section('title', 'Citizen Details')
@section('subtitle', 'View and edit citizen information')

@section('content')
<style>
    .detail-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        border: 1px solid #e2e8f0;
        margin-bottom: 1.5rem;
    }
    
    .detail-section-title {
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
    
    .detail-section-title svg {
        width: 20px;
        height: 20px;
        color: #6366f1;
    }
    
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.25rem;
    }
    
    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .detail-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .detail-value {
        font-size: 0.9375rem;
        font-weight: 500;
        color: #1a202c;
        padding: 0.5rem 0.75rem;
        background: #f8fafc;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
    }
    
    .auth-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    .auth-badge.active {
        background: #d1fae5;
        color: #065f46;
    }
    
    .auth-badge.inactive {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .auth-badge svg {
        width: 16px;
        height: 16px;
    }
    
    .image-preview {
        width: 120px;
        height: 120px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }
    
    .image-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    
    .image-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #475569;
    }
    
    .account-status {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .account-status.activated {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border: 1px solid #10b981;
    }
    
    .account-status.pending {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        border: 1px solid #ef4444;
    }
    
    .account-status-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .account-status.activated .account-status-icon {
        background: #10b981;
        color: white;
    }
    
    .account-status.pending .account-status-icon {
        background: #ef4444;
        color: white;
    }
    
    .profile-header {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        padding: 1.5rem;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 12px;
        color: white;
        margin-bottom: 1.5rem;
    }
    
    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 12px;
        object-fit: cover;
        border: 3px solid rgba(255, 255, 255, 0.3);
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    
    .profile-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 9px;
    }
    
    .profile-info h2 {
        font-size: 1.5rem;
        font-weight: 700;
        margin: 0 0 0.25rem 0;
    }
    
    .profile-info p {
        font-size: 0.875rem;
        opacity: 0.9;
        margin: 0;
    }
</style>

@if(session('success'))
    <div style="background: #10b981; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
        {{ session('success') }}
    </div>
@endif

<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('admin.users.citizens') }}" class="btn btn-secondary" style="margin-bottom: 1rem;">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 16px; height: 16px; display: inline-block; vertical-align: middle; margin-right: 0.5rem;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Citizens
    </a>
    @if(request('edit'))
        <span style="display: inline-block; padding: 0.5rem 1rem; background: #fef3c7; color: #92400e; border-radius: 8px; font-size: 0.875rem; font-weight: 500; margin-left: 1rem;">Edit Mode</span>
    @endif
</div>

@php
    $hasAuth = !empty($user->email) && !empty($user->username) && !empty($user->password) && !empty($user->face_image);
    $initials = strtoupper(substr($user->name ?? 'N', 0, 1) . substr($user->surname ?? 'A', 0, 1));
@endphp

    @if(request('edit'))
        <!-- Edit Form -->
        <form action="{{ route('admin.users.citizens.update', $user) }}" method="POST" class="card">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Front Side Fields -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Front Side Information</h3>
                    
                    <div>
                        <label>Name (الاسم)</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Surname (الشهرة)</label>
                        <input type="text" name="surname" value="{{ old('surname', $user->surname) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Father's Name (اسم الأب)</label>
                        <input type="text" name="father_name" value="{{ old('father_name', $user->father_name) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mother's Name (اسم الأم)</label>
                        <input type="text" name="mother_name" value="{{ old('mother_name', $user->mother_name) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Place of Birth (محل الولادة)</label>
                        <input type="text" name="place_of_birth" value="{{ old('place_of_birth', $user->place_of_birth) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date of Birth (تاريخ الولادة)</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ID Number (رقم الهوية)</label>
                        <input type="text" name="id_number" value="{{ old('id_number', $user->id_number) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>

                <!-- Back Side Fields -->
                <div class="space-y-4">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Back Side Information</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender (الجنس)</label>
                        <input type="text" name="gender" value="{{ old('gender', $user->gender) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Marital Status (الوضع العائلي)</label>
                        <input type="text" name="marital_status" value="{{ old('marital_status', $user->marital_status) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Husband's Name (اسم الزوج)</label>
                        <input type="text" name="husband_name" value="{{ old('husband_name', $user->husband_name) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Registration Number (رقم السجل)</label>
                        <input type="text" name="registration_number" value="{{ old('registration_number', $user->registration_number) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Neighborhood (المحلة أو القرية)</label>
                        <input type="text" name="neighborhood" value="{{ old('neighborhood', $user->neighborhood) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Governorate (المحافظة)</label>
                        <input type="text" name="governorate" value="{{ old('governorate', $user->governorate) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">District (القضاء)</label>
                        <input type="text" name="district" value="{{ old('district', $user->district) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date of Issue (تاريخ الإصدار)</label>
                        <input type="date" name="date_of_issue" value="{{ old('date_of_issue', $user->date_of_issue?->format('Y-m-d')) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Blood Type (فئة الدم)</label>
                        <input type="text" name="blood_type" value="{{ old('blood_type', $user->blood_type) }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    </div>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <a href="{{ route('admin.users.citizens.show', $user) }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Save Changes
                </button>
            </div>
        </form>
    @else
        <!-- View Mode -->
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                @if($user->face_image && file_exists(storage_path('app/public/' . $user->face_image)))
                    <img src="{{ asset('storage/' . $user->face_image) }}" alt="{{ $user->name }}">
                @elseif($user->image && file_exists(storage_path('app/public/' . $user->image)))
                    <img src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}">
                @else
                    {{ $initials }}
                @endif
            </div>
            <div class="profile-info">
                <h2>{{ $user->name ?? 'N/A' }} {{ $user->surname ?? '' }}</h2>
                <p>ID: {{ $user->id_number ?? 'N/A' }} • Citizen #{{ $user->id }}</p>
            </div>
        </div>

        <!-- Account Status -->
        @php
            // Check if values are auto-generated placeholders
            $hasAutoGeneratedEmail = $user->email && str_ends_with($user->email, '@dakhiliyati.local');
            $hasAutoGeneratedUsername = $user->username && (str_contains($user->username, $user->id_number ?? '') || str_starts_with($user->username, 'user_'));
            $hasRealAuth = $hasAuth && !$hasAutoGeneratedEmail && !$hasAutoGeneratedUsername;
        @endphp
        <div class="account-status {{ $hasRealAuth ? 'activated' : 'pending' }}">
            <div class="account-status-icon">
                @if($hasRealAuth)
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                @else
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                @endif
            </div>
            <div>
                <div style="font-weight: 700; font-size: 1rem; margin-bottom: 0.25rem;">
                    @if($hasRealAuth)
                        Account Activated
                    @else
                        Account Pending Setup
                    @endif
                </div>
                <div style="font-size: 0.875rem; opacity: 0.9;">
                    @if($hasRealAuth)
                        All authentication credentials are set. User can log in.
                    @else
                        @if($hasAutoGeneratedEmail || $hasAutoGeneratedUsername)
                            User has temporary auto-generated credentials from ID card scan. They need to complete registration to set their own email, username, password, and face image.
                        @else
                            User needs to complete registration with email, username, password, and face image.
                        @endif
                    @endif
                </div>
            </div>
        </div>

        <!-- Authentication Details -->
        <div class="detail-section">
            <div class="detail-section-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                Authentication Details
            </div>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">
                        @if($user->email)
                            {{ $user->email }}
                            @if(str_ends_with($user->email, '@dakhiliyati.local'))
                                <span style="color: #f59e0b; font-size: 0.75rem; margin-left: 0.5rem;">(Auto-generated)</span>
                            @endif
                        @else
                            <span style="color: #dc2626;">Not set</span>
                        @endif
                    </div>
                    <span class="auth-badge {{ (!empty($user->email) && !str_ends_with($user->email, '@dakhiliyati.local')) ? 'active' : 'inactive' }}">
                        @if(!empty($user->email) && !str_ends_with($user->email, '@dakhiliyati.local'))
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Set
                        @elseif(!empty($user->email) && str_ends_with($user->email, '@dakhiliyati.local'))
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Temporary
                        @else
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Not Set
                        @endif
                    </span>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Username</div>
                    <div class="detail-value">
                        @if($user->username)
                            {{ $user->username }}
                            @php
                                $isAutoGenerated = ($user->id_number && str_contains($user->username, $user->id_number)) || str_starts_with($user->username, 'user_');
                            @endphp
                            @if($isAutoGenerated)
                                <span style="color: #f59e0b; font-size: 0.75rem; margin-left: 0.5rem;">(Auto-generated)</span>
                            @endif
                        @else
                            <span style="color: #dc2626;">Not set</span>
                        @endif
                    </div>
                    <span class="auth-badge {{ (!empty($user->username) && !(($user->id_number && str_contains($user->username, $user->id_number)) || str_starts_with($user->username, 'user_'))) ? 'active' : 'inactive' }}">
                        @php
                            $isAutoGeneratedUsername = !empty($user->username) && (($user->id_number && str_contains($user->username, $user->id_number)) || str_starts_with($user->username, 'user_'));
                        @endphp
                        @if(!empty($user->username) && !$isAutoGeneratedUsername)
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Set
                        @elseif($isAutoGeneratedUsername)
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Temporary
                        @else
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Not Set
                        @endif
                    </span>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Password</div>
                    <div class="detail-value">
                        @if($user->password)
                            <span style="color: #059669;">••••••••</span>
                        @else
                            <span style="color: #dc2626;">Not set</span>
                        @endif
                    </div>
                    <span class="auth-badge {{ !empty($user->password) ? 'active' : 'inactive' }}">
                        @if(!empty($user->password))
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Set
                        @else
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Not Set
                        @endif
                    </span>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Face Image</div>
                    <div class="detail-value">
                        @if($user->face_image)
                            <span style="color: #059669;">Face image registered</span>
                        @else
                            <span style="color: #dc2626;">Not set</span>
                        @endif
                    </div>
                    <span class="auth-badge {{ !empty($user->face_image) ? 'active' : 'inactive' }}">
                        @if(!empty($user->face_image))
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Set
                        @else
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Not Set
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- ID Card Information -->
        <div class="detail-section">
            <div class="detail-section-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                </svg>
                ID Card Information
            </div>
            <div class="detail-grid">
                <!-- Front Side Info -->
                <div>
                    <h4 style="font-size: 0.875rem; font-weight: 700; color: #475569; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.05em;">Front Side</h4>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <div class="detail-item">
                            <div class="detail-label">Name (الاسم)</div>
                            <div class="detail-value">{{ $user->name ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Surname (الشهرة)</div>
                            <div class="detail-value">{{ $user->surname ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Father's Name (اسم الأب)</div>
                            <div class="detail-value">{{ $user->father_name ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Mother's Name (اسم الأم)</div>
                            <div class="detail-value">{{ $user->mother_name ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Place of Birth (محل الولادة)</div>
                            <div class="detail-value">{{ $user->place_of_birth ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Date of Birth (تاريخ الولادة)</div>
                            <div class="detail-value">{{ $user->date_of_birth ? $user->date_of_birth->format('M d, Y') : 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">ID Number (رقم الهوية)</div>
                            <div class="detail-value" style="background: #ede9fe; color: #6366f1; font-weight: 600;">{{ $user->id_number ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>

                <!-- Back Side Info -->
                <div>
                    <h4 style="font-size: 0.875rem; font-weight: 700; color: #475569; margin-bottom: 1rem; text-transform: uppercase; letter-spacing: 0.05em;">Back Side</h4>
                    <div style="display: flex; flex-direction: column; gap: 0.75rem;">
                        <div class="detail-item">
                            <div class="detail-label">Gender (الجنس)</div>
                            <div class="detail-value">{{ $user->gender ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Marital Status (الوضع العائلي)</div>
                            <div class="detail-value">{{ $user->marital_status ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Husband's Name (اسم الزوج)</div>
                            <div class="detail-value">{{ $user->husband_name ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Registration Number (رقم السجل)</div>
                            <div class="detail-value">{{ $user->registration_number ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Neighborhood (المحلة أو القرية)</div>
                            <div class="detail-value">{{ $user->neighborhood ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Governorate (المحافظة)</div>
                            <div class="detail-value">{{ $user->governorate ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">District (القضاء)</div>
                            <div class="detail-value">{{ $user->district ?? 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Date of Issue (تاريخ الإصدار)</div>
                            <div class="detail-value">{{ $user->date_of_issue ? $user->date_of_issue->format('M d, Y') : 'N/A' }}</div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Blood Type (فئة الدم)</div>
                            <div class="detail-value">{{ $user->blood_type ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Digital Card Section -->
        <div class="detail-section">
            <div class="detail-section-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
                Digital Card
            </div>
            @if($user->card)
                <div style="display: grid; gap: 1.5rem;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                        <div class="detail-item">
                            <div class="detail-label">Card Number</div>
                            <div class="detail-value" style="font-family: monospace; font-weight: 600; color: #6366f1;">
                                {{ $user->card->card_number }}
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Current Balance</div>
                            <div class="detail-value" style="font-weight: 700; font-size: 1.25rem; color: #10b981;">
                                ${{ number_format($user->card->amount, 2) }}
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Status</div>
                            <div class="detail-value">
                                @if($user->card->status === 'active')
                                    <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                        Active
                                    </span>
                                @elseif($user->card->status === 'frozen')
                                    <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                        Frozen
                                    </span>
                                @else
                                    <span style="background: #f3f4f6; color: #6b7280; padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                        {{ ucfirst($user->card->status ?? 'Active') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-label">Expiry Date</div>
                            <div class="detail-value">
                                {{ $user->card->end_date ? $user->card->end_date->format('M d, Y') : 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- Add Money Form -->
                    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1.5rem;">
                        <div style="font-weight: 600; margin-bottom: 1rem; color: #1a202c;">Add Money to Card</div>
                        <form action="{{ route('admin.cards.add-balance', $user->card) }}" method="POST" style="display: flex; gap: 1rem; align-items: flex-end;">
                            @csrf
                            <div style="flex: 1;">
                                <label style="display: block; font-size: 0.875rem; font-weight: 500; color: #475569; margin-bottom: 0.5rem;">Amount (USD)</label>
                                <input 
                                    type="number" 
                                    name="amount" 
                                    step="0.01" 
                                    min="0.01" 
                                    required 
                                    placeholder="Enter amount"
                                    style="width: 100%; padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 6px; font-size: 1rem;"
                                >
                            </div>
                            <button type="submit" class="btn btn-primary" style="padding: 0.75rem 1.5rem; white-space: nowrap;">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px; display: inline-block; margin-right: 0.5rem; vertical-align: middle;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Add Money
                            </button>
                        </form>
                        <p style="font-size: 0.75rem; color: #64748b; margin-top: 0.75rem;">
                            Note: In production, users would add money at a physical location. This is for testing/configuration purposes.
                        </p>
                    </div>
                </div>
            @else
                <div style="text-align: center; padding: 2rem; color: #64748b;">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 0.5rem; opacity: 0.5;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                    </svg>
                    <p style="font-size: 0.875rem; margin-bottom: 1rem;">This user does not have a digital card yet.</p>
                    <a href="{{ route('admin.cards.create') }}?user_id={{ $user->id }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                        Create Digital Card
                    </a>
                </div>
            @endif
        </div>

        <!-- Images Section -->
        <div class="detail-section">
            <div class="detail-section-title">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Images
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                @if($user->face_image && file_exists(storage_path('app/public/' . $user->face_image)))
                    <div class="image-container">
                        <img src="{{ asset('storage/' . $user->face_image) }}" alt="Face Image" class="image-preview" onerror="this.style.display='none';">
                        <div class="image-label">Face Image (Login)</div>
                    </div>
                @endif
                
                @if($user->image && file_exists(storage_path('app/public/' . $user->image)))
                    <div class="image-container">
                        <img src="{{ asset('storage/' . $user->image) }}" alt="ID Card Image" class="image-preview" onerror="this.style.display='none';">
                        <div class="image-label">ID Card Image</div>
                    </div>
                @endif
                
                @if(empty($user->face_image) && empty($user->image))
                    <div style="padding: 2rem; text-align: center; color: #64748b;">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 48px; height: 48px; margin: 0 auto 0.5rem; opacity: 0.5;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p style="font-size: 0.875rem;">No images available</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Actions -->
        <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
            <a href="{{ route('admin.users.citizens') }}" class="btn btn-secondary">
                Back
            </a>
            <a href="{{ route('admin.users.citizens.show', $user) }}?edit=1" class="btn btn-primary">
                Edit
            </a>
        </div>
    @endif
</div>
@endsection
