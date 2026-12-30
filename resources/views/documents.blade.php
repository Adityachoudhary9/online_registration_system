<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 4: Documents Upload</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Step 4: Upload Required Documents</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        <!-- General Alert Container -->
                        <div id="alert-container"></div>
<form id="documentForm">
    @csrf

    <div class="row">
        <!-- Photo -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Passport Photograph (JPG, PNG)</label>
            <input type="file" class="form-control single-upload" name="piclocation" data-field="piclocation">
            <div id="status_piclocation" class="mt-1"></div>
            @if(isset($document->piclocation))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->piclocation) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Signature -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Candidate Signature (JPG, PNG)</label>
            <input type="file" class="form-control single-upload" name="signlocation" data-field="signlocation">
            <div id="status_signlocation" class="mt-1"></div>
            @if(isset($document->signlocation))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->signlocation) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- HSLC Admit / Birth Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">HSLC Admit / Birth Certificate</label>
            <input type="file" class="form-control single-upload" name="hslcadmit_birthcertificate" data-field="hslcadmit_birthcertificate" accept="application/pdf">
            <div id="status_hslcadmit_birthcertificate" class="mt-1"></div>
            @if(isset($document->hslcadmit_birthcertificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->hslcadmit_birthcertificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- HSLC Marksheet -->
        <div class="col-md-6 mb-3">
            <label class="form-label">HSLC Marksheet</label>
            <input type="file" class="form-control single-upload" name="hslc_marksheet" data-field="hslc_marksheet" accept="application/pdf">
            <div id="status_hslc_marksheet" class="mt-1"></div>
            @if(isset($document->hslc_marksheet))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->hslc_marksheet) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Higher Secondary (HS) Marksheet -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Higher Secondary (HS) Marksheet</label>
            <input type="file" class="form-control single-upload" name="hs_marksheet" data-field="hs_marksheet" accept="application/pdf">
            <div id="status_hs_marksheet" class="mt-1"></div>
            @if(isset($document->hs_marksheet))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->hs_marksheet) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Higher Secondary (HS) Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Higher Secondary (HS) Certificate</label>
            <input type="file" class="form-control single-upload" name="hs_certificate" data-field="hs_certificate" accept="application/pdf"> 
            <div id="status_hs_certificate" class="mt-1"></div>
            @if(isset($document->hs_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->hs_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Graduation Marksheet -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Graduation Marksheet</label>
            <input type="file" class="form-control single-upload" name="grads_marksheet" data-field="grads_marksheet" accept="application/pdf">
            <div id="status_grads_marksheet" class="mt-1"></div>
            @if(isset($document->grads_marksheet))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->grads_marksheet) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Graduation Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Graduation Certificate</label>
            <input type="file" class="form-control single-upload" name="grads_certificate" data-field="grads_certificate" accept="application/pdf">
            <div id="status_grads_certificate" class="mt-1"></div>
            @if(isset($document->grads_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->grads_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Master's Marksheet -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Master's Marksheet (Optional)</label>
            <input type="file" class="form-control single-upload" name="master_marksheet" data-field="master_marksheet" accept="application/pdf">
            <div id="status_master_marksheet" class="mt-1"></div>
            @if(isset($document->master_marksheet))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->master_marksheet) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Master's Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Master's Certificate (Optional)</label>
            <input type="file" class="form-control single-upload" name="master_certificate" data-field="master_certificate" accept="application/pdf">
            <div id="status_master_certificate" class="mt-1"></div>
            @if(isset($document->master_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->master_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- TET Marksheet -->
        <div class="col-md-6 mb-3">
            <label class="form-label">TET Marksheet</label>
            <input type="file" class="form-control single-upload" name="tet_marksheet" data-field="tet_marksheet" accept="application/pdf">
            <div id="status_tet_marksheet" class="mt-1"></div>
            @if(isset($document->tet_marksheet))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->tet_marksheet) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- TET Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">TET Certificate</label>
            <input type="file" class="form-control single-upload" name="tet_certificate" data-field="tet_certificate" accept="application/pdf">
            <div id="status_tet_certificate" class="mt-1"></div>
            @if(isset($document->tet_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->tet_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Professional Qualification Marksheet -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Professional Qualification Marksheet</label>
            <input type="file" class="form-control single-upload" name="pq_marksheet" data-field="pq_marksheet" accept="application/pdf">
            <div id="status_pq_marksheet" class="mt-1"></div>
            @if(isset($document->pq_marksheet))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->pq_marksheet) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Professional Qualification Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Professional Qualification Certificate</label>
            <input type="file" class="form-control single-upload" name="pq_certificate" data-field="pq_certificate" accept="application/pdf">
            <div id="status_pq_certificate" class="mt-1"></div>
            @if(isset($document->pq_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->pq_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Sports Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Sports Certificate</label>
            <input type="file" class="form-control single-upload" name="sport_certificate" data-field="sport_certificate" accept="application/pdf">
            <div id="status_sport_certificate" class="mt-1"></div>
            @if(isset($document->sport_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->sport_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- NCC Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">NCC Certificate</label>
            <input type="file" class="form-control single-upload" name="ncc_certificate" data-field="ncc_certificate" accept="application/pdf">
            <div id="status_ncc_certificate" class="mt-1"></div>
            @if(isset($document->ncc_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->ncc_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Cultural Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Cultural Certificate</label>
            <input type="file" class="form-control single-upload" name="cultural_certificate" data-field="cultural_certificate" accept="application/pdf">
            <div id="status_cultural_certificate" class="mt-1"></div>
            @if(isset($document->cultural_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->cultural_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Caste Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Caste Certificate</label>
            <input type="file" class="form-control single-upload" name="caste_certificate" data-field="caste_certificate" accept="application/pdf">
            <div id="status_caste_certificate" class="mt-1"></div>
            @if(isset($document->caste_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->caste_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- EWS Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">EWS Certificate</label>
            <input type="file" class="form-control single-upload" name="ews_certificate" data-field="ews_certificate" accept="application/pdf">
            <div id="status_ews_certificate" class="mt-1"></div>
            @if(isset($document->ews_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->ews_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- PWD Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">PWD Certificate</label>
            <input type="file" class="form-control single-upload" name="pwd_certificate" data-field="pwd_certificate" accept="application/pdf">
            <div id="status_pwd_certificate" class="mt-1"></div>
            @if(isset($document->pwd_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->pwd_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Ex-Serviceman Proof -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Ex-Serviceman Proof</label>
            <input type="file" class="form-control single-upload" name="ex_serviceman_proof" data-field="ex_serviceman_proof" accept="application/pdf">
            <div id="status_ex_serviceman_proof" class="mt-1"></div>
            @if(isset($document->ex_serviceman_proof))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->ex_serviceman_proof) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Specimen Copy A -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Specimen Copy A</label>
            <input type="file" class="form-control single-upload" name="speciman_copy_A" data-field="speciman_copy_A" accept="application/pdf">
            <div id="status_speciman_copy_A" class="mt-1"></div>
            @if(isset($document->speciman_copy_A))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->speciman_copy_A) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- PRC Certificate -->
        <div class="col-md-6 mb-3">
            <label class="form-label">PRC Certificate</label>
            <input type="file" class="form-control single-upload" name="prc_certificate" data-field="prc_certificate" accept="application/pdf">
            <div id="status_prc_certificate" class="mt-1"></div>
            @if(isset($document->prc_certificate))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->prc_certificate) }}" target="_blank">View</a></small>
            @endif
        </div>

        <!-- Aadhaar Card Document -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Aadhaar Card Document</label>
            <input type="file" class="form-control single-upload" name="aadharcard" data-field="aadharcard" accept="application/pdf">
            <div id="status_aadharcard" class="mt-1"></div>
            @if(isset($document->aadharcard))
                <small class="text-muted">Uploaded: <a href="{{ asset('storage/' . $document->aadharcard) }}" target="_blank">View</a></small>
            @endif
        </div>
    </div>


    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Previous Step</a>
        <a href="{{ route('dashboard') }}" class="btn btn-success">Proceed to Dashboard</a>
    </div>


</form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Independent Single-File AJAX Upload Script -->
    <script>
        document.querySelectorAll('.single-upload').forEach(input => {
            input.addEventListener('change', function() {
                let fileInput = this;
                let fieldName = fileInput.getAttribute('data-field');
                let statusDiv = document.getElementById('status_' + fieldName);

                if (fileInput.files.length === 0) return;

                let formData = new FormData();
                formData.append(fieldName, fileInput.files[0]);
                formData.append('field_name', fieldName);
                formData.append('_token', '{{ csrf_token() }}');

                statusDiv.innerHTML = '<small class="text-primary">Uploading...</small>';

                fetch('{{ route("documents.upload.single") }}', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: formData
                })
                .then(response => response.json().then(data => ({ status: response.status, body: data })))
                .then(res => {
                    if (res.status === 200 && res.body.success) {
                        statusDiv.innerHTML = `<small class="text-success">${res.body.message}</small>`;
                    } else if (res.status === 422) {
                        let errors = res.body.errors;
                        let firstError = Object.values(errors)[0][0];
                        statusDiv.innerHTML = `<small class="text-danger">${firstError}</small>`;
                    } else {
                        statusDiv.innerHTML = `<small class="text-danger">Upload failed.</small>`;
                    }
                })
                .catch(error => {
                    statusDiv.innerHTML = `<small class="text-danger">Network error.</small>`;
                    console.error('Error:', error);
                });
            });
        });
    </script>
</body>
</html>