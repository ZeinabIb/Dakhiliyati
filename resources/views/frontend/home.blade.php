@extends('frontend.layout')

@section('title', 'Home')

@section('content')
<div style="text-align: center; padding: 4rem 2rem;">
    <div style="max-width: 600px; margin: 0 auto;">
        <h1 style="font-size: 3rem; font-weight: 700; color: #1a202c; margin-bottom: 1rem;">
            Welcome to Dakhiliyati
        </h1>
        <p style="font-size: 1.25rem; color: #64748b; margin-bottom: 3rem;">
            Secure government services with face recognition authentication
        </p>
        
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('login') }}" class="btn btn-primary" style="padding: 1rem 2rem; font-size: 1rem;">
                Login
            </a>
            <a href="{{ route('auth.register') }}" class="btn btn-secondary" style="padding: 1rem 2rem; font-size: 1rem;">
                Register
            </a>
        </div>

        <div style="margin-top: 4rem; padding: 2rem; background: #f8fafc; border-radius: 16px;">
            <h2 style="font-size: 1.5rem; font-weight: 600; margin-bottom: 1rem; color: #1a202c;">
                Features
            </h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; text-align: left;">
                <div>
                    <div style="font-weight: 600; color: #2563eb; margin-bottom: 0.5rem;">🔐 Secure Authentication</div>
                    <div style="color: #64748b; font-size: 0.875rem;">Face recognition for secure login</div>
                </div>
                <div>
                    <div style="font-weight: 600; color: #2563eb; margin-bottom: 0.5rem;">📄 Document Requests</div>
                    <div style="color: #64748b; font-size: 0.875rem;">Request official documents online</div>
                </div>
                <div>
                    <div style="font-weight: 600; color: #2563eb; margin-bottom: 0.5rem;">💳 Digital Card</div>
                    <div style="color: #64748b; font-size: 0.875rem;">Manage your digital payment card</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

