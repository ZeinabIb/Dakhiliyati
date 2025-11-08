@extends('frontend.layout')

@section('title', 'Request Digital Card')

@section('content')
<div class="card">
    <div class="card-title">Request Digital Dakhiliyati Card</div>
    <p style="color: #64748b; margin-bottom: 2rem;">Request your digital identity card that you can use for online services and verification.</p>
    
    <form method="POST" action="{{ route('frontend.digital-card.store') }}">
        @csrf
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <div>
                <label>Full Name (as on ID)</label>
                <input type="text" name="full_name" placeholder="Enter your full name" required>
            </div>
            <div>
                <label>ID Number</label>
                <input type="text" name="id_number" placeholder="Enter your ID number" required>
            </div>
            <div>
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>
            <div>
                <label>Phone Number</label>
                <input type="text" name="phone" placeholder="Enter your phone number" required>
            </div>
        </div>

        <div style="margin-top: 2rem; padding: 1.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
            <h3 style="font-size: 1rem; font-weight: 600; margin-bottom: 0.75rem; color: #1a202c;">Terms & Conditions</h3>
            <ul style="color: #64748b; font-size: 0.875rem; list-style: none; padding-left: 0;">
                <li style="margin-bottom: 0.5rem;">✓ Digital card will be issued within 5-7 business days</li>
                <li style="margin-bottom: 0.5rem;">✓ You will receive an email notification when ready</li>
                <li style="margin-bottom: 0.5rem;">✓ Digital card can be used for online verification</li>
                <li>✓ Physical pickup available at your scheduled appointment</li>
            </ul>
        </div>

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">Submit Request</button>
        </div>
    </form>
</div>
@endsection

