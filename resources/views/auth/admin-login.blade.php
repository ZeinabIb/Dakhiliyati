@extends('auth.layout')

@section('title', 'Admin Login')
@section('header-title', 'Admin Portal')
@section('header-subtitle', 'Sign in to access the admin dashboard')

@section('content')
<form method="POST" action="{{ route('admin.login.store') }}" id="adminLoginForm">
    @csrf
    
    @if ($errors->any())
        <div class="error-message show" style="margin-bottom: 1.5rem;">
            <strong>Login failed:</strong>
            <ul style="margin-top: 0.5rem; padding-left: 1.25rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-group">
        <label for="username">Username *</label>
        <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username">
        <div class="error-message" id="username_error">
            @error('username') {{ $message }} @enderror
        </div>
    </div>

    <div class="form-group">
        <label for="password">Password *</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">
        <div class="error-message" id="password_error">
            @error('password') {{ $message }} @enderror
        </div>
    </div>

    <div class="form-group">
        <label style="display: flex; align-items: center; gap: 0.75rem; cursor: pointer;">
            <input type="checkbox" name="remember" id="remember" style="width: 18px; height: 18px; cursor: pointer; accent-color: #2563eb;">
            <span style="font-weight: 500; color: #475569;">Remember me for 30 days</span>
        </label>
    </div>

    <div class="submit-btn-wrapper">
        <button type="submit" class="btn btn-primary" id="submitBtn">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
            </svg>
            Sign In
        </button>
    </div>

    <div class="auth-footer">
        <p>Need help? <a href="mailto:support@dakhiliyati.com">Contact Support</a></p>
    </div>
</form>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('adminLoginForm');
    const submitBtn = document.getElementById('submitBtn');
    
    // Show error messages if they exist
    @if($errors->has('username'))
        document.getElementById('username_error').classList.add('show');
    @endif
    
    @if($errors->has('password'))
        document.getElementById('password_error').classList.add('show');
    @endif

    form.addEventListener('submit', function(e) {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;
        
        if (!username || !password) {
            e.preventDefault();
            return false;
        }
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<div class="spinner" style="width: 20px; height: 20px; border-width: 2px; margin: 0;"></div> Signing in...';
    });
});
</script>
@endpush
@endsection

