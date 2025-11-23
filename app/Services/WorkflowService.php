<?php

namespace App\Services;

use App\Models\DocumentRequest;
use App\Models\WorkflowStep;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class WorkflowService
{
    /**
     * Initialize workflow steps for a Criminal Record Certificate request.
     * 
     * Flow:
     * 1. Administrative Officer (أمين الخدمة) - Reviews application, checks ISF database
     * 2. Head of Division (رئيس الدائرة) - Reviews and approves
     * 3. Secretary (سكرتير) - Generates certificate, stamps it, marks ready for collection
     */
    public function initializeCriminalRecordWorkflow(DocumentRequest $documentRequest): void
    {
        // Stage 1: Administrative Officer (أمين الخدمة)
        // Reviews the submitted application and checks ISF criminal database
        // Initially unassigned - any officer with this position can claim it
        WorkflowStep::create([
            'document_request_id' => $documentRequest->id,
            'step_name' => 'administrative_officer',
            'step_label' => 'Administrative Officer Review',
            'step_order' => 1,
            'assigned_to_role' => 'moi-user',
            'assigned_to_position' => 'administrative_officer',
            'status' => 'pending', // Pending until an officer claims it
        ]);

        // Stage 2: Head of Division (رئيس الدائرة)
        // Reviews all validated applications and approves issuance
        WorkflowStep::create([
            'document_request_id' => $documentRequest->id,
            'step_name' => 'head_of_division',
            'step_label' => 'Head of Division Approval',
            'step_order' => 2,
            'assigned_to_role' => 'moi-user',
            'assigned_to_position' => 'head_of_division',
            'status' => 'pending',
        ]);

        // Stage 3: Secretary (سكرتير)
        // Generates the official certificate and marks ready for collection
        WorkflowStep::create([
            'document_request_id' => $documentRequest->id,
            'step_name' => 'secretary',
            'step_label' => 'Secretary Finalization',
            'step_order' => 3,
            'assigned_to_role' => 'moi-user',
            'assigned_to_position' => 'secretary',
            'status' => 'pending',
        ]);

        // Set initial status - waiting for an officer to claim
        $documentRequest->update([
            'status' => 'ministry_review',
            'current_step' => 'administrative_officer',
        ]);

        Log::info('Criminal Record workflow initialized', [
            'document_request_id' => $documentRequest->id,
            'user_id' => $documentRequest->user_id,
            'process_code' => $documentRequest->process_code,
        ]);
    }

    /**
     * Move workflow to next step.
     */
    public function moveToNextStep(DocumentRequest $documentRequest, User $completedBy, string $notes = null): bool
    {
        $currentStep = $documentRequest->currentWorkflowStep();

        if (!$currentStep) {
            Log::warning('No current workflow step found', [
                'document_request_id' => $documentRequest->id,
            ]);
            return false;
        }

        // Mark current step as approved
        $currentStep->markAsApproved($completedBy->id, $notes);

        // Get next step
        $nextStep = $documentRequest->workflowSteps()
            ->where('step_order', '>', $currentStep->step_order)
            ->orderBy('step_order')
            ->first();

        if ($nextStep) {
            // Move to next step
            $nextStep->markAsStarted();
            $documentRequest->update([
                'current_step' => $nextStep->step_name,
                'status' => $this->getStatusForStep($nextStep->step_name),
            ]);

            Log::info('Workflow moved to next step', [
                'document_request_id' => $documentRequest->id,
                'from_step' => $currentStep->step_name,
                'to_step' => $nextStep->step_name,
            ]);

            return true;
        } else {
            // Workflow completed - Secretary has finalized the document
            $documentRequest->update([
                'status' => 'ready_for_collection',
                'current_step' => null,
                'completed_at' => now(),
            ]);

            Log::info('Criminal Record Certificate workflow completed - ready for collection', [
                'document_request_id' => $documentRequest->id,
                'process_code' => $documentRequest->process_code,
            ]);

            return true;
        }
    }

    /**
     * Return workflow to previous step or citizen.
     */
    public function returnToPreviousStep(DocumentRequest $documentRequest, User $returnedBy, string $reason): bool
    {
        $currentStep = $documentRequest->currentWorkflowStep();

        if (!$currentStep) {
            return false;
        }

        // Mark current step as returned
        $currentStep->markAsReturned($returnedBy->id, $reason);

        // Get previous step
        $previousStep = $documentRequest->workflowSteps()
            ->where('step_order', '<', $currentStep->step_order)
            ->orderBy('step_order', 'desc')
            ->first();

        if ($previousStep) {
            $previousStep->update(['status' => 'pending']);
            $documentRequest->update([
                'current_step' => $previousStep->step_name,
                'status' => $this->getStatusForStep($previousStep->step_name),
                'rejection_reason' => $reason,
            ]);
        } else {
            // Return to citizen
            $documentRequest->update([
                'status' => 'returned',
                'current_step' => null,
                'rejection_reason' => $reason,
            ]);
        }

        return true;
    }

    /**
     * Reject the document request.
     */
    public function rejectRequest(DocumentRequest $documentRequest, User $rejectedBy, string $reason): bool
    {
        $currentStep = $documentRequest->currentWorkflowStep();

        if ($currentStep) {
            $currentStep->markAsRejected($rejectedBy->id, $reason);
        }

        $documentRequest->update([
            'status' => 'rejected',
            'current_step' => null,
            'rejection_reason' => $reason,
        ]);

        return true;
    }

    /**
     * Get status enum value for step name.
     */
    private function getStatusForStep(string $stepName): string
    {
        $statusMap = [
            'administrative_officer' => 'ministry_review',
            'head_of_division' => 'ministry_review',
            'secretary' => 'ministry_review',
        ];

        return $statusMap[$stepName] ?? 'pending';
    }

    /**
     * Assign a specific user to a workflow step.
     */
    public function assignUserToStep(WorkflowStep $step, User $user): bool
    {
        // Check if user has the required role
        if ($step->assigned_to_role && !$user->hasRole($step->assigned_to_role)) {
            return false;
        }

        // Check if user has the required position
        if ($step->assigned_to_position && !$user->hasPosition($step->assigned_to_position)) {
            return false;
        }

        $step->update([
            'assigned_to_user_id' => $user->id,
        ]);

        return true;
    }
}

