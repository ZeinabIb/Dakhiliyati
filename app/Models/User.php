<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'image',
        'face_image', // Face image for authentication
        // ID Card fields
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
        'position', // Administrative position: 'administrative_officer', 'head_of_division', 'secretary', etc.
        // Residence fields
        'place_of_residence',
        'street',
        'building',
        'city',
        'country',
        'profile_photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'date_of_issue' => 'date',
        ];
    }

    /**
     * The roles that belong to the user.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Check if user has a specific role.
     */
    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->roles->contains('slug', $role);
        }
        return $this->roles->contains('id', $role->id);
    }

    /**
     * Check if user has any of the given roles.
     */
    public function hasAnyRole(array $roles)
    {
        return $this->roles->whereIn('slug', $roles)->isNotEmpty();
    }

    /**
     * Get all document requests for this user.
     */
    public function documentRequests()
    {
        return $this->hasMany(DocumentRequest::class);
    }

    /**
     * Get the next request number for a specific template.
     */
    public function getNextRequestNumber($templateId)
    {
        $lastRequest = $this->documentRequests()
            ->where('document_template_id', $templateId)
            ->orderBy('request_number', 'desc')
            ->first();
        
        return $lastRequest ? $lastRequest->request_number + 1 : 1;
    }

    /**
     * Get all criminal records for this user.
     */
    public function criminalRecords()
    {
        return $this->hasMany(CriminalRecord::class);
    }

    /**
     * Get the card for this user.
     */
    public function card()
    {
        return $this->hasOne(Card::class);
    }

    /**
     * Get all face images for this user (multiple angles).
     */
    public function faceImages()
    {
        return $this->hasMany(UserFaceImage::class);
    }

    /**
     * Get family members added by this user.
     */
    public function familyMembers()
    {
        return $this->hasMany(FamilyMember::class);
    }

    /**
     * Check if user has a specific position.
     */
    public function hasPosition($position)
    {
        return $this->position === $position;
    }

    /**
     * Check if user has any of the given positions.
     */
    public function hasAnyPosition(array $positions)
    {
        return in_array($this->position, $positions);
    }

    /**
     * Check if user can handle a workflow step based on position.
     */
    public function canHandleWorkflowStep($stepName)
    {
        $positionMap = [
            'administrative_officer' => 'administrative_officer',
            'head_of_division' => 'head_of_division',
            'secretary' => 'secretary',
            'mukhtar_validation' => 'mukhtar',
        ];

        $requiredPosition = $positionMap[$stepName] ?? null;
        
        if (!$requiredPosition) {
            return false;
        }

        return $this->hasPosition($requiredPosition);
    }
}
