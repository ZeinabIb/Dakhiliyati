@extends('admin.layout')

@section('title', 'Create User')
@section('subtitle', 'Add a new user to the system')

@section('content')
<div class="card" style="max-width: 900px; margin: 0 auto;">
    <div class="card-title" style="display: flex; align-items: center; gap: 0.75rem;">
        <svg style="width: 24px; height: 24px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Create New User
    </div>
    
    <form action="{{ route('admin.users.store') }}" method="POST" style="padding: 1.5rem;">
        @csrf
        
        <!-- Basic Information Section -->
        <div style="margin-bottom: 2rem;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e2e8f0;">
                Basic Information
            </h3>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div>
                    <label for="name" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Full Name <span style="color: #ef4444;">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name') }}"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; transition: all 0.2s;"
                        placeholder="Enter full name"
                        onfocus="this.style.borderColor='#6366f1'; this.style.outline='none';"
                        onblur="this.style.borderColor='#e2e8f0';"
                    >
                    @error('name')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="email" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Email <span style="color: #ef4444;">*</span>
                    </label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; transition: all 0.2s;"
                        placeholder="user@example.com"
                        onfocus="this.style.borderColor='#6366f1'; this.style.outline='none';"
                        onblur="this.style.borderColor='#e2e8f0';"
                    >
                    @error('email')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="username" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Username
                    </label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        value="{{ old('username') }}"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; transition: all 0.2s;"
                        placeholder="username (optional)"
                        onfocus="this.style.borderColor='#6366f1'; this.style.outline='none';"
                        onblur="this.style.borderColor='#e2e8f0';"
                    >
                    @error('username')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
                <div>
                    <label for="password" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Password <span style="color: #ef4444;">*</span>
                    </label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        minlength="8"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; transition: all 0.2s;"
                        placeholder="Minimum 8 characters"
                        onfocus="this.style.borderColor='#6366f1'; this.style.outline='none';"
                        onblur="this.style.borderColor='#e2e8f0';"
                    >
                    @error('password')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label for="password_confirmation" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Confirm Password <span style="color: #ef4444;">*</span>
                    </label>
                    <input 
                        type="password" 
                        id="password_confirmation" 
                        name="password_confirmation" 
                        required
                        minlength="8"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; transition: all 0.2s;"
                        placeholder="Confirm password"
                        onfocus="this.style.borderColor='#6366f1'; this.style.outline='none';"
                        onblur="this.style.borderColor='#e2e8f0';"
                    >
                </div>
            </div>
        </div>
        
        <!-- Roles Section -->
        <div style="margin-bottom: 2rem;">
            <h3 style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e2e8f0;">
                Assign Roles <span style="color: #ef4444;">*</span>
            </h3>
            
            <div style="margin-bottom: 1rem;">
                <p style="color: #64748b; font-size: 0.875rem; margin-bottom: 1rem;">
                    Select one or more roles for this user by checking the boxes below.
                </p>
                
                <div id="roles-container" style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem; background: white; min-height: 200px; max-height: 400px; overflow-y: auto;">
                    @foreach($roles as $role)
                        <div class="role-item" data-role-id="{{ $role->id }}" style="display: flex; align-items: flex-start; gap: 0.75rem; padding: 1rem; margin-bottom: 0.5rem; border: 2px solid #e2e8f0; border-radius: 8px; cursor: pointer; transition: all 0.2s; background: #f8fafc;">
                            <input 
                                type="checkbox" 
                                name="roles[]" 
                                id="role_{{ $role->id }}"
                                value="{{ $role->id }}" 
                                {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}
                                style="width: 20px; height: 20px; margin-top: 2px; cursor: pointer; accent-color: #6366f1; flex-shrink: 0;"
                            >
                            <label for="role_{{ $role->id }}" style="flex: 1; cursor: pointer; margin: 0;">
                                <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem; font-size: 0.9375rem;">
                                    {{ $role->name }}
                                </div>
                                @if($role->description)
                                    <div style="color: #64748b; font-size: 0.875rem; line-height: 1.5;">
                                        {{ $role->description }}
                                    </div>
                                @endif
                            </label>
                        </div>
                    @endforeach
                </div>
                
                <input type="hidden" id="roles-validator" name="roles_validator" value="">
                
                @error('roles')
                    <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                @enderror
                @error('roles.*')
                    <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                @enderror
            </div>
            
            <div style="background: #f8fafc; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                <p style="color: #475569; font-size: 0.875rem; margin: 0;">
                    <strong>Selected:</strong> <span id="selected-roles-count" style="font-weight: 600; color: #6366f1;">0</span> role(s)
                </p>
            </div>
        </div>
        
        <!-- Optional ID Card Information Section (Collapsible) -->
        <div style="margin-bottom: 2rem;">
            <details style="cursor: pointer;">
                <summary style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding: 0.75rem; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; list-style: none;">
                    <span style="display: flex; align-items: center; gap: 0.5rem;">
                        <svg style="width: 20px; height: 20px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
                        </svg>
                        Optional: ID Card Information
                    </span>
                </summary>
                
                <div style="padding: 1.5rem; background: #f8fafc; border-radius: 8px; margin-top: 1rem;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                        <div>
                            <label for="surname" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Surname</label>
                            <input type="text" id="surname" name="surname" value="{{ old('surname') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                        </div>
                        <div>
                            <label for="father_name" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Father's Name</label>
                            <input type="text" id="father_name" name="father_name" value="{{ old('father_name') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                        </div>
                        <div>
                            <label for="mother_name" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Mother's Name</label>
                            <input type="text" id="mother_name" name="mother_name" value="{{ old('mother_name') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                        </div>
                        <div>
                            <label for="id_number" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">ID Number</label>
                            <input type="text" id="id_number" name="id_number" value="{{ old('id_number') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                            @error('id_number')
                                <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="date_of_birth" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                        </div>
                        <div>
                            <label for="place_of_birth" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Place of Birth</label>
                            <input type="text" id="place_of_birth" name="place_of_birth" value="{{ old('place_of_birth') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                        </div>
                        <div>
                            <label for="gender" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Gender</label>
                            <select id="gender" name="gender" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                                <option value="">Select...</option>
                                <option value="ذكر" {{ old('gender') == 'ذكر' ? 'selected' : '' }}>ذكر</option>
                                <option value="أنثى" {{ old('gender') == 'أنثى' ? 'selected' : '' }}>أنثى</option>
                            </select>
                        </div>
                        <div>
                            <label for="governorate" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">Governorate</label>
                            <input type="text" id="governorate" name="governorate" value="{{ old('governorate') }}" style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;">
                        </div>
                    </div>
                </div>
            </details>
        </div>
        
        <!-- Form Actions -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
            <button type="submit" class="btn btn-primary" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                Create User
            </button>
            <a href="{{ route('admin.users.index') }}" class="btn" style="flex: 1; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; text-align: center;">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
