<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentRequest extends Model
{
    protected $fillable = [
        'user_id',
        'document_template_id',
        'location',
        'request_number',
        'data',
        'status',
        'current_step',
        'process_code',
        'photo_path',
        'photo_verified',
        'payment_status',
        'payment_amount',
        'payment_completed_at',
        'rejection_reason',
        'completed_at',
        'reference_number',
        'issued_by_user_id',
    ];

    protected $casts = [
        'data' => 'array',
        'photo_verified' => 'boolean',
        'payment_amount' => 'decimal:2',
        'payment_completed_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the user that requested this document.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the template for this document.
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(DocumentTemplate::class, 'document_template_id');
    }

    /**
     * Get all workflow steps for this document request.
     */
    public function workflowSteps()
    {
        return $this->hasMany(WorkflowStep::class)->orderBy('step_order');
    }

    /**
     * Get the current workflow step.
     */
    public function currentWorkflowStep()
    {
        return $this->workflowSteps()->where('status', 'in_progress')->orWhere('status', 'pending')->orderBy('step_order')->first();
    }

    /**
     * Get the user who issued this document.
     */
    public function issuedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by_user_id');
    }

    /**
     * Generate a unique process code.
     */
    public static function generateProcessCode(): string
    {
        do {
            $code = 'CR-' . strtoupper(substr(md5(uniqid(rand(), true)), 0, 8));
        } while (self::where('process_code', $code)->exists());

        return $code;
    }

    /**
     * Generate a unique reference number.
     */
    public static function generateReferenceNumber(): string
    {
        do {
            $ref = 'REF-' . date('Y') . '-' . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (self::where('reference_number', $ref)->exists());

        return $ref;
    }
}
