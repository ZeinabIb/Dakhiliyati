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
        // Use the already loaded workflowSteps relationship, or load if not loaded
        $workflowSteps = $documentRequest->relationLoaded('workflowSteps') 
            ? $documentRequest->workflowSteps->sortBy('step_order') 
            : $documentRequest->workflowSteps()->orderBy('step_order')->get();
        $currentStep = $documentRequest->currentWorkflowStep();
        $completedSteps = $workflowSteps->whereIn('status', ['approved', 'completed'])->count();
        $totalSteps = $workflowSteps->count();
        
        // Determine overall status message
        $statusMessage = '';
        $statusColor = '#6366f1';
        if ($documentRequest->status === 'ready_for_collection') {
            $statusMessage = __('common.certificate_approved_ready');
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
        <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 2rem; border-radius: 12px; margin-bottom: 2rem; text-align: center;">
            <div style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem;">✓ Ready for Collection!</div>
            <div style="font-size: 1.125rem; opacity: 0.95; margin-bottom: 1.5rem;">{{ $statusMessage }}</div>
            @if($documentRequest->reference_number)
                <div style="margin-bottom: 1.5rem; padding: 1rem; background: rgba(255,255,255,0.2); border-radius: 8px;">
                    <div style="font-size: 0.875rem; opacity: 0.9; margin-bottom: 0.5rem;">Reference Number:</div>
                    <div style="font-size: 1.5rem; font-weight: 700; font-family: monospace;">{{ $documentRequest->reference_number }}</div>
                </div>
            @endif
            <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(255,255,255,0.15); border-radius: 8px; font-size: 0.875rem;">
                <strong>Next Steps:</strong> Please visit the ministry office with your ID card and reference number to collect your document.
            </div>
            <div style="margin-top: 1.5rem; text-align: center;">
                <a href="{{ route('frontend.documents.print', $documentRequest) }}" target="_blank" style="display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(255,255,255,0.2); color: white; padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background 0.3s;" onmouseover="this.style.background='rgba(255,255,255,0.3)'" onmouseout="this.style.background='rgba(255,255,255,0.2)'">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    Print Document
                </a>
            </div>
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
        <div style="position: absolute; top: 24px; left: 0; right: 0; height: 3px; background: #e2e8f0; z-index: 0;"></div>
        <div style="position: absolute; top: 24px; left: 0; height: 3px; background: #10b981; z-index: 1; width: {{ $totalSteps > 0 ? ($completedSteps / $totalSteps) * 100 : 0 }}%; transition: width 0.3s ease;"></div>
        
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
                        width: 48px;
                        height: 48px;
                        border-radius: 50%;
                        background: {{ $isCompleted ? '#10b981' : ($isInProgress ? '#f59e0b' : '#e2e8f0') }};
                        color: {{ $isCompleted || $isInProgress ? 'white' : '#94a3b8' }};
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        font-weight: 700;
                        margin: 0 auto 0.75rem;
                        box-shadow: {{ $isCompleted ? '0 4px 12px rgba(16, 185, 129, 0.4)' : ($isInProgress ? '0 4px 12px rgba(245, 158, 11, 0.4)' : '0 2px 4px rgba(0,0,0,0.1)') }};
                        position: relative;
                        z-index: 3;
                        border: {{ $isCompleted ? '3px solid #10b981' : ($isInProgress ? '3px solid #f59e0b' : '3px solid #e2e8f0') }};
                    ">
                        @if($isCompleted)
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 24px; height: 24px; stroke-width: 3;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path>
                            </svg>
                        @elseif($isInProgress)
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 20px; height: 20px; stroke-width: 2;">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        @else
                            {{ $index + 1 }}
                        @endif
                    </div>
                    
                    <!-- Step Label -->
                    <div style="font-weight: 600; color: {{ $isCompleted ? '#10b981' : ($isInProgress || !$isPending ? '#1a202c' : '#94a3b8') }}; margin-bottom: 0.25rem; font-size: 0.875rem;">
                        {{ $stepInfo['title'] }}
                    </div>
                    @if($stepInfo['subtitle'])
                        <div style="font-size: 0.75rem; color: {{ $isCompleted ? '#059669' : '#64748b' }}; margin-bottom: 0.25rem;">
                            {{ $stepInfo['subtitle'] }}
                        </div>
                    @endif
                    @if($stepInfo['description'])
                        <div style="font-size: 0.75rem; color: #94a3b8; margin-bottom: 0.5rem;">
                            {{ $stepInfo['description'] }}
                        </div>
                    @endif
                    
                    <!-- Step Dates -->
                    @if($isCompleted)
                        <div style="font-size: 0.75rem; color: #10b981; font-weight: 600; margin-bottom: 0.25rem;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 0.25rem;">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Approved
                            </div>
                        </div>
                        @if($step->started_at)
                            <div style="font-size: 0.7rem; color: #64748b; margin-bottom: 0.15rem;">
                                Started: {{ $step->started_at->format('M d, Y') }}
                            </div>
                        @endif
                        @if($step->completed_at)
                            <div style="font-size: 0.7rem; color: #64748b;">
                                Completed: {{ $step->completed_at->format('M d, Y') }}
                            </div>
                        @endif
                    @elseif($isInProgress && $step->started_at)
                        <div style="font-size: 0.75rem; color: #f59e0b; font-weight: 600; margin-bottom: 0.25rem;">
                            <div style="display: flex; align-items: center; justify-content: center; gap: 0.25rem;">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                In Progress
                            </div>
                        </div>
                        <div style="font-size: 0.7rem; color: #64748b;">
                            Started: {{ $step->started_at->format('M d, Y') }}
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

