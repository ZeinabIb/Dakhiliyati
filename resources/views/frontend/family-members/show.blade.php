@extends('frontend.layout')

@section('title', 'Family Member Details')

@section('content')
<div style="margin-bottom: 2rem;">
    <a href="{{ route('frontend.family-members.index') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; color: #6366f1; text-decoration: none; font-weight: 600; margin-bottom: 1rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
        Back to Family Members
    </a>
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <h1 style="font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">{{ $familyMember->full_name }}</h1>
            <p style="color: #64748b;">
                @if($familyMember->relationship)
                    {{ $familyMember->relationship }} • 
                @endif
                Family Member Details
            </p>
        </div>
        <div style="display: flex; gap: 0.75rem;">
            <a href="{{ route('frontend.family-members.edit', $familyMember) }}" class="btn btn-success">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit
            </a>
        </div>
    </div>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
    <!-- Basic Information -->
    <div class="card">
        <div class="card-title">Basic Information</div>
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Name (الاسم)</div>
                <div class="info-value">{{ $familyMember->name }}</div>
            </div>
            @if($familyMember->surname)
            <div class="info-item">
                <div class="info-label">Surname (الشهرة)</div>
                <div class="info-value">{{ $familyMember->surname }}</div>
            </div>
            @endif
            @if($familyMember->relationship)
            <div class="info-item">
                <div class="info-label">Relationship (العلاقة)</div>
                <div class="info-value">
                    <span style="background: #ede9fe; color: #6366f1; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">
                        {{ $familyMember->relationship }}
                    </span>
                </div>
            </div>
            @endif
            @if($familyMember->id_number)
            <div class="info-item">
                <div class="info-label">ID Number (رقم الهوية)</div>
                <div class="info-value">{{ $familyMember->id_number }}</div>
            </div>
            @endif
            @if($familyMember->gender)
            <div class="info-item">
                <div class="info-label">Gender (الجنس)</div>
                <div class="info-value">{{ $familyMember->gender }}</div>
            </div>
            @endif
            @if($familyMember->date_of_birth)
            <div class="info-item">
                <div class="info-label">Date of Birth (تاريخ الولادة)</div>
                <div class="info-value">{{ $familyMember->date_of_birth->format('M d, Y') }}</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Family Information -->
    <div class="card">
        <div class="card-title">Family Information</div>
        <div class="info-grid">
            @if($familyMember->father_name)
            <div class="info-item">
                <div class="info-label">Father's Name (اسم الأب)</div>
                <div class="info-value">{{ $familyMember->father_name }}</div>
            </div>
            @endif
            @if($familyMember->mother_name)
            <div class="info-item">
                <div class="info-label">Mother's Name (اسم الأم)</div>
                <div class="info-value">{{ $familyMember->mother_name }}</div>
            </div>
            @endif
            @if($familyMember->place_of_birth)
            <div class="info-item">
                <div class="info-label">Place of Birth (محل الولادة)</div>
                <div class="info-value">{{ $familyMember->place_of_birth }}</div>
            </div>
            @endif
            @if($familyMember->marital_status)
            <div class="info-item">
                <div class="info-label">Marital Status (الوضع العائلي)</div>
                <div class="info-value">{{ $familyMember->marital_status }}</div>
            </div>
            @endif
            @if($familyMember->husband_name)
            <div class="info-item">
                <div class="info-label">Husband's Name (اسم الزوج)</div>
                <div class="info-value">{{ $familyMember->husband_name }}</div>
            </div>
            @endif
        </div>
    </div>

    <!-- Administrative Information -->
    <div class="card">
        <div class="card-title">Administrative Information</div>
        <div class="info-grid">
            @if($familyMember->registration_number)
            <div class="info-item">
                <div class="info-label">Registration Number (رقم السجل)</div>
                <div class="info-value">{{ $familyMember->registration_number }}</div>
            </div>
            @endif
            @if($familyMember->governorate)
            <div class="info-item">
                <div class="info-label">Governorate (المحافظة)</div>
                <div class="info-value">{{ $familyMember->governorate }}</div>
            </div>
            @endif
            @if($familyMember->district)
            <div class="info-item">
                <div class="info-label">District (القضاء)</div>
                <div class="info-value">{{ $familyMember->district }}</div>
            </div>
            @endif
            @if($familyMember->neighborhood)
            <div class="info-item">
                <div class="info-label">Neighborhood (المحلة أو القرية)</div>
                <div class="info-value">{{ $familyMember->neighborhood }}</div>
            </div>
            @endif
            @if($familyMember->date_of_issue)
            <div class="info-item">
                <div class="info-label">Date of Issue (تاريخ الإصدار)</div>
                <div class="info-value">{{ $familyMember->date_of_issue->format('M d, Y') }}</div>
            </div>
            @endif
            @if($familyMember->blood_type)
            <div class="info-item">
                <div class="info-label">Blood Type (فئة الدم)</div>
                <div class="info-value">
                    <span style="background: #fee2e2; color: #dc2626; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">
                        {{ $familyMember->blood_type }}
                    </span>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@if($familyMember->notes)
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-title">Notes (ملاحظات)</div>
    <p style="color: #475569; line-height: 1.6;">{{ $familyMember->notes }}</p>
</div>
@endif

<div style="margin-top: 2rem; padding: 1.5rem; background: linear-gradient(135deg, #ede9fe, #ddd6fe); border-radius: 12px; border: 1px solid #c4b5fd;">
    <div style="display: flex; align-items: start; gap: 1rem;">
        <svg style="width: 24px; height: 24px; color: #6366f1; flex-shrink: 0; margin-top: 0.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <div>
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #6366f1; margin-bottom: 0.5rem;">Request Documents for This Family Member</h3>
            <p style="color: #6366f1; margin-bottom: 1rem;">You can request documents on behalf of this family member. When requesting a document, select this family member from the dropdown.</p>
            <a href="{{ route('frontend.documents.criminal-record') }}" class="btn btn-primary" style="background: #6366f1; border-color: #6366f1;">
                Request Document
            </a>
        </div>
    </div>
</div>
@endsection