// Update role checkbox styling and count
function updateRoleCheckbox(checkbox) {
    const roleItem = checkbox.closest('.role-item');
    const selectedCount = document.querySelectorAll('input[name="roles[]"]:checked').length;
    
    if (checkbox.checked) {
        roleItem.style.borderColor = '#6366f1';
        roleItem.style.background = '#ede9fe';
    } else {
        roleItem.style.borderColor = '#e2e8f0';
        roleItem.style.background = '#f8fafc';
    }
    
    // Update selected count
    document.getElementById('selected-roles-count').textContent = selectedCount;
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Add click handler to role items
    document.querySelectorAll('.role-item').forEach(function(roleItem) {
        roleItem.addEventListener('click', function(e) {
            // Don't trigger if clicking directly on checkbox or label
            if (e.target.type === 'checkbox' || e.target.tagName === 'LABEL') {
                return;
            }
            const checkbox = roleItem.querySelector('input[type="checkbox"]');
            checkbox.checked = !checkbox.checked;
            updateRoleCheckbox(checkbox);
        });
        
        // Add hover effects
        roleItem.addEventListener('mouseenter', function() {
            const checkbox = roleItem.querySelector('input[type="checkbox"]');
            if (!checkbox.checked) {
                roleItem.style.borderColor = '#6366f1';
                roleItem.style.background = '#f1f5f9';
            }
        });
        
        roleItem.addEventListener('mouseleave', function() {
            const checkbox = roleItem.querySelector('input[type="checkbox"]');
            if (!checkbox.checked) {
                roleItem.style.borderColor = '#e2e8f0';
                roleItem.style.background = '#f8fafc';
            }
        });
    });
    
    // Add change handler to all checkboxes
    document.querySelectorAll('input[name="roles[]"]').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            updateRoleCheckbox(this);
        });
        // Update initial state
        updateRoleCheckbox(checkbox);
    });
    
    // Validate form submission
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const selectedRoles = document.querySelectorAll('input[name="roles[]"]:checked');
        if (selectedRoles.length === 0) {
            e.preventDefault();
            alert('Please select at least one role for the user.');
            return false;
        }
    });
});
</script>
@endsection

