@extends('admin.layout')

@section('title', 'Head of Division - Pending Requests')
@section('subtitle', 'Review and approve document requests')

@section('content')
<div class="card">
    <div class="card-title">Pending Requests</div>
    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1.5rem;">
        Showing requests that have been approved by Administrative Officers and are ready for your review.
    </p>
    
    @if(session('success'))
        <div style="background: #10b981; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    @if($requests->isEmpty())
        <div style="text-align: center; padding: 3rem; color: #64748b;">
            <svg style="width: 64px; height: 64px; margin: 0 auto 1rem; color: #cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"></path>
            </svg>
            <p style="font-size: 1.125rem; font-weight: 500;">No pending requests</p>
            <p style="font-size: 0.875rem; margin-top: 0.5rem;">No requests have been approved by Administrative Officers yet</p>
        </div>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Process Code</th>
                        <th>Citizen Name</th>
                        <th>ID Number</th>
                        <th>Request Date</th>
                        <th>Reviewed By</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                        @php
                            $adminStep = $request->workflowSteps->where('step_name', 'administrative_officer')->first();
                            $reviewedBy = 'Pending';
                            if ($adminStep && $adminStep->status === 'approved' && $adminStep->completedByUser) {
                                $reviewedBy = $adminStep->completedByUser->name;
                            } elseif ($adminStep && $adminStep->status === 'in_progress' && $adminStep->assignedToUser) {
                                $reviewedBy = $adminStep->assignedToUser->name . ' (In Progress)';
                            }
                        @endphp
                        <tr>
                            <td>
                                <strong style="color: #6366f1;">{{ $request->process_code }}</strong>
                            </td>
                            <td>{{ $request->user->name }}</td>
                            <td>{{ $request->user->id_number ?? 'N/A' }}</td>
                            <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                            <td>{{ $reviewedBy }}</td>
                            <td>
                                <a href="{{ route('admin.workflow.head-of-division.show', $request) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                    Review & Approve
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

