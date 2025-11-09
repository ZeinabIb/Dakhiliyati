@extends('admin.layout')

@section('title', 'Roles')
@section('subtitle', 'Manage user roles and permissions')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div>
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">Roles Management</h2>
        <p style="color: #64748b; font-size: 0.9375rem;">Create and manage user roles for the system</p>
    </div>
    <a href="{{ route('admin.roles.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Add New Role
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom: 1.5rem;">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger" style="margin-bottom: 1.5rem;">
        {{ session('error') }}
    </div>
@endif

@if($roles->count() > 0)
    <div class="card">
        <div class="card-title">All Roles</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Users Count</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                        <tr>
                            <td><strong style="color: #6366f1;">#{{ $role->id }}</strong></td>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td>
                                <span style="background: #ede9fe; color: #6366f1; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem; font-family: monospace;">
                                    {{ $role->slug }}
                                </span>
                            </td>
                            <td style="color: #64748b; max-width: 300px;">
                                {{ $role->description ? Str::limit($role->description, 50) : 'No description' }}
                            </td>
                            <td>
                                <span style="background: #f1f5f9; color: #475569; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">
                                    {{ $role->users()->count() }}
                                </span>
                            </td>
                            <td style="color: #64748b; font-size: 0.875rem;">{{ $role->created_at->format('M d, Y') }}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">View</a>
                                    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-success" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Edit</a>
                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this role? This action cannot be undone.');">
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
            {{ $roles->links() }}
        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <svg style="width: 64px; height: 64px; color: #cbd5e1; margin: 0 auto 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h3 style="font-size: 1.25rem; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">No Roles Found</h3>
        <p style="color: #64748b; margin-bottom: 1.5rem;">Get started by creating your first role.</p>
        <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">Create Role</a>
    </div>
@endif
@endsection

