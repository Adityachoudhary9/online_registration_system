<?php

	//Model/CandidateDocument.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CandidateDocument extends Model
{
    use HasFactory;

    protected $table = 'candidate_documents';

    protected $fillable = [
        'candidate_registration_id',
        'piclocation',
        'signlocation',
        'hslcadmit_birthcertificate',
        'hslc_marksheet',
        'hs_marksheet',
        'hs_certificate',
        'grads_marksheet',
        'grads_certificate',
        'master_marksheet',
        'master_certificate',
        'tet_marksheet',
        'tet_certificate',
        'pq_marksheet',
        'pq_certificate',
        'sport_certificate',
        'ncc_certificate',
        'cultural_certificate',
        'caste_certificate',
        'ews_certificate',
        'pwd_certificate',
        'ex_serviceman_proof',
        'speciman_copy_A',
        'prc_certificate',
        'aadharcard',
    ];

    public function candidateRegistration()
    {
        return $this->belongsTo(CandidateRegistration::class, 'candidate_registration_id');
    }
}