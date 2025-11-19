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
        $requests = DocumentRequest::where('status', 'head_of_division')
            ->orWhereHas('workflowSteps', function ($query) {
                $query->where('step_name', 'head_of_division')
                    ->where('status', 'pending')
                    ->orWhere('status', 'in_progress');
            })
            ->with(['user', 'template', 'workflowSteps'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.workflow.head-of-division.index', compact('requests'));
    }

    /**
     * Show request details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        $documentRequest->load(['user', 'template', 'workflowSteps', 'user.criminalRecords']);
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

        if (!Auth::user()->hasRole('moi-user')) {
            abort(403);
        }

        // Move to next step
        $this->workflowService->moveToNextStep(
            $documentRequest,
            Auth::user(),
            $validated['notes'] ?? null
        );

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

        if (!Auth::user()->hasRole('moi-user')) {
            abort(403);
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

