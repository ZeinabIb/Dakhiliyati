@extends('frontend.layout')

@section('title', 'Add Family Member')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('frontend.family-members.index') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; color: #6366f1; text-decoration: none; font-weight: 600; margin-bottom: 1rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Family Members
    </a>
    <h1 style="font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">Add Family Member</h1>
    <p style="color: #64748b;">Enter your family member's information to request documents on their behalf</p>
</div>

<div class="card">
    <div class="card-title">Family Member Information</div>
    <form method="POST" action="{{ route('frontend.family-members.store') }}">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <!-- Basic Information -->
            <div style="grid-column: 1 / -1;">
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">Basic Information</h3>
            </div>
            
            <div>
                <label>Name (الاسم) *</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
                @error('name')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Surname (الشهرة)</label>
                <input type="text" name="surname" value="{{ old('surname') }}">
                @error('surname')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Relationship (العلاقة) *</label>
                <select name="relationship" id="relationshipSelect" required>
                    <option value="">Select relationship</option>
                    <option value="أخ" {{ old('relationship') == 'أخ' ? 'selected' : '' }}>أخ (Brother)</option>
                    <option value="أخت" {{ old('relationship') == 'أخت' ? 'selected' : '' }}>أخت (Sister)</option>
                    <option value="أب" {{ old('relationship') == 'أب' ? 'selected' : '' }}>أب (Father)</option>
                    <option value="أم" {{ old('relationship') == 'أم' ? 'selected' : '' }}>أم (Mother)</option>
                </select>
                <div style="font-size: 0.75rem; color: #64748b; margin-top: 0.25rem;">Only direct family members (brother, sister, father, mother) are allowed</div>
                @error('relationship')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>ID Number (رقم الهوية) *</label>
                <div style="display: flex; gap: 0.5rem;">
                    <input type="text" name="id_number" id="idNumberInput" value="{{ old('id_number') }}" placeholder="e.g., 0044202695" required style="flex: 1;">
                    <button type="button" id="lookupBtn" class="btn btn-primary" style="white-space: nowrap;">
                        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        Verify & Load
                    </button>
                </div>
                <div id="lookupMessage" style="margin-top: 0.5rem; font-size: 0.875rem;"></div>
                @error('id_number')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Gender (الجنس)</label>
                <select name="gender">
                    <option value="">Select gender</option>
                    <option value="ذكر" {{ old('gender') == 'ذكر' ? 'selected' : '' }}>ذكر (Male)</option>
                    <option value="أنثى" {{ old('gender') == 'أنثى' ? 'selected' : '' }}>أنثى (Female)</option>
                </select>
                @error('gender')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Date of Birth (تاريخ الولادة)</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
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
                <input type="text" name="father_name" value="{{ old('father_name') }}">
                @error('father_name')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Mother's Name (اسم الأم)</label>
                <input type="text" name="mother_name" value="{{ old('mother_name') }}">
                @error('mother_name')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Place of Birth (محل الولادة)</label>
                <input type="text" name="place_of_birth" value="{{ old('place_of_birth') }}">
                @error('place_of_birth')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Marital Status (الوضع العائلي)</label>
                <select name="marital_status">
                    <option value="">Select status</option>
                    <option value="أعزب" {{ old('marital_status') == 'أعزب' ? 'selected' : '' }}>أعزب (Single)</option>
                    <option value="عزباء" {{ old('marital_status') == 'عزباء' ? 'selected' : '' }}>عزباء (Single - Female)</option>
                    <option value="متزوج" {{ old('marital_status') == 'متزوج' ? 'selected' : '' }}>متزوج (Married)</option>
                    <option value="متزوجة" {{ old('marital_status') == 'متزوجة' ? 'selected' : '' }}>متزوجة (Married - Female)</option>
                    <option value="مطلق" {{ old('marital_status') == 'مطلق' ? 'selected' : '' }}>مطلق (Divorced)</option>
                    <option value="مطلقة" {{ old('marital_status') == 'مطلقة' ? 'selected' : '' }}>مطلقة (Divorced - Female)</option>
                    <option value="أرمل" {{ old('marital_status') == 'أرمل' ? 'selected' : '' }}>أرمل (Widowed)</option>
                    <option value="أرملة" {{ old('marital_status') == 'أرملة' ? 'selected' : '' }}>أرملة (Widowed - Female)</option>
                </select>
                @error('marital_status')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Husband's Name (اسم الزوج)</label>
                <input type="text" name="husband_name" value="{{ old('husband_name') }}">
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
                <input type="text" name="registration_number" value="{{ old('registration_number') }}">
                @error('registration_number')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Governorate (المحافظة)</label>
                <select name="governorate">
                    <option value="">Select governorate</option>
                    <option value="بيروت" {{ old('governorate') == 'بيروت' ? 'selected' : '' }}>بيروت</option>
                    <option value="جبل لبنان" {{ old('governorate') == 'جبل لبنان' ? 'selected' : '' }}>جبل لبنان</option>
                    <option value="الشمال" {{ old('governorate') == 'الشمال' ? 'selected' : '' }}>الشمال</option>
                    <option value="الجنوب" {{ old('governorate') == 'الجنوب' ? 'selected' : '' }}>الجنوب</option>
                    <option value="البقاع" {{ old('governorate') == 'البقاع' ? 'selected' : '' }}>البقاع</option>
                    <option value="النبطية" {{ old('governorate') == 'النبطية' ? 'selected' : '' }}>النبطية</option>
                </select>
                @error('governorate')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>District (القضاء)</label>
                <input type="text" name="district" value="{{ old('district') }}">
                @error('district')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Neighborhood (المحلة أو القرية)</label>
                <input type="text" name="neighborhood" value="{{ old('neighborhood') }}">
                @error('neighborhood')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Date of Issue (تاريخ الإصدار)</label>
                <input type="date" name="date_of_issue" value="{{ old('date_of_issue') }}">
                @error('date_of_issue')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div>
                <label>Blood Type (فئة الدم)</label>
                <select name="blood_type">
                    <option value="">Select blood type</option>
                    <option value="A+" {{ old('blood_type') == 'A+' ? 'selected' : '' }}>A+</option>
                    <option value="A-" {{ old('blood_type') == 'A-' ? 'selected' : '' }}>A-</option>
                    <option value="B+" {{ old('blood_type') == 'B+' ? 'selected' : '' }}>B+</option>
                    <option value="B-" {{ old('blood_type') == 'B-' ? 'selected' : '' }}>B-</option>
                    <option value="AB+" {{ old('blood_type') == 'AB+' ? 'selected' : '' }}>AB+</option>
                    <option value="AB-" {{ old('blood_type') == 'AB-' ? 'selected' : '' }}>AB-</option>
                    <option value="O+" {{ old('blood_type') == 'O+' ? 'selected' : '' }}>O+</option>
                    <option value="O-" {{ old('blood_type') == 'O-' ? 'selected' : '' }}>O-</option>
                </select>
                @error('blood_type')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
            
            <div style="grid-column: 1 / -1;">
                <label>Notes (ملاحظات)</label>
                <textarea name="notes" rows="3" placeholder="Any additional information about this family member...">{{ old('notes') }}</textarea>
                @error('notes')
                    <div style="color: #ef4444; margin-top: 0.25rem; font-size: 0.875rem;">{{ $message }}</div>
                @enderror
            </div>
        </div>
        
        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; gap: 1rem;">
            <a href="{{ route('frontend.family-members.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" id="submitBtn">Add Family Member</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const idNumberInput = document.getElementById('idNumberInput');
    const relationshipSelect = document.getElementById('relationshipSelect');
    const lookupBtn = document.getElementById('lookupBtn');
    const lookupMessage = document.getElementById('lookupMessage');
    const form = document.querySelector('form');
    let isDataLoaded = false;

    // Disable form fields initially (except relationship and ID number)
    const formFields = {
        name: document.querySelector('input[name="name"]'),
        surname: document.querySelector('input[name="surname"]'),
        father_name: document.querySelector('input[name="father_name"]'),
        mother_name: document.querySelector('input[name="mother_name"]'),
        place_of_birth: document.querySelector('input[name="place_of_birth"]'),
        date_of_birth: document.querySelector('input[name="date_of_birth"]'),
        gender: document.querySelector('select[name="gender"]'),
        marital_status: document.querySelector('select[name="marital_status"]'),
        husband_name: document.querySelector('input[name="husband_name"]'),
        registration_number: document.querySelector('input[name="registration_number"]'),
        neighborhood: document.querySelector('input[name="neighborhood"]'),
        governorate: document.querySelector('select[name="governorate"]'),
        district: document.querySelector('input[name="district"]'),
        date_of_issue: document.querySelector('input[name="date_of_issue"]'),
        blood_type: document.querySelector('select[name="blood_type"]'),
    };

    function disableFields() {
        Object.values(formFields).forEach(field => {
            if (field) field.disabled = true;
        });
    }

    function enableFields() {
        Object.values(formFields).forEach(field => {
            if (field) field.disabled = false;
        });
    }

    function showMessage(message, type = 'info') {
        lookupMessage.textContent = message;
        lookupMessage.style.color = type === 'error' ? '#ef4444' : type === 'success' ? '#10b981' : '#64748b';
        lookupMessage.style.fontWeight = type === 'error' || type === 'success' ? '600' : '400';
    }

    function fillForm(data) {
        if (formFields.name) formFields.name.value = data.name || '';
        if (formFields.surname) formFields.surname.value = data.surname || '';
        if (formFields.father_name) formFields.father_name.value = data.father_name || '';
        if (formFields.mother_name) formFields.mother_name.value = data.mother_name || '';
        if (formFields.place_of_birth) formFields.place_of_birth.value = data.place_of_birth || '';
        if (formFields.date_of_birth) formFields.date_of_birth.value = data.date_of_birth || '';
        if (formFields.gender) formFields.gender.value = data.gender || '';
        if (formFields.marital_status) formFields.marital_status.value = data.marital_status || '';
        if (formFields.husband_name) formFields.husband_name.value = data.husband_name || '';
        if (formFields.registration_number) formFields.registration_number.value = data.registration_number || '';
        if (formFields.neighborhood) formFields.neighborhood.value = data.neighborhood || '';
        if (formFields.governorate) formFields.governorate.value = data.governorate || '';
        if (formFields.district) formFields.district.value = data.district || '';
        if (formFields.date_of_issue) formFields.date_of_issue.value = data.date_of_issue || '';
        if (formFields.blood_type) formFields.blood_type.value = data.blood_type || '';
        
        isDataLoaded = true;
        enableFields();
    }

    // Initially disable fields
    disableFields();

    lookupBtn.addEventListener('click', async function() {
        const idNumber = idNumberInput.value.trim();
        const relationship = relationshipSelect.value;

        if (!idNumber) {
            showMessage('Please enter an ID number.', 'error');
            return;
        }

        if (!relationship) {
            showMessage('Please select a relationship first.', 'error');
            return;
        }

        lookupBtn.disabled = true;
        lookupBtn.innerHTML = '<span style="display: inline-block; width: 16px; height: 16px; border: 2px solid currentColor; border-top-color: transparent; border-radius: 50%; animation: spin 0.6s linear infinite;"></span> Loading...';
        showMessage('Verifying relationship and loading data...', 'info');

        try {
            const response = await fetch('{{ route("frontend.family-members.lookup") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    id_number: idNumber,
                    relationship: relationship
                })
            });

            const result = await response.json();

            if (result.success) {
                showMessage('✓ Relationship verified! Data loaded successfully.', 'success');
                fillForm(result.data);
            } else {
                showMessage(result.message || 'Verification failed.', 'error');
                if (result.errors && result.errors.length > 0) {
                    const errorList = result.errors.join(', ');
                    showMessage(result.message + ' ' + errorList, 'error');
                }
                disableFields();
                isDataLoaded = false;
            }
        } catch (error) {
            showMessage('An error occurred. Please try again.', 'error');
            disableFields();
            isDataLoaded = false;
        } finally {
            lookupBtn.disabled = false;
            lookupBtn.innerHTML = '<svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg> Verify & Load';
        }
    });

    // Allow Enter key to trigger lookup
    idNumberInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && relationshipSelect.value) {
            e.preventDefault();
            lookupBtn.click();
        }
    });

    // Prevent form submission if data not loaded
    form.addEventListener('submit', function(e) {
        if (!isDataLoaded) {
            e.preventDefault();
            showMessage('Please verify and load the ID number first.', 'error');
            return false;
        }
    });
});
</script>
<style>
@keyframes spin {
    to { transform: rotate(360deg); }
}
</style>
@endpush
@endsection

