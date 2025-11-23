<?php

namespace App\Http\Controllers\Admin\Workflow;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Models\CriminalRecord;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AdministrativeOfficerController extends Controller
{
    protected $workflowService;

    public function __construct(WorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    /**
     * Show pending requests for Administrative Officer.
     * Shows unclaimed requests (available to all) and requests claimed by current user.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Verify user has the required position
        if (!$user->hasPosition('administrative_officer')) {
            abort(403, 'You do not have the required position to access this page.');
        }

        $userId = $user->id;
        
        // Get requests that are:
        // 1. Unclaimed (status pending, no assigned user) - to claim
        // 2. Claimed by current user (status in_progress, assigned to current user) - to process
        // 3. Approved by current user (status approved, completed by current user) - to track
        $requests = DocumentRequest::whereHas('workflowSteps', function ($query) use ($userId) {
                $query->where('step_name', 'administrative_officer')
                    ->where('assigned_to_position', 'administrative_officer')
                    ->where(function ($q) use ($userId) {
                        $q->where(function ($subQ) {
                            // Unclaimed requests
                            $subQ->where('status', 'pending')
                                 ->whereNull('assigned_to_user_id');
                        })->orWhere(function ($subQ) use ($userId) {
                            // Requests claimed by current user (in progress)
                            $subQ->where('status', 'in_progress')
                                 ->where('assigned_to_user_id', $userId);
                        })->orWhere(function ($subQ) use ($userId) {
                            // Requests approved by current user (to track)
                            $subQ->where('status', 'approved')
                                 ->where('completed_by_user_id', $userId);
                        });
                    });
            })
            ->with(['user', 'template', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.workflow.administrative-officer.index', compact('requests'));
    }

    /**
     * Show request details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('administrative_officer')) {
            abort(403, 'You do not have the required position to access this page.');
        }

        $documentRequest->load(['user', 'template', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser', 'user.criminalRecords']);
        $adminStep = $documentRequest->workflowSteps->where('step_name', 'administrative_officer')->first();
        $currentStep = $documentRequest->currentWorkflowStep();
        
        // Check request status
        $isApproved = $adminStep && $adminStep->status === 'approved' && $adminStep->completed_by_user_id == Auth::id();
        $isClaimed = $adminStep && $adminStep->assigned_to_user_id && $adminStep->assigned_to_user_id != Auth::id();
        $isClaimedByMe = $adminStep && $adminStep->assigned_to_user_id == Auth::id() && $adminStep->status !== 'approved';
        $isUnclaimed = $adminStep && !$adminStep->assigned_to_user_id && $adminStep->status === 'pending';
        
        // Check criminal records from database
        $criminalRecords = $documentRequest->user->criminalRecords ?? collect([]);
        $hasCriminalRecords = $criminalRecords->isNotEmpty();

        return view('admin.workflow.administrative-officer.show', compact(
            'documentRequest', 
            'currentStep',
            'adminStep',
            'criminalRecords',
            'hasCriminalRecords',
            'isApproved',
            'isClaimed',
            'isClaimedByMe',
            'isUnclaimed'
        ));
    }

    /**
     * Claim a request (only one officer can claim it).
     */
    public function claim(DocumentRequest $documentRequest)
    {
        $user = Auth::user();
        
        Log::info('Claim attempt started', [
            'user_id' => $user->id,
            'user_position' => $user->position,
            'document_request_id' => $documentRequest->id,
        ]);
        
        if (!$user->hasPosition('administrative_officer')) {
            Log::warning('Claim failed - wrong position', [
                'user_id' => $user->id,
                'position' => $user->position,
            ]);
            abort(403, 'You do not have the required position to claim this request.');
        }

        // Get the administrative_officer step directly
        $adminStep = $documentRequest->workflowSteps()->where('step_name', 'administrative_officer')->first();
        
        if (!$adminStep) {
            Log::error('Claim failed - admin step not found', [
                'document_request_id' => $documentRequest->id,
            ]);
            return back()->withErrors(['error' => 'Administrative officer workflow step not found.']);
        }

        Log::info('Admin step found', [
            'step_id' => $adminStep->id,
            'status' => $adminStep->status,
            'assigned_to_user_id' => $adminStep->assigned_to_user_id,
        ]);

        // Check if already claimed by someone else (check this first)
        if ($adminStep->assigned_to_user_id && $adminStep->assigned_to_user_id != Auth::id()) {
            Log::warning('Claim failed - already claimed by another officer', [
                'step_id' => $adminStep->id,
                'assigned_to_user_id' => $adminStep->assigned_to_user_id,
                'current_user_id' => Auth::id(),
            ]);
            return back()->withErrors(['error' => 'This request has already been claimed by another officer.']);
        }

        // Check if step is in correct status (should be pending)
        // Also allow in_progress if somehow it's in_progress but not assigned (edge case)
        if ($adminStep->status === 'pending' || ($adminStep->status === 'in_progress' && !$adminStep->assigned_to_user_id)) {
            // Status is OK, continue
        } else {
            Log::warning('Claim failed - wrong status', [
                'step_id' => $adminStep->id,
                'status' => $adminStep->status,
                'assigned_to_user_id' => $adminStep->assigned_to_user_id,
            ]);
            return back()->withErrors(['error' => 'This request cannot be claimed. Current status: ' . $adminStep->status]);
        }

        // Claim it
        $oldStatus = $adminStep->status;
        $oldAssignedTo = $adminStep->assigned_to_user_id;
        
        $adminStep->markAsStarted(Auth::id());
        
        // Refresh to get updated values
        $adminStep->refresh();
        
        Log::info('Step marked as started', [
            'step_id' => $adminStep->id,
            'old_status' => $oldStatus,
            'new_status' => $adminStep->status,
            'old_assigned_to' => $oldAssignedTo,
            'new_assigned_to' => $adminStep->assigned_to_user_id,
        ]);
        
        // Update document request current_step
        $documentRequest->update([
            'current_step' => 'administrative_officer',
        ]);
        
        Log::info('Administrative Officer claimed document request successfully', [
            'document_request_id' => $documentRequest->id,
            'officer_id' => Auth::id(),
            'step_id' => $adminStep->id,
        ]);

        return redirect()->route('admin.workflow.administrative-officer.show', $documentRequest)
            ->with('success', 'Request claimed successfully. You can now review it.');
    }

    /**
     * Approve and forward to Head of Division.
     */
    public function approve(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
            'has_criminal_records' => 'required|boolean',
        ]);

