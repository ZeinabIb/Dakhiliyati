<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CriminalRecord extends Model
{
    protected $fillable = [
        'user_id',
        'judgment_date',
        'court_name',
        'crime_type_and_sentence',
    ];

    protected $casts = [
        'judgment_date' => 'date',
    ];

    /**
     * Get the user that has this criminal record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
