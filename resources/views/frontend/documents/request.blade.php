@extends('frontend.layout')

@section('title', __('common.request_a_document'))

@section('content')
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-title">{{ __('common.available_services') }}</div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
        <a href="{{ route('frontend.documents.criminal-record') }}" style="background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-decoration: none; color: inherit; transition: all 0.2s;">
            <div style="font-weight: 700; font-size: 1.125rem; margin-bottom: 0.5rem; color: #1a202c;">استخراج سجل عدلي</div>
            <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.75rem;">{{ __('common.criminal_record') }}</div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 600; color: #6366f1;">{{ __('common.fee') }}: $15.00</span>
                <span style="color: #64748b; font-size: 0.875rem;">→</span>
            </div>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-title">{{ __('common.request_a_document') }}</div>
    <form method="POST" action="{{ route('frontend.documents.store') }}">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <div>
                <label>{{ __('common.document_type') }}</label>
                <select name="document_type" required>
                    <option value="">{{ __('common.select_document_type') }}</option>
                    <option value="birth_certificate">{{ __('common.birth_certificate') }}</option>
                    <option value="marriage_certificate">{{ __('common.marriage_certificate') }}</option>
                    <option value="death_certificate">{{ __('common.death_certificate') }}</option>
                    <option value="id_copy">{{ __('common.id_copy') }}</option>
                    <option value="residence_certificate">{{ __('common.residence_certificate') }}</option>
                    <option value="other">{{ __('common.other') }}</option>
                </select>
            </div>
            <div>
                <label>{{ __('common.purpose') }}</label>
                <input type="text" name="purpose" placeholder="{{ __('common.purpose_of_request') }}" required>
            </div>
            <div>
                <label>{{ __('common.preferred_pickup_date') }}</label>
                <input type="date" name="preferred_date" required>
            </div>
            <div style="grid-column: 1 / -1;">
                <label>{{ __('common.additional_notes') }}</label>
                <textarea name="notes" rows="4" placeholder="{{ __('common.any_additional_information') }}"></textarea>
            </div>
        </div>

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">{{ __('common.submit_request') }}</button>
        </div>
    </form>
</div>
@endsection

