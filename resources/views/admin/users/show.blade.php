@extends('admin.layout')

@section('title', 'Citizen Details')
@section('subtitle', 'View and edit citizen information')

@section('content')
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('admin.users.citizens') }}" class="btn btn-secondary" style="margin-bottom: 1rem;">
        ← Back to Citizens
    </a>
    @if(request('edit'))
        <span style="display: inline-block; padding: 0.5rem 1rem; background: #fef3c7; color: #92400e; border-radius: 8px; font-size: 0.875rem; font-weight: 500; margin-left: 1rem;">Edit Mode</span>
    @endif
</div>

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
        <div class="card">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Front Side Info -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Front Side Information</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Name (الاسم)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Surname (الشهرة)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->surname ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Father's Name (اسم الأب)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->father_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Mother's Name (اسم الأم)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->mother_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Place of Birth (محل الولادة)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->place_of_birth ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date of Birth (تاريخ الولادة)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">ID Number (رقم الهوية)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->id_number ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Back Side Info -->
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Back Side Information</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Gender (الجنس)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->gender ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Marital Status (الوضع العائلي)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->marital_status ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Husband's Name (اسم الزوج)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->husband_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Registration Number (رقم السجل)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->registration_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Neighborhood (المحلة أو القرية)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->neighborhood ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Governorate (المحافظة)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->governorate ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">District (القضاء)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->district ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Date of Issue (تاريخ الإصدار)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->date_of_issue ? $user->date_of_issue->format('Y-m-d') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Blood Type (فئة الدم)</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $user->blood_type ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            @if($user->image)
                <div class="mt-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Face Image</h3>
                    <img src="{{ asset('storage/' . $user->image) }}" alt="Face" class="w-32 h-32 object-cover rounded-lg" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <p style="display:none;" class="text-sm text-gray-500">Image not found</p>
                </div>
            @else
                <div class="mt-6">
                    <p class="text-sm text-gray-500 dark:text-gray-400">No face image extracted</p>
                </div>
            @endif

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <a href="{{ route('admin.users.citizens') }}" class="btn btn-secondary">
                    Back
                </a>
                <a href="{{ route('admin.users.citizens.show', $user) }}?edit=1" class="btn btn-primary">
                    Edit
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
