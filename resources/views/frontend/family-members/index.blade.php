@extends('frontend.layout')

@section('title', __('common.my_family_members'))

@section('content')
<style>
    /* RTL Support for Arabic */
    body[dir="rtl"] .table-wrapper table {
        direction: rtl;
    }
    
    body[dir="rtl"] .table-wrapper th,
    body[dir="rtl"] .table-wrapper td {
        text-align: right;
    }
    
    body[dir="rtl"] .table-wrapper th:last-child,
    body[dir="rtl"] .table-wrapper td:last-child {
        text-align: center;
    }
</style>
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <div>
        <h1 style="font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">{{ __('common.my_family_members') }}</h1>
        <p style="color: #64748b; font-size: 1rem;">{{ __('common.manage_family_info') }}</p>
    </div>
    <a href="{{ route('frontend.family-members.create') }}" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        {{ __('common.add_family_member') }}
    </a>
</div>

@if(session('success'))
    <div style="background: linear-gradient(135deg, #10b981, #34d399); color: white; padding: 1rem 1.5rem; border-radius: 12px; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
        </svg>
        {{ session('success') }}
    </div>
@endif

@if($familyMembers->count() > 0)
    <div class="card">
        <div class="card-title">{{ __('common.my_family_members') }} ({{ $familyMembers->count() }})</div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="min-width: 200px;">{{ __('common.name') }}</th>
                        <th style="min-width: 120px;">{{ __('common.relationship') }}</th>
                        <th style="min-width: 140px;">{{ __('common.id_number') }}</th>
                        <th style="min-width: 130px;">{{ __('common.date_of_birth') }}</th>
                        <th style="min-width: 100px;">{{ __('common.gender') }}</th>
                        <th style="min-width: 150px;">{{ __('common.governorate') }}</th>
                        <th style="min-width: 220px; text-align: center;">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($familyMembers as $member)
                        <tr>
                            <td>
                                <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                    <strong style="font-size: 0.9375rem; color: #1a202c;">{{ $member->name }}</strong>
                                    @if($member->surname)
                                        <span style="color: #64748b; font-size: 0.875rem;">{{ $member->surname }}</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($member->relationship)
                                    <span style="background: #ede9fe; color: #6366f1; padding: 0.375rem 0.875rem; border-radius: 8px; font-weight: 600; font-size: 0.875rem; display: inline-block;">
                                        {{ $member->relationship }}
                                    </span>
                                @else
                                    <span style="color: #cbd5e1;">—</span>
                                @endif
                            </td>
                            <td>
                                @if($member->id_number)
                                    <span style="background: #f1f5f9; color: #475569; padding: 0.375rem 0.875rem; border-radius: 8px; font-weight: 600; font-size: 0.875rem; display: inline-block; font-family: 'Courier New', monospace;">
                                        {{ $member->id_number }}
                                    </span>
                                @else
                                    <span style="color: #cbd5e1;">—</span>
                                @endif
                            </td>
                            <td>
                                <span style="color: #475569; font-size: 0.9375rem;">
                                    @if($member->date_of_birth)
                                        {{ $member->date_of_birth->format('Y/m/d') }}
                                    @else
                                        —
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span style="color: #475569; font-size: 0.9375rem;">
                                    {{ $member->gender ?? '—' }}
                                </span>
                            </td>
                            <td>
                                <span style="color: #475569; font-size: 0.9375rem;">
                                    {{ $member->governorate ?? '—' }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                <div style="display: flex; gap: 0.5rem; justify-content: center; flex-wrap: wrap;">
                                    <a href="{{ route('frontend.family-members.show', $member) }}" class="btn btn-primary" style="padding: 0.625rem 1.25rem; font-size: 0.8125rem; white-space: nowrap;">{{ __('common.view') }}</a>
                                    <a href="{{ route('frontend.family-members.edit', $member) }}" class="btn btn-success" style="padding: 0.625rem 1.25rem; font-size: 0.8125rem; white-space: nowrap;">{{ __('common.edit') }}</a>
                                    <form action="{{ route('frontend.family-members.destroy', $member) }}" method="POST" style="display: inline;" onsubmit="return confirm('{{ __('common.confirm_delete') }}');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding: 0.625rem 1.25rem; font-size: 0.8125rem; white-space: nowrap;">{{ __('common.delete') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="card" style="text-align: center; padding: 4rem 2rem;">
        <div style="width: 80px; height: 80px; margin: 0 auto 1.5rem; background: linear-gradient(135deg, #ede9fe, #ddd6fe); border-radius: 16px; display: flex; align-items: center; justify-content: center;">
            <svg style="width: 40px; height: 40px; color: #6366f1;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
        </div>
        <h3 style="font-size: 1.5rem; font-weight: 700; color: #1a202c; margin-bottom: 0.5rem;">{{ __('common.no_family_members') }}</h3>
        <p style="color: #64748b; margin-bottom: 2rem;">{{ __('common.manage_family_info') }}</p>
        <a href="{{ route('frontend.family-members.create') }}" class="btn btn-primary">
            <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            {{ __('common.add_first_member') }}
        </a>
    </div>
@endif
@endsection

