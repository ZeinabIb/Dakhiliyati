@extends('frontend.layout')

@section('title', __('common.dashboard'))

@section('content')
<!-- Digital Card -->
@if($card)
<div class="digital-card">
    <div class="card-header">
        <div class="card-logo">Dakhiliyati</div>
        <div class="card-chip"></div>
    </div>
    <div class="card-number">{{ $card->card_number }}</div>
    <div class="card-info" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
        <div class="card-info-item">
            <div class="card-label">{{ __('common.card_holder') }}</div>
            <div class="card-value">{{ auth()->user()->name ?? auth()->user()->username }}</div>
        </div>
        <div class="card-info-item">
            <div class="card-label">{{ __('common.balance') }}</div>
            <div class="card-value">${{ number_format($card->amount, 2) }}</div>
        </div>
        <div class="card-info-item">
            <div class="card-label">{{ __('common.expiry_date') }}</div>
            <div class="card-value">{{ $card->end_date ? $card->end_date->format('m/y') : 'N/A' }}</div>
        </div>
    </div>
</div>
@else
<div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #f97316 100%); color: white; margin-bottom: 2rem;">
    <div style="text-align: center; padding: 2rem;">
        <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem;">{{ __('common.no_digital_card') }}</div>
        <div style="opacity: 0.9; margin-bottom: 1.5rem;">{{ __('common.request_card_message') }}</div>
        <a href="{{ route('frontend.digital-card.request') }}" class="btn" style="background: white; color: #f59e0b; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; display: inline-block;">
            {{ __('common.request_card') }}
        </a>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="card">
    <div class="card-title">{{ __('common.quick_actions') }}</div>
    <div class="quick-actions">
        <a href="{{ route('frontend.profile') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </div>
            <div class="action-label">{{ __('common.profile') }}</div>
        </a>
        <a href="{{ route('frontend.documents.request') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div class="action-label">{{ __('common.request_document') }}</div>
        </a>
        <a href="{{ route('frontend.documents.criminal-record') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <div class="action-label">{{ __('common.criminal_record') }}</div>
        </a>
        <a href="{{ route('frontend.documents.history') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="action-label">{{ __('common.document_history') }}</div>
        </a>
        <a href="{{ route('frontend.appointments.index') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
            </div>
            <div class="action-label">{{ __('common.schedule_appointment') }}</div>
        </a>
        <a href="{{ route('frontend.digital-card.request') }}" class="action-btn">
            <div class="action-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                </svg>
            </div>
            <div class="action-label">{{ __('common.digital_card') }}</div>
        </a>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <div class="card-title">{{ __('common.recent_activity') }}</div>
    @if(isset($recentRequests) && $recentRequests->count() > 0)
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            @foreach($recentRequests as $request)
                <div style="display: flex; align-items: start; gap: 1rem; padding: 1rem; background: #f8fafc; border-radius: 8px; border-left: 4px solid #6366f1;">
                    <div style="flex: 1;">
                        <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">
                            {{ __('common.you_submitted_request') }} {{ $request->template->name ?? __('common.request_document') }}
                        </div>
                        <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">
                            {{ __('common.process_code') }}: <span style="font-family: monospace; font-weight: 600; color: #6366f1;">{{ $request->process_code ?? 'N/A' }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 1rem; font-size: 0.875rem; color: #64748b;">
                            <span>
                                @if($request->status === 'pending')
                                    <span style="color: #f59e0b;">⏳ {{ __('common.pending') }}</span>
                                @elseif($request->status === 'completed' || $request->status === 'ready_for_collection')
                                    <span style="color: #10b981;">✓ {{ __('common.ready_for_collection') }}</span>
                                @elseif($request->status === 'rejected')
                                    <span style="color: #ef4444;">✗ {{ __('common.rejected') }}</span>
                                @else
                                    <span style="color: #6366f1;">🔄 {{ ucfirst(str_replace('_', ' ', $request->status)) }}</span>
                                @endif
                            </span>
                            <span>•</span>
                            <span>{{ $request->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <a href="{{ route('frontend.documents.show', $request) }}" style="color: #6366f1; text-decoration: none; font-size: 0.875rem; font-weight: 600;">
                        {{ __('common.view') }} →
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div style="color: #64748b; text-align: center; padding: 2rem;">
            {{ __('common.no_recent_activity') }}
        </div>
    @endif
</div>
@endsection


