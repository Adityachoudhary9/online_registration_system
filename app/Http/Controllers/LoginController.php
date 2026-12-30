<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CandidateRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Display the candidate login view.
     */
    public function showLoginForm()
    {
        return view('login');
    }

    /**
     * Process candidate authentication.
     */
    public function login(Request $request)
    {
        // 1. Validate form fields
        $credentials = $request->validate([
            'post_applied_for' => 'required|string',
            'applied_tet'      => 'required|string',
            'email'            => 'required|email',
            'password'         => 'required|string',
        ]);

        // 2. Query candidate matching email, post_applied_for, AND applied_tet
        $candidate = CandidateRegistration::where('email', $credentials['email'])
            ->where('post_applied_for', $credentials['post_applied_for'])
            ->where('applied_tet', $credentials['applied_tet'])
            ->first();

        // 3. Verify candidate credentials and hashed password
        if ($candidate && Hash::check($credentials['password'], $candidate->password)) {
            // Log the candidate in using Laravel's Auth guard
            Auth::login($candidate);
            $request->session()->regenerate();

            // Store custom session ID for multi-step application forms
            session(['candidate_registration_id' => $candidate->id]);

            // Save the session explicitly to ensure it persists across redirection
            $request->session()->save();

            return redirect()->route('dashboard')
                ->with('success', 'Welcome back, ' . $candidate->first_name . '!');
        }

        // 4. Return error if verification fails
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records for the selected post and TET type.',
        ])->withInput($request->except('password'));
    }

   
    public function logout(Request $request)
    {
        Auth::logout();

        // Forget the custom candidate session
        $request->session()->forget('candidate_registration_id');

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}