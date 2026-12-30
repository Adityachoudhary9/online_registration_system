<?php

//Models/CandidateQualification.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateQualification extends Model
{
    use HasFactory;

    protected $table = 'candidate_qualifications';


    protected $fillable = [
        'candidate_registration_id',
        'hslc_yop',
        'hslc_total_marks',
        'hslc_marks_obtained',
        'hslc_percentage',
        'applied_for_hs_betterment',
        'hs_1st_betterment_yop',
        'hs_stream',
        'hs_exam_name',
        'hs_roll_no',
        'hs_yop',
        'hs_total_marks',
        'hs_marks_obtained',
        'hs_percentage',
        'hs_board',
        'hs_state',
        'graduation_degree',
        'graduation_roll_no',
        'graduation_yop',
        'graduation_total_marks',
        'graduation_marks_obtained',
        'graduation_percentage',
        'graduation_board',
        'graduation_state',
        'graduation_board_other',
        'master_degree',
        'master_roll_no',
        'master_yop',
        'master_total_marks',
        'master_marks_obtained',
        'master_percentage',
        'master_board',
        'master_state',
        'primary_qualification',
        'pq_roll_no',
        'pq_yop',
        'pq_total_marks',
        'pq_marks_obtained',
        'pq_percentage',
        'pq_board',
        'pq_state',
        'pq_institute',
        'tet_roll_no',
        'tet_yop',
        'tet_total_marks',
        'tet_marks_obtained',
        'tet_percentage',
        'tet_board',
        'tet_state',
        'tet_certificate_form_no',
        'language_i_in_tet',
        'language_ii_in_tet',
    ];

    public function candidateRegistration()
    {
        return $this->belongsTo(CandidateRegistration::class, 'candidate_registration_id');
    }
}