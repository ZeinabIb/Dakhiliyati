@extends('frontend.layout')

@section('title', 'Digital Card Details')

@section('content')
<div class="card">
    <div class="card-title">Your Digital Card</div>
    
    <!-- Card Display -->
    <div class="digital-card" style="margin-bottom: 2rem;">
        <div class="card-header">
            <div class="card-logo">Dakhiliyati</div>
            <div class="card-chip"></div>
        </div>
        <div class="card-number">{{ $card->card_number }}</div>
        <div class="card-info" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem;">
            <div class="card-info-item">
                <div class="card-label">Card Holder</div>
                <div class="card-value">{{ auth()->user()->name ?? auth()->user()->username }}</div>
            </div>
            <div class="card-info-item">
                <div class="card-label">Balance</div>
                <div class="card-value">${{ number_format($card->amount, 2) }}</div>
            </div>
            <div class="card-info-item">
                <div class="card-label">Expiry Date</div>
                <div class="card-value">{{ $card->end_date ? $card->end_date->format('m/y') : 'N/A' }}</div>
            </div>
        </div>
    </div>

    <!-- Card Details -->
    <div style="background: #f8fafc; border-radius: 8px; padding: 1.5rem; margin-bottom: 2rem;">
        <h4 style="margin: 0 0 1rem 0; color: #1a202c;">Card Information</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Card Number</div>
                <div style="font-weight: 600; color: #1a202c; font-family: monospace;">{{ $card->card_number }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">CVV</div>
                <div style="font-weight: 600; color: #1a202c; font-family: monospace;">{{ $card->cvv }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Expiry Date</div>
                <div style="font-weight: 600; color: #1a202c;">{{ $card->end_date ? $card->end_date->format('F Y') : 'N/A' }}</div>
            </div>
            <div>
                <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.25rem;">Status</div>
                <div style="font-weight: 600; color: {{ $card->isFrozen() ? '#f59e0b' : '#10b981' }};">
                    @if($card->isFrozen())
                        🔒 Frozen
                    @else
                        ✓ Active
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Card Status Alert -->
    @if($card->isFrozen())
    <div style="background: #fef3c7; border-radius: 8px; padding: 1rem; margin-bottom: 2rem; border-left: 4px solid #f59e0b;">
        <div style="font-weight: 600; color: #92400e; margin-bottom: 0.25rem;">⚠️ Card is Frozen</div>
        <div style="color: #78350f; font-size: 0.875rem;">Your card is currently frozen and cannot be used for payments. Unfreeze it to resume using it.</div>
    </div>
    @endif

    <!-- Card Management Actions -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
        @if($card->isFrozen())
            <form method="POST" action="{{ route('frontend.digital-card.unfreeze') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn" style="width: 100%; background: #10b981; color: white; padding: 1rem; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;">
                    🔓 Unfreeze Card
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('frontend.digital-card.freeze') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn" style="width: 100%; background: #f59e0b; color: white; padding: 1rem; border-radius: 8px; border: none; font-weight: 600; cursor: pointer;" onclick="return confirm('Are you sure you want to freeze your card? You will not be able to use it for payments until you unfreeze it.')">
                    🔒 Freeze Card
                </button>
            </form>
        @endif
        
        <a href="{{ route('frontend.digital-card.request') }}" class="btn" style="width: 100%; background: #6366f1; color: white; padding: 1rem; border-radius: 8px; text-decoration: none; font-weight: 600; text-align: center; display: block;">
            ⚙️ Manage Card
        </a>
    </div>

    <!-- Security Notice -->
    <div style="background: #eff6ff; border-radius: 8px; padding: 1rem; margin-top: 2rem; border-left: 4px solid #3b82f6;">
        <div style="font-weight: 600; color: #1e40af; margin-bottom: 0.25rem;">🔒 Security Notice</div>
        <div style="color: #1e3a8a; font-size: 0.875rem;">Keep your CVV and card number secure. Do not share this information with anyone.</div>
    </div>
</div>
@endsection

