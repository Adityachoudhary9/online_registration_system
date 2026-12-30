<?php

	//DocumentController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CandidateDocument;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function showForm()
    {
        $candidateId = session('candidate_registration_id') ?? 1; 
        $document = CandidateDocument::where('candidate_registration_id', $candidateId)->first();

        return view('documents', compact('document'));
    }

    public function uploadSingle(Request $request)
{
    try {
        $candidateId = session('candidate_registration_id') ?? 1;
        $field = $request->input('field_name');

        if (!$field || !$request->hasFile($field)) {
            return response()->json(['success' => false, 'message' => 'No file provided.'], 400);
        }

        // Validate the specific file being uploaded
        $request->validate([
            $field => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        $file = $request->file($field);
        $ext = $file->getClientOriginalExtension();

        // Apply custom naming convention and folder structure
        if ($field === 'piclocation') {
            $folder = 'photo';
            $filename = $candidateId . '_P.' . $ext;
        } elseif ($field === 'signlocation') {
            $folder = 'signature';
            $filename = $candidateId . '_S.' . $ext;
        } else {
            $folder = $field;
            $filename = $candidateId . '_' . $field . '.' . $ext;
        }

        // Store file in storage/app/public/{folder}
        $path = $file->storeAs($folder, $filename, 'public');

        // Update database record
        CandidateDocument::updateOrCreate(
            ['candidate_registration_id' => $candidateId],
            [$field => $path]
        );

        return response()->json([
            'success' => true,
            'message' => 'Uploaded successfully!'
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        // Return exact validation error (e.g. file too large or wrong format)
        $errors = $e->errors();
        $firstError = reset($errors)[0] ?? 'Validation failed.';
        return response()->json(['success' => false, 'message' => $firstError], 422);

    } catch (\Exception $e) {
        // Return general server error message
        return response()->json(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()], 500);
    }
}
    public function store(Request $request)
{
    // Temporary debug test: Check what files are actually arriving
    dd($request->all(), $request->hasFile('piclocation'));

    $candidateId = session('candidate_registration_id') ?? 1;
    // ... rest of your code
}

    public function storeyy(Request $request)
    {
        $candidateId = session('candidate_registration_id') ?? 1;

        // 1. Validation rules
        $request->validate([
            'piclocation' => 'nullable|file|mimes:jpeg,png,jpg|max:2048',
            'signlocation' => 'nullable|file|mimes:jpeg,png,jpg|max:1024',
            'hslcadmit_birthcertificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'hslc_marksheet' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'hs_marksheet' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'hs_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'grads_marksheet' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'grads_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'master_marksheet' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'master_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'tet_marksheet' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'tet_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'pq_marksheet' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'pq_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'sport_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'ncc_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'cultural_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'caste_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'ews_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'pwd_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'ex_serviceman_proof' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'speciman_copy_A' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'prc_certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'aadharcard' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
        ]);

        $fileFields = [
            'piclocation', 'signlocation', 'hslcadmit_birthcertificate', 'hslc_marksheet',
            'hs_marksheet', 'hs_certificate', 'grads_marksheet', 'grads_certificate',
            'master_marksheet', 'master_certificate', 'tet_marksheet', 'tet_certificate',
            'pq_marksheet', 'pq_certificate', 'sport_certificate', 'ncc_certificate',
            'cultural_certificate', 'caste_certificate', 'ews_certificate', 'pwd_certificate',
            'ex_serviceman_proof', 'speciman_copy_A', 'prc_certificate', 'aadharcard'
        ];

        $dataToSave = ['candidate_registration_id' => $candidateId];

        // 2. Custom storage logic per document type
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $ext = $file->getClientOriginalExtension();

                if ($field === 'piclocation') {
                    // Folder: photo | Format: CandidateID_P.ext
                    $folder = 'photo';
                    $filename = $candidateId . '_P.' . $ext;
                } elseif ($field === 'signlocation') {
                    // Folder: signature | Format: CandidateID_S.ext
                    $folder = 'signature';
                    $filename = $candidateId . '_S.' . $ext;
                } else {
                    // Folder: DocumentType name | Format: CandidateID_DocumentType.ext
                    $folder = $field;
                    $filename = $candidateId . '_' . $field . '.' . $ext;
                }

                // Store file directly into the public disk target directory with custom name
                $path = $file->storeAs($folder, $filename, 'public');
                $dataToSave[$field] = $path;
            }
        }

        // 3. Update or create database record
        CandidateDocument::updateOrCreate(
            ['candidate_registration_id' => $candidateId],
            $dataToSave
        );

        // 4. Respond appropriately for AJAX or standard form requests
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Documents uploaded and saved successfully!',
                'redirect' => route('dashboard')
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Documents uploaded successfully!');
    }
}