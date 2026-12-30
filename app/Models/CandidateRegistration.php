<?php

// CandidateRegistration.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class CandidateRegistration extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'candidate_registrations';

    protected $fillable = [
        'post_category',
        'post_applied_for',
        'applied_tet',
        'apply_school_medium',
        'preferred_district1',
        'preferred_district2',
        'preferred_district3',
        'first_name',
        'middle_last_name',
        'mobile_number',
        'email',
        'password',
        'is_final_submitted',
        'final_submitted_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'is_final_submitted' => 'boolean',
            'final_submitted_at' => 'datetime',
        ];
    }
}