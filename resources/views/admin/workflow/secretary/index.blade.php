@extends('admin.layout')

@section('title', 'Secretary - Pending Requests')
@section('subtitle', 'Finalize and generate documents')

@section('content')
<div class="card">
    <div class="card-title">Pending Requests</div>
    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1.5rem;">
        Showing requests that have been approved by both Administrative Officers and Head of Division, ready for finalization.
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
            <p style="font-size: 0.875rem; margin-top: 0.5rem;">No requests have been approved by Head of Division yet</p>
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $request)
                        <tr>
                            <td>
                                <strong style="color: #6366f1;">{{ $request->process_code }}</strong>
                            </td>
                            <td>{{ $request->user->name }}</td>
                            <td>{{ $request->user->id_number ?? 'N/A' }}</td>
                            <td>{{ $request->created_at->format('Y-m-d H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.workflow.secretary.show', $request) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                    Finalize Document
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<!-- Finalized Documents History -->
<div class="card" style="margin-top: 2rem;">
    <div class="card-title">Finalized Documents History</div>
    <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1.5rem;">
        Documents that have been finalized and are ready for collection.
    </p>
    
    @if($finalizedRequests->isEmpty())
        <div style="text-align: center; padding: 2rem; color: #64748b;">
            <svg style="width: 48px; height: 48px; margin: 0 auto 0.5rem; color: #cbd5e1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"></path>
            </svg>
            <p style="font-size: 0.875rem;">No finalized documents yet</p>
        </div>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Process Code</th>
                        <th>Citizen Name</th>
                        <th>ID Number</th>
                        <th>Reference Number</th>
                        <th>Finalized Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($finalizedRequests as $request)
                        @php
                            $secretaryStep = $request->workflowSteps->where('step_name', 'secretary')->first();
                        @endphp
                        <tr>
                            <td>
                                <strong style="color: #6366f1;">{{ $request->process_code }}</strong>
                            </td>
                            <td>{{ $request->user->name }}</td>
                            <td>{{ $request->user->id_number ?? 'N/A' }}</td>
                            <td>
                                @if($request->reference_number)
                                    <span style="color: #10b981; font-weight: 600;">{{ $request->reference_number }}</span>
                                @else
                                    <span style="color: #94a3b8;">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($secretaryStep && $secretaryStep->completed_at)
                                    {{ $secretaryStep->completed_at->format('Y-m-d H:i') }}
                                @else
                                    <span style="color: #94a3b8;">N/A</span>
                                @endif
                            </td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 0.5rem;">
                                    <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600;">
                                        ✓ Ready for Collection
                                    </span>
                                    <a href="{{ route('admin.workflow.secretary.print', $request) }}" target="_blank" style="background: #6366f1; color: white; padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem;">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                        </svg>
                                        Print
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

