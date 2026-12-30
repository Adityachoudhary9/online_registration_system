<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Address Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h3 class="m-0">Address Details</h3>
                            @if (app()->environment('local', 'testing'))
                                <button type="button" id="auto_fill_btn" class="btn btn-warning btn-sm text-dark fw-bold">
                                    ⚡ Auto-Fill Test Data
                                </button>
                            @endif
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('address.store') }}" method="POST" id="address_form">
                            @csrf

                            <!-- Present Address Section -->
                            <h5 class="text-primary mb-3">Present Address</h5>

                            <div class="mb-3">
                                <label for="present_locality" class="form-label">Locality C/o:</label>
                                <input
                                    type="text"
                                    name="present_locality"
                                    id="present_locality"
                                    class="form-control address-text"
                                    maxlength="150"
                                    pattern="[A-Za-z0-9\s.,()'/-]+"
                                    title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                    value="{{ old('present_locality', $address->present_locality ?? '') }}"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="present_village_town" class="form-label">Village/Town:*</label>
                                <input
                                    type="text"
                                    name="present_village_town"
                                    id="present_village_town"
                                    class="form-control address-text"
                                    maxlength="120"
                                    pattern="[A-Za-z0-9\s.,()'-]+"
                                    title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                    value="{{ old('present_village_town', $address->present_village_town ?? '') }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="present_police_station" class="form-label">Police Station:*</label>
                                <input
                                    type="text"
                                    name="present_police_station"
                                    id="present_police_station"
                                    class="form-control address-text"
                                    maxlength="120"
                                    pattern="[A-Za-z0-9\s.,()'-]+"
                                    title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                    value="{{ old('present_police_station', $address->present_police_station ?? '') }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="present_district" class="form-label">District:*</label>
                                <select name="present_district" id="present_district" class="form-select" required>
                                    <option value="">Please Select Present District</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district }}" {{ old('present_district', $address->present_district ?? '') === $district ? 'selected' : '' }}>
                                            {{ $district }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="present_state" class="form-label">State:*</label>
                                <select name="present_state" id="present_state" class="form-select" required>
                                    <option value="">Please Select Your State</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state }}" {{ old('present_state', $address->present_state ?? '') === $state ? 'selected' : '' }}>
                                            {{ $state }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="present_pincode" class="form-label">Pincode:*</label>
                                <input
                                    type="text"
                                    name="present_pincode"
                                    id="present_pincode"
                                    class="form-control pincode-field"
                                    maxlength="6"
                                    minlength="6"
                                    inputmode="numeric"
                                    pattern="[1-9]\d{5}"
                                    title="Enter a valid 6-digit pincode."
                                    value="{{ old('present_pincode', $address->present_pincode ?? '') }}"
                                    required
                                >
                            </div>

                            <hr class="my-4">

                            <!-- Permanent Address Section -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="text-primary m-0">Permanent Address</h5>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="same_as_present">
                                    <label class="form-check-label fw-bold" for="same_as_present">
                                        Same as Present Address
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="permanent_locality" class="form-label">Locality C/o:</label>
                                <input
                                    type="text"
                                    name="permanent_locality"
                                    id="permanent_locality"
                                    class="form-control address-text"
                                    maxlength="150"
                                    pattern="[A-Za-z0-9\s.,()'/-]+"
                                    title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                    value="{{ old('permanent_locality', $address->permanent_locality ?? '') }}"
                                >
                            </div>

                            <div class="mb-3">
                                <label for="permanent_village_town" class="form-label">Village/Town:*</label>
                                <input
                                    type="text"
                                    name="permanent_village_town"
                                    id="permanent_village_town"
                                    class="form-control address-text"
                                    maxlength="120"
                                    pattern="[A-Za-z0-9\s.,()'-]+"
                                    title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                    value="{{ old('permanent_village_town', $address->permanent_village_town ?? '') }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="permanent_police_station" class="form-label">Police Station:*</label>
                                <input
                                    type="text"
                                    name="permanent_police_station"
                                    id="permanent_police_station"
                                    class="form-control address-text"
                                    maxlength="120"
                                    pattern="[A-Za-z0-9\s.,()'-]+"
                                    title="Special characters like &, ^, %, * and repeated punctuation are not allowed."
                                    value="{{ old('permanent_police_station', $address->permanent_police_station ?? '') }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="permanent_district" class="form-label">District:*</label>
                                <select name="permanent_district" id="permanent_district" class="form-select" required>
                                    <option value="">Please Select Permanent District</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district }}" {{ old('permanent_district', $address->permanent_district ?? '') === $district ? 'selected' : '' }}>
                                            {{ $district }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="permanent_state" class="form-label">State:*</label>
                                <select name="permanent_state" id="permanent_state" class="form-select" required>
                                    <option value="">Please Select Your State</option>
                                    @foreach($states as $state)
                                        <option value="{{ $state }}" {{ old('permanent_state', $address->permanent_state ?? '') === $state ? 'selected' : '' }}>
                                            {{ $state }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-4">
                                <label for="permanent_pincode" class="form-label">Pincode:*</label>
                                <input
                                    type="text"
                                    name="permanent_pincode"
                                    id="permanent_pincode"
                                    class="form-control pincode-field"
                                    maxlength="6"
                                    minlength="6"
                                    inputmode="numeric"
                                    pattern="[1-9]\d{5}"
                                    title="Enter a valid 6-digit pincode."
                                    value="{{ old('permanent_pincode', $address->permanent_pincode ?? '') }}"
                                    required
                                >
                            </div>

                            <button type="submit" class="btn btn-primary w-100">Save & Continue</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const fields = ['locality', 'village_town', 'police_station', 'district', 'state', 'pincode'];
            const sameCheckbox = document.getElementById('same_as_present');
            const form = document.getElementById('address_form');

            const localityRegex = /^(?=.+[A-Za-z0-9])[A-Za-z0-9]+(?:[ .,'()/-][A-Za-z0-9]+)*$/;
            const textRegex = /^(?=.+[A-Za-z0-9])[A-Za-z0-9]+(?:[ .,'()-][A-Za-z0-9]+)*$/;
            const pincodeRegex = /^[1-9]\d{5}$/;

            function sanitizeAddressText(value, allowSlash = false) {
                const disallowed = allowSlash
                    ? /[^A-Za-z0-9\s.,()'/-]/g
                    : /[^A-Za-z0-9\s.,()'-]/g;

                return value
                    .replace(disallowed, '')
                    .replace(/([.,()'/-])\1+/g, '$1')
                    .replace(/\s{2,}/g, ' ')
                    .replace(/^[.,()'/\s-]+/, '');
            }

            function cleanAddressOnBlur(el) {
                const isLocality = el.id.endsWith('_locality');
                el.value = sanitizeAddressText(el.value, isLocality)
                    .replace(/[.,()'/\s-]+$/, '')
                    .trim();
            }

            function copyPresentToPermanent(lock = false) {
                fields.forEach((field) => {
                    const src = document.getElementById(`present_${field}`);
                    const dst = document.getElementById(`permanent_${field}`);
                    if (!src || !dst) return;

                    dst.value = src.value;
                    dst.setCustomValidity('');
                    dst.readOnly = lock && dst.tagName === 'INPUT';
                    if (dst.tagName === 'SELECT') {
                        dst.classList.toggle('pe-none', lock);
                        dst.classList.toggle('bg-light', lock);
                    }
                    dst.dispatchEvent(new Event('change', { bubbles: true }));
                });
            }

            function unlockPermanent() {
                fields.forEach((field) => {
                    const dst = document.getElementById(`permanent_${field}`);
                    if (!dst) return;
                    dst.readOnly = false;
                    dst.classList.remove('pe-none', 'bg-light');
                    dst.setCustomValidity('');
                });
            }

            // Live sanitization for address text fields
            document.querySelectorAll('.address-text').forEach((el) => {
                el.addEventListener('input', function () {
                    const isLocality = this.id.endsWith('_locality');
                    this.value = sanitizeAddressText(this.value, isLocality);
                    this.setCustomValidity('');
                });

                el.addEventListener('blur', function () {
                    cleanAddressOnBlur(this);
                    this.setCustomValidity('');
                });
            });

            // Live digits-only enforcement for pincode fields
            document.querySelectorAll('.pincode-field').forEach((el) => {
                el.addEventListener('input', function () {
                    this.value = this.value.replace(/\D/g, '').slice(0, 6);
                    this.setCustomValidity('');
                });
            });

            // Clear validity on select change
            form.querySelectorAll('select').forEach((sel) => {
                sel.addEventListener('change', function () {
                    this.setCustomValidity('');
                });
            });

            sameCheckbox.addEventListener('change', function () {
                if (this.checked) {
                    copyPresentToPermanent(true);
                } else {
                    unlockPermanent();
                }
            });

            form.addEventListener('input', function (e) {
                if (sameCheckbox.checked && e.target.id.startsWith('present_')) {
                    copyPresentToPermanent(true);
                }
            });

            form.addEventListener('change', function (e) {
                if (sameCheckbox.checked && e.target.id.startsWith('present_')) {
                    copyPresentToPermanent(true);
                }
            });

            // Single submit validation pass
            form.addEventListener('submit', function (e) {
                if (sameCheckbox.checked) {
                    copyPresentToPermanent(true);
                }

                const prefixes = sameCheckbox.checked ? ['present'] : ['present', 'permanent'];

                for (const prefix of prefixes) {
                    const locality = document.getElementById(`${prefix}_locality`);
                    const village = document.getElementById(`${prefix}_village_town`);
                    const ps = document.getElementById(`${prefix}_police_station`);
                    const district = document.getElementById(`${prefix}_district`);
                    const state = document.getElementById(`${prefix}_state`);
                    const pincode = document.getElementById(`${prefix}_pincode`);

                    [locality, village, ps].forEach((el) => {
                        if (!el) return;
                        cleanAddressOnBlur(el);
                        el.setCustomValidity('');
                    });

                    if (locality && locality.value !== '' && !localityRegex.test(locality.value)) {
                        e.preventDefault();
                        locality.setCustomValidity('Repeated punctuation (like ,,,, or ----) or symbols-only values are not allowed.');
                        locality.reportValidity();
                        locality.focus();
                        return;
                    }

                    for (const [el, label] of [
                        [village, 'Village/Town'],
                        [ps, 'Police Station'],
                    ]) {
                        if (!el) continue;
                        if (el.value === '') {
                            e.preventDefault();
                            el.setCustomValidity(`${label} is required.`);
                            el.reportValidity();
                            el.focus();
                            return;
                        }
                        if (el.value.length < 2 || !textRegex.test(el.value)) {
                            e.preventDefault();
                            el.setCustomValidity(`${label} must be at least 2 characters with no repeated punctuation or invalid symbols.`);
                            el.reportValidity();
                            el.focus();
                            return;
                        }
                    }

                    for (const [el, label] of [
                        [district, 'District'],
                        [state, 'State'],
                    ]) {
                        if (!el) continue;
                        if (!el.value) {
                            e.preventDefault();
                            el.setCustomValidity(`Please select ${label}.`);
                            el.reportValidity();
                            el.focus();
                            return;
                        }
                        el.setCustomValidity('');
                    }

                    if (pincode) {
                        pincode.value = pincode.value.replace(/\D/g, '').slice(0, 6);
                        if (!pincodeRegex.test(pincode.value)) {
                            e.preventDefault();
                            pincode.setCustomValidity('Pincode must be a valid 6-digit number.');
                            pincode.reportValidity();
                            pincode.focus();
                            return;
                        }
                        pincode.setCustomValidity('');
                    }
                }

                if (sameCheckbox.checked) {
                    copyPresentToPermanent(true);
                }
            });

            // Auto-fill test data
            const autoFillBtn = document.getElementById('auto_fill_btn');
            if (autoFillBtn) {
                autoFillBtn.addEventListener('click', function () {
                    const testValues = {
                        locality: 'House No. 12, ABC Lane',
                        village_town: 'Guwahati',
                        police_station: 'Dispur Police Station',
                        district: 'KAMRUP METROPOLITAN',
                        state: 'ASSAM',
                        pincode: '781006',
                    };

                    ['present', 'permanent'].forEach((prefix) => {
                        fields.forEach((field) => {
                            const el = document.getElementById(`${prefix}_${field}`);
                            if (!el) return;
                            el.value = testValues[field];
                            el.setCustomValidity('');
                            el.dispatchEvent(new Event('input', { bubbles: true }));
                            el.dispatchEvent(new Event('change', { bubbles: true }));
                        });
                    });
                });
            }
        });
    </script>
</body>
</html>