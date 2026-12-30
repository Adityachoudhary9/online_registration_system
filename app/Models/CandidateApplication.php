<?php

// CandidateApplication.php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateApplication extends Model
{
    use HasFactory;

    protected $table = 'candidate_registrations';

    protected $fillable = [
        'user_id',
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
    ];

    protected $casts = [
        'is_final_submitted' => 'boolean',
        'final_submitted_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_last_name}");
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function generalDetail()
    {
        return $this->hasOne(CandidateGeneralDetail::class, 'candidate_registration_id');
    }

    public function qualification()
    {
        return $this->hasOne(CandidateQualification::class, 'candidate_registration_id');
    }

    public function address()
    {
        return $this->hasOne(CandidateAddress::class, 'candidate_registration_id');
    }

    public function document()
    {
        return $this->hasOne(CandidateDocument::class, 'candidate_registration_id');
    }
}