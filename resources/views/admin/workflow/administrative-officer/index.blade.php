@extends('admin.layout')

@section('title', 'Administrative Officer - Pending Requests')
@section('subtitle', 'Review and process document requests')

@section('content')
<div class="card">
    <div class="card-title">Requests & Approved Documents</div>
    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1.5rem;">
        View available requests to claim, requests you're processing, and documents you've approved.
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
            <p style="font-size: 0.875rem; margin-top: 0.5rem;">All requests have been processed</p>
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
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                        @php
                            $currentStep = $request->workflowSteps->where('step_name', 'administrative_officer')->first();
                            $isApproved = $currentStep && $currentStep->status === 'approved' && $currentStep->completed_by_user_id == Auth::id();
                            $isClaimed = $currentStep && $currentStep->assigned_to_user_id;
                            $isClaimedByMe = $currentStep && $currentStep->assigned_to_user_id == Auth::id();
                            $isUnclaimed = $currentStep && !$currentStep->assigned_to_user_id && $currentStep->status === 'pending';
                        @endphp
                        <tr>
                            <td>
                                <strong style="color: #6366f1;">{{ $request->process_code }}</strong>
                            </td>
                            <td>{{ $request->user->name }}</td>
                            <td>{{ $request->user->id_number ?? 'N/A' }}</td>
                            <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                @if($isApproved)
                                    <span style="background: #d1fae5; color: #065f46; padding: 0.375rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                        ✓ Approved by You
                                    </span>
                                @elseif($isUnclaimed)
                                    <span style="background: #fef3c7; color: #92400e; padding: 0.375rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                        Available
                                    </span>
                                @elseif($isClaimedByMe)
                                    <span style="background: #dbeafe; color: #1e40af; padding: 0.375rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                        Claimed by You
                                    </span>
                                @else
                                    <span style="background: #f3f4f6; color: #6b7280; padding: 0.375rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                        In Progress
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.workflow.administrative-officer.show', $request) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                    @if($isApproved)
                                        View Approved
                                    @elseif($isUnclaimed)
                                        Claim & Review
                                    @elseif($isClaimedByMe)
                                        Continue Review
                                    @else
                                        View Details
                                    @endif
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

