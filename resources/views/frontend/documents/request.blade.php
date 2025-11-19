@extends('frontend.layout')

@section('title', 'Request Document')

@section('content')
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-title">Available Services</div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
        <a href="{{ route('frontend.documents.criminal-record') }}" style="background: #f8fafc; border: 2px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; text-decoration: none; color: inherit; transition: all 0.2s;">
            <div style="font-weight: 700; font-size: 1.125rem; margin-bottom: 0.5rem; color: #1a202c;">استخراج سجل عدلي</div>
            <div style="color: #64748b; font-size: 0.875rem; margin-bottom: 0.75rem;">Criminal Record Certificate</div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <span style="font-weight: 600; color: #6366f1;">Fee: $15.00</span>
                <span style="color: #64748b; font-size: 0.875rem;">→</span>
            </div>
        </a>
    </div>
</div>

<div class="card">
    <div class="card-title">Request a Document</div>
    <form method="POST" action="{{ route('frontend.documents.store') }}">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <div>
                <label>Document Type</label>
                <select name="document_type" required>
                    <option value="">Select document type</option>
                    <option value="birth_certificate">Birth Certificate</option>
                    <option value="marriage_certificate">Marriage Certificate</option>
                    <option value="death_certificate">Death Certificate</option>
                    <option value="id_copy">ID Copy</option>
                    <option value="residence_certificate">Residence Certificate</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div>
                <label>Purpose</label>
                <input type="text" name="purpose" placeholder="Purpose of request" required>
            </div>
            <div>
                <label>Preferred Pickup Date</label>
                <input type="date" name="preferred_date" required>
            </div>
            <div style="grid-column: 1 / -1;">
                <label>Additional Notes</label>
                <textarea name="notes" rows="4" placeholder="Any additional information..."></textarea>
            </div>
        </div>

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">Submit Request</button>
        </div>
    </form>
</div>
@endsection

