@extends('admin.layout')

@section('title', 'Citizens')
@section('subtitle', 'Manage registered citizens')

@section('content')
@if($citizens->count() > 0)
    <div class="card">
        <div class="card-title">Citizens List</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Surname</th>
                        <th>ID Number</th>
                        <th>Date of Birth</th>
                        <th>Governorate</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($citizens as $citizen)
                        <tr>
                            <td><strong style="color: #6366f1;">#{{ $citizen->id }}</strong></td>
                            <td><strong>{{ $citizen->name ?? 'N/A' }}</strong></td>
                            <td>{{ $citizen->surname ?? 'N/A' }}</td>
                            <td>
                                <span style="background: #ede9fe; color: #6366f1; padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 600; font-size: 0.875rem;">
                                    {{ $citizen->id_number ?? 'N/A' }}
                                </span>
                            </td>
                            <td>{{ $citizen->date_of_birth ? $citizen->date_of_birth->format('M d, Y') : 'N/A' }}</td>
                            <td>{{ $citizen->governorate ?? 'N/A' }}</td>
                            <td style="color: #64748b; font-size: 0.875rem;">{{ $citizen->created_at->format('M d, Y') }}</td>
                            <td>
                                <div style="display: flex; gap: 0.5rem;">
                                    <a href="{{ route('admin.users.citizens.show', $citizen) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">View</a>
                                    <a href="{{ route('admin.users.citizens.show', $citizen) }}?edit=1" class="btn btn-success" style="padding: 0.5rem 1rem; font-size: 0.75rem;">Edit</a>
                                    <form action="{{ route('admin.users.citizens.destroy', $citizen) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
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
        
        <div style="padding: 1.5rem; border-top: 1px solid #e2e8f0; margin-top: 1rem;">
            {{ $citizens->links() }}
        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 4rem 2rem;">
        <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, #ede9fe, #ddd6fe); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
            <svg style="width: 40px; height: 40px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
        </div>
        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">No citizens found</h3>
        <p style="color: #64748b; margin-bottom: 2rem;">Start by uploading ID cards using the ID Reader tool.</p>
        <a href="{{ route('admin.id-reader') }}" class="btn btn-primary">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Go to ID Reader
        </a>
    </div>
@endif
@endsection
