@extends('frontend.layout')

@section('title', __('common.digital_card_details'))

@section('content')
<div class="card">
    <div class="card-title">{{ __('common.your_digital_card') }}</div>
    
    <!-- Card Display -->
    <div class="digital-card" style="margin-bottom: 2rem;">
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

    <!-- Card Details -->
    <div style="background: #f8fafc; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;">
        <h4 style="margin: 0 0 1rem 0; color: #1a202c;">{{ __('common.card_information') }}</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">{{ __('common.card_number') }}</div>
                <div style="font-weight: 600; color: #1a202c; font-family: monospace;">{{ $card->card_number }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">{{ __('common.cvv') }}</div>
                <div style="font-weight: 600; color: #1a202c; font-family: monospace;">{{ $card->cvv }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">{{ __('common.expiry_date') }}</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $card->end_date ? $card->end_date->format('F Y') : 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">{{ __('common.status') }}</div>
                <div style="font-weight: 600; color: {{ $card->isFrozen() ? '#f59e0b' : '#10b981' }};">
                    @if($card->isFrozen())
                        🔒 {{ __('common.frozen') }}
                    @else
                        ✓ {{ __('common.active') }}
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Card Status Alert -->
    @if($card->isFrozen())
    <div style="background: #fef3c7; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; border-left: 4px solid #f59e0b;">
        <div style="font-weight: 600; color: #92400e; margin-bottom: 0.25rem;">⚠️ {{ __('common.card_is_frozen') }}</div>
        <div style="color: #78350f; font-size: 0.875rem;">{{ __('common.card_frozen_alert') }}</div>
    </div>
    @endif

    <!-- Card Management Actions -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        @if($card->isFrozen())
            <form method="POST" action="{{ route('frontend.digital-card.unfreeze') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn" style="width: 100%; background: #10b981; color: white; padding: 1rem; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
                    🔓 {{ __('common.unfreeze_card') }}
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('frontend.digital-card.freeze') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn" style="width: 100%; background: #f59e0b; color: white; padding: 1rem; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;" onclick="return confirm('{{ __('common.freeze_confirm') }}')">
                    🔒 {{ __('common.freeze_card') }}
                </button>
            </form>
        @endif
        
        <a href="{{ route('frontend.digital-card.request') }}" class="btn" style="width: 100%; background: #6366f1; color: white; padding: 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; text-align: center; display: block;">
            ⚙️ {{ __('common.manage_card') }}
        </a>
    </div>

    <!-- Security Notice -->
    <div style="background: #eff6ff; border-radius: 8px; padding: 1rem; margin-top: 2rem; border-left: 4px solid #3b82f6;">
        <div style="font-weight: 600; color: #1e40af; margin-bottom: 0.25rem;">🔒 {{ __('common.security_notice') }}</div>
        <div style="color: #1e3a8a; font-size: 0.875rem;">{{ __('common.security_message') }}</div>
    </div>
</div>
@endsection

