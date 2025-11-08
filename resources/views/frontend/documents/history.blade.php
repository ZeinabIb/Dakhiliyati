@extends('frontend.layout')

@section('title', 'Document History')

@section('content')
<div class="card">
    <div class="card-title">Document Request History</div>
    
    @if(count($documents) > 0)
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>Document Type</th>
                        <th>Status</th>
                        <th>Request Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $document)
                        <tr>
                            <td>#{{ $document->id ?? 'N/A' }}</td>
                            <td>{{ $document->type ?? 'N/A' }}</td>
                            <td>
                                <span style="padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b;">
                                    {{ $document->status ?? 'Pending' }}
                                </span>
                            </td>
                            <td>{{ $document->created_at ?? 'N/A' }}</td>
                            <td>
                                <a href="#" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #64748b;">
            <p>No document requests yet.</p>
            <a href="{{ route('frontend.documents.request') }}" class="btn btn-primary" style="margin-top: 1rem;">Request a Document</a>
        </div>
    @endif
</div>
@endsection

