@extends('admin.layout')

@section('title', 'Edit Role')
@section('subtitle', 'Update role information')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div class="card-title" style="display: flex; align-items: center; gap: 0.75rem;">
        <svg style="width: 24px; height: 24px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
        Edit Role: {{ $role->name }}
    </div>
    
    <form action="{{ route('admin.roles.update', $role) }}" method="POST" style="padding: 1.5rem;">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1.5rem;">
            <label for="name" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                Role Name <span style="color: #ef4444;">*</span>
            </label>
            <input 
                type="text" 
                id="name" 
                name="name" 
                value="{{ old('name', $role->name) }}"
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
                The display name for this role
            </p>
        </div>
        
        <div style="margin-bottom: 1.5rem;">
            <label for="slug" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                Slug
            </label>
            <input 
                type="text" 
                id="slug" 
                value="{{ $role->slug }}"
                disabled
                style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; background: #f8fafc; color: #64748b; font-family: monospace;"
            >
            <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                The slug is automatically generated from the role name and cannot be changed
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
            >{{ old('description', $role->description) }}</textarea>
            @error('description')
                <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
            @enderror
            <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                Optional description of the role's purpose and permissions
            </p>
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">
                Update Role
            </button>
            <a href="{{ route('admin.roles.index') }}" class="btn" style="flex: 1; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