        $user = Auth::user();
        
        if (!$user->hasPosition('administrative_officer')) {
            abort(403, 'You do not have the required position to approve this request.');
        }

        $adminStep = $documentRequest->workflowSteps()->where('step_name', 'administrative_officer')->first();
        
        // Check if already approved
        if ($adminStep && $adminStep->status === 'approved') {
            return back()->withErrors(['error' => 'This request has already been approved.']);
        }
        
        // Verify this officer has claimed the request
        if (!$adminStep || $adminStep->assigned_to_user_id != Auth::id()) {
            return back()->withErrors(['error' => 'You must claim this request before approving it.']);
        }

        // Store criminal record check result in notes
        $notes = $validated['notes'] ?? '';
        $criminalStatus = $validated['has_criminal_records'] 
            ? 'Has criminal records' 
            : 'No criminal records found';
        
        if ($notes) {
            $notes = $criminalStatus . "\n\n" . $notes;
        } else {
            $notes = $criminalStatus;
        }

        // Move to next step
        $this->workflowService->moveToNextStep(
            $documentRequest,
            Auth::user(),
            $notes
        );

        Log::info('Administrative Officer approved document request', [
            'document_request_id' => $documentRequest->id,
            'officer_id' => Auth::id(),
            'has_criminal_records' => $validated['has_criminal_records'],
        ]);

        return redirect()->route('admin.workflow.administrative-officer.index')
            ->with('success', 'Request approved and forwarded to Head of Division.');
    }

    /**
     * Return request for correction.
     */
    public function return(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        
        if (!$user->hasPosition('administrative_officer')) {
            abort(403, 'You do not have the required position to return this request.');
        }

        $currentStep = $documentRequest->currentWorkflowStep();
        
        // Verify this officer has claimed the request
        if (!$currentStep || $currentStep->assigned_to_user_id != Auth::id()) {
            return back()->withErrors(['error' => 'You must claim this request before returning it.']);
        }

        $this->workflowService->returnToPreviousStep(
            $documentRequest,
            Auth::user(),
            $validated['reason']
        );

        return redirect()->route('admin.workflow.administrative-officer.index')
            ->with('success', 'Request returned for correction.');
    }
}

