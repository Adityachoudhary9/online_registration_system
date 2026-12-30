<?php

namespace App\Http\Controllers;

use App\Models\CandidateRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AppliedPostController extends Controller
{
    private function getCandidate(Request $request): ?CandidateRegistration
    {
        return $request->user()
            ?? CandidateRegistration::find(session('candidate_registration_id'));
    }

    public function showForm(Request $request)
    {
        $candidate = $this->getCandidate($request);

        if (!$candidate) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $postCategory   = strtoupper(trim((string) $candidate->post_category));
        $postAppliedFor = strtoupper(trim((string) $candidate->post_applied_for));

        // 1. Fetch rows matching both post_category and post_applied_for (case & space insensitive)
        $rows = DB::table('table_preferred_districts')
            ->select('apply_school_medium', 'district_name')
            ->whereRaw('UPPER(TRIM(post_category)) = ?', [$postCategory])
            ->whereRaw('UPPER(TRIM(post_applied_for)) = ?', [$postAppliedFor])
            ->whereNotNull('apply_school_medium')
            ->whereNotNull('district_name')
            ->orderBy('apply_school_medium')
            ->orderBy('district_name')
            ->get();

        // 2. Group unique trimmed districts by trimmed apply_school_medium
        $districtsByMedium = $rows
            ->groupBy(fn ($row) => trim((string) $row->apply_school_medium))
            ->filter(fn ($items, $medium) => $medium !== '')
            ->map(fn ($items) => $items
                ->pluck('district_name')
                ->map(fn ($district) => trim((string) $district))
                ->filter(fn ($district) => $district !== '')
                ->unique()
                ->values()
            )
            ->toArray();

        $mediums = array_keys($districtsByMedium);

        // Helpful warning if table_preferred_districts has no match for this candidate
        $warning = null;
        if (empty($mediums)) {
            $totalInTable = DB::table('table_preferred_districts')->count();
            if ($totalInTable === 0) {
                $warning = 'The table `table_preferred_districts` is currently empty.';
            } else {
                $warning = "No mediums found in `table_preferred_districts` matching post_category='{$postCategory}' and post_applied_for='{$postAppliedFor}'.";
            }
        }

        return view('applied-post', [
            'candidate'         => $candidate,
            'mediums'           => $mediums,
            'districtsByMedium' => $districtsByMedium,
            'warning'           => $warning,
        ]);
    }

    public function storeForm(Request $request)
    {
        $candidate = $this->getCandidate($request);

        if (!$candidate) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        if ($candidate->is_final_submitted) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Application is already submitted and cannot be edited.');
        }

        $postCategory   = strtoupper(trim((string) $candidate->post_category));
        $postAppliedFor = strtoupper(trim((string) $candidate->post_applied_for));
        $selectedMedium = strtoupper(trim((string) $request->input('apply_school_medium')));

        $validDistrictRule = Rule::exists('table_preferred_districts', 'district_name')
            ->where(fn ($query) => $query
                ->whereRaw('UPPER(TRIM(post_category)) = ?', [$postCategory])
                ->whereRaw('UPPER(TRIM(post_applied_for)) = ?', [$postAppliedFor])
                ->whereRaw('UPPER(TRIM(apply_school_medium)) = ?', [$selectedMedium])
            );

        $validated = $request->validate([
            'apply_school_medium' => [
                'required',
                'string',
                'max:100',
                Rule::exists('table_preferred_districts', 'apply_school_medium')
                    ->where(fn ($query) => $query
                        ->whereRaw('UPPER(TRIM(post_category)) = ?', [$postCategory])
                        ->whereRaw('UPPER(TRIM(post_applied_for)) = ?', [$postAppliedFor])
                    ),
            ],
            'preferred_district1' => ['required', 'string', 'max:100', $validDistrictRule],
            'preferred_district2' => ['required', 'string', 'max:100', $validDistrictRule, 'different:preferred_district1'],
            'preferred_district3' => ['required', 'string', 'max:100', $validDistrictRule, 'different:preferred_district1', 'different:preferred_district2'],
        ], [
            'preferred_district2.different' => 'Preferred District 2 must be different from Preferred District 1.',
            'preferred_district3.different' => 'Preferred District 3 must be different from Preferred District 1 and District 2.',
        ]);

        $candidate->update([
            'apply_school_medium' => trim($validated['apply_school_medium']),
            'preferred_district1' => trim($validated['preferred_district1']),
            'preferred_district2' => trim($validated['preferred_district2']),
            'preferred_district3' => trim($validated['preferred_district3']),
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Applied post and district preferences saved successfully.');
    }
}