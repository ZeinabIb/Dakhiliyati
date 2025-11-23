@extends('admin.layout')

@section('title', 'Review Document Request')
@section('subtitle', 'Process Code: ' . $documentRequest->process_code)

@section('content')
<!-- Back Button -->
<div style="margin-bottom: 1.5rem;">
    <a href="{{ route('admin.workflow.administrative-officer.index') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; color: #6366f1; text-decoration: none; font-weight: 500; padding: 0.5rem 1rem; border: 1px solid #e5e7eb; border-radius: 8px; background: white; transition: all 0.2s;" onmouseover="this.style.backgroundColor='#f3f4f6'; this.style.borderColor='#d1d5db';" onmouseout="this.style.backgroundColor='white'; this.style.borderColor='#e5e7eb';">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Requests
    </a>
</div>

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
            <div>
                <label>Place of Birth</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ $documentRequest->user->place_of_birth ?? 'N/A' }}
                </div>
            </div>
            <div>
                <label>Governorate</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ $documentRequest->user->governorate ?? 'N/A' }}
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
                <label>Request Date</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ $documentRequest->created_at->format('Y-m-d H:i:s') }}
                </div>
            </div>
            <div>
                <label>Payment Status</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    <span style="background: #10b981; color: white; padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem;">
                        {{ ucfirst($documentRequest->payment_status) }}
                    </span>
                </div>
            </div>
            <div>
                <label>Payment Amount</label>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500;">
                    {{ number_format($documentRequest->payment_amount ?? 0, 2) }} LBP
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Criminal Records Check -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-title">Criminal Records Check</div>
    
    @if($isUnclaimed)
        <div style="background: #fef3c7; border: 1px solid #fbbf24; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                <svg style="width: 24px; height: 24px; color: #f59e0b;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <strong style="color: #92400e;">You need to claim this request first</strong>
            </div>
            <p style="color: #78350f; margin-bottom: 1rem;">Click the button below to claim this request. Once claimed, it will be removed from other officers' views.</p>
            <form method="POST" action="{{ route('admin.workflow.administrative-officer.claim', $documentRequest) }}">
                @csrf
                <button type="submit" class="btn btn-primary">
                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Claim This Request
                </button>
            </form>
        </div>
    @elseif($isApproved)
        <!-- Show approved request (read-only) -->
        <div style="background: #d1fae5; border: 1px solid #34d399; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                <svg style="width: 24px; height: 24px; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <strong style="color: #065f46;">✓ Approved by You</strong>
            </div>
            <p style="color: #047857; font-size: 0.875rem; margin-bottom: 1rem;">
                This request has been approved and forwarded to Head of Division. You can view the details below.
            </p>
            @if($adminStep && $adminStep->completed_at)
                <p style="color: #059669; font-size: 0.875rem;">
                    Approved on: {{ $adminStep->completed_at->format('Y-m-d H:i:s') }}
                </p>
            @endif
        </div>

        <!-- Show criminal records (read-only) -->
        <div style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: #374151;">Criminal Records Check</h3>
            
            @if($criminalRecords->isEmpty())
                <div style="background: #d1fae5; border: 1px solid #34d399; padding: 1.5rem; border-radius: 10px;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                        <svg style="width: 24px; height: 24px; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <strong style="color: #065f46;">No Criminal Records Found</strong>
                    </div>
                    <p style="color: #047857; font-size: 0.875rem;">This citizen has no criminal records in the database.</p>
                </div>
            @else
                <div style="background: #fee2e2; border: 1px solid #f87171; padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <svg style="width: 24px; height: 24px; color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <strong style="color: #991b1b;">Criminal Records Found ({{ $criminalRecords->count() }})</strong>
                    </div>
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
        </div>

        <!-- Show approval notes -->
        @if($adminStep && $adminStep->notes)
            <div class="card" style="margin-bottom: 1.5rem;">
                <div class="card-title">Your Approval Notes</div>
                <div style="padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-weight: 500; white-space: pre-wrap;">
                    {{ $adminStep->notes }}
                </div>
            </div>
        @endif

    @elseif($isClaimed)
        <div style="background: #fee2e2; border: 1px solid #f87171; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: center; gap: 0.75rem;">
                <svg style="width: 24px; height: 24px; color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <strong style="color: #991b1b;">This request has been claimed by another officer</strong>
            </div>
        </div>
    @elseif($isClaimedByMe)
        <!-- Show criminal records from database -->
        <div style="margin-bottom: 1.5rem;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 1rem; color: #374151;">Records Found in Database</h3>
            
            @if($criminalRecords->isEmpty())
                <div style="background: #d1fae5; border: 1px solid #34d399; padding: 1.5rem; border-radius: 10px;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                        <svg style="width: 24px; height: 24px; color: #10b981;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <strong style="color: #065f46;">No Criminal Records Found</strong>
                    </div>
                    <p style="color: #047857; font-size: 0.875rem;">This citizen has no criminal records in the database.</p>
                </div>
            @else
                <div style="background: #fee2e2; border: 1px solid #f87171; padding: 1.5rem; border-radius: 10px; margin-bottom: 1rem;">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem;">
                        <svg style="width: 24px; height: 24px; color: #ef4444;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <strong style="color: #991b1b;">Criminal Records Found ({{ $criminalRecords->count() }})</strong>
                    </div>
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
        </div>

        <!-- Approval Form -->
        <form method="POST" action="{{ route('admin.workflow.administrative-officer.approve', $documentRequest) }}" style="margin-top: 2rem;">
            @csrf
            
            <div style="background: #f8fafc; padding: 1.5rem; border-radius: 10px; margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 1rem; font-weight: 600;">
                    <input type="hidden" name="has_criminal_records" value="0">
                    <input type="checkbox" name="has_criminal_records" value="1" {{ $hasCriminalRecords ? 'checked' : '' }} style="width: 20px; height: 20px; cursor: pointer;">
                    <span>This citizen has criminal records</span>
                </label>
                <p style="font-size: 0.875rem; color: #64748b; margin-left: 2rem;">
                    Check this box if the citizen has criminal records. The system has already checked the database above.
                </p>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label for="notes">Notes (Optional)</label>
                <textarea name="notes" id="notes" rows="4" placeholder="Add any additional notes about this review..."></textarea>
            </div>

            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-success">
                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Approve & Forward to Head of Division
                </button>
                
                <button type="button" onclick="showReturnModal()" class="btn btn-secondary">
                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Return for Correction
                </button>
            </div>
        </form>
    @endif
</div>

<!-- Return Modal -->
<div id="returnModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: white; padding: 2rem; border-radius: 16px; max-width: 500px; width: 90%;">
        <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem;">Return Request for Correction</h3>
        <form method="POST" action="{{ route('admin.workflow.administrative-officer.return', $documentRequest) }}">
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

// Close modal when clicking outside
document.getElementById('returnModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideReturnModal();
    }
});
</script>
@endpush
@endsection

