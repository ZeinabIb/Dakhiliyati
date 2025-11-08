@extends('frontend.layout')

@section('title', 'Profile')

@section('content')
<div class="card">
    <div class="card-title">My Profile</div>
    <form method="POST" action="{{ route('frontend.profile.update') }}">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem;">
            <div>
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Enter your full name">
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="Enter your email">
            </div>
            <div>
                <label>Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone">
            </div>
            <div>
                <label>Address</label>
                <input type="text" name="address" value="{{ old('address') }}" placeholder="Enter your address">
            </div>
        </div>

        <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end;">
            <button type="submit" class="btn btn-primary">Save Changes</button>
        </div>
    </form>
</div>
@endsection

