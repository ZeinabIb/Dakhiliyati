@extends('admin.layout')

@section('title', 'Create Role')
@section('subtitle', 'Add a new role to the system')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-title" style="display: flex; align-items: center; gap: 0.75rem;">
        <svg style="width: 24px; height: 24px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Create New Role
    </div>
    
    <form action="{{ route('admin.roles.store') }}" method="POST" style="padding: 1.5rem;">
        @csrf
        
        <div style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                Role Name <span style="color: #ef4444;">*</span>
            </label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name') }}"
                required
                style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; transition: all 0.2s;"
                placeholder="e.g., Manager, Editor, Moderator"
                onfocus="this.style.borderColor='#6366f1'; this.style.outline='none';"
                onblur="this.style.borderColor='#e2e8f0';"
            >
            @error('name')
                <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
            @enderror
            <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                The display name for this role (e.g., "Ministry of Interior", "Citizen", "Admin")
            </p>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label for="description" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                Description
            </label>
            <textarea 
                id="description" 
                name="description" 
                rows="4"
                style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; transition: all 0.2s; resize: vertical; font-family: inherit;"
                placeholder="Describe what this role is used for..."
                onfocus="this.style.borderColor='#6366f1'; this.style.outline='none';"
                onblur="this.style.borderColor='#e2e8f0';"
            >{{ old('description') }}</textarea>
            @error('description')
                <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
            @enderror
            <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                Optional description of the role's purpose and permissions
            </p>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">
                Create Role
            </button>
            <a href="{{ route('admin.roles.index') }}" class="btn" style="flex: 1; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

