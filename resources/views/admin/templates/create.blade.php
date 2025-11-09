@extends('admin.layout')

@section('title', 'Create Template')
@section('subtitle', 'Create a new document template from image')

@section('content')
<div class="card" style="max-width: 1200px; margin: 0 auto;">
    <div class="card-title" style="display: flex; align-items: center; gap: 0.75rem;">
        <svg style="width: 24px; height: 24px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Create Document Template
    </div>
    
    <form action="{{ route('admin.templates.store') }}" method="POST" enctype="multipart/form-data" style="padding: 1.5rem;">
        @csrf
        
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
                        value="{{ old('name') }}"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                        placeholder="e.g., Criminal Record Certificate"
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
                        value="{{ old('type') }}"
                        required
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                        placeholder="e.g., criminal_record, birth_certificate"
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
                        placeholder="Describe this template..."
                    >{{ old('description') }}</textarea>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="template_image" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Template Image (Reference)
                    </label>
                    <input 
                        type="file" 
                        id="template_image" 
                        name="template_image" 
                        accept="image/*"
                        style="width: 100%; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9375rem;"
                        onchange="previewImage(this, 'preview-img')"
                    >
                    <div id="image-preview" style="margin-top: 1rem; display: none;">
                        <img id="preview-img" src="" alt="Preview" style="max-width: 100%; border-radius: 8px; border: 1px solid #e2e8f0;">
                    </div>
                </div>
                
                <div style="margin-bottom: 1.5rem;">
                    <label for="logo_image" style="display: block; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">
                        Logo Image (For Template)
                    </label>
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
                            value="{{ old('logo_width', 200) }}"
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
                            value="{{ old('logo_max_height', 250) }}"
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
                        placeholder="Enter HTML template code here... Use {{variable_name}} for dynamic fields"
                    >{{ old('html_content') }}</textarea>
                    @error('html_content')
                        <p style="color: #ef4444; font-size: 0.875rem; margin-top: 0.5rem;">{{ $message }}</p>
                    @enderror
                    <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                        Use <code style="background: #f1f5f9; padding: 0.125rem 0.375rem; border-radius: 4px;">{{ '{{variable_name}}' }}</code> for dynamic fields
                    </p>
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
                        placeholder="Enter custom CSS styles here..."
                    >{{ old('css_content') }}</textarea>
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
                        placeholder='[{"name": "name", "label": "Name", "type": "text"}, {"name": "date", "label": "Date", "type": "date"}]'
                    >{{ old('fields') }}</textarea>
                    <p style="color: #64748b; font-size: 0.875rem; margin-top: 0.5rem;">
                        Define template fields as JSON array
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Form Actions -->
        <div style="display: flex; gap: 1rem; margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
            <button type="submit" class="btn btn-primary" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;">
                <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Create Template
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

