<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1: Applied Post Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">My Application</a>
            <div class="d-flex gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(!empty($warning))
            <div class="alert alert-warning">
                <strong>Notice:</strong> {{ $warning }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Step 1: Applied Post Details</h5>
            </div>
            <div class="card-body">
                @php
                    $isLocked = (bool) $candidate->is_final_submitted;
                    $selectedMedium = old('apply_school_medium', $candidate->apply_school_medium);
                    $savedD1 = old('preferred_district1', $candidate->preferred_district1);
                    $savedD2 = old('preferred_district2', $candidate->preferred_district2);
                    $savedD3 = old('preferred_district3', $candidate->preferred_district3);
                @endphp

                <form action="{{ route('post.store') }}" method="POST">
                    @csrf

                    {{-- Pre-filled from Registration (Read-only) --}}
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Post Category</label>
                            <input type="text" class="form-control bg-light" value="{{ $candidate->post_category }}" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Post Applied For</label>
                            <input type="text" class="form-control bg-light" value="{{ $candidate->post_applied_for }}" readonly>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Applied TET</label>
                            <input type="text" class="form-control bg-light" value="{{ $candidate->applied_tet }}" readonly>
                        </div>
                    </div>

                    <hr>

                    {{-- Apply School Medium --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="apply_school_medium" class="form-label fw-semibold">
                                Apply School Medium <span class="text-danger">*</span>
                            </label>
                            <select name="apply_school_medium"
                                    id="apply_school_medium"
                                    class="form-select @error('apply_school_medium') is-invalid @enderror"
                                    {{ $isLocked ? 'disabled' : 'required' }}>
                                <option value="" disabled {{ $selectedMedium ? '' : 'selected' }}>
                                    -- Select Medium --
                                </option>
                                @foreach($mediums as $medium)
                                    <option value="{{ $medium }}" {{ $selectedMedium === $medium ? 'selected' : '' }}>
                                        {{ $medium }}
                                    </option>
                                @endforeach
                            </select>
                            @error('apply_school_medium')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Preferred Districts --}}
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="preferred_district1" class="form-label fw-semibold">
                                Preferred District 1 <span class="text-danger">*</span>
                            </label>
                            <select name="preferred_district1"
                                    id="preferred_district1"
                                    class="form-select district-select @error('preferred_district1') is-invalid @enderror"
                                    data-selected="{{ $savedD1 }}"
                                    {{ $isLocked ? 'disabled' : 'required' }}>
                                <option value="" disabled selected>-- Select District 1 --</option>
                            </select>
                            @error('preferred_district1')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="preferred_district2" class="form-label fw-semibold">
                                Preferred District 2 <span class="text-danger">*</span>
                            </label>
                            <select name="preferred_district2"
                                    id="preferred_district2"
                                    class="form-select district-select @error('preferred_district2') is-invalid @enderror"
                                    data-selected="{{ $savedD2 }}"
                                    {{ $isLocked ? 'disabled' : 'required' }}>
                                <option value="" disabled selected>-- Select District 2 --</option>
                            </select>
                            @error('preferred_district2')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="preferred_district3" class="form-label fw-semibold">
                                Preferred District 3 <span class="text-danger">*</span>
                            </label>
                            <select name="preferred_district3"
                                    id="preferred_district3"
                                    class="form-select district-select @error('preferred_district3') is-invalid @enderror"
                                    data-selected="{{ $savedD3 }}"
                                    {{ $isLocked ? 'disabled' : 'required' }}>
                                <option value="" disabled selected>-- Select District 3 --</option>
                            </select>
                            @error('preferred_district3')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Back to Dashboard</a>
                        <button type="submit" class="btn btn-primary" {{ $isLocked ? 'disabled' : '' }}>
                            Save & Continue to Step 2
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const districtsByMedium = @json($districtsByMedium ?? []);
            const mediumSelect = document.getElementById('apply_school_medium');
            const districtSelects = [
                { el: document.getElementById('preferred_district1'), placeholder: '-- Select District 1 --' },
                { el: document.getElementById('preferred_district2'), placeholder: '-- Select District 2 --' },
                { el: document.getElementById('preferred_district3'), placeholder: '-- Select District 3 --' }
            ];

            function syncDuplicateDistricts() {
                const chosen = districtSelects.map(item => item.el.value).filter(Boolean);

                districtSelects.forEach(({ el }) => {
                    const currentVal = el.value;
                    Array.from(el.options).forEach(option => {
                        if (!option.value) return;
                        option.disabled = chosen.includes(option.value) && option.value !== currentVal;
                    });
                });
            }

            function populateDistricts(preserveSaved = false) {
                const medium = mediumSelect.value;
                const availableDistricts = districtsByMedium[medium] || [];

                districtSelects.forEach(({ el, placeholder }) => {
                    const targetValue = preserveSaved ? el.dataset.selected : '';
                    el.innerHTML = '';

                    const defaultOption = document.createElement('option');
                    defaultOption.value = '';
                    defaultOption.disabled = true;
                    defaultOption.textContent = placeholder;
                    el.appendChild(defaultOption);

                    let matched = false;
                    availableDistricts.forEach(district => {
                        const opt = document.createElement('option');
                        opt.value = district;
                        opt.textContent = district;
                        if (targetValue && targetValue === district) {
                            opt.selected = true;
                            matched = true;
                        }
                        el.appendChild(opt);
                    });

                    if (!matched) {
                        defaultOption.selected = true;
                    }
                });

                syncDuplicateDistricts();
            }

            populateDistricts(true);

            mediumSelect.addEventListener('change', function () {
                populateDistricts(false);
            });

            districtSelects.forEach(({ el }) => {
                el.addEventListener('change', syncDuplicateDistricts);
            });
        });
    </script>
</body>
</html>