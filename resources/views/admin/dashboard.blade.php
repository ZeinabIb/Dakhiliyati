@extends('admin.layout')

@section('title', 'Dashboard')
@section('subtitle', 'Overview and quick actions')

@section('content')
<div class="stats-grid">
    <a href="{{ route('admin.id-reader') }}" class="stat-card purple" style="text-decoration: none; color: inherit;">
        <div class="stat-icon purple">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
            </svg>
        </div>
        <div class="stat-value">ID Reader</div>
        <div class="stat-label">Extract data from Lebanese ID cards</div>
    </a>

    <a href="{{ route('admin.users.citizens') }}" class="stat-card green" style="text-decoration: none; color: inherit;">
        <div class="stat-icon green">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
        </div>
        <div class="stat-value">{{ $citizensCount }}</div>
        <div class="stat-label">Registered Citizens</div>
    </a>
</div>

<div class="card">
    <div class="card-title">Quick Actions</div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        <a href="{{ route('admin.id-reader') }}" class="btn btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            New ID Scan
        </a>
        <a href="{{ route('admin.users.citizens') }}" class="btn btn-secondary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            View All Citizens
        </a>
        <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"></path>
            </svg>
            Document Requests
        </a>
        <a href="{{ route('admin.feedback.index') }}" class="btn btn-secondary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path>
            </svg>
            Feedback & Comments
        </a>
    </div>
</div>

<!-- Document Tracking Section -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <div class="card-title" style="margin: 0;">Workflow Requests</div>
        @auth
            @if(auth()->user()->position === 'administrative_officer')
                <a href="{{ route('admin.workflow.administrative-officer.index') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">View All</a>
            @elseif(auth()->user()->position === 'head_of_division')
                <a href="{{ route('admin.workflow.head-of-division.index') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">View All</a>
            @elseif(auth()->user()->position === 'secretary')
                <a href="{{ route('admin.workflow.secretary.index') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">View All</a>
            @else
                <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">View All</a>
            @endif
        @endauth
    </div>
    @auth
        @if(auth()->user()->position && $pendingWorkflowRequests > 0)
            <div style="background: #ede9fe; border-left: 4px solid #6366f1; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <div style="font-weight: 600; color: #6366f1; margin-bottom: 0.5rem;">
                    {{ $pendingWorkflowRequests }} Pending Request{{ $pendingWorkflowRequests > 1 ? 's' : '' }}
                </div>
                <div style="font-size: 0.875rem; color: #5b21b6;">
                    @if(auth()->user()->position === 'administrative_officer')
                        You have {{ $pendingWorkflowRequests }} request(s) waiting for review as Administrative Officer.
                    @elseif(auth()->user()->position === 'head_of_division')
                        You have {{ $pendingWorkflowRequests }} request(s) waiting for approval as Head of Division.
                    @elseif(auth()->user()->position === 'secretary')
                        You have {{ $pendingWorkflowRequests }} request(s) ready for finalization as Secretary.
                    @endif
                </div>
            </div>
            <div style="text-align: center;">
                @if(auth()->user()->position === 'administrative_officer')
                    <a href="{{ route('admin.workflow.administrative-officer.index') }}" class="btn btn-primary">Go to Administrative Officer Workflow</a>
                @elseif(auth()->user()->position === 'head_of_division')
                    <a href="{{ route('admin.workflow.head-of-division.index') }}" class="btn btn-primary">Go to Head of Division Workflow</a>
                @elseif(auth()->user()->position === 'secretary')
                    <a href="{{ route('admin.workflow.secretary.index') }}" class="btn btn-primary">Go to Secretary Workflow</a>
                @endif
            </div>
        @else
            <div style="color: #64748b; text-align: center; padding: 2rem;">
                @if(auth()->user()->position)
                    <p>No pending workflow requests</p>
                    <p style="font-size: 0.875rem; margin-top: 0.5rem;">
                        @if(auth()->user()->position === 'administrative_officer')
                            New document requests will appear in your workflow queue.
                        @elseif(auth()->user()->position === 'head_of_division')
                            Requests approved by Administrative Officers will appear here.
                        @elseif(auth()->user()->position === 'secretary')
                            Requests approved by Head of Division will appear here.
                        @else
                            Document requests from citizens will appear here.
                        @endif
                    </p>
                @else
                    <p>No document requests yet</p>
                    <p style="font-size: 0.875rem; margin-top: 0.5rem;">Document requests from citizens will appear here</p>
                @endif
            </div>
        @endif
    @endauth
</div>

<!-- Feedback Section -->
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <div class="card-title" style="margin: 0;">Recent Feedback & Comments</div>
        <a href="{{ route('admin.feedback.index') }}" class="btn btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem;">View All</a>
    </div>
    <div style="color: #64748b; text-align: center; padding: 2rem;">
        <p>No feedback yet</p>
        <p style="font-size: 0.875rem; margin-top: 0.5rem;">User feedback and comments will appear here</p>
    </div>
</div>
@endsection
