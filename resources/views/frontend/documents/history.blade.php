@extends('frontend.layout')

@section('title', __('common.document_history'))

@section('content')
<div class="card">
    <div class="card-title">{{ __('common.document_request_history') }}</div>
    
    @if(count($documents) > 0)
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('common.request_id') }}</th>
                        <th>{{ __('common.document_type') }}</th>
                        <th>{{ __('common.status') }}</th>
                        <th>{{ __('common.request_date') }}</th>
                        <th>{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($documents as $document)
                        @php
                            $statusColor = '#64748b';
                            $statusBg = '#f1f5f9';
                            if ($document->status === 'ready_for_collection') {
                                $statusColor = '#10b981';
                                $statusBg = '#d1fae5';
                            } elseif ($document->status === 'rejected') {
                                $statusColor = '#ef4444';
                                $statusBg = '#fee2e2';
                            } elseif (in_array($document->status, ['ministry_review', 'pending'])) {
                                $statusColor = '#f59e0b';
                                $statusBg = '#fef3c7';
                            }
                        @endphp
                        <tr>
                            <td>
                                <strong style="color: #6366f1;">{{ $document->process_code ?? 'N/A' }}</strong>
                            </td>
                            <td>{{ $document->template->name ?? 'N/A' }}</td>
                            <td>
                                <span style="padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: {{ $statusBg }}; color: {{ $statusColor }};">
                                    @if($document->status === 'ready_for_collection')
                                        ✓ {{ __('common.ready_for_collection') }}
                                    @else
                                        {{ ucfirst(str_replace('_', ' ', $document->status ?? __('common.pending'))) }}
                                    @endif
                                </span>
                            </td>
                            <td>{{ $document->created_at->format('Y-m-d H:i') ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('frontend.documents.show', $document) }}" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">
                                    @if($document->status === 'ready_for_collection')
                                        {{ __('common.view_download') }}
                                    @else
                                        {{ __('common.view_details') }}
                                    @endif
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; padding: 3rem; color: #64748b;">
            <p>{{ __('common.no_document_requests') }}</p>
            <a href="{{ route('frontend.documents.request') }}" class="btn btn-primary" style="margin-top: 1rem;">{{ __('common.request_a_document') }}</a>
        </div>
    @endif
</div>
@endsection

