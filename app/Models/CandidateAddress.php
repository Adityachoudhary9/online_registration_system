<?php

//Models/CandidateAddress.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateAddress extends Model
{
    use HasFactory;

    protected $table = 'candidate_addresses';

    protected $fillable = [
        'candidate_registration_id',
        'present_locality',
        'present_village_town',
        'present_police_station',
        'present_district',
        'present_state',
        'present_pincode',
        'permanent_locality',
        'permanent_village_town',
        'permanent_police_station',
        'permanent_district',
        'permanent_state',
        'permanent_pincode',
    ];

    public function candidate()
    {
        return $this->belongsTo(CandidateRegistration::class, 'candidate_registration_id');
    }
}