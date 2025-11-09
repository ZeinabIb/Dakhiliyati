@extends('admin.layout')

@section('title', 'View Role')
@section('subtitle', 'Role details and assigned users')

@section('content')
<div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem;">
    <a href="{{ route('admin.roles.index') }}" class="btn" style="background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Roles
    </a>
    <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-success" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
        </svg>
        Edit Role
    </a>
</div>

<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-title">Role Information</div>
    <div style="padding: 1.5rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
            <div>
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Role Name</label>
                <p style="font-size: 1.125rem; font-weight: 600; color: #1a202c;">{{ $role->name }}</p>
            </div>
            <div>
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Slug</label>
                <p style="font-size: 1.125rem; font-weight: 600; color: #6366f1; font-family: monospace;">{{ $role->slug }}</p>
            </div>
            <div>
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Users Count</label>
                <p style="font-size: 1.125rem; font-weight: 600; color: #1a202c;">{{ $role->users()->count() }} users</p>
            </div>
            <div>
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Created At</label>
                <p style="font-size: 1.125rem; font-weight: 600; color: #1a202c;">{{ $role->created_at->format('M d, Y') }}</p>
            </div>
        </div>
        
        @if($role->description)
            <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                <label style="display: block; font-weight: 600; color: #64748b; font-size: 0.875rem; margin-bottom: 0.5rem;">Description</label>
                <p style="color: #475569; line-height: 1.6;">{{ $role->description }}</p>
            </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-title">Users with this Role ({{ $users->total() }})</div>
    @if($users->count() > 0)
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td><strong style="color: #6366f1;">#{{ $user->id }}</strong></td>
                            <td><strong>{{ $user->name ?? 'N/A' }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->username ?? 'N/A' }}</td>
                            <td style="color: #64748b; font-size: 0.875rem;">{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <a href="{{ route('admin.users.citizens.show', $user) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <div style="padding: 1.5rem; border-top: 1px solid #e2e8f0;">
            {{ $users->links() }}
        </div>
    @else
        <div style="padding: 2rem; text-align: center; color: #64748b;">
            <p>No users assigned to this role yet.</p>
        </div>
    @endif
</div>
@endsection

