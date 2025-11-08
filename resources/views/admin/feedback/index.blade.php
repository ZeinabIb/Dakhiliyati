@extends('admin.layout')

@section('title', 'Feedback & Comments')
@section('subtitle', 'View and manage user feedback')

@section('content')
<div class="card">
    <div class="card-title">Feedback & Comments</div>
    
    @if(count($feedback) > 0)
        <div style="display: grid; gap: 1rem;">
            @foreach($feedback as $item)
                <div style="padding: 1.5rem; background: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0;">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.75rem;">
                        <div>
                            <div style="font-weight: 600; color: #1a202c; margin-bottom: 0.25rem;">{{ $item->user_name ?? 'Anonymous' }}</div>
                            <div style="font-size: 0.75rem; color: #64748b;">{{ $item->created_at ?? 'N/A' }}</div>
                        </div>
                        <a href="{{ route('admin.feedback.show', $item->id ?? 1) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">View</a>
                    </div>
                    <p style="color: #374151; line-height: 1.6;">{{ $item->message ?? 'No message' }}</p>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #64748b;">
            <p>No feedback received yet.</p>
        </div>
    @endif
</div>
@endsection

