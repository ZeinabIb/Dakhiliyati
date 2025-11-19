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
     */
    public function index()
    {
        $requests = DocumentRequest::where('status', 'administrative_officer')
            ->orWhereHas('workflowSteps', function ($query) {
                $query->where('step_name', 'administrative_officer')
                    ->where('status', 'pending')
                    ->orWhere('status', 'in_progress');
            })
            ->with(['user', 'template', 'workflowSteps'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.workflow.administrative-officer.index', compact('requests'));
    }

    /**
     * Show request details.
     */
    public function show(DocumentRequest $documentRequest)
    {
        $documentRequest->load(['user', 'template', 'workflowSteps', 'user.criminalRecords']);
        $currentStep = $documentRequest->currentWorkflowStep();
        
        // Check criminal records from ISF database
        $criminalRecords = $documentRequest->user->criminalRecords ?? collect([]);

        return view('admin.workflow.administrative-officer.show', compact('documentRequest', 'currentStep', 'criminalRecords'));
    }

    /**
     * Approve and forward to Head of Division.
     */
    public function approve(Request $request, DocumentRequest $documentRequest)
    {
        $validated = $request->validate([
            'notes' => 'nullable|string|max:1000',
            'isf_check_completed' => 'required|boolean',
        ]);

        if (!Auth::user()->hasRole('moi-user')) {
            abort(403);
        }

        // Check if ISF database check was completed
        if (!$validated['isf_check_completed']) {
            return back()->withErrors([
                'isf_check_completed' => 'You must complete the ISF database check before approving.',
            ]);
        }

        // Move to next step
        $this->workflowService->moveToNextStep(
            $documentRequest,
            Auth::user(),
            $validated['notes'] ?? null
        );

        Log::info('Administrative Officer approved document request', [
            'document_request_id' => $documentRequest->id,
            'officer_id' => Auth::id(),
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

        if (!Auth::user()->hasRole('moi-user')) {
            abort(403);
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

