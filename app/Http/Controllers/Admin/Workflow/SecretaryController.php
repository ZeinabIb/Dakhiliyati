<?php

namespace App\Http\Controllers\Admin\Workflow;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SecretaryController extends Controller
{
    protected $workflowService;

    public function __construct(WorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    /**
     * Show pending requests for Secretary.
     */
    public function index()
    {
        $requests = DocumentRequest::where('status', 'secretary')
            ->orWhereHas('workflowSteps', function ($query) {
                $query->where('step_name', 'secretary')
                    ->where('status', 'pending')
                    ->orWhere('status', 'in_progress');
            })
            ->with(['user', 'template', 'workflowSteps'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.workflow.secretary.index', compact('requests'));
    }

    /**
     * Show request details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        $documentRequest->load(['user', 'template', 'workflowSteps', 'user.criminalRecords']);
        $currentStep = $documentRequest->currentWorkflowStep();
        $criminalRecords = $documentRequest->user->criminalRecords ?? collect([]);

        return view('admin.workflow.secretary.show', compact('documentRequest', 'currentStep', 'criminalRecords'));
    }

    /**
     * Generate and finalize the document.
     */
    public function finalize(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        if (!Auth::user()->hasRole('moi-user')) {
            abort(403);
        }

        // Generate reference number if not exists
        if (!$documentRequest->reference_number) {
            $documentRequest->reference_number = DocumentRequest::generateReferenceNumber();
        }

        // Complete workflow
        $this->workflowService->moveToNextStep(
            $documentRequest,
            Auth::user(),
            $validated['notes'] ?? null
        );

        // Mark as issued
        $documentRequest->update([
            'issued_by_user_id' => Auth::id(),
            'status' => 'ready_for_collection',
        ]);

        Log::info('Secretary finalized document request', [
            'document_request_id' => $documentRequest->id,
            'secretary_id' => Auth::id(),
            'reference_number' => $documentRequest->reference_number,
        ]);

        // TODO: Send notification to citizen

        return redirect()->route('admin.workflow.secretary.index')
            ->with('success', 'Document generated and marked as ready for collection.');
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

        return redirect()->route('admin.workflow.secretary.index')
            ->with('success', 'Request returned for correction.');
    }
}

