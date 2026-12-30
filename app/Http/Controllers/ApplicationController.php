<?php

    //  ApplicationController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CandidateApplication; // <--- Change model import here

class ApplicationController extends Controller
{
    public function preview()
    {
        $candidateId = session('candidate_registration_id');

        if (!$candidateId) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $candidate = CandidateApplication::find($candidateId);

        if (!$candidate) {
            return redirect()->route('login')->with('error', 'Registration record not found.');
        }

        if ($candidate->is_final_submitted) {
            return redirect()->route('acknowledgement');
        }

        return view('preview', compact('candidate'));
    }


    



    public function finalSubmit(Request $request)
    {
        $candidateId = session('candidate_registration_id');

        if (!$candidateId) {
            return redirect()->route('login')->with('error', 'Session expired. Please log in again.');
        }

        $candidate = CandidateApplication::find($candidateId);

        if (!$candidate) {
            return redirect()->route('login')->with('error', 'Registration record not found.');
        }

        if ($candidate->is_final_submitted) {
            return redirect()->route('acknowledgement')->with('info', 'Your application has already been submitted.');
        }

        // Updating record
        $candidate->update([
            'is_final_submitted' => 1,
            'final_submitted_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Application submitted successfully!');
    }

    /*
    public function acknowledgement()
    {
        $candidateId = session('candidate_registration_id');

        if (!$candidateId) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $candidate = CandidateApplication::find($candidateId);

        if (!$candidate) {
            return redirect()->route('login')->with('error', 'Registration record not found.');
        }
        if (!$candidate->is_final_submitted) {
            return redirect()->route('preview')->with('error', 'Please complete and submit your application first.');
        }

        return view('acknowledgement', compact('candidate'));
    }
    */
    
    public function acknowledgement()
    {
        $candidateId = session('candidate_registration_id');

        if (!$candidateId) {
            return redirect()->route('login')->with('error', 'Please log in to continue.');
        }

        $candidate = CandidateApplication::with([
            'generalDetail',
            'qualification',
            'address',
            'document',
        ])->find($candidateId);

        if (!$candidate) {
            return redirect()->route('login')->with('error', 'Registration record not found.');
        }

        if (!$candidate->is_final_submitted) {
            return redirect()->route('preview')->with('error', 'Please complete and submit your application first.');
        }

        return view('acknowledgement', compact('candidate'));
    }
}


