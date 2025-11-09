<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFaceImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'image_path',
        'angle',
    ];

    /**
     * Get the user that owns this face image.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
