@extends('frontend.layout')

@section('title', 'Document Request Details')

@section('content')
<div class="card" style="margin-bottom: 2rem;">
    <div class="card-title">Document Request Details</div>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        <div>
            <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Document Type</div>
            <div style="font-weight: 600; color: #1a202c;">{{ $documentRequest->template->name ?? 'N/A' }}</div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Process Code</div>
            <div style="font-family: monospace; font-weight: 600; color: #6366f1;">{{ $documentRequest->process_code ?? 'N/A' }}</div>
        </div>
        @if($documentRequest->reference_number)
        <div>
            <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Reference Number</div>
            <div style="font-family: monospace; font-weight: 600; color: #10b981;">{{ $documentRequest->reference_number }}</div>
        </div>
        @endif
        <div>
            <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Request Date</div>
            <div style="font-weight: 600; color: #1a202c;">{{ $documentRequest->created_at->format('M d, Y') }}</div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Payment Status</div>
            <div style="font-weight: 600; color: #10b981;">
                @if($documentRequest->payment_status === 'completed')
                    ✓ Paid (${{ number_format($documentRequest->payment_amount, 2) }})
                @else
                    {{ ucfirst($documentRequest->payment_status ?? 'Pending') }}
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Workflow Tracking -->
<div class="card">
    <div class="card-title">Ministry Review Status</div>
    
    @php
        $workflowSteps = $documentRequest->workflowSteps()->orderBy('step_order')->get();
        $currentStep = $documentRequest->currentWorkflowStep();
        $completedSteps = $workflowSteps->whereIn('status', ['approved', 'completed'])->count();
        $totalSteps = $workflowSteps->count();
        
        // Determine overall status message
        $statusMessage = '';
        $statusColor = '#6366f1';
        if ($documentRequest->status === 'ready_for_collection') {
            $statusMessage = "Your criminal record certificate has been approved and is ready for collection.";
            $statusColor = '#10b981';
        } elseif ($currentStep) {
            $stepLabels = [
                'administrative_officer' => 'Administrative Officer Review',
                'head_of_division' => 'Head of Division Approval',
                'secretary' => 'Secretary Finalization',
            ];
            $statusMessage = "Currently being reviewed by: " . ($stepLabels[$currentStep->step_name] ?? $currentStep->step_label);
            $statusColor = '#f59e0b';
        } else {
            $statusMessage = "Your request is being processed.";
        }
    @endphp
    
    @if($documentRequest->status === 'ready_for_collection')
        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; text-align: center;">
            <div style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.5rem;">✓ Ready for Collection!</div>
            <div style="font-size: 1rem; opacity: 0.95;">{{ $statusMessage }}</div>
            @if($documentRequest->reference_number)
                <div style="margin-top: 1rem; font-size: 0.875rem; opacity: 0.9;">
                    Reference: <strong>{{ $documentRequest->reference_number }}</strong>
                </div>
            @endif
        </div>
    @else
        <div style="background: #f8fafc; padding: 1.5rem; border-radius: 12px; margin-bottom: 2rem; border-left: 4px solid {{ $statusColor }};">
            <div style="font-weight: 600; color: {{ $statusColor }}; margin-bottom: 0.5rem; font-size: 1.125rem;">It's Being Processed!</div>
            <div style="color: #64748b; margin-bottom: 0.5rem;">{{ $statusMessage }}</div>
            @if($currentStep && $currentStep->started_at)
                <div style="font-size: 0.875rem; color: #94a3b8;">
                    {{ $currentStep->started_at->format('M d, Y h:i A') }}
                </div>
            @endif
        </div>
    @endif

    <!-- Progress Bar -->
    <div style="position: relative; margin: 2rem 0;">
        <!-- Progress Line -->
        <div style="position: absolute; top: 20px; left: 0; right: 0; height: 3px; background: #e2e8f0; z-index: 0;"></div>
        <div style="position: absolute; top: 20px; left: 0; height: 3px; background: #10b981; z-index: 1; width: {{ $totalSteps > 0 ? ($completedSteps / $totalSteps) * 100 : 0 }}%; transition: width 0.3s ease;"></div>
        
        <!-- Steps -->
        <div style="display: flex; justify-content: space-between; position: relative; z-index: 2;">
            @foreach($workflowSteps as $index => $step)
                @php
                    $isCompleted = in_array($step->status, ['approved', 'completed']);
                    $isInProgress = $step->status === 'in_progress';
                    $isPending = $step->status === 'pending';
                    
                    $stepDescriptions = [
                        'administrative_officer' => [
                            'title' => 'Administrative Officer',
                            'subtitle' => 'أمين الخدمة',
                            'description' => 'Reviews application and checks ISF database'
                        ],
                        'head_of_division' => [
                            'title' => 'Head of Division',
                            'subtitle' => 'رئيس الدائرة',
                            'description' => 'Reviews and approves issuance'
                        ],
                        'secretary' => [
                            'title' => 'Secretary',
                            'subtitle' => 'سكرتير',
                            'description' => 'Generates certificate and marks ready'
                        ],
                    ];
                    
                    $stepInfo = $stepDescriptions[$step->step_name] ?? [
                        'title' => $step->step_label,
                        'subtitle' => '',
                        'description' => ''
                    ];
                @endphp
                
                <div style="flex: 1; text-align: center; position: relative;">
                    <!-- Step Circle -->
                    <div style="
                        width: 40px;
                        height: 40px;
                        border-radius: 50%;
                        background: {{ $isCompleted ? '#10b981' : ($isInProgress ? '#f59e0b' : '#e2e8f0') }};
                        color: {{ $isCompleted || $isInProgress ? 'white' : '#94a3b8' }};
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: 700;
                        margin: 0 auto 0.75rem;
                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                        position: relative;
                        z-index: 3;
                    ">
                        @if($isCompleted)
                            ✓
                        @elseif($isInProgress)
                            ⏳
                        @else
                            {{ $index + 1 }}
                        @endif
                    </div>
                    
                    <!-- Step Label -->
                    <div style="font-weight: 600; color: {{ $isCompleted || $isInProgress ? '#1a202c' : '#94a3b8' }}; margin-bottom: 0.25rem; font-size: 0.875rem;">
                        {{ $stepInfo['title'] }}
                    </div>
                    @if($stepInfo['subtitle'])
                        <div style="font-size: 0.75rem; color: #64748b; margin-bottom: 0.25rem;">
                            {{ $stepInfo['subtitle'] }}
                        </div>
                    @endif
                    @if($stepInfo['description'])
                        <div style="font-size: 0.75rem; color: #94a3b8; margin-bottom: 0.5rem;">
                            {{ $stepInfo['description'] }}
                        </div>
                    @endif
                    
                    <!-- Step Date -->
                    @if($isCompleted && $step->completed_at)
                        <div style="font-size: 0.75rem; color: #10b981; font-weight: 600;">
                            {{ $step->completed_at->format('M d') }}
                        </div>
                    @elseif($isInProgress && $step->started_at)
                        <div style="font-size: 0.75rem; color: #f59e0b; font-weight: 600;">
                            Started {{ $step->started_at->format('M d') }}
                        </div>
                    @elseif($isPending)
                        <div style="font-size: 0.75rem; color: #94a3b8;">
                            Pending
                        </div>
                    @endif
                    
                    <!-- Notes -->
                    @if($step->notes)
                        <div style="margin-top: 0.5rem; padding: 0.5rem; background: #f8fafc; border-radius: 6px; font-size: 0.75rem; color: #64748b;">
                            {{ $step->notes }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    
    @if($documentRequest->rejection_reason)
        <div style="background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 1rem; margin-top: 1.5rem;">
            <div style="font-weight: 600; color: #dc2626; margin-bottom: 0.5rem;">Rejection Reason</div>
            <div style="color: #991b1b;">{{ $documentRequest->rejection_reason }}</div>
        </div>
    @endif
</div>

<!-- Additional Information -->
<div class="card">
    <div class="card-title">Request Information</div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <div>
            <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Location</div>
            <div style="font-weight: 600; color: #1a202c;">{{ $documentRequest->location ?? 'N/A' }}</div>
        </div>
        <div>
            <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Request Number</div>
            <div style="font-weight: 600; color: #1a202c;">#{{ $documentRequest->request_number ?? 'N/A' }}</div>
        </div>
        @if($documentRequest->completed_at)
        <div>
            <div style="font-size: 0.875rem; color: #64748b; margin-bottom: 0.5rem;">Completed At</div>
            <div style="font-weight: 600; color: #1a202c;">{{ $documentRequest->completed_at->format('M d, Y h:i A') }}</div>
        </div>
        @endif
    </div>
</div>

<div style="margin-top: 2rem;">
    <a href="{{ route('frontend.documents.history') }}" class="btn btn-secondary" style="margin-right: 1rem;">← Back to History</a>
    <a href="{{ route('frontend.dashboard') }}" class="btn btn-secondary">Go to Dashboard</a>
</div>
@endsection

