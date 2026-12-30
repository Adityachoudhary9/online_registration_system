<?php

//Models/CandidateGeneralDetail.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateGeneralDetail extends Model
{
    use HasFactory;

    protected $table = 'candidate_general_details';

    protected $fillable = [
        'candidate_registration_id',
        'father_name',
        'mother_name',
        'guardian_name',
        'dob',
        'gender',
        'marital_status',
        'husband_name',
        'guardian_mobile',
        'caste',
        'is_tea_tribes',
        'is_citizen',
        'by_citizenship',
        'is_permanent_resident_assam',
        'is_ews',
        'ews_certificate_no',
        'is_pwd',
        'pwd_vh',
        'pwd_hh',
        'pwd_locomotor',
        'pwd_oth',
        'pwd_md',
        'pwd_percentage',
        'is_sports',
        'sports_deputed_by',
        'sports_issued_by',
        'is_cultural',
        'cultural_deputed_by',
        'cultural_issued_by',
        'is_ncc',
        'ncc_certificate_type',
        'adhaar_no',
        'is_ex_serviceman',
        'is_working_as_teacher',
        'working_school',
        'working_district',
    ];

    protected $casts = [
        'dob' => 'date',
        'is_tea_tribes' => 'boolean',
        'is_citizen' => 'boolean',
        'is_permanent_resident_assam' => 'boolean',
        'is_ews' => 'boolean',
        'is_pwd' => 'boolean',
        'pwd_vh' => 'boolean',
        'pwd_hh' => 'boolean',
        'pwd_locomotor' => 'boolean',
        'pwd_oth' => 'boolean',
        'pwd_md' => 'boolean',
        'is_sports' => 'boolean',
        'is_cultural' => 'boolean',
        'is_ncc' => 'boolean',
        'is_ex_serviceman' => 'boolean',
        'is_working_as_teacher' => 'boolean',
    ];
}