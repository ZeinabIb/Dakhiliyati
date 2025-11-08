@extends('frontend.layout')

@section('title', 'Dashboard')

@section('content')
<!-- Digital Card -->
<div class="digital-card">
    <div class="card-header">
        <div class="card-logo">Dakhiliyati</div>
        <div class="card-chip"></div>
    </div>
    <div class="card-number">1234 5678 9012 3456</div>
    <div class="card-info">
        <div class="card-info-item">
            <div class="card-label">Card Holder</div>
            <div class="card-value">Your Name</div>
        </div>
        <div class="card-info-item">
            <div class="card-label">Expiry Date</div>
            <div class="card-value">12/25</div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card">
    <div class="card-title">Quick Actions</div>
    <div class="quick-actions">
        <a href="{{ route('frontend.profile') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div class="action-label">Profile</div>
        </a>
        <a href="{{ route('frontend.documents.request') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div class="action-label">Request Document</div>
        </a>
        <a href="{{ route('frontend.documents.history') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="action-label">Document History</div>
        </a>
        <a href="{{ route('frontend.appointments.index') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="action-label">Schedule Appointment</div>
        </a>
        <a href="{{ route('frontend.digital-card.request') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
            </div>
            <div class="action-label">Digital Card</div>
        </a>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <div class="card-title">Recent Activity</div>
    <div style="color: #64748b; text-align: center; padding: 2rem;">
        No recent activity
    </div>
</div>
@endsection

