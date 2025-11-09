@extends('admin.layout')

@section('title', 'Edit Template')
@section('subtitle', 'Update template information')

@section('content')
<div class="card" style="max-width: 1200px; margin: 0 auto;">
    <div class="card-title" style="display: flex; align-items: center; gap: 0.75rem;">
        <svg style="width: 24px; height: 24px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
        Edit Template: {{ $template->name }}
    </div>
    
    <form action="{{ route('admin.templates.update', $template) }}" method="POST" enctype="multipart/form-data" style="padding: 1.5rem;">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
            <!-- Left Column: Template Info -->
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e2e8f0;">
                    Template Information
                </h3>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="name" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Template Name <span style="color: #ef4444;">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        value="{{ old('name', $template->name) }}"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                    >
                    @error('name')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="type" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Document Type <span style="color: #ef4444;">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="type" 
                        name="type" 
                        value="{{ old('type', $template->type) }}"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                    >
                    @error('type')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="description" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Description
                    </label>
                    <textarea 
                        id="description" 
                        name="description" 
                        rows="3"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem; resize: vertical;"
                    >{{ old('description', $template->description) }}</textarea>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="template_image" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Template Image (Reference)
                    </label>
                    @if($template->image_path)
                        <div style="margin-bottom: 0.5rem;">
                            <img src="{{ asset('storage/' . $template->image_path) }}" alt="Current Image" style="max-width: 200px; border-radius: 8px; border: 1px solid #e2e8f0;">
                            <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">Current image (upload new to replace)</p>
                        </div>
                    @endif
                    <input 
                        type="file" 
                        id="template_image" 
                        name="template_image" 
                        accept="image/*"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                        onchange="previewImage(this, 'preview-img')"
                    >
                    <div id="image-preview" style="margin-top: 1rem; display: none;">
                        <img id="preview-img" src="" alt="Preview" style="max-width: 200px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="logo_image" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Logo Image (For Template)
                    </label>
                    @if($template->logo_path)
                        <div style="margin-bottom: 0.5rem;">
                            <img src="{{ asset('storage/' . $template->logo_path) }}" alt="Current Logo" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #e2e8f0; object-fit: contain;">
                            <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">Current logo (upload new to replace)</p>
                        </div>
                    @endif
                    <input 
                        type="file" 
                        id="logo_image" 
                        name="logo_image" 
                        accept="image/*"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                        onchange="previewImage(this, 'logo-preview-img')"
                    >
                    <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                        Upload the official logo to be used in the document template
                    </p>
                    <div id="logo-preview" style="margin-top: 1rem; display: none;">
                        <img id="logo-preview-img" src="" alt="Logo Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #e2e8f0; object-fit: contain;">
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem;">
                    <div>
                        <label for="logo_width" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                            Logo Width (px)
                        </label>
                        <input 
                            type="number" 
                            id="logo_width" 
                            name="logo_width" 
                            value="{{ old('logo_width', $template->logo_width ?? 200) }}"
                            min="50"
                            max="1000"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                            placeholder="200"
                        >
                        <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                            Logo width in pixels (50-1000)
                        </p>
                    </div>
                    <div>
                        <label for="logo_max_height" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                            Logo Max Height (px)
                        </label>
                        <input 
                            type="number" 
                            id="logo_max_height" 
                            name="logo_max_height" 
                            value="{{ old('logo_max_height', $template->logo_max_height ?? 250) }}"
                            min="50"
                            max="1000"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                            placeholder="250"
                        >
                        <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                            Maximum logo height in pixels (50-1000)
                        </p>
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1"
                            {{ old('is_active', $template->is_active) ? 'checked' : '' }}
                            style="width: 20px; height: 20px; cursor: pointer;"
                        >
                        <span style="font-weight: 600; color: #1a202c;">Active Template</span>
                    </label>
                </div>
            </div>
            
            <!-- Right Column: HTML/CSS Editor -->
            <div>
                <h3 style="font-size: 1.125rem; font-weight: 600; color: #1a202c; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 2px solid #e2e8f0;">
                    Digital Template Code
                </h3>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="html_content" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        HTML Content <span style="color: #ef4444;">*</span>
                    </label>
                    <textarea 
                        id="html_content" 
                        name="html_content" 
                        rows="12"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; font-family: 'Courier New', monospace; resize: vertical;"
                    >{{ old('html_content', $template->html_content) }}</textarea>
                    @error('html_content')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="css_content" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        CSS Content (Optional)
                    </label>
                    <textarea 
                        id="css_content" 
                        name="css_content" 
                        rows="8"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; font-family: 'Courier New', monospace; resize: vertical;"
                    >{{ old('css_content', $template->css_content) }}</textarea>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="fields" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Template Fields (JSON) - Optional
                    </label>
                    <textarea 
                        id="fields" 
                        name="fields" 
                        rows="4"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.875rem; font-family: 'Courier New', monospace; resize: vertical;"
                    >{{ old('fields', $template->fields ? json_encode($template->fields, JSON_PRETTY_PRINT) : '') }}</textarea>
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
            <button type="submit" class="btn btn-primary" style="flex: 1;">
                Update Template
            </button>
            <a href="{{ route('admin.templates.index') }}" class="btn" style="flex: 1; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; text-align: center;">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
function previewImage(input, imgId) {
    const previewId = imgId === 'preview-img' ? 'image-preview' : 'logo-preview';
    const preview = document.getElementById(previewId);
    const img = document.getElementById(imgId);
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endsection

