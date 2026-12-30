<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>General Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="m-0">General Details</h3>
                        </div>

                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('general.store') }}" method="POST" id="generalForm">
                            @csrf

                            <!-- 1. Personal Information -->
                            <h5 class="text-primary mb-3">1. Personal Information</h5>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Father's Name:*</label>
                                    <input
                                        type="text"
                                        name="father_name"
                                        class="form-control name-field"
                                        minlength="2"
                                        maxlength="100"
                                        pattern="[A-Za-z]+(\s[A-Za-z]+)*"
                                        title="Only letters and spaces are allowed."
                                        value="{{ old('father_name', $general->father_name ?? '') }}"
                                        required
                                    >
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Mother's Name:*</label>
                                    <input
                                        type="text"
                                        name="mother_name"
                                        class="form-control name-field"
                                        minlength="2"
                                        maxlength="100"
                                        pattern="[A-Za-z]+(\s[A-Za-z]+)*"
                                        title="Only letters and spaces are allowed."
                                        value="{{ old('mother_name', $general->mother_name ?? '') }}"
                                        required
                                    >
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Guardian Name:</label>
                                    <input
                                        type="text"
                                        name="guardian_name"
                                        class="form-control name-field"
                                        minlength="2"
                                        maxlength="100"
                                        pattern="[A-Za-z]+(\s[A-Za-z]+)*"
                                        title="Only letters and spaces are allowed."
                                        value="{{ old('guardian_name', $general->guardian_name ?? '') }}"
                                    >
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Date of Birth:*</label>
                                    <input type="date" name="dob" class="form-control" value="{{ old('dob', isset($general->dob) ? $general->dob->format('Y-m-d') : '') }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Gender:*</label>
                                    <select name="gender" class="form-select" required>
                                        <option value="">Select Gender</option>
                                        @foreach(['Male', 'Female', 'Other'] as $gender)
                                            <option value="{{ $gender }}" {{ old('gender', $general->gender ?? '') == $gender ? 'selected' : '' }}>{{ $gender }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Marital Status:*</label>
                                    <select name="marital_status" id="marital_status" class="form-select" required>
                                        <option value="">Select Marital Status</option>
                                        @foreach(['Single', 'Married', 'Widowed', 'Divorced'] as $status)
                                            <option value="{{ $status }}" {{ old('marital_status', $general->marital_status ?? '') == $status ? 'selected' : '' }}>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4" id="husband_name_div">
                                    <label class="form-label">Husband Name:</label>
                                    <input
                                        type="text"
                                        name="husband_name"
                                        class="form-control name-field"
                                        minlength="2"
                                        maxlength="100"
                                        pattern="[A-Za-z]+(\s[A-Za-z]+)*"
                                        title="Only letters and spaces are allowed."
                                        value="{{ old('husband_name', $general->husband_name ?? '') }}"
                                    >
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Guardian Mobile:</label>
                                    <input
                                        type="text"
                                        name="guardian_mobile"
                                        id="guardian_mobile"
                                        class="form-control"
                                        maxlength="10"
                                        minlength="10"
                                        inputmode="numeric"
                                        pattern="\d{10}"
                                        title="Enter exactly 10 digits."
                                        value="{{ old('guardian_mobile', $general->guardian_mobile ?? '') }}"
                                    >
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Aadhaar Number:*</label>
                                    <input
                                        type="text"
                                        name="adhaar_no"
                                        id="adhaar_no"
                                        class="form-control"
                                        maxlength="12"
                                        minlength="12"
                                        inputmode="numeric"
                                        pattern="\d{12}"
                                        title="Enter exactly 12 digits."
                                        value="{{ old('adhaar_no', $general->adhaar_no ?? '') }}"
                                        required
                                    >
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- 2. Category & Citizenship -->
                            <h5 class="text-primary mb-3">2. Category & Citizenship Details</h5>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Caste:*</label>
                                    <select name="caste" class="form-select" required>
                                        <option value="">Select Caste</option>
                                        @foreach(['UR', 'OBC/MOBC', 'SC', 'ST(P)', 'ST(H)'] as $caste)
                                            <option value="{{ $caste }}" {{ old('caste', $general->caste ?? '') == $caste ? 'selected' : '' }}>{{ $caste }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Belongs to Tea Tribes?*</label>
                                    <select name="is_tea_tribes" class="form-select" required>
                                        <option value="0" {{ old('is_tea_tribes', $general->is_tea_tribes ?? '0') == '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_tea_tribes', $general->is_tea_tribes ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Indian Citizen?*</label>
                                    <select name="is_citizen" class="form-select" required>
                                        <option value="1" {{ old('is_citizen', $general->is_citizen ?? '1') == '1' ? 'selected' : '' }}>Yes</option>
                                        <option value="0" {{ old('is_citizen', $general->is_citizen ?? '') == '0' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                              

                                <div class="col-md-4">
                                    <label for="bycitizen" class="form-label">Citizenship By:</label>
                                    <select class="form-select" id="bycitizen" name="by_citizenship">
                                        <option value="">Please Select, "How are you an Indian Citizen ?"</option>
                                        @foreach([
                                            'BY BIRTH',
                                            'BY DESCENT',
                                            'BY REGISTRATION',
                                            'BY NATURALISATION',
                                        ] as $citizenBy)
                                            <option value="{{ $citizenBy }}" {{ old('by_citizenship', $general->by_citizenship ?? '') == $citizenBy ? 'selected' : '' }}>
                                                {{ $citizenBy }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Permanent Resident of Assam?*</label>
                                    <select name="is_permanent_resident_assam" class="form-select" required>
                                        <option value="1" {{ old('is_permanent_resident_assam', $general->is_permanent_resident_assam ?? '1') == '1' ? 'selected' : '' }}>Yes</option>
                                        <option value="0" {{ old('is_permanent_resident_assam', $general->is_permanent_resident_assam ?? '') == '0' ? 'selected' : '' }}>No</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Economically Weaker Section (EWS)?*</label>
                                    <select name="is_ews" id="is_ews" class="form-select" required>
                                        <option value="0" {{ old('is_ews', $general->is_ews ?? '0') == '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_ews', $general->is_ews ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                                <div class="col-md-4" id="ews_no_div">
                                    <label class="form-label">EWS Certificate No:</label>
                                    <input type="text" name="ews_certificate_no" class="form-control text-field" maxlength="100" value="{{ old('ews_certificate_no', $general->ews_certificate_no ?? '') }}">
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- 3. PWD Details -->
                            <h5 class="text-primary mb-3">3. Person with Disability (PwD) Details</h5>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Are you PwD?*</label>
                                    <select name="is_pwd" id="is_pwd" class="form-select" required>
                                        <option value="0" {{ old('is_pwd', $general->is_pwd ?? '0') == '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_pwd', $general->is_pwd ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                                <div class="col-md-4 pwd-field">
                                    <label class="form-label">PwD Percentage (40–100%):</label>
                                    <input
                                        type="number"
                                        name="pwd_percentage"
                                        id="pwd_percentage"
                                        class="form-control"
                                        inputmode="numeric"
                                        min="40"
                                        max="100"
                                        step="1"
                                        value="{{ old('pwd_percentage', $general->pwd_percentage ?? '') }}"
                                    >
                                </div>
                                <div class="col-md-12 pwd-field">
                                    <label class="form-label fw-bold">PwD Categories:</label>
                                    <div class="d-flex flex-wrap gap-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="pwd_vh" id="pwd_vh" value="1" {{ old('pwd_vh', $general->pwd_vh ?? '') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="pwd_vh">VH</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="pwd_hh" id="pwd_hh" value="1" {{ old('pwd_hh', $general->pwd_hh ?? '') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="pwd_hh">HH</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="pwd_locomotor" id="pwd_locomotor" value="1" {{ old('pwd_locomotor', $general->pwd_locomotor ?? '') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="pwd_locomotor">Locomotor</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="pwd_md" id="pwd_md" value="1" {{ old('pwd_md', $general->pwd_md ?? '') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="pwd_md">MD</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="pwd_oth" id="pwd_oth" value="1" {{ old('pwd_oth', $general->pwd_oth ?? '') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="pwd_oth">Others</label>
                                        </div>
                                    </div>
                                </div>

                                <!-- PwD Abbreviation Reference Table -->
                                <div class="col-md-12 pwd-field">
                                    <div class="card bg-light border-0 mt-2">
                                        <div class="card-body p-3">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-borderless mb-0 small">
                                                    <thead>
                                                        <tr class="border-bottom">
                                                            <th class="text-nowrap" style="width: 140px;">Abbreviation</th>
                                                            <th>Description</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td class="fw-semibold">VH</td>
                                                            <td>Blindness and low vision</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">HH</td>
                                                            <td>Deaf and hard of hearing</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">Locomotor</td>
                                                            <td>Locomotor disability including cerebral palsy, leprosy cured, dwarfism, acid attack victims and muscular dystrophy</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">OTH</td>
                                                            <td>Autism, intellectual disability, specific learning disability and mental illness</td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-semibold">MD</td>
                                                            <td>Multiple disabilities from amongst persons under clauses (a) to (d) including deaf-blindness</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- 4. Extra Curricular, NCC & Employment -->
                            <h5 class="text-primary mb-3">4. Extra Curricular, NCC & Employment Status</h5>
                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Represented in Sports?*</label>
                                    <select name="is_sports" id="is_sports" class="form-select" required>
                                        <option value="0" {{ old('is_sports', $general->is_sports ?? '0') == '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_sports', $general->is_sports ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                                <div class="col-md-4 sports-field">
                                    <label class="form-label">Sports Deputed By:</label>
                                    <input
                                        type="text"
                                        name="sports_deputed_by"
                                        class="form-control text-field"
                                        maxlength="120"
                                        pattern="[A-Za-z0-9\s.,()'-]+"
                                        title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                        value="{{ old('sports_deputed_by', $general->sports_deputed_by ?? '') }}"
                                    >
                                </div>
                                <div class="col-md-4 sports-field">
                                    <label class="form-label">Sports Certificate Issued By:</label>
                                    <input
                                        type="text"
                                        name="sports_issued_by"
                                        class="form-control text-field"
                                        maxlength="120"
                                        pattern="[A-Za-z0-9\s.,()'-]+"
                                        title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                        value="{{ old('sports_issued_by', $general->sports_issued_by ?? '') }}"
                                    >
                                </div>

                                <div class="col-md-12"></div>

                                <div class="col-md-4">
                                    <label class="form-label">Represented in Cultural?*</label>
                                    <select name="is_cultural" id="is_cultural" class="form-select" required>
                                        <option value="0" {{ old('is_cultural', $general->is_cultural ?? '0') == '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_cultural', $general->is_cultural ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                                <div class="col-md-4 cultural-field">
                                    <label class="form-label">Cultural Deputed By:</label>
                                    <input
                                        type="text"
                                        name="cultural_deputed_by"
                                        class="form-control text-field"
                                        maxlength="120"
                                        pattern="[A-Za-z0-9\s.,()'-]+"
                                        title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                        value="{{ old('cultural_deputed_by', $general->cultural_deputed_by ?? '') }}"
                                    >
                                </div>
                                <div class="col-md-4 cultural-field">
                                    <label class="form-label">Cultural Certificate Issued By:</label>
                                    <input
                                        type="text"
                                        name="cultural_issued_by"
                                        class="form-control text-field"
                                        maxlength="120"
                                        pattern="[A-Za-z0-9\s.,()'-]+"
                                        title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                        value="{{ old('cultural_issued_by', $general->cultural_issued_by ?? '') }}"
                                    >
                                </div>

                                <div class="col-md-12"></div>

                                <div class="col-md-4">
                                    <label class="form-label">NCC Certificate?*</label>
                                    <select name="is_ncc" id="is_ncc" class="form-select" required>
                                        <option value="0" {{ old('is_ncc', $general->is_ncc ?? '0') == '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_ncc', $general->is_ncc ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                                <div class="col-md-4 ncc-field">
                                    <label class="form-label">NCC Certificate Type:</label>
                                    <select name="ncc_certificate_type" class="form-select">
                                        <option value="">Select Type</option>
                                        @foreach(['A', 'B', 'C'] as $type)
                                            <option value="{{ $type }}" {{ old('ncc_certificate_type', $general->ncc_certificate_type ?? '') == $type ? 'selected' : '' }}>Certificate {{ $type }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-12"></div>

                                <div class="col-md-4">
                                    <label class="form-label">Ex-Serviceman?*</label>
                                    <select name="is_ex_serviceman" class="form-select" required>
                                        <option value="0" {{ old('is_ex_serviceman', $general->is_ex_serviceman ?? '0') == '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_ex_serviceman', $general->is_ex_serviceman ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>

                                <div class="col-md-12"></div>

                                <div class="col-md-4">
                                    <label class="form-label">Working as Teacher?*</label>
                                    <select name="is_working_as_teacher" id="is_working_as_teacher" class="form-select" required>
                                        <option value="0" {{ old('is_working_as_teacher', $general->is_working_as_teacher ?? '0') == '0' ? 'selected' : '' }}>No</option>
                                        <option value="1" {{ old('is_working_as_teacher', $general->is_working_as_teacher ?? '') == '1' ? 'selected' : '' }}>Yes</option>
                                    </select>
                                </div>
                                <div class="col-md-4 teacher-field">
                                    <label class="form-label">Working School Name:</label>
                                    <input
                                        type="text"
                                        name="working_school"
                                        class="form-control text-field"
                                        maxlength="150"
                                        pattern="[A-Za-z0-9\s.,()'-]+"
                                        title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                        value="{{ old('working_school', $general->working_school ?? '') }}"
                                    >
                                </div>
                                <div class="col-md-4 teacher-field">
                                    <label class="form-label">Working District:</label>
                                    <input
                                        type="text"
                                        name="working_district"
                                        class="form-control text-field"
                                        maxlength="100"
                                        pattern="[A-Za-z\s-]+"
                                        title="Only letters, spaces, and hyphens are allowed."
                                        value="{{ old('working_district', $general->working_district ?? '') }}"
                                    >
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-3">Save & Continue</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('generalForm');
            const isPwdSelect = document.getElementById('is_pwd');
            const pwdPctInput = document.getElementById('pwd_percentage');
            const maritalSelect = document.getElementById('marital_status');
            const husbandInput = document.querySelector('input[name="husband_name"]');
            const guardianMobileInput = document.getElementById('guardian_mobile');
            const adhaarInput = document.getElementById('adhaar_no');
            const nameFields = document.querySelectorAll('.name-field');
            const textFields = document.querySelectorAll('.text-field');

            // Auto-fill Test Data Button Injection
            const formHeading = document.querySelector('h3');
            const autoFillBtn = document.createElement('button');
            autoFillBtn.type = 'button';
            autoFillBtn.textContent = '⚡ Auto-Fill Test Data';
            autoFillBtn.className = 'btn btn-warning btn-sm float-end text-dark fw-bold';

            autoFillBtn.onclick = function () {
                const inputs = form.querySelectorAll('input, select');

                inputs.forEach(input => {
                    if (input.type === 'hidden' || input.name === '_token') return;

                    const name = input.name.toLowerCase();

                    if (input.tagName === 'SELECT') {
                        if (name === 'gender') input.value = 'Male';
                        else if (name === 'marital_status') input.value = 'Single';
                        else if (name === 'caste') input.value = 'UR';
                        else if (name === 'by_citizenship') input.value = 'BY BIRTH';
                        else if (name === 'is_citizen' || name === 'is_permanent_resident_assam') input.value = '1';
                        else if (input.options.length > 1) input.selectedIndex = 0;

                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    } else if (input.type === 'checkbox') {
                        input.checked = false;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    } else if (input.type === 'date') {
                        input.value = '1998-05-15';
                    } else if (input.type === 'text' || input.type === 'number') {
                        if (name.includes('father')) input.value = 'Ramesh Das';
                        else if (name.includes('mother')) input.value = 'Anita Das';
                        else if (name.includes('guardian_name')) input.value = 'Ramesh Das';
                        else if (name.includes('husband_name')) input.value = '';
                        else if (name.includes('guardian_mobile')) input.value = '9876543210';
                        else if (name.includes('adhaar_no')) input.value = '112233445566';
                        else if (name.includes('adhaar')) input.value = '';
                        else if (name.includes('pwd_percentage')) input.value = '40';
                        else if (name.includes('working_district')) input.value = 'Kamrup';
                        else input.value = 'Test Value';
                    }
                    input.setCustomValidity('');
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                });
            };

            if (formHeading) formHeading.parentNode.insertBefore(autoFillBtn, formHeading.nextSibling);

            // Conditional Field Visibility Toggles
            function toggleFields(triggerId, targetSelector, valueToMatch = '1', onToggle = null) {
                const trigger = document.getElementById(triggerId);
                const targets = document.querySelectorAll(targetSelector);
                if (!trigger) return;

                function check() {
                    const show = trigger.value === valueToMatch;
                    targets.forEach(el => el.style.display = show ? 'block' : 'none');
                    if (typeof onToggle === 'function') onToggle(show);
                }

                trigger.addEventListener('change', check);
                check();
            }

            toggleFields('marital_status', '#husband_name_div', 'Married', (show) => {
                if (husbandInput && !show) {
                    husbandInput.value = '';
                    husbandInput.setCustomValidity('');
                }
            });
            toggleFields('is_ews', '#ews_no_div', '1');
            toggleFields('is_pwd', '.pwd-field', '1', (show) => {
                if (pwdPctInput) {
                    pwdPctInput.required = show;
                    if (!show) {
                        pwdPctInput.value = '';
                        pwdPctInput.setCustomValidity('');
                    }
                }
            });
            toggleFields('is_sports', '.sports-field', '1');
            toggleFields('is_cultural', '.cultural-field', '1');
            toggleFields('is_ncc', '.ncc-field', '1');
            toggleFields('is_working_as_teacher', '.teacher-field', '1');

            // Name fields: letters and spaces only
            nameFields.forEach(field => {
                field.addEventListener('input', function () {
                    this.value = this.value
                        .replace(/[^A-Za-z\s]/g, '')
                        .replace(/\s{2,}/g, ' ')
                        .replace(/^\s+/, '');
                    this.setCustomValidity('');
                });

                field.addEventListener('blur', function () {
                    this.value = this.value.trim();
                });
            });

            // Sanitize text fields & block repeated punctuation like ,,,,, or -----
            function sanitizeTextField(value, isDistrict) {
                const allowedRegex = isDistrict ? /[^A-Za-z\s-]/g : /[^A-Za-z0-9\s.,()'-]/g;
                return value
                    .replace(allowedRegex, '')
                    .replace(/([.,()\s'-])\1+/g, '$1')
                    .replace(/^[.,()\s'-]+/, '');
            }

            textFields.forEach(field => {
                field.addEventListener('input', function () {
                    const isDistrict = field.name === 'working_district';
                    this.value = sanitizeTextField(this.value, isDistrict);
                    this.setCustomValidity('');
                });

                field.addEventListener('blur', function () {
                    const isDistrict = field.name === 'working_district';
                    this.value = sanitizeTextField(this.value, isDistrict).replace(/[.,()\s'-]+$/, '').trim();
                });
            });

            // Guardian Mobile: digits only, max 10
            if (guardianMobileInput) {
                guardianMobileInput.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 10);
                    this.setCustomValidity('');
                });
            }

            // Aadhaar: digits only, max 12
            if (adhaarInput) {
                adhaarInput.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 12);
                    this.setCustomValidity('');
                });
            }

            // PwD Percentage: whole numbers only, max 3 digits, capped at 100 while typing
            if (pwdPctInput) {
                pwdPctInput.addEventListener('keydown', function (e) {
                    if (['e', 'E', '+', '-', '.'].includes(e.key)) {
                        e.preventDefault();
                    }
                });

                pwdPctInput.addEventListener('input', function () {
                    let digits = this.value.replace(/\D/g, '').slice(0, 3);
                    if (digits !== '' && Number(digits) > 100) {
                        digits = '100';
                    }
                    this.value = digits;
                    this.setCustomValidity('');
                });

                pwdPctInput.addEventListener('blur', function () {
                    if (this.value === '') {
                        this.setCustomValidity('');
                        return;
                    }
                    const num = Number(this.value);
                    if (Number.isNaN(num) || num < 40) {
                        this.setCustomValidity('Enter a whole number between 40 and 100.');
                    } else if (num > 100) {
                        this.value = '100';
                        this.setCustomValidity('');
                    } else {
                        this.setCustomValidity('');
                    }
                });
            }

            // Single submit validation pass
            form.addEventListener('submit', function (e) {
                for (const field of nameFields) {
                    const isHiddenHusband = field.name === 'husband_name' && maritalSelect && maritalSelect.value !== 'Married';
                    if (isHiddenHusband) {
                        field.setCustomValidity('');
                        continue;
                    }

                    field.value = field.value.trim();
                    const val = field.value;

                    if (field.required && val === '') {
                        e.preventDefault();
                        field.setCustomValidity('This name field is required.');
                        field.reportValidity();
                        field.focus();
                        return;
                    }

                    if (val !== '' && (val.length < 2 || !/^[A-Za-z]+(\s[A-Za-z]+)*$/.test(val))) {
                        e.preventDefault();
                        field.setCustomValidity('Only letters and spaces are allowed (minimum 2 characters).');
                        field.reportValidity();
                        field.focus();
                        return;
                    }

                    field.setCustomValidity('');
                }

                for (const field of textFields) {
                    const isHiddenSports = field.closest('.sports-field') && document.getElementById('is_sports')?.value !== '1';
                    const isHiddenCultural = field.closest('.cultural-field') && document.getElementById('is_cultural')?.value !== '1';
                    const isHiddenTeacher = field.closest('.teacher-field') && document.getElementById('is_working_as_teacher')?.value !== '1';
                    const isHiddenEws = field.closest('#ews_no_div') && document.getElementById('is_ews')?.value !== '1';

                    if (isHiddenSports || isHiddenCultural || isHiddenTeacher || isHiddenEws) {
                        field.setCustomValidity('');
                        continue;
                    }

                    const isDistrict = field.name === 'working_district';
                    field.value = sanitizeTextField(field.value, isDistrict).replace(/[.,()\s'-]+$/, '').trim();
                    const val = field.value;

                    const pattern = isDistrict
                        ? /^(?=.+[A-Za-z])[A-Za-z]+(?:[ -][A-Za-z]+)*$/
                        : /^(?=.+[A-Za-z0-9])[A-Za-z0-9]+(?:[ .,'()-][A-Za-z0-9]+)*$/;

                    if (val !== '' && !pattern.test(val)) {
                        e.preventDefault();
                        field.setCustomValidity(
                            isDistrict
                                ? 'Working District must contain letters without repeated hyphens or spaces.'
                                : 'Repeated punctuation (like ,,,, or ----) or symbols-only values are not allowed.'
                        );
                        field.reportValidity();
                        field.focus();
                        return;
                    }

                    field.setCustomValidity('');
                }

                if (guardianMobileInput) {
                    const mobileVal = guardianMobileInput.value.trim();
                    if (mobileVal !== '' && !/^\d{10}$/.test(mobileVal)) {
                        e.preventDefault();
                        guardianMobileInput.setCustomValidity('Guardian Mobile must be exactly 10 digits.');
                        guardianMobileInput.reportValidity();
                        guardianMobileInput.focus();
                        return;
                    }
                    guardianMobileInput.setCustomValidity('');
                }

                if (adhaarInput) {
                    const adhaarVal = adhaarInput.value.trim();
                    if (!/^\d{12}$/.test(adhaarVal)) {
                        e.preventDefault();
                        adhaarInput.setCustomValidity('Aadhaar Number must be exactly 12 digits.');
                        adhaarInput.reportValidity();
                        adhaarInput.focus();
                        return;
                    }
                    adhaarInput.setCustomValidity('');
                }

                if (isPwdSelect && pwdPctInput && isPwdSelect.value === '1') {
                    const raw = pwdPctInput.value.trim();
                    const val = Number(raw);
                    if (!/^\d+$/.test(raw) || !Number.isInteger(val) || val < 40 || val > 100) {
                        e.preventDefault();
                        pwdPctInput.setCustomValidity('Enter a whole number between 40 and 100.');
                        pwdPctInput.reportValidity();
                        pwdPctInput.focus();
                        return;
                    }
                    pwdPctInput.setCustomValidity('');
                }
            });
        });
    </script>
</body>
</html>