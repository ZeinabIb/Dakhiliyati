<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PrintedDocument extends Model
{
    protected $fillable = [
        'document_request_id',
        'process_code',
        'reference_number',
        'user_id_number',
        'user_name',
        'user_email',
        'user_username',
        'user_password',
        'image_path',
        'ready_to_print',
    ];

    protected $casts = [
        'ready_to_print' => 'boolean',
    ];

    /**
     * Get the document request this printed document belongs to.
     */
    public function documentRequest(): BelongsTo
    {
        return $this->belongsTo(DocumentRequest::class);
    }
}
