<?php

namespace App\Http\Controllers\Admin\Workflow;

use App\Http\Controllers\Controller;
use App\Models\DocumentRequest;
use App\Services\WorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MukhtarController extends Controller
{
    protected $workflowService;

    public function __construct(WorkflowService $workflowService)
    {
        $this->workflowService = $workflowService;
    }

    /**
     * Show pending requests for Mukhtar.
     */
    public function index()
    {
        $requests = DocumentRequest::where('status', 'mukhtar_review')
            ->orWhereHas('workflowSteps', function ($query) {
                $query->where('step_name', 'mukhtar_validation')
                    ->where('status', 'pending')
                    ->orWhere('status', 'in_progress');
            })
            ->with(['user', 'template', 'workflowSteps'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.workflow.mukhtar.index', compact('requests'));
    }

    /**
     * Show request details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        $documentRequest->load(['user', 'template', 'workflowSteps']);
        $currentStep = $documentRequest->currentWorkflowStep();

        return view('admin.workflow.mukhtar.show', compact('documentRequest', 'currentStep'));
    }

    /**
     * Approve and forward to next step.
     */
    public function approve(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        // Verify user has mukhtar role
        if (!Auth::user()->hasRole('mukhtar')) {
            abort(403, 'You do not have permission to perform this action.');
        }

        // Move to next step
        $this->workflowService->moveToNextStep(
            $documentRequest,
            Auth::user(),
            $validated['notes'] ?? null
        );

        Log::info('Mukhtar approved document request', [
            'document_request_id' => $documentRequest->id,
            'mukhtar_id' => Auth::id(),
        ]);

        return redirect()->route('admin.workflow.mukhtar.index')
            ->with('success', 'Request approved and forwarded to Ministry of Interior.');
    }

    /**
     * Return request to citizen for correction.
     */
    public function return(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:1000',
        ]);

        if (!Auth::user()->hasRole('mukhtar')) {
            abort(403);
        }

        $this->workflowService->returnToPreviousStep(
            $documentRequest,
            Auth::user(),
            $validated['reason']
        );

        return redirect()->route('admin.workflow.mukhtar.index')
            ->with('success', 'Request returned to citizen for correction.');
    }
}

