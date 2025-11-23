@extends('frontend.layout')

@section('title', 'Edit Family Member')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('frontend.family-members.index') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; color: #6366f1; text-decoration: none; font-weight: 600; margin-bottom: 1rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Family Members
    </a>
    <h1 style="font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">Edit Family Member</h1>
    <p style="color: #64748b;">Update your family member's information</p>
</div>

<div class="card">
    <div class="card-title">Family Member Information</div>
    <form method="POST" action="{{ route('frontend.family-members.update', $familyMember) }}">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <!-- Basic Information -->
            <div style="grid-column: 1 / -1;">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">Basic Information</h3>
            </div>
            
            <div>
                <label>Name (الاسم) *</label>
                <input type="text" name="name" value="{{ old('name', $familyMember->name) }}" required>
                @error('name')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Surname (الشهرة)</label>
                <input type="text" name="surname" value="{{ old('surname', $familyMember->surname) }}">
                @error('surname')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Relationship (العلاقة) *</label>
                <select name="relationship" required>
                    <option value="">Select relationship</option>
                    <option value="أخ" {{ old('relationship', $familyMember->relationship) == 'أخ' ? 'selected' : '' }}>أخ (Brother)</option>
                    <option value="أخت" {{ old('relationship', $familyMember->relationship) == 'أخت' ? 'selected' : '' }}>أخت (Sister)</option>
                    <option value="أب" {{ old('relationship', $familyMember->relationship) == 'أب' ? 'selected' : '' }}>أب (Father)</option>
                    <option value="أم" {{ old('relationship', $familyMember->relationship) == 'أم' ? 'selected' : '' }}>أم (Mother)</option>
                </select>
                <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">Only direct family members (brother, sister, father, mother) are allowed</div>
                @error('relationship')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>ID Number (رقم الهوية)</label>
                <input type="text" name="id_number" value="{{ old('id_number', $familyMember->id_number) }}" placeholder="e.g., 0044202695">
                @error('id_number')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Gender (الجنس)</label>
                <select name="gender">
                    <option value="">Select gender</option>
                    <option value="ذكر" {{ old('gender', $familyMember->gender) == 'ذكر' ? 'selected' : '' }}>ذكر (Male)</option>
                    <option value="أنثى" {{ old('gender', $familyMember->gender) == 'أنثى' ? 'selected' : '' }}>أنثى (Female)</option>
                </select>
                @error('gender')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Date of Birth (تاريخ الولادة)</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $familyMember->date_of_birth?->format('Y-m-d')) }}">
                @error('date_of_birth')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Family Information -->
            <div style="grid-column: 1 / -1; margin-top: 1rem;">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">Family Information</h3>
            </div>
            
            <div>
                <label>Father's Name (اسم الأب)</label>
                <input type="text" name="father_name" value="{{ old('father_name', $familyMember->father_name) }}">
                @error('father_name')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Mother's Name (اسم الأم)</label>
                <input type="text" name="mother_name" value="{{ old('mother_name', $familyMember->mother_name) }}">
                @error('mother_name')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Place of Birth (محل الولادة)</label>
                <input type="text" name="place_of_birth" value="{{ old('place_of_birth', $familyMember->place_of_birth) }}">
                @error('place_of_birth')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Marital Status (الوضع العائلي)</label>
                <select name="marital_status">
                    <option value="">Select status</option>
                    <option value="أعزب" {{ old('marital_status', $familyMember->marital_status) == 'أعزب' ? 'selected' : '' }}>أعزب (Single)</option>
                    <option value="عزباء" {{ old('marital_status', $familyMember->marital_status) == 'عزباء' ? 'selected' : '' }}>عزباء (Single - Female)</option>
                    <option value="متزوج" {{ old('marital_status', $familyMember->marital_status) == 'متزوج' ? 'selected' : '' }}>متزوج (Married)</option>
                    <option value="متزوجة" {{ old('marital_status', $familyMember->marital_status) == 'متزوجة' ? 'selected' : '' }}>متزوجة (Married - Female)</option>
                    <option value="مطلق" {{ old('marital_status', $familyMember->marital_status) == 'مطلق' ? 'selected' : '' }}>مطلق (Divorced)</option>
                    <option value="مطلقة" {{ old('marital_status', $familyMember->marital_status) == 'مطلقة' ? 'selected' : '' }}>مطلقة (Divorced - Female)</option>
                    <option value="أرمل" {{ old('marital_status', $familyMember->marital_status) == 'أرمل' ? 'selected' : '' }}>أرمل (Widowed)</option>
                    <option value="أرملة" {{ old('marital_status', $familyMember->marital_status) == 'أرملة' ? 'selected' : '' }}>أرملة (Widowed - Female)</option>
                </select>
                @error('marital_status')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Husband's Name (اسم الزوج)</label>
                <input type="text" name="husband_name" value="{{ old('husband_name', $familyMember->husband_name) }}">
                @error('husband_name')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Administrative Information -->
            <div style="grid-column: 1 / -1; margin-top: 1rem;">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">Administrative Information</h3>
            </div>
            
            <div>
                <label>Registration Number (رقم السجل)</label>
                <input type="text" name="registration_number" value="{{ old('registration_number', $familyMember->registration_number) }}">
                @error('registration_number')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Governorate (المحافظة)</label>
                <select name="governorate">
                    <option value="">Select governorate</option>
                    <option value="بيروت" {{ old('governorate', $familyMember->governorate) == 'بيروت' ? 'selected' : '' }}>بيروت</option>
                    <option value="جبل لبنان" {{ old('governorate', $familyMember->governorate) == 'جبل لبنان' ? 'selected' : '' }}>جبل لبنان</option>
                    <option value="الشمال" {{ old('governorate', $familyMember->governorate) == 'الشمال' ? 'selected' : '' }}>الشمال</option>
                    <option value="الجنوب" {{ old('governorate', $familyMember->governorate) == 'الجنوب' ? 'selected' : '' }}>الجنوب</option>
                    <option value="البقاع" {{ old('governorate', $familyMember->governorate) == 'البقاع' ? 'selected' : '' }}>البقاع</option>
                    <option value="النبطية" {{ old('governorate', $familyMember->governorate) == 'النبطية' ? 'selected' : '' }}>النبطية</option>
                </select>
                @error('governorate')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>District (القضاء)</label>
                <input type="text" name="district" value="{{ old('district', $familyMember->district) }}">
                @error('district')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Neighborhood (المحلة أو القرية)</label>
                <input type="text" name="neighborhood" value="{{ old('neighborhood', $familyMember->neighborhood) }}">
                @error('neighborhood')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Date of Issue (تاريخ الإصدار)</label>
                <input type="date" name="date_of_issue" value="{{ old('date_of_issue', $familyMember->date_of_issue?->format('Y-m-d')) }}">
                @error('date_of_issue')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Blood Type (فئة الدم)</label>
                <select name="blood_type">
                    <option value="">Select blood type</option>
                    <option value="A+" {{ old('blood_type', $familyMember->blood_type) == 'A+' ? 'selected' : '' }}>A+</option>
                    <option value="A-" {{ old('blood_type', $familyMember->blood_type) == 'A-' ? 'selected' : '' }}>A-</option>
                    <option value="B+" {{ old('blood_type', $familyMember->blood_type) == 'B+' ? 'selected' : '' }}>B+</option>
                    <option value="B-" {{ old('blood_type', $familyMember->blood_type) == 'B-' ? 'selected' : '' }}>B-</option>
                    <option value="AB+" {{ old('blood_type', $familyMember->blood_type) == 'AB+' ? 'selected' : '' }}>AB+</option>
                    <option value="AB-" {{ old('blood_type', $familyMember->blood_type) == 'AB-' ? 'selected' : '' }}>AB-</option>
                    <option value="O+" {{ old('blood_type', $familyMember->blood_type) == 'O+' ? 'selected' : '' }}>O+</option>
                    <option value="O-" {{ old('blood_type', $familyMember->blood_type) == 'O-' ? 'selected' : '' }}>O-</option>
                </select>
                @error('blood_type')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="grid-column: 1 / -1;">
                <label>Notes (ملاحظات)</label>
                <textarea name="notes" rows="3" placeholder="Any additional information about this family member...">{{ old('notes', $familyMember->notes) }}</textarea>
                @error('notes')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 1rem;">
            <a href="{{ route('frontend.family-members.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Family Member</button>
        </div>
    </form>
</div>
@endsection

