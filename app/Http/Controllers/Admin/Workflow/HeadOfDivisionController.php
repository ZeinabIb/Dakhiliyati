<?php

namespace App\Http\Controllers\Admin\Workflow;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class HeadOfDivisionController extends Controller
{
    protected $workflowService;

    public function __construct(WorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    /**
     * Show pending requests for Head of Division.
     */
    public function index()
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('head_of_division')) {
            abort(403, 'You do not have the required position to access this page.');
        }

        // Only show requests that have been approved by Administrative Officer
        // AND are now at the Head of Division step
        $requests = DocumentRequest::whereHas('workflowSteps', function ($query) {
                // Administrative Officer step must be approved
                $query->where('step_name', 'administrative_officer')
                    ->where('status', 'approved');
            })
            ->whereHas('workflowSteps', function ($query) {
                // Head of Division step must be pending or in_progress
                $query->where('step_name', 'head_of_division')
                    ->where('assigned_to_position', 'head_of_division')
                    ->where(function ($q) {
                        $q->where('status', 'pending')
                          ->orWhere('status', 'in_progress');
                    });
            })
            ->with(['user', 'template', 'workflowSteps.completedByUser', 'workflowSteps.assignedToUser'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.workflow.head-of-division.index', compact('requests'));
    }

    /**
     * Show request details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        $user = Auth::user();
        
        if (!$user->hasPosition('head_of_division')) {
            abort(403, 'You do not have the required position to access this page.');
        }

        // Verify Administrative Officer has approved this request
        $adminStep = $documentRequest->workflowSteps()->where('step_name', 'administrative_officer')->first();
        if (!$adminStep || $adminStep->status !== 'approved') {
            abort(403, 'This request has not been approved by an Administrative Officer yet.');
        }

        // Verify this request is at the Head of Division step
        $headStep = $documentRequest->workflowSteps()->where('step_name', 'head_of_division')->first();
        if (!$headStep || !in_array($headStep->status, ['pending', 'in_progress'])) {
            abort(403, 'This request is not currently at the Head of Division step.');
        }

        $documentRequest->load([
            'user', 
            'template', 
            'workflowSteps.completedByUser',  // Load the user who completed each step
            'workflowSteps.assignedToUser',   // Load the user assigned to each step
            'user.criminalRecords'
        ]);
        $currentStep = $documentRequest->currentWorkflowStep();
        $criminalRecords = $documentRequest->user->criminalRecords ?? collect([]);

        return view('admin.workflow.head-of-division.show', compact('documentRequest', 'currentStep', 'criminalRecords'));
    }

    /**
     * Approve and forward to Secretary.
     */
    public function approve(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        $user = Auth::user();
        
        if (!$user->hasPosition('head_of_division')) {
            abort(403, 'You do not have the required position to approve this request.');
        }

        // Verify Administrative Officer has approved first
        $adminStep = $documentRequest->workflowSteps()->where('step_name', 'administrative_officer')->first();
        if (!$adminStep || $adminStep->status !== 'approved') {
            return back()->withErrors(['error' => 'This request must be approved by an Administrative Officer first.']);
        }

        // Check if already approved by Head of Division
        $headStep = $documentRequest->workflowSteps()->where('step_name', 'head_of_division')->first();
        if ($headStep && $headStep->status === 'approved') {
            return back()->withErrors(['error' => 'This request has already been approved by Head of Division.']);
        }

        // Mark Head of Division step as approved directly
        if ($headStep) {
            $headStep->markAsApproved(Auth::id(), $validated['notes'] ?? null);
        }

        // Get next step (Secretary) and mark it as started
        $secretaryStep = $documentRequest->workflowSteps()->where('step_name', 'secretary')->first();
        if ($secretaryStep) {
            $secretaryStep->markAsStarted();
            $documentRequest->update([
                'current_step' => 'secretary',
                'status' => 'ministry_review',
            ]);

            Log::info('Workflow moved to next step', [
                'document_request_id' => $documentRequest->id,
                'from_step' => 'head_of_division',
                'to_step' => 'secretary',
            ]);
        }

        Log::info('Head of Division approved document request', [
            'document_request_id' => $documentRequest->id,
            'head_id' => Auth::id(),
        ]);

        return redirect()->route('admin.workflow.head-of-division.index')
            ->with('success', 'Request approved and forwarded to Secretary.');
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
        
        if (!$user->hasPosition('head_of_division')) {
            abort(403, 'You do not have the required position to return this request.');
        }

        $this->workflowService->returnToPreviousStep(
            $documentRequest,
            Auth::user(),
            $validated['reason']
        );

        return redirect()->route('admin.workflow.head-of-division.index')
            ->with('success', 'Request returned for correction.');
    }
}

