<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CandidateGeneralDetail;
use Illuminate\Support\Facades\Auth;

class GeneralDetailController extends Controller
{
    public function showForm()
    {
        $candidateId = Auth::id() ?? session('candidate_id');

        $general = $candidateId
            ? CandidateGeneralDetail::where('candidate_registration_id', $candidateId)->first()
            : null;

        return view('general', compact('general'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'father_name'                  => 'required|string|max:255',
            'mother_name'                  => 'required|string|max:255',
            'guardian_name'                => 'nullable|string|max:255',
            'dob'                          => 'required|date',
            'gender'                       => 'required|in:Male,Female,Other',
            'marital_status'               => 'required|in:Single,Married,Widowed,Divorced',
            'husband_name'                 => 'nullable|required_if:marital_status,Married|string|max:255',
            'guardian_mobile'              => 'nullable|digits:10',
            'caste'                        => 'required|string',
            'is_tea_tribes'                => 'required|boolean',
            'is_citizen'                   => 'required|boolean',
            'by_citizenship'               => 'nullable|required_if:is_citizen,1|string',
            'is_permanent_resident_assam'  => 'required|boolean',
            'is_ews'                       => 'required|boolean',
            'ews_certificate_no'           => 'nullable|required_if:is_ews,1|string|max:255',
            'is_pwd'                       => 'required|boolean',
            'pwd_vh'                       => 'nullable|boolean',
            'pwd_hh'                       => 'nullable|boolean',
            'pwd_locomotor'                => 'nullable|boolean',
            'pwd_oth'                      => 'nullable|boolean',
            'pwd_md'                       => 'nullable|boolean',
            'pwd_percentage'               => 'nullable|required_if:is_pwd,1|numeric|min:40|max:100',
            'is_sports'                    => 'required|boolean',
            'sports_deputed_by'            => 'nullable|required_if:is_sports,1|string|max:255',
            'sports_issued_by'             => 'nullable|required_if:is_sports,1|string|max:255',
            'is_cultural'                  => 'required|boolean',
            'cultural_deputed_by'          => 'nullable|required_if:is_cultural,1|string|max:255',
            'cultural_issued_by'           => 'nullable|required_if:is_cultural,1|string|max:255',
            'is_ncc'                       => 'required|boolean',
            'ncc_certificate_type'         => 'nullable|required_if:is_ncc,1|string|in:A,B,C',
            'adhaar_no'                    => 'required|digits:12',
            'is_ex_serviceman'             => 'required|boolean',
            'is_working_as_teacher'        => 'required|boolean',
            'working_school'               => 'nullable|required_if:is_working_as_teacher,1|string|max:255',
            'working_district'             => 'nullable|required_if:is_working_as_teacher,1|string|max:255',
        ]);

        $candidateId = Auth::id() ?? session('candidate_id');

        CandidateGeneralDetail::updateOrCreate(
            ['candidate_registration_id' => $candidateId],
            $validated
        );

        return redirect()->route('dashboard')->with('success', 'General details saved successfully.');
    }
}