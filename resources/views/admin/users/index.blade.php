@extends('admin.layout')

@section('title', 'Users')
@section('subtitle', 'Manage all system users')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div>
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">Users Management</h2>
        <p style="color: #64748b; font-size: 0.9375rem;">Create and manage all system users</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Create New User
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success" style="margin-bottom: 1.5rem;">
        {{ session('success') }}
    </div>
@endif

@if($users->count() > 0)
    <div class="card">
        <div class="card-title">All Users</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Username</th>
                        <th>Roles</th>
                        <th>Created At</th>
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
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 0.5rem;">
                                    @forelse($user->roles as $role)
                                        <span style="background: #ede9fe; color: #6366f1; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.75rem;">
                                            {{ $role->name }}
                                        </span>
                                    @empty
                                        <span style="color: #64748b; font-size: 0.875rem;">No roles</span>
                                    @endforelse
                                </div>
                            </td>
                            <td style="color: #64748b; font-size: 0.875rem;">{{ $user->created_at->format('M d, Y') }}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="{{ route('admin.users.citizens.show', $user) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">View</a>
                                    <a href="{{ route('admin.users.citizens.show', $user) }}?edit=1" class="btn btn-success" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Edit</a>
                                    <form action="{{ route('admin.users.citizens.destroy', $user) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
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
            {{ $users->links() }}
        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <svg style="width: 64px; height: 64px; color: #cbd5e1; margin: 0 auto 1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        <h3 style="font-size: 1.25rem; font-weight: 600; color: #1a202c; margin-bottom: 0.5rem;">No Users Found</h3>
        <p style="color: #64748b; margin-bottom: 1.5rem;">Get started by creating your first user.</p>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Create User</a>
    </div>
@endif
@endsection

