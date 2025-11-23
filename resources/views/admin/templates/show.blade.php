@extends('admin.layout')

@section('title', 'View Template')
@section('subtitle', 'Template details and preview')

@section('content')
<div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
    <a href="{{ route('admin.templates.index') }}" class="btn" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Templates
    </a>
    <a href="{{ route('admin.templates.edit', $template) }}" class="btn btn-success" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
        Edit Template
    </a>
</div>

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-title">Template Information</div>
    <div style="padding: 1.5rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div>
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Template Name</label>
                <p style="font-size: 1.125rem; font-weight: 600; color: #1a202c;">{{ $template->name }}</p>
            </div>
            <div>
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Type</label>
                <p style="font-size: 1.125rem; font-weight: 600; color: #6366f1;">{{ $template->type }}</p>
            </div>
            <div>
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Status</label>
                @if($template->is_active)
                    <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">Active</span>
                @else
                    <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">Inactive</span>
                @endif
            </div>
            <div>
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Created At</label>
                <p style="font-size: 1.125rem; font-weight: 600; color: #1a202c;">{{ $template->created_at ? $template->created_at->format('M d, Y') : 'N/A' }}</p>
            </div>
        </div>
        
        @if($template->description)
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Description</label>
                <p style="color: #475569; line-height: 1.6;">{{ $template->description }}</p>
            </div>
        @endif
        
        @if($template->image_path)
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Reference Image</label>
                <img src="{{ asset('storage/' . $template->image_path) }}" alt="Template Image" style="max-width: 100%; border-radius: 8px; border: 1px solid #e2e8f0;">
            </div>
        @endif
        
        @if($template->logo_path)
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Logo Image</label>
                <img src="{{ asset('storage/' . $template->logo_path) }}" alt="Logo" style="max-width: 200px; max-height: 200px; border-radius: 8px; border: 1px solid #e2e8f0; object-fit: contain;">
            </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-title">Template Preview</div>
    <div style="padding: 1.5rem;">
        <div style="border: 1px solid #e2e8f0; border-radius: 8px; padding: 2rem; background: white; min-height: 400px;">
            <style>
                {!! $template->css_content !!}
            </style>
            {!! $template->processed_html ?? $template->html_content !!}
        </div>
    </div>
</div>
@endsection

