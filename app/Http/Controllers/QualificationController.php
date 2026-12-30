<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CandidateQualification;
use App\Models\CandidateRegistration;
use App\Models\GradUniversity;
use App\Models\State;
use Carbon\Carbon;
use Illuminate\Http\Request;

class QualificationController extends Controller
{
    /**
     * Resolve the candidate record safely from the authenticated user or session fallback.
     */
    private function getCandidate(Request $request): ?CandidateRegistration
    {
        $user = $request->user();
        if ($user instanceof CandidateRegistration) {
            return $user;
        }

        $candidateId = auth()->id() ?? session('candidate_registration_id');

        if (!$candidateId) {
            return null;
        }

        return CandidateRegistration::find($candidateId);
    }

    public function showForm(Request $request)
    {
        $candidate = $this->getCandidate($request);

        if (!$candidate) {
            return redirect()->route('login')
                ->with('error', 'Session expired. Please log in again.');
        }

        $qualification = CandidateQualification::where('candidate_registration_id', $candidate->id)->first();

        $states = State::query()
            ->whereNotNull('state_name')
            ->orderBy('slno', 'asc')
            ->pluck('state_name')
            ->map(fn ($name) => trim((string) $name))
            ->filter(fn ($name) => $name !== '')
            ->unique()
            ->values()
            ->all();

        return view('qualification', compact('candidate', 'qualification', 'states'));
    }

    public function getUniversities(Request $request)
    {
        $candidate = $this->getCandidate($request);

        if (!$candidate) {
            return response(
                '<option value="">Session expired</option>',
                401
            );
        }

        $state = trim((string) $request->input('state', ''));

        if ($state === '') {
            return response(
                '<option value="">Select State First</option><option value="Other University">--SELECT OTHER UNIVERSITY--</option>'
            );
        }

        $universities = GradUniversity::query()
            ->where('graduation_state', $state)
            ->whereNotNull('university_name')
            ->orderBy('university_name', 'asc')
            ->pluck('university_name')
            ->map(fn ($name) => trim((string) $name))
            ->filter(fn ($name) => $name !== '')
            ->unique()
            ->values();

        $html = '<option value="">Select University</option>';

        foreach ($universities as $university) {
            $escaped = e($university);
            $html .= "<option value=\"{$escaped}\">{$escaped}</option>";
        }

        $html .= '<option value="Other University">--SELECT OTHER UNIVERSITY--</option>';

        return response($html);
    }

    public function store(Request $request)
    {
        $candidate = $this->getCandidate($request);

        if (!$candidate) {
            return redirect()->route('login')
                ->with('error', 'Your session has expired. Please log in again to save your application.');
        }

        if ($candidate->is_final_submitted) {
            return redirect()->route('dashboard')
                ->with('error', 'Application is already submitted and cannot be edited.');
        }

        $validated = $request->validate([
            // HSLC
            'hslc_yop' => 'required|digits:4',
            'hslc_total_marks' => 'required|numeric',
            'hslc_marks_obtained' => 'required|numeric',
            'hslc_percentage' => 'required|numeric',

            // HS
            'applied_for_hs_betterment' => 'nullable|in:0,1',
            'hs_1st_betterment_yop' => 'nullable|digits:4',
            'hs_stream' => 'nullable|string',
            'hs_exam_name' => 'nullable|string',
            'hs_roll_no' => 'nullable|string',
            'hs_yop' => 'nullable|digits:4',
            'hs_total_marks' => 'nullable|numeric',
            'hs_marks_obtained' => 'nullable|numeric',
            'hs_percentage' => 'nullable|numeric',
            'hs_board' => 'nullable|string',
            'hs_state' => 'nullable|string',

            // Graduation
            'graduation_degree' => 'nullable|string',
            'graduation_roll_no' => 'nullable|string',
            'graduation_yop' => 'nullable|digits:4',
            'graduation_total_marks' => 'nullable|numeric',
            'graduation_marks_obtained' => 'nullable|numeric',
            'graduation_percentage' => 'nullable|numeric',
            'graduation_board' => 'nullable|string',
            'graduation_state' => 'nullable|string',
            'graduation_board_other' => 'nullable|string|required_if:graduation_board,Other University',

            // Master Degree
            'master_degree' => 'nullable|string',
            'master_roll_no' => 'nullable|string',
            'master_yop' => 'nullable|digits:4',
            'master_total_marks' => 'nullable|numeric',
            'master_marks_obtained' => 'nullable|numeric',
            'master_percentage' => 'nullable|numeric',
            'master_board' => 'nullable|string',
            'master_state' => 'nullable|string',

            // Professional / Primary Qualification (D.El.Ed / B.Ed)
            'primary_qualification' => 'nullable|string',
            'pq_roll_no' => 'nullable|string',
            'pq_yop' => 'nullable|digits:4',
            'pq_total_marks' => 'nullable|numeric',
            'pq_marks_obtained' => 'nullable|numeric',
            'pq_percentage' => 'nullable|numeric',
            'pq_board' => 'nullable|string',
            'pq_state' => 'nullable|string',
            'pq_institute' => 'nullable|string',

            // TET
            'tet_roll_no' => 'nullable|string',
            'tet_yop' => 'nullable|digits:4',
            'tet_total_marks' => 'nullable|numeric',
            'tet_marks_obtained' => 'nullable|numeric',
            'tet_percentage' => 'nullable|numeric',
            'tet_board' => 'nullable|string',
            'tet_state' => 'nullable|string',
            'tet_certificate_form_no' => 'nullable|string',
            'language_i_in_tet' => 'nullable|string',
            'language_ii_in_tet' => 'nullable|string',
        ]);

        if (($validated['graduation_board'] ?? null) !== 'Other University') {
            $validated['graduation_board_other'] = null;
        }

        if (isset($validated['applied_for_hs_betterment']) && $validated['applied_for_hs_betterment'] !== '') {
            $validated['applied_for_hs_betterment'] = (int) $validated['applied_for_hs_betterment'];
        }

        $validated['candidate_registration_id'] = $candidate->id;
        $validated['qualification_submited_date_time'] = Carbon::now();

        CandidateQualification::updateOrCreate(
            ['candidate_registration_id' => $candidate->id],
            $validated
        );

        return redirect()->route('dashboard')
            ->with('success', 'Qualification details saved successfully.');
    }
}