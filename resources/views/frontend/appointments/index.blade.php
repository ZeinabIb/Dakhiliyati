@extends('frontend.layout')

@section('title', __('common.schedule_appointment'))

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <div>
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #1a202c;">{{ __('common.my_appointments') }}</h2>
        <p style="color: #64748b; font-size: 0.875rem;">{{ __('common.schedule_manage_appointments') }}</p>
    </div>
    <a href="{{ route('frontend.appointments.create') }}" class="btn btn-primary">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        {{ __('common.schedule_new_appointment') }}
    </a>
</div>

@if(count($appointments) > 0)
    <div class="card">
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>{{ __('common.date') }}</th>
                        <th>{{ __('common.time') }}</th>
                        <th>{{ __('common.purpose') }}</th>
                        <th>{{ __('common.status') }}</th>
                        <th>{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $appointment)
                        <tr>
                            <td>{{ $appointment->date ?? 'N/A' }}</td>
                            <td>{{ $appointment->time ?? 'N/A' }}</td>
                            <td>{{ $appointment->purpose ?? 'N/A' }}</td>
                            <td>
                                <span style="padding: 0.25rem 0.75rem; border-radius: 6px; font-size: 0.75rem; font-weight: 600; background: #f1f5f9; color: #64748b;">
                                    {{ $appointment->status ?? __('common.scheduled') }}
                                </span>
                            </td>
                            <td>
                                <a href="#" class="btn btn-primary" style="padding: 0.5rem 1rem; font-size: 0.75rem;">{{ __('common.view') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 3rem;">
        <p style="color: #64748b; margin-bottom: 1.5rem;">{{ __('common.no_appointments_scheduled') }}</p>
        <a href="{{ route('frontend.appointments.create') }}" class="btn btn-primary">{{ __('common.schedule_first_appointment') }}</a>
    </div>
@endif
@endsection

