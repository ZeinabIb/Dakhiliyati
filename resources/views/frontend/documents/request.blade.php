@extends('frontend.layout')

@section('title', 'Request Document')

@section('content')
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

