@extends('admin.layout')

@section('title', 'Finalize Document')
@section('subtitle', 'Process Code: ' . $documentRequest->process_code)

@section('content')
@if(session('success'))
    <div style="background: #10b981; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
        <ul style="margin: 0; padding-left: 1.5rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-2" style="margin-bottom: 1.5rem;">
    <!-- Citizen Information -->
    <div class="card">
        <div class="card-title">Citizen Information</div>
        <div style="display: grid; gap: 1rem;">
            <div>
                <label>Full Name</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ $documentRequest->user->name }}
                </div>
            </div>
            <div>
                <label>ID Number</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ $documentRequest->user->id_number ?? 'N/A' }}
                </div>
            </div>
            <div>
                <label>Date of Birth</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ $documentRequest->user->date_of_birth ? $documentRequest->user->date_of_birth->format('Y-m-d') : 'N/A' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Request Information -->
    <div class="card">
        <div class="card-title">Request Information</div>
        <div style="display: grid; gap: 1rem;">
            <div>
                <label>Process Code</label>
                <div style="padding: 0.75rem; background: #ede9fe; border-radius: 8px; font-weight: 600; color: #6366f1;">
                    {{ $documentRequest->process_code }}
                </div>
            </div>
            <div>
                <label>Reference Number</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ $documentRequest->reference_number ?? 'Will be generated upon finalization' }}
                </div>
            </div>
            <div>
                <label>Request Date</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ $documentRequest->created_at->format('Y-m-d H:i:s') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Review Summary -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-title">Review Summary</div>
    @php
        $adminStep = $documentRequest->workflowSteps->where('step_name', 'administrative_officer')->first();
        $headStep = $documentRequest->workflowSteps->where('step_name', 'head_of_division')->first();
        
        // Get names of approvers
        $adminOfficerName = 'Pending';
        $headOfDivisionName = 'Pending';
        
        if ($adminStep && $adminStep->status === 'approved' && $adminStep->completedByUser) {
            $adminOfficerName = $adminStep->completedByUser->name;
        } elseif ($adminStep && $adminStep->status === 'in_progress' && $adminStep->assignedToUser) {
            $adminOfficerName = $adminStep->assignedToUser->name . ' (In Progress)';
        }
        
        if ($headStep && $headStep->status === 'approved' && $headStep->completedByUser) {
            $headOfDivisionName = $headStep->completedByUser->name;
        } elseif ($headStep && $headStep->status === 'in_progress' && $headStep->assignedToUser) {
            $headOfDivisionName = $headStep->assignedToUser->name . ' (In Progress)';
        }
    @endphp
    <div style="display: grid; gap: 1rem;">
        <div>
            <label>Administrative Officer</label>
            <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                {{ $adminOfficerName }}
            </div>
        </div>
        <div>
            <label>Head of Division</label>
            <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                {{ $headOfDivisionName }}
            </div>
        </div>
        <div>
            <label>Criminal Records Status</label>
            <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                @if($criminalRecords->isNotEmpty())
                    <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem;">
                        Has Criminal Records ({{ $criminalRecords->count() }})
                    </span>
                @else
                    <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem;">
                        No Criminal Records
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

@if($criminalRecords->isNotEmpty())
    <!-- Criminal Records Details -->
    <div class="card" style="margin-bottom: 1.5rem;">
        <div class="card-title">Criminal Records Details</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Judgment Date</th>
                        <th>Court Name</th>
                        <th>Crime Type & Sentence</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criminalRecords as $record)
                        <tr>
                            <td>{{ $record->judgment_date->format('Y-m-d') }}</td>
                            <td>{{ $record->court_name }}</td>
                            <td>{{ $record->crime_type_and_sentence }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<!-- Finalization Form -->
<div class="card">
    <div class="card-title">Finalize Document</div>
    <div style="background: #dbeafe; border: 1px solid #60a5fa; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
            <svg style="width: 24px; height: 24px; color: #3b82f6;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <strong style="color: #1e40af;">Ready for Finalization</strong>
        </div>
        <p style="color: #1e3a8a; font-size: 0.875rem;">This document has been approved by all required parties. You can now finalize it and mark it as ready for collection.</p>
    </div>

    <form method="POST" action="{{ route('admin.workflow.secretary.finalize', $documentRequest) }}" id="finalizeForm">
        @csrf
        
        <div style="margin-bottom: 1.5rem;">
            <label for="notes">Final Notes (Optional)</label>
            <textarea name="notes" id="notes" rows="4" placeholder="Add any final notes about this document..."></textarea>
        </div>

        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="{{ route('admin.workflow.secretary.view-document', $documentRequest) }}" target="_blank" class="btn" style="background: #3b82f6; color: white; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                View Document
            </a>
            
            <button type="submit" class="btn btn-success">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Finalize & Mark Ready for Collection
            </button>
            
            <button type="button" onclick="showReturnModal()" class="btn btn-secondary">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Return for Correction
            </button>
        </div>
    </form>
</div>

<!-- Return Modal -->
<div id="returnModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; padding: 2rem; border-radius: 16px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem;">Return Request for Correction</h3>
        <form method="POST" action="{{ route('admin.workflow.secretary.return', $documentRequest) }}">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label for="reason">Reason for Return *</label>
                <textarea name="reason" id="reason" rows="4" required placeholder="Explain why this request needs to be returned..."></textarea>
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="hideReturnModal()" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-danger">Return Request</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showReturnModal() {
    document.getElementById('returnModal').style.display = 'flex';
}

function hideReturnModal() {
    document.getElementById('returnModal').style.display = 'none';
}

document.getElementById('returnModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideReturnModal();
    }
});
</script>
@endpush
@endsection

