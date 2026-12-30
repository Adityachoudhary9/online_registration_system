<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Preview</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h4 class="mb-0 text-center fw-bold">Candidate Application Preview</h4>
                    </div>
                    
                    <div class="card-body p-4">
                        
                        @if(session('error'))
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Personal Details -->
                        <h5 class="text-primary mb-3 border-bottom pb-2">1. Personal Details</h5>
                        <div class="row mb-4 g-3">
                            <div class="col-md-6">
                                <strong>Application / Reg. ID:</strong>
                                <div class="text-secondary">{{ $document->id ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6">
                                <strong>Full Name:</strong>
                                <div class="text-secondary">
                                    {{ trim(($document->first_name ?? '') . ' ' . ($document->middle_last_name ?? '')) ?: 'N/A' }}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <strong>Email Address:</strong>
                                <div class="text-secondary">{{ $document->email ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6">
                                <strong>Mobile Number:</strong>
                                <div class="text-secondary">{{ $document->mobile_number ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <!-- Application Details -->
                        <h5 class="text-primary mb-3 border-bottom pb-2">2. Applied Post & Qualification</h5>
                        <div class="row mb-4 g-3">
                            <div class="col-md-6">
                                <strong>Post Category:</strong>
                                <div class="text-secondary">{{ $document->post_category ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6">
                                <strong>Post Applied For:</strong>
                                <div class="text-secondary">{{ $document->post_applied_for ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6">
                                <strong>Applied TET:</strong>
                                <div class="text-secondary">{{ $document->applied_tet ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6">
                                <strong>School Medium:</strong>
                                <div class="text-secondary">{{ $document->apply_school_medium ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <!-- Preferred Districts -->
                        <h5 class="text-primary mb-3 border-bottom pb-2">3. Preferred Districts</h5>
                        <div class="row mb-4 g-3">
                            <div class="col-md-4">
                                <strong>1st Preference:</strong>
                                <div class="text-secondary">{{ $document->preferred_district1 ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-4">
                                <strong>2nd Preference:</strong>
                                <div class="text-secondary">{{ $document->preferred_district2 ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-4">
                                <strong>3rd Preference:</strong>
                                <div class="text-secondary">{{ $document->preferred_district3 ?? 'N/A' }}</div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <a href="javascript:history.back()" class="btn btn-outline-secondary px-4">
                                &larr; Edit / Go Back
                            </a>
                            
                            <form action="{{ route('final-submit') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success px-4 fw-bold">
                                    Confirm & Final Submit &rarr;
                                </button>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>