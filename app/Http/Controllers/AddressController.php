<?php

namespace App\Http\Controllers;

use App\Models\CandidateAddress;
use App\Models\District;
use App\Models\State;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AddressController extends Controller
{
    public function showForm()
    {
        $candidateId = session('candidate_registration_id');

        if (!$candidateId) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $address = CandidateAddress::where('candidate_registration_id', $candidateId)->first();

        $districts = District::whereNotNull('district_name')
            ->orderBy('slno', 'asc')
            ->pluck('district_name')
            ->map(fn ($name) => trim((string) $name))
            ->filter(fn ($name) => $name !== '')
            ->unique()
            ->values()
            ->toArray();

        $states = State::whereNotNull('state_name')
            ->orderBy('slno', 'asc')
            ->pluck('state_name')
            ->map(fn ($name) => trim((string) $name))
            ->filter(fn ($name) => $name !== '')
            ->unique()
            ->values()
            ->toArray();

        return view('address', compact('address', 'districts', 'states'));
    }

    public function store(Request $request)
    {
        $candidateId = session('candidate_registration_id');

        if (!$candidateId) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $validated = $request->validate([
            'present_locality'         => ['nullable', 'string', 'max:255'],
            'present_village_town'     => ['required', 'string', 'max:255'],
            'present_police_station'   => ['required', 'string', 'max:255'],
            'present_district'         => ['required', 'string', 'max:255', Rule::exists('table_districts', 'district_name')],
            'present_state'            => ['required', 'string', 'max:255', Rule::exists('table_states', 'state_name')],
            'present_pincode'          => ['required', 'digits:6'],

            'permanent_locality'       => ['nullable', 'string', 'max:255'],
            'permanent_village_town'   => ['required', 'string', 'max:255'],
            'permanent_police_station' => ['required', 'string', 'max:255'],
            'permanent_district'       => ['required', 'string', 'max:255', Rule::exists('table_districts', 'district_name')],
            'permanent_state'          => ['required', 'string', 'max:255', Rule::exists('table_states', 'state_name')],
            'permanent_pincode'        => ['required', 'digits:6'],
        ]);

        CandidateAddress::updateOrCreate(
            ['candidate_registration_id' => $candidateId],
            $validated
        );

        return redirect()->route('dashboard')->with('success', 'Address details saved successfully.');
    }
}