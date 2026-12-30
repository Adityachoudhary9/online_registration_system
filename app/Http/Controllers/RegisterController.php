<?php
//  RegisterController.php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CandidateRegistration;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Show Registration Form
    public function showForm()
    {
        return view('register');
    }

    // Process Registration Submission
    public function store(Request $request)
    {
        // 1. Validate all inputs
        $validatedData = $request->validate([
            'post_category'    => 'required|in:LOWER PRIMARY,UPPER PRIMARY',
            'post_applied_for' => 'required|string',
            'applied_tet'      => 'required|in:Assam TET,Central TET',
            
            // First Name: Letters, spaces, hyphens, and apostrophes
            'first_name'       => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z\s\-\']+$/'],
            
            // Middle & Last Name: Optional
            'middle_last_name' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z\s\-\']+$/'],
            
            // Mobile Number: Exactly 10 digits and unique in table
            'mobile_number'    => ['required', 'string', 'regex:/^\d{10}$/', 'unique:candidate_registrations,mobile_number'], 
            
            // Email: Valid email and unique in table
            'email'            => 'required|string|email|max:255|unique:candidate_registrations,email',
            
            // Password: Minimum 8 characters with password_confirmation matching
            'password'         => ['required', 'string', 'min:8', 'confirmed'],

        ], [
            'first_name.regex'       => 'The first name may only contain letters, spaces, hyphens, and apostrophes.',
            'middle_last_name.regex' => 'The middle & last name may only contain letters, spaces, hyphens, and apostrophes.',
            'mobile_number.regex'    => 'The mobile number must be exactly 10 digits.',
            'mobile_number.unique'   => 'This mobile number is already registered.',
            'email.unique'           => 'This email address is already registered.',
        ]);

        // 2. Hash the password securely
        $validatedData['password'] = Hash::make($validatedData['password']);

        // 3. Save candidate to database and capture the instance
        $candidate = CandidateRegistration::create($validatedData);

        // 4. Store candidate ID in session so subsequent steps recognize them
        session(['candidate_registration_id' => $candidate->id]);

        // Optional: If you want to log them in via guard immediately
        // auth()->guard('candidate')->login($candidate);

        // 5. Redirect to login (or straight to Step 1 if auto-logged in)
        return redirect()->route('login')->with('success', 'Registration successful! Please log in to proceed.');
    }
}