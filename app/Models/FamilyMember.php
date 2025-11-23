<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyMember extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'surname',
        'father_name',
        'mother_name',
        'place_of_birth',
        'date_of_birth',
        'id_number',
        'gender',
        'marital_status',
        'husband_name',
        'registration_number',
        'neighborhood',
        'governorate',
        'district',
        'date_of_issue',
        'blood_type',
        'relationship',
        'notes',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'date_of_issue' => 'date',
    ];

    /**
     * Get the user who added this family member.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->name . ' ' . ($this->surname ?? ''));
    }
}
