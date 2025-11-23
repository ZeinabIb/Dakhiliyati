<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowStep extends Model
{
    protected $fillable = [
        'document_request_id',
        'step_name',
        'step_label',
        'step_order',
        'assigned_to_role',
        'assigned_to_position', // Position required for this step
        'assigned_to_user_id',
        'status',
        'notes',
        'rejection_reason',
        'started_at',
        'completed_at',
        'completed_by_user_id',
    ];

    protected $casts = [
        'step_order' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the document request this step belongs to.
     */
    public function documentRequest(): BelongsTo
    {
        return $this->belongsTo(DocumentRequest::class);
    }

    /**
     * Get the user assigned to this step.
     */
    public function assignedToUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    /**
     * Get the user who completed this step.
     */
    public function completedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by_user_id');
    }

    /**
     * Mark step as started.
     */
    public function markAsStarted($userId = null)
    {
        $this->status = 'in_progress';
        $this->started_at = now();
        if ($userId) {
            $this->assigned_to_user_id = $userId;
        }
        $this->save();
    }

    /**
     * Mark step as approved.
     */
    public function markAsApproved($userId, $notes = null)
    {
        $this->status = 'approved';
        $this->completed_at = now();
        $this->completed_by_user_id = $userId;
        if ($notes) {
            $this->notes = $notes;
        }
        $this->save();
    }

    /**
     * Mark step as rejected.
     */
    public function markAsRejected($userId, $reason)
    {
        $this->status = 'rejected';
        $this->completed_at = now();
        $this->completed_by_user_id = $userId;
        $this->rejection_reason = $reason;
        $this->save();
    }

    /**
     * Mark step as returned.
     */
    public function markAsReturned($userId, $reason)
    {
        $this->status = 'returned';
        $this->completed_at = now();
        $this->completed_by_user_id = $userId;
        $this->rejection_reason = $reason;
        $this->save();
    }
}
