@extends('admin.layout')

@section('title', 'Document Templates')
@section('subtitle', 'Manage document templates')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div>
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">Document Templates</h2>
        <p style="color: #64748b; font-size: 0.9375rem;">Create and manage digital document templates</p>
    </div>
    <a href="{{ route('admin.templates.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Create Template
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom: 1.5rem;">
        {{ session('success') }}
    </div>
@endif

@if($templates->count() > 0)
    <div class="card">
        <div class="card-title">All Templates</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($templates as $template)
                        <tr>
                            <td><strong style="color: #6366f1;">#{{ $template->id }}</strong></td>
                            <td><strong>{{ $template->name }}</strong></td>
                            <td>
                                <span style="background: #ede9fe; color: #6366f1; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">
                                    {{ $template->type }}
                                </span>
                            </td>
                            <td style="color: #64748b; max-width: 300px;">
                                {{ $template->description ? Str::limit($template->description, 50) : 'No description' }}
                            </td>
                            <td>
                                @if($template->is_active)
                                    <span style="background: #d1fae5; color: #065f46; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">
                                        Active
                                    </span>
                                @else
                                    <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                            <td style="color: #64748b; font-size: 0.875rem;">{{ $template->created_at ? $template->created_at->format('M d, Y') : 'N/A' }}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="{{ route('admin.templates.show', $template) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">View</a>
                                    <a href="{{ route('admin.templates.edit', $template) }}" class="btn btn-success" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Edit</a>
                                    <form action="{{ route('admin.templates.destroy', $template) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this template?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div style="padding: 1.5rem; border-top: 1px solid #e2e8f0;">
            {{ $templates->links() }}
        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <svg style="width: 64px; height: 64px; color: #cbd5e1; margin: 0 auto 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 7.414V19a2 2 0 01-2 2z"></path>
        </svg>
        <h3 style="font-size: 1.25rem; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">No Templates Found</h3>
        <p style="color: #64748b; margin-bottom: 1.5rem;">Get started by creating your first document template.</p>
        <a href="{{ route('admin.templates.create') }}" class="btn btn-primary">Create Template</a>
    </div>
@endif
@endsection

