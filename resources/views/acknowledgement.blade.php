<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Acknowledgement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .ack-container {
            max-width: 850px;
            margin: 0 auto;
            background: #fff;
            padding: 30px;
            border: 1px solid #dee2e6;
        }
        .photo-box {
            width: 130px;
            height: 150px;
            border: 1px solid #adb5bd;
            object-fit: cover;
        }
        .sign-box {
            width: 160px;
            height: 55px;
            border: 1px solid #adb5bd;
            object-fit: contain;
        }
        .section-heading {
            background-color: #f1f3f5;
            padding: 6px 12px;
            font-weight: 700;
            font-size: 0.95rem;
            border-left: 4px solid #212529;
            margin-top: 20px;
            margin-bottom: 12px;
        }
        @media print {
            body {
                background-color: #fff !important;
                font-size: 11pt;
            }
            .no-print {
                display: none !important;
            }
            .ack-container {
                border: none;
                padding: 0;
                max-width: 100%;
                box-shadow: none !important;
            }
            .section-heading {
                background-color: #f1f3f5 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body class="bg-light">

    @php
        $general = $candidate->generalDetail;
        $qual    = $candidate->qualification;
        $addr    = $candidate->address;
        $doc     = $candidate->document;
    @endphp

    <!-- Top Navigation (Hidden during print) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 no-print">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">My Application</a>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <!-- Action Buttons (Hidden during print) -->
        <div class="d-flex justify-content-between align-items-center mb-3 no-print" style="max-width: 850px; margin: 0 auto;">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">&larr; Back to Dashboard</a>
            <button onclick="window.print()" class="btn btn-success fw-bold">
                🖨️ Print Acknowledgement
            </button>
        </div>

        <!-- Printable Acknowledgement Slip -->
        <div class="ack-container shadow-sm">
            
            <!-- Header -->
            <div class="text-center border-bottom pb-3 mb-3">
                <h4 class="fw-bold text-uppercase mb-1">Application Acknowledgement Receipt</h4>
                <p class="text-muted mb-0 small">Online Application Portal</p>
            </div>

            <!-- Reference & Submission Info -->
            <div class="row mb-3">
                <div class="col-6">
                    <strong>Application No:</strong> 
                    <span class="text-primary fw-bold">{{ 'APP-' . str_pad($candidate->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="col-6 text-end">
                    <strong>Submitted On:</strong> 
                    {{ ($candidate->final_submitted_at ?? $candidate->updated_at)->format('d-m-Y h:i A') }}
                </div>
            </div>

            <!-- 1. Post & District Preferences (candidate_registrations) -->
            <div class="section-heading">1. Post &amp; District Preferences</div>
            <table class="table table-sm table-bordered mb-0">
                <tbody>
                    <tr>
                        <th width="25%">Post Category</th>
                        <td width="25%">{{ $candidate->post_category ?? 'N/A' }}</td>
                        <th width="25%">Post Applied For</th>
                        <td width="25%">{{ $candidate->post_applied_for ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Applied TET</th>
                        <td>{{ $candidate->applied_tet ?? 'N/A' }}</td>
                        <th>School Medium</th>
                        <td>{{ $candidate->apply_school_medium ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Preferred Districts</th>
                        <td colspan="3">
                            1. {{ $candidate->preferred_district1 ?? 'N/A' }} &nbsp;|&nbsp;
                            2. {{ $candidate->preferred_district2 ?? 'N/A' }} &nbsp;|&nbsp;
                            3. {{ $candidate->preferred_district3 ?? 'N/A' }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- 2. Candidate Details (candidate_registrations + candidate_general_details) -->
            <div class="section-heading">2. Candidate Details</div>
            <div class="row">
                <div class="col-9">
                    <table class="table table-sm table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th width="38%">Candidate Name</th>
                                <td>{{ $candidate->full_name ?: 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Father's Name</th>
                                <td>{{ $general?->father_name ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Mother's Name</th>
                                <td>{{ $general?->mother_name ?? 'N/A' }}</td>
                            </tr>
                            @if(!empty($general?->guardian_name))
                            <tr>
                                <th>Guardian Name / Mobile</th>
                                <td>{{ $general->guardian_name }} ({{ $general->guardian_mobile ?? 'N/A' }})</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Date of Birth</th>
                                <td>{{ $general?->dob ? $general->dob->format('d-m-Y') : 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Gender / Marital Status</th>
                                <td>
                                    {{ $general?->gender ?? 'N/A' }} / {{ $general?->marital_status ?? 'N/A' }}
                                    @if(!empty($general?->husband_name)) (Husband: {{ $general->husband_name }}) @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Caste &amp; Reservation</th>
                                <td>
                                    {{ $general?->caste ?? 'N/A' }}
                                    @if($general?->is_tea_tribes) | Tea Tribes @endif
                                    @if($general?->is_ews) | EWS ({{ $general->ews_certificate_no }}) @endif
                                    @if($general?->is_pwd) | PwD ({{ $general->pwd_percentage }}%) @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Assam Permanent Resident</th>
                                <td>{{ $general?->is_permanent_resident_assam ? 'Yes' : 'No' }}</td>
                            </tr>
                            <tr>
                                <th>Other Categories</th>
                                <td>
                                    @php
                                        $extras = [];
                                        if ($general?->is_ex_serviceman) $extras[] = 'Ex-Serviceman';
                                        if ($general?->is_sports) $extras[] = 'Sports (' . $general->sports_deputed_by . ')';
                                        if ($general?->is_cultural) $extras[] = 'Cultural (' . $general->cultural_deputed_by . ')';
                                        if ($general?->is_ncc) $extras[] = 'NCC (' . $general->ncc_certificate_type . ')';
                                        if ($general?->is_working_as_teacher) $extras[] = 'Working Teacher (' . $general->working_school . ', ' . $general->working_district . ')';
                                    @endphp
                                    {{ count($extras) ? implode(' | ', $extras) : 'None' }}
                                </td>
                            </tr>
                            <tr>
                                <th>Email / Mobile</th>
                                <td>{{ $candidate->email ?? 'N/A' }} / {{ $candidate->mobile_number ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <th>Aadhaar Number</th>
                                <td>{{ $general?->adhaar_no ? 'XXXX-XXXX-' . substr($general->adhaar_no, -4) : 'N/A' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-3 text-center d-flex flex-column align-items-center justify-content-start">
                    @if(!empty($doc?->piclocation))
                        <img src="{{ asset('storage/' . $doc->piclocation) }}" alt="Photo" class="photo-box mb-2">
                    @else
                        <div class="photo-box d-flex align-items-center justify-content-center text-muted small mb-2">Photo</div>
                    @endif
                </div>
            </div>

            <!-- 3. Address Details (candidate_addresses) -->
            <div class="section-heading">3. Address Details</div>
            <table class="table table-sm table-bordered mb-0">
                <thead>
                    <tr class="table-light">
                        <th width="50%">Present / Correspondence Address</th>
                        <th width="50%">Permanent Address</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            {{ $addr?->present_locality ?? 'N/A' }}, {{ $addr?->present_village_town ?? '' }}<br>
                            PS: {{ $addr?->present_police_station ?? 'N/A' }}<br>
                            District: {{ $addr?->present_district ?? '' }}, State: {{ $addr?->present_state ?? '' }}<br>
                            PIN: {{ $addr?->present_pincode ?? '' }}
                        </td>
                        <td>
                            {{ $addr?->permanent_locality ?? 'N/A' }}, {{ $addr?->permanent_village_town ?? '' }}<br>
                            PS: {{ $addr?->permanent_police_station ?? 'N/A' }}<br>
                            District: {{ $addr?->permanent_district ?? '' }}, State: {{ $addr?->permanent_state ?? '' }}<br>
                            PIN: {{ $addr?->permanent_pincode ?? '' }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <!-- 4. Qualification Details (candidate_qualifications) -->
            <div class="section-heading">4. Academic &amp; Professional Qualifications</div>
            <table class="table table-sm table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Examination</th>
                        <th>Board / University</th>
                        <th>Roll No.</th>
                        <th>Year</th>
                        <th>Marks</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    @if($qual?->hslc_yop)
                    <tr>
                        <td>HSLC (10th)</td>
                        <td>-</td>
                        <td>-</td>
                        <td>{{ $qual->hslc_yop }}</td>
                        <td>{{ $qual->hslc_marks_obtained }} / {{ $qual->hslc_total_marks }}</td>
                        <td>{{ $qual->hslc_percentage }}%</td>
                    </tr>
                    @endif

                    @if($qual?->hs_yop)
                    <tr>
                        <td>{{ $qual->hs_exam_name ?? 'HS (12th)' }} ({{ $qual->hs_stream }})</td>
                        <td>{{ $qual->hs_board }} ({{ $qual->hs_state }})</td>
                        <td>{{ $qual->hs_roll_no }}</td>
                        <td>{{ $qual->hs_yop }}</td>
                        <td>{{ $qual->hs_marks_obtained }} / {{ $qual->hs_total_marks }}</td>
                        <td>{{ $qual->hs_percentage }}%</td>
                    </tr>
                    @endif

                    @if($qual?->graduation_yop)
                    <tr>
                        <td>Graduation ({{ $qual->graduation_degree }})</td>
                        <td>{{ $qual->graduation_board === 'Other' ? $qual->graduation_board_other : $qual->graduation_board }} ({{ $qual->graduation_state }})</td>
                        <td>{{ $qual->graduation_roll_no }}</td>
                        <td>{{ $qual->graduation_yop }}</td>
                        <td>{{ $qual->graduation_marks_obtained }} / {{ $qual->graduation_total_marks }}</td>
                        <td>{{ $qual->graduation_percentage }}%</td>
                    </tr>
                    @endif

                    @if($qual?->master_yop)
                    <tr>
                        <td>Post Graduation ({{ $qual->master_degree }})</td>
                        <td>{{ $qual->master_board }} ({{ $qual->master_state }})</td>
                        <td>{{ $qual->master_roll_no }}</td>
                        <td>{{ $qual->master_yop }}</td>
                        <td>{{ $qual->master_marks_obtained }} / {{ $qual->master_total_marks }}</td>
                        <td>{{ $qual->master_percentage }}%</td>
                    </tr>
                    @endif

                    @if($qual?->pq_yop)
                    <tr>
                        <td>{{ $qual->primary_qualification }} ({{ $qual->pq_institute }})</td>
                        <td>{{ $qual->pq_board }} ({{ $qual->pq_state }})</td>
                        <td>{{ $qual->pq_roll_no }}</td>
                        <td>{{ $qual->pq_yop }}</td>
                        <td>{{ $qual->pq_marks_obtained }} / {{ $qual->pq_total_marks }}</td>
                        <td>{{ $qual->pq_percentage }}%</td>
                    </tr>
                    @endif

                    @if($qual?->tet_yop)
                    <tr>
                        <td>TET ({{ $qual->language_i_in_tet }} / {{ $qual->language_ii_in_tet }})</td>
                        <td>{{ $qual->tet_board }} ({{ $qual->tet_state }})</td>
                        <td>{{ $qual->lp_tet_roll_no ?? $qual->up_tet_roll_no }}</td>
                        <td>{{ $qual->tet_yop }}</td>
                        <td>{{ $qual->tet_marks_obtained }} / {{ $qual->tet_total_marks }}</td>
                        <td>{{ $qual->tet_percentage }}%</td>
                    </tr>
                    @endif
                </tbody>
            </table>

            <!-- 5. Uploaded Documents Status (candidate_documents) -->
            <div class="section-heading">5. Documents Uploaded</div>
            @php
                $docMap = [
                    'Passport Photograph'       => $doc?->piclocation,
                    'Signature'                 => $doc?->signlocation,
                    'HSLC Admit / Birth Cert.'  => $doc?->hslcadmit_birthcertificate,
                    'HSLC Marksheet'            => $doc?->hslc_marksheet,
                    'HS Marksheet'              => $doc?->hs_marksheet,
                    'HS Certificate'            => $doc?->hs_certificate,
                    'Graduation Marksheet'      => $doc?->grads_marksheet,
                    'Graduation Certificate'    => $doc?->grads_certificate,
                    'Master Marksheet'          => $doc?->master_marksheet,
                    'Master Certificate'        => $doc?->master_certificate,
                    'TET Marksheet'             => $doc?->tet_marksheet,
                    'TET Certificate'           => $doc?->tet_certificate,
                    'Prof. Qual. Marksheet'     => $doc?->pq_marksheet,
                    'Prof. Qual. Certificate'   => $doc?->pq_certificate,
                    'Sports Certificate'        => $doc?->sport_certificate,
                    'NCC Certificate'           => $doc?->ncc_certificate,
                    'Cultural Certificate'      => $doc?->cultural_certificate,
                    'Caste Certificate'         => $doc?->caste_certificate,
                    'EWS Certificate'           => $doc?->ews_certificate,
                    'PwD Certificate'           => $doc?->pwd_certificate,
                    'Ex-Serviceman Proof'       => $doc?->ex_serviceman_proof,
                    'Specimen Copy A'           => $doc?->speciman_copy_A,
                    'PRC Certificate'           => $doc?->prc_certificate,
                    'Aadhaar Card'              => $doc?->aadharcard,
                ];
                $uploadedDocs = array_filter($docMap);
            @endphp

            <table class="table table-sm table-bordered mb-4">
                <tbody>
                    @forelse(array_chunk($uploadedDocs, 2, true) as $pair)
                        <tr>
                            @foreach($pair as $label => $path)
                                <th width="32%">{{ $label }}</th>
                                <td width="18%" class="text-success fw-semibold">Uploaded</td>
                            @endforeach
                            @if(count($pair) === 1)
                                <th width="32%"></th>
                                <td width="18%"></td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">No documents uploaded.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Declaration & Signature -->
            <div class="border-top pt-3 mt-4">
                <p class="small text-muted mb-4">
                    <strong>Declaration:</strong> I hereby declare that all statements made in this application are true, complete, and correct to the best of my knowledge and belief.
                </p>
                <div class="d-flex justify-content-between align-items-end">
                    <div class="small text-muted">
                        Printed on: {{ now()->format('d-m-Y H:i:s') }}
                    </div>
                    <div class="text-center">
                        @if(!empty($doc?->signlocation))
                            <img src="{{ asset('storage/' . $doc->signlocation) }}" alt="Signature" class="sign-box d-block mb-1">
                        @else
                            <div class="sign-box d-flex align-items-center justify-content-center text-muted small mb-1">Signature</div>
                        @endif
                        <span class="small fw-bold">Signature of Candidate</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>