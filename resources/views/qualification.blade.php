<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 3: Educational & Professional Qualifications</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-5xl mx-auto bg-white p-8 rounded-lg shadow-md">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6 border-b pb-3">
                <h2 class="text-2xl font-bold text-gray-800">Step 3: Educational & Professional Qualifications</h2>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $fmtNum = function ($val, $decimals = null) {
                    if ($val === null || $val === '') return '';
                    $num = (float) $val;
                    return $decimals !== null ? number_format($num, $decimals, '.', '') : (string) $num;
                };
                $statesList = $states ?? [];
            @endphp

            <form action="{{ route('qualification.store') }}" method="POST" id="qualification_form">
                @csrf

                <!-- 1. HSLC / Class 10 Details -->
                <fieldset class="mb-8 border border-gray-300 p-5 rounded-lg">
                    <legend class="text-lg font-semibold text-blue-600 px-2">1. HSLC (10th) / Equivalent Details *</legend>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-2">
                        <div>
                            <label for="hslc_yop" class="block text-sm font-medium text-gray-700">Year of Passing</label>
                            <select name="hslc_yop" id="hslc_yop" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-validated" required>
                                <option value="">-- Select Year --</option>
                                @for ($year = 2025; $year >= 1990; $year--)
                                    <option value="{{ $year }}" {{ old('hslc_yop', $qualification->hslc_yop ?? '') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div>
                            <label for="hslc_total_marks" class="block text-sm font-medium text-gray-700">Total Marks</label>
                            <input type="number" step="any" min="0" max="9999" name="hslc_total_marks" id="hslc_total_marks" value="{{ old('hslc_total_marks', $fmtNum($qualification->hslc_total_marks ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit" required>
                        </div>
                        <div>
                            <label for="hslc_marks_obtained" class="block text-sm font-medium text-gray-700">Marks Obtained</label>
                            <input type="number" step="any" min="0" max="9999" name="hslc_marks_obtained" id="hslc_marks_obtained" value="{{ old('hslc_marks_obtained', $fmtNum($qualification->hslc_marks_obtained ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit" required>
                        </div>
                        <div>
                            <label for="hslc_percentage" class="block text-sm font-medium text-gray-700">Percentage (%)</label>
                            <input type="number" step="0.001" min="0" max="100" name="hslc_percentage" id="hslc_percentage" value="{{ old('hslc_percentage', $fmtNum($qualification->hslc_percentage ?? null, 3)) }}" readonly class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100 cursor-not-allowed" required>
                        </div>
                    </div>
                </fieldset>

                <!-- 2. Higher Secondary / Class 12 Details -->
                <fieldset class="mb-8 border border-gray-300 p-5 rounded-lg">
                    <legend class="text-lg font-semibold text-blue-600 px-2">2. Higher Secondary (12th) / Equivalent Details *</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                        <div>
                            <label for="hs_exam_name" class="block text-sm font-medium text-gray-700">12th Qualification Details</label>
                            <input type="text" name="hs_exam_name" id="hs_exam_name" value="12th" readonly class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100">
                        </div>

                        <div>
                            <label for="hs_stream" class="block text-sm font-medium text-gray-700">Stream</label>
                            <select name="hs_stream" id="hs_stream" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm" required>
                                <option value="">Please Select</option>
                                <option value="Science" {{ old('hs_stream', $qualification->hs_stream ?? '') == 'Science' ? 'selected' : '' }}>Science</option>
                                <option value="Commerce" {{ old('hs_stream', $qualification->hs_stream ?? '') == 'Commerce' ? 'selected' : '' }}>Commerce</option>
                                <option value="Arts" {{ old('hs_stream', $qualification->hs_stream ?? '') == 'Arts' ? 'selected' : '' }}>Arts</option>
                                <option value="Others" {{ old('hs_stream', $qualification->hs_stream ?? '') == 'Others' ? 'selected' : '' }}>Others</option>
                            </select>
                        </div>

                        <div>
                            <label for="hs_roll_no" class="block text-sm font-medium text-gray-700">Roll No</label>
                            <input type="text" name="hs_roll_no" id="hs_roll_no" value="{{ old('hs_roll_no', $qualification->hs_roll_no ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="hs_board" class="block text-sm font-medium text-gray-700">Board / Council</label>
                            <input type="text" name="hs_board" id="hs_board" value="{{ old('hs_board', $qualification->hs_board ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="hs_state" class="block text-sm font-medium text-gray-700">State *</label>
                            <select name="hs_state" id="hs_state" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm" required>
                                <option value="">Please Select</option>
                                @foreach($statesList as $state)
                                    <option value="{{ $state }}" {{ old('hs_state', $qualification->hs_state ?? '') === $state ? 'selected' : '' }}>
                                        {{ $state }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="hs_yop" class="block text-sm font-medium text-gray-700">Year of Passing</label>
                            <select name="hs_yop" id="hs_yop" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-validated" required>
                                <option value="">-- Select Year --</option>
                                @for ($year = 2025; $year >= 1990; $year--)
                                    <option value="{{ $year }}" {{ old('hs_yop', $qualification->hs_yop ?? '') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div>
                            <label for="hs_total_marks" class="block text-sm font-medium text-gray-700">Total Marks</label>
                            <input type="number" step="any" min="0" max="9999" name="hs_total_marks" id="hs_total_marks" value="{{ old('hs_total_marks', $fmtNum($qualification->hs_total_marks ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="hs_marks_obtained" class="block text-sm font-medium text-gray-700">Marks Obtained</label>
                            <input type="number" step="any" min="0" max="9999" name="hs_marks_obtained" id="hs_marks_obtained" value="{{ old('hs_marks_obtained', $fmtNum($qualification->hs_marks_obtained ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="hs_percentage" class="block text-sm font-medium text-gray-700">Percentage (%)</label>
                            <input type="number" step="0.001" min="0" max="100" name="hs_percentage" id="hs_percentage" value="{{ old('hs_percentage', $fmtNum($qualification->hs_percentage ?? null, 3)) }}" readonly class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100 cursor-not-allowed">
                        </div>

                        
                        

                        <div class="col-span-full">
                            @php
                                $hsBetterment = old('applied_for_hs_betterment', isset($qualification->applied_for_hs_betterment) ? (int) $qualification->applied_for_hs_betterment : '');
                            @endphp
                            <label for="applied_for_hs_betterment" class="block text-sm font-medium text-gray-700">
                                Have you applied for Betterment/ Improvement of marks in respect of Higher Secondary/ Senior Secondary/ 12th Exam?
                            </label>
                            <select name="applied_for_hs_betterment" id="applied_for_hs_betterment" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm">
                                <option value="">-- Select --</option>
                                <option value="1" {{ (string) $hsBetterment === '1' ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ (string) $hsBetterment === '0' ? 'selected' : '' }}>No</option>
                            </select>

                            <div class="text-xs text-red-600 mt-1" id="applied_for_hs_betterment_msg" style="display:none;">
                                Betterment/ Improvement of marks in respect of Higher Secondary/ Senior Secondary or equivalent Examination will be considered only in the same subjects which were originally taken by the candidate.
                                Only the 1st betterment examination/ Improvement of marks will be taken into account.
                            </div>
                        </div>

                        <div id="div_hs_1st_betterment_yop" style="display:none;">
                            <label for="hs_1st_betterment_yop" class="block text-sm font-medium text-gray-700">
                                12th 1st Betterment Year of Passing <span class="text-red-500">*</span>
                            </label>
                            <select name="hs_1st_betterment_yop" id="hs_1st_betterment_yop" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-validated">
                                <option value="">-- Select Year --</option>
                                @for ($year = 2025; $year >= 1990; $year--)
                                    <option value="{{ $year }}" {{ old('hs_1st_betterment_yop', $qualification->hs_1st_betterment_yop ?? '') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>


                    </div>
                </fieldset>

                <!-- 3. Graduation Details -->
                <fieldset class="mb-8 border border-gray-300 p-5 rounded-lg">
                    <legend class="text-lg font-semibold text-blue-600 px-2">3. Graduation Details *</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                        <div>
                            <label for="graduation_degree" class="block text-sm font-medium text-gray-700">Degree Name</label>
                            <input type="text" name="graduation_degree" id="graduation_degree" value="{{ old('graduation_degree', $qualification->graduation_degree ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="graduation_roll_no" class="block text-sm font-medium text-gray-700">Roll No</label>
                            <input type="text" name="graduation_roll_no" id="graduation_roll_no" value="{{ old('graduation_roll_no', $qualification->graduation_roll_no ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="graduation_yop" class="block text-sm font-medium text-gray-700">Year of Passing</label>
                            <select name="graduation_yop" id="graduation_yop" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-validated">
                                <option value="">-- Select Year --</option>
                                @for ($year = 2025; $year >= 1990; $year--)
                                    <option value="{{ $year }}" {{ old('graduation_yop', $qualification->graduation_yop ?? '') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="graduation_total_marks" class="block text-sm font-medium text-gray-700">Total Marks</label>
                            <input type="number" step="any" min="0" max="9999" name="graduation_total_marks" id="graduation_total_marks" value="{{ old('graduation_total_marks', $fmtNum($qualification->graduation_total_marks ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="graduation_marks_obtained" class="block text-sm font-medium text-gray-700">Marks Obtained</label>
                            <input type="number" step="any" min="0" max="9999" name="graduation_marks_obtained" id="graduation_marks_obtained" value="{{ old('graduation_marks_obtained', $fmtNum($qualification->graduation_marks_obtained ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="graduation_percentage" class="block text-sm font-medium text-gray-700">Percentage (%)</label>
                            <input type="number" step="0.001" min="0" max="100" name="graduation_percentage" id="graduation_percentage" value="{{ old('graduation_percentage', $fmtNum($qualification->graduation_percentage ?? null, 3)) }}" readonly class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100 cursor-not-allowed">
                        </div>
                        <div>
                            <label for="graduation_state" class="block text-sm font-medium text-gray-700">State</label>
                            <select name="graduation_state" id="graduation_state" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm">
                                <option value="">Please Select</option>
                                @foreach($statesList as $state)
                                    <option value="{{ $state }}" {{ old('graduation_state', $qualification->graduation_state ?? '') === $state ? 'selected' : '' }}>
                                        {{ $state }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="graduation_board" class="block text-sm font-medium text-gray-700">University</label>
                            <select name="graduation_board" id="graduation_board" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm">
                                <option value="">Select State First</option>
                                <option value="Other University">--SELECT OTHER UNIVERSITY--</option>
                            </select>
                        </div>
                        <div id="div_graduation_board_other" style="display:none;">
                            <label for="graduation_board_other" class="block text-sm font-medium text-gray-700">Enter Other University Name</label>
                            <input type="text"
                                   name="graduation_board_other"
                                   id="graduation_board_other"
                                   placeholder="Please Enter Graduation University Name"
                                   value="{{ old('graduation_board_other', $qualification->graduation_board_other ?? '') }}"
                                   onkeypress="return blockSpecialCharnTextOnly(event)"
                                   disabled
                                   class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                            <span class="text-xs text-green-600">University should be UGC approved ones.</span>
                        </div>
                    </div>
                </fieldset>

                <!-- 4. Master Degree Details -->
                <fieldset class="mb-8 border border-gray-300 p-5 rounded-lg">
                    <legend class="text-lg font-semibold text-blue-600 px-2">4. Master Degree Details</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                        <div>
                            <label for="master_degree" class="block text-sm font-medium text-gray-700">Degree Name</label>
                            <input type="text" name="master_degree" id="master_degree" value="{{ old('master_degree', $qualification->master_degree ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="master_roll_no" class="block text-sm font-medium text-gray-700">Roll No</label>
                            <input type="text" name="master_roll_no" id="master_roll_no" value="{{ old('master_roll_no', $qualification->master_roll_no ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="master_board" class="block text-sm font-medium text-gray-700">University</label>
                            <input type="text" name="master_board" id="master_board" value="{{ old('master_board', $qualification->master_board ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="master_state" class="block text-sm font-medium text-gray-700">State</label>
                            <select name="master_state" id="master_state" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm">
                                <option value="">Please Select</option>
                                @foreach($statesList as $state)
                                    <option value="{{ $state }}" {{ old('master_state', $qualification->master_state ?? '') === $state ? 'selected' : '' }}>
                                        {{ $state }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="master_yop" class="block text-sm font-medium text-gray-700">Year of Passing</label>
                            <select name="master_yop" id="master_yop" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-validated">
                                <option value="">-- Select Year --</option>
                                @for ($year = 2025; $year >= 1990; $year--)
                                    <option value="{{ $year }}" {{ old('master_yop', $qualification->master_yop ?? '') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="master_total_marks" class="block text-sm font-medium text-gray-700">Total Marks</label>
                            <input type="number" step="any" min="0" max="9999" name="master_total_marks" id="master_total_marks" value="{{ old('master_total_marks', $fmtNum($qualification->master_total_marks ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="master_marks_obtained" class="block text-sm font-medium text-gray-700">Marks Obtained</label>
                            <input type="number" step="any" min="0" max="9999" name="master_marks_obtained" id="master_marks_obtained" value="{{ old('master_marks_obtained', $fmtNum($qualification->master_marks_obtained ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="master_percentage" class="block text-sm font-medium text-gray-700">Percentage (%)</label>
                            <input type="number" step="0.001" min="0" max="100" name="master_percentage" id="master_percentage" value="{{ old('master_percentage', $fmtNum($qualification->master_percentage ?? null, 3)) }}" readonly class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100 cursor-not-allowed">
                        </div>
                    </div>
                </fieldset>

                <!-- 5. Professional / Primary Qualification (D.El.Ed / B.Ed) -->
                <fieldset class="mb-8 border border-gray-300 p-5 rounded-lg">
                    <legend class="text-lg font-semibold text-blue-600 px-2">5. Professional Qualification</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                        <div>
                            <label for="primary_qualification" class="block text-sm font-medium text-gray-700">Professional Qualification Name</label>
                            <input type="text" name="primary_qualification" id="primary_qualification" value="{{ old('primary_qualification', $qualification->primary_qualification ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="pq_roll_no" class="block text-sm font-medium text-gray-700">Roll No</label>
                            <input type="text" name="pq_roll_no" id="pq_roll_no" value="{{ old('pq_roll_no', $qualification->pq_roll_no ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="pq_institute" class="block text-sm font-medium text-gray-700">Institute</label>
                            <input type="text" name="pq_institute" id="pq_institute" value="{{ old('pq_institute', $qualification->pq_institute ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="pq_board" class="block text-sm font-medium text-gray-700">University</label>
                            <input type="text" name="pq_board" id="pq_board" value="{{ old('pq_board', $qualification->pq_board ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="pq_state" class="block text-sm font-medium text-gray-700">State</label>
                            <select name="pq_state" id="pq_state" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm">
                                <option value="">Please Select</option>
                                @foreach($statesList as $state)
                                    <option value="{{ $state }}" {{ old('pq_state', $qualification->pq_state ?? '') === $state ? 'selected' : '' }}>
                                        {{ $state }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="pq_yop" class="block text-sm font-medium text-gray-700">Year of Passing</label>
                            <select name="pq_yop" id="pq_yop" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-validated">
                                <option value="">-- Select Year --</option>
                                @for ($year = 2025; $year >= 1990; $year--)
                                    <option value="{{ $year }}" {{ old('pq_yop', $qualification->pq_yop ?? '') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="pq_total_marks" class="block text-sm font-medium text-gray-700">Total Marks</label>
                            <input type="number" step="any" min="0" max="9999" name="pq_total_marks" id="pq_total_marks" value="{{ old('pq_total_marks', $fmtNum($qualification->pq_total_marks ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="pq_marks_obtained" class="block text-sm font-medium text-gray-700">Marks Obtained</label>
                            <input type="number" step="any" min="0" max="9999" name="pq_marks_obtained" id="pq_marks_obtained" value="{{ old('pq_marks_obtained', $fmtNum($qualification->pq_marks_obtained ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="pq_percentage" class="block text-sm font-medium text-gray-700">Percentage (%)</label>
                            <input type="number" step="0.001" min="0" max="100" name="pq_percentage" id="pq_percentage" value="{{ old('pq_percentage', $fmtNum($qualification->pq_percentage ?? null, 3)) }}" readonly class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100 cursor-not-allowed">
                        </div>
                    </div>
                </fieldset>

                <!-- 6. TET Details -->
                <fieldset class="mb-8 border border-gray-300 p-5 rounded-lg">
                    <legend class="text-lg font-semibold text-blue-600 px-2">6.  {{ $candidate->applied_tet }} Details</legend>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-2">
                        <div>
                            <label for="tet_roll_no" class="block text-sm font-medium text-gray-700">TET Roll No</label>
                            <input type="text" name="tet_roll_no" id="tet_roll_no" value="{{ old('tet_roll_no', $qualification->tet_roll_no ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="tet_certificate_form_no" class="block text-sm font-medium text-gray-700">TET Certificate / Form No</label>
                            <input type="text" name="tet_certificate_form_no" id="tet_certificate_form_no" value="{{ old('tet_certificate_form_no', $qualification->tet_certificate_form_no ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="tet_board" class="block text-sm font-medium text-gray-700">Board / Council</label>
                            <input type="text" name="tet_board" id="tet_board" value="{{ old('tet_board', $qualification->tet_board ?? '') }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated">
                        </div>
                        <div>
                            <label for="tet_state" class="block text-sm font-medium text-gray-700">State</label>
                            <select name="tet_state" id="tet_state" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm">
                                <option value="">Please Select </option>
                                @foreach($statesList as $state)
                                    <option value="{{ $state }}" {{ old('tet_state', $qualification->tet_state ?? '') === $state ? 'selected' : '' }}>
                                        {{ $state }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="tet_yop" class="block text-sm font-medium text-gray-700">TET Year of Passing</label>
                            <select name="tet_yop" id="tet_yop" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-blue-500 focus:border-blue-500 text-validated">
                                <option value="">-- Select Year --</option>
                                @for ($year = 2025; $year >= 1990; $year--)
                                    <option value="{{ $year }}" {{ old('tet_yop', $qualification->tet_yop ?? '') == $year ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="tet_total_marks" class="block text-sm font-medium text-gray-700">Total Marks</label>
                            <input type="number" step="any" min="0" max="9999" name="tet_total_marks" id="tet_total_marks" value="{{ old('tet_total_marks', $fmtNum($qualification->tet_total_marks ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="tet_marks_obtained" class="block text-sm font-medium text-gray-700">Marks Obtained</label>
                            <input type="number" step="any" min="0" max="9999" name="tet_marks_obtained" id="tet_marks_obtained" value="{{ old('tet_marks_obtained', $fmtNum($qualification->tet_marks_obtained ?? null)) }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm marks-4digit">
                        </div>
                        <div>
                            <label for="tet_percentage" class="block text-sm font-medium text-gray-700">Percentage (%)</label>
                            <input type="number" step="0.001" min="0" max="100" name="tet_percentage" id="tet_percentage" value="{{ old('tet_percentage', $fmtNum($qualification->tet_percentage ?? null, 3)) }}" readonly class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100 cursor-not-allowed">
                        </div>

                       


                           @php
                            $selectedLangI = old('language_i_in_tet', $qualification->language_i_in_tet ?? '');
                            $tetType = trim((string) ($candidate->applied_tet ?? $applied_tet ?? $qualification->tet_type ?? ''));

                            $tetLanguages = match ($tetType) {
                                'Assam TET' => [
                                    'Assamese', 'Bengali', 'Bodo', 'Garo', 'Manipuri', 'Hindi', 'Hmar',
                                ],
                                'Central TET' => [
                                    'Assamese', 'Bengali', 'Bodo', 'Garo', 'Manipuri', 'English', 'Hindi', 'Hmar', 'Others',
                                ],
                                default => [],
                            };
                        @endphp
                        <div>
                            <label for="language_i_in_tet" class="block text-sm font-medium text-gray-700">Language I in TET</label>
                            <select name="language_i_in_tet"
                                    id="language_i_in_tet"
                                    class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated"
                                    {{ !empty($isLocked) ? 'disabled' : '' }}>
                                <option value="">Language-I in TET</option>
                                @foreach($tetLanguages as $lang)
                                    <option value="{{ $lang }}" {{ (string) $selectedLangI === $lang ? 'selected' : '' }}>
                                        {{ $lang }}
                                    </option>
                                @endforeach
                            </select>
                        </div>




                        @php
                            $selectedLangII = old('language_ii_in_tet', $qualification->language_ii_in_tet ?? '');
                            $tetType = trim((string) ($candidate->applied_tet ?? $applied_tet ?? $qualification->tet_type ?? ''));

                            $tetLanguagesII = match ($tetType) {
                                'Assam TET' => [
                                    'English',
                                ],
                                'Central TET' => [
                                    'Assamese', 'Bengali', 'Bodo', 'Garo', 'Manipuri', 'English', 'Hindi', 'Hmar', 'Others',
                                ],
                                default => [],
                            };
                        @endphp
                        <div>
                            <label for="language_ii_in_tet" class="block text-sm font-medium text-gray-700">Language II in TET</label>
                            <select name="language_ii_in_tet"
                                    id="language_ii_in_tet"
                                    class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm text-validated"
                                    {{ !empty($isLocked) ? 'disabled' : '' }}>
                                <option value="">Language-II in TET</option>
                                @foreach($tetLanguagesII as $lang)
                                    <option value="{{ $lang }}" {{ (string) $selectedLangII === $lang ? 'selected' : '' }}>
                                        {{ $lang }}
                                    </option>
                                @endforeach
                                @if($selectedLangII !== '' && !in_array($selectedLangII, $tetLanguagesII, true))
                                    <option value="{{ $selectedLangII }}" selected>{{ $selectedLangII }}</option>
                                @endif
                            </select>
                        </div>



                        
                        <div>
                            <label for="apply_school_medium" class="block text-sm font-medium text-gray-700">Apply School Medium</label>
                            <input type="text"
                                name="apply_school_medium"
                                id="apply_school_medium"
                                value="{{ $candidate->apply_school_medium ?? '' }}"
                                readonly
                                class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm bg-gray-100 cursor-not-allowed">
                        </div>


                    </div>
                </fieldset>

                <!-- Navigation Controls -->
                <div class="flex justify-between items-center border-t pt-6">
                    <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-medium px-6 py-2 rounded-md shadow transition">Previous</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-8 py-2 rounded-md shadow transition">Save & Next</button>
                </div>
            </form>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const lang1El = document.getElementById('language_i_in_tet');
    const lang2El = document.getElementById('language_ii_in_tet');
    const mediumEl = document.getElementById('apply_school_medium');

    if (!lang1El || !lang2El || !mediumEl) return;

    const restrictedGroup = new Set(['English', 'Hindi', 'Others']);

    function setFeedback(el, message) {
        let feedback = el.parentElement.querySelector('.tet-lang-feedback');
        if (!feedback) {
            feedback = document.createElement('p');
            feedback.className = 'tet-lang-feedback text-xs text-red-600 mt-1';
            el.parentElement.appendChild(feedback);
        }
        feedback.textContent = message || '';
        el.classList.toggle('border-red-500', Boolean(message));
    }

    function validateTetLanguages(changedField) {
        const activeEl = changedField === 'L2' ? lang2El : lang1El;
        const otherEl  = changedField === 'L2' ? lang1El : lang2El;

        const l1 = lang1El.value.trim();
        const l2 = lang2El.value.trim();
        const medium = mediumEl.value.trim();

        setFeedback(lang1El, '');
        setFeedback(lang2El, '');

        // 1. Cannot be the same
        if (l1 !== '' && l2 !== '' && l1 === l2) {
            const msg = 'Language-I and Language-II cannot be same';
            activeEl.value = '';
            setFeedback(activeEl, msg);
            alert(msg);
            return;
        }

        // 2. Pairwise & medium checks once both are selected
        if (l1 !== '' && l2 !== '') {
            if (restrictedGroup.has(l1) && restrictedGroup.has(l2)) {
                const msg = "If you select 'English', or 'Hindi' or 'Others' as Language I or II, then you cannot select 'English', or 'Hindi' or 'Others' in Language I or II";
                activeEl.value = '';
                setFeedback(activeEl, msg);
                alert(msg);
                return;
            }

            if (medium !== '' && medium !== l1 && medium !== l2) {
                const msg = 'Either the Language-I or the Language-II of both ATET and CTET candidate should match the medium of instruction of the school';
                activeEl.value = '';
                setFeedback(activeEl, msg);
                alert(msg);
                return;
            }
        }
    }

    lang1El.addEventListener('change', () => validateTetLanguages('L1'));
    lang2El.addEventListener('change', () => validateTetLanguages('L2'));
    mediumEl.addEventListener('change', () => validateTetLanguages('L1'));

    // Optional: block form submit if invalid on server-side/bypassed states
    const form = document.getElementById('qualification_form');
    if (form) {
        form.addEventListener('submit', function (e) {
            const l1 = lang1El.value.trim();
            const l2 = lang2El.value.trim();
            const medium = mediumEl.value.trim();

            if (l1 !== '' && l2 !== '' && l1 === l2) {
                e.preventDefault();
                alert('Language-I and Language-II cannot be same');
                return;
            }

            if (l1 !== '' && l2 !== '' && restrictedGroup.has(l1) && restrictedGroup.has(l2)) {
                e.preventDefault();
                alert("If you select 'English', or 'Hindi' or 'Others' as Language I or II, then you cannot select 'English', or 'Hindi' or 'Others' in Language I or II");
                return;
            }

            if (l1 !== '' && l2 !== '' && medium !== '' && medium !== l1 && medium !== l2) {
                e.preventDefault();
                alert('Either the Language-I or the Language-II of both ATET and CTET candidate should match the medium of instruction of the school');
            }
        });
    }
});
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function blockSpecialCharnTextOnly(e) {
    const char = String.fromCharCode(e.which || e.keyCode);
    if (/^[a-zA-Z0-9\s.&()-]$/.test(char) || e.keyCode === 8 || e.keyCode === 13) {
        return true;
    }
    e.preventDefault();
    return false;
}

$(document).ready(function () {
    const universitiesUrl = "{{ route('qualification.universities') }}";
    const savedBoard = @json(old('graduation_board', $qualification->graduation_board ?? ''));
    const savedOtherBoard = @json(old('graduation_board_other', $qualification->graduation_board_other ?? ''));

    function toggleOtherUniversity(keepValue = false) {
        const $otherInput = $("#graduation_board_other");
        const $otherWrap = $("#div_graduation_board_other");

        if ($("#graduation_board").val() === "Other University") {
            $otherInput.prop("disabled", false);
            $otherWrap.show();
            if (keepValue && savedOtherBoard) {
                $otherInput.val(savedOtherBoard);
            }
        } else {
            $otherInput.val("").prop("disabled", true);
            $otherInput[0]?.setCustomValidity("");
            $otherInput.removeClass("border-red-500");
            $otherWrap.hide();
        }
    }

    function loadUniversities(state, selectedValue = "", keepOther = false) {
        toggleOtherUniversity(false);

        if (state !== "") {
            $.ajax({
                url: universitiesUrl,
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    state: state
                },
                success: function (response) {
                    const $board = $("#graduation_board");
                    $board.html(response);

                    if (selectedValue !== "") {
                        if ($board.find("option").filter(function () { return this.value === selectedValue; }).length === 0) {
                            $board.append($("<option>", { value: selectedValue, text: selectedValue }));
                        }
                        $board.val(selectedValue);
                    }

                    toggleOtherUniversity(keepOther);
                },
                error: function () {
                    $("#graduation_board").html(
                        '<option value="">Could not load universities</option><option value="Other University">--SELECT OTHER UNIVERSITY--</option>'
                    );
                    toggleOtherUniversity(false);
                }
            });
        } else {
            $("#graduation_board").html(
                '<option value="">Select State First</option><option value="Other University">--SELECT OTHER UNIVERSITY--</option>'
            );
            toggleOtherUniversity(false);
        }
    }

    $("#graduation_state").on("change", function () {
        loadUniversities($(this).val());
    });

    $("#graduation_board").on("change", function () {
        toggleOtherUniversity(false);
    });

    const initialState = $("#graduation_state").val();
    if (initialState) {
        loadUniversities(initialState, savedBoard, true);
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formHeading = document.querySelector('h2');
    const form = document.getElementById('qualification_form');
    if (!formHeading || !form) return;

    const currentYear = new Date().getFullYear();

    // --- HS Betterment (Yes / No) ---
    const bettermentSelect = document.getElementById('applied_for_hs_betterment');
    const bettermentMsg = document.getElementById('applied_for_hs_betterment_msg');
    const bettermentYopSelect = document.getElementById('hs_1st_betterment_yop');
    const bettermentYopWrap = bettermentYopSelect ? bettermentYopSelect.parentElement : null;

    function toggleHsBetterment() {
        if (!bettermentSelect || !bettermentYopSelect) return;

        const isYes = bettermentSelect.value === '1';

        if (bettermentMsg) bettermentMsg.style.display = isYes ? 'block' : 'none';
        if (bettermentYopWrap) bettermentYopWrap.style.display = isYes ? 'block' : 'none';

        bettermentYopSelect.disabled = !isYes;
        bettermentYopSelect.required = isYes;

        if (!isYes) {
            bettermentYopSelect.value = '';
            ['text', 'roll', 'year', 'blocked'].forEach(k => clearError(bettermentYopSelect, k));
        }
    }

    const textRegex = /^[A-Za-z0-9]+(?:[ .,'()-][A-Za-z0-9]+)*$/;
    const rollRegex = /^[A-Za-z0-9/-]+$/;
    const yearRegex = /^(19\d{2}|20\d{2})$/;

    const textCharAllow = /[A-Za-z0-9 .,'()-]/;
    const rollCharAllow = /[A-Za-z0-9/-]/;
    const yearCharAllow = /[0-9]/;

    const rollFields = new Set([
        'hs_roll_no', 'graduation_roll_no', 'master_roll_no',
        'pq_roll_no', 'tet_roll_no', 'tet_certificate_form_no',
    ]);

    const yearFields = new Set([
        'hslc_yop', 'hs_yop', 'hs_1st_betterment_yop',
        'graduation_yop', 'master_yop', 'pq_yop', 'tet_yop',
    ]);

    const sections = [
        { total: 'hslc_total_marks', obtained: 'hslc_marks_obtained', pct: 'hslc_percentage' },
        { total: 'hs_total_marks', obtained: 'hs_marks_obtained', pct: 'hs_percentage' },
        { total: 'graduation_total_marks', obtained: 'graduation_marks_obtained', pct: 'graduation_percentage' },
        { total: 'master_total_marks', obtained: 'master_marks_obtained', pct: 'master_percentage' },
        { total: 'pq_total_marks', obtained: 'pq_marks_obtained', pct: 'pq_percentage' },
    ];

    function getErrorEl(input, key) {
        const cls = `val-err-${key}`;
        let el = input.parentElement.querySelector(`.${cls}`);
        if (!el) {
            el = document.createElement('p');
            el.className = `${cls} text-xs text-red-600 mt-1 hidden`;
            input.parentElement.appendChild(el);
        }
        return el;
    }

    function showError(input, key, message) {
        const el = getErrorEl(input, key);
        el.textContent = message;
        el.classList.remove('hidden');
        input.classList.add('border-red-500');
        input.setCustomValidity(message);
    }

    function clearError(input, key) {
        const el = input.parentElement.querySelector(`.val-err-${key}`);
        if (el) el.classList.add('hidden');
        input.classList.remove('border-red-500');
        input.setCustomValidity('');
    }

    function stripDisallowedChars(value, allowCharRegex) {
        return Array.from(value).filter(ch => allowCharRegex.test(ch)).join('');
    }

    function clampMarksInput(input) {
        const raw = input.value;
        if (!raw) return;

        const firstDot = raw.indexOf('.');
        const intPart = (firstDot === -1 ? raw : raw.slice(0, firstDot)).replace(/\D/g, '').slice(0, 4);
        const decPart = firstDot === -1 ? '' : '.' + raw.slice(firstDot + 1).replace(/\D/g, '').slice(0, 2);

        let sanitized = intPart + decPart;
        if (sanitized !== '' && parseFloat(sanitized) > 9999) sanitized = '9999';
        if (sanitized !== raw) input.value = sanitized;
    }

    function calculateSectionPercentage(section) {
        const totalEl = form.querySelector(`[name="${section.total}"]`);
        const obtainedEl = form.querySelector(`[name="${section.obtained}"]`);
        const pctEl = form.querySelector(`[name="${section.pct}"]`);
        if (!totalEl || !obtainedEl || !pctEl) return;

        clearError(obtainedEl, 'marks');

        const total = parseFloat(totalEl.value);
        const obtained = parseFloat(obtainedEl.value);

        if (Number.isFinite(total) && total > 0 && Number.isFinite(obtained) && obtained >= 0) {
            if (obtained > total) {
                showError(obtainedEl, 'marks', 'Marks obtained cannot exceed total marks.');
            }
            pctEl.value = Math.min(100, Math.max(0, (obtained / total) * 100)).toFixed(3);
        } else {
            pctEl.value = '';
        }
    }

    function recalculateAll() {
        sections.forEach(calculateSectionPercentage);
    }

    function validateField(input, { sanitize = false } = {}) {
        if (input.disabled) {
            ['text', 'roll', 'year', 'blocked'].forEach(k => clearError(input, k));
            return true;
        }

        const isSelect = input.tagName === 'SELECT';
        const name = input.name;
        let val = input.value;

        if (yearFields.has(name)) {
            if (sanitize && !isSelect) val = input.value = stripDisallowedChars(val, yearCharAllow).slice(0, 4);
            const trimmed = val.trim();
            if (trimmed === '') return clearError(input, 'year'), true;
            const yr = Number(trimmed);
            if (!yearRegex.test(trimmed) || yr > currentYear) {
                showError(input, 'year', `Enter a valid 4-digit year (1900–${currentYear}).`);
                return false;
            }
            return clearError(input, 'year'), true;
        }

        if (rollFields.has(name)) {
            if (sanitize && !isSelect) val = input.value = stripDisallowedChars(val, rollCharAllow);
            const trimmed = val.trim();
            if (trimmed === '') return clearError(input, 'roll'), true;
            if (!rollRegex.test(trimmed)) {
                showError(input, 'roll', 'Only letters, numbers, "-" and "/" are allowed.');
                return false;
            }
            return clearError(input, 'roll'), true;
        }

        if (sanitize && !isSelect) val = input.value = stripDisallowedChars(val, textCharAllow);
        const trimmed = val.trim();
        if (trimmed === '') return clearError(input, 'text'), true;
        if (!textRegex.test(trimmed)) {
            showError(input, 'text', "Special characters are not allowed except . , ' ( ) - (no leading/trailing/repeated symbols).");
            return false;
        }
        return clearError(input, 'text'), true;
    }

    if (bettermentSelect) {
        bettermentSelect.addEventListener('change', toggleHsBetterment);
    }

    form.querySelectorAll('.text-validated').forEach(input => {
        const isSelect = input.tagName === 'SELECT';
        const allowChar = yearFields.has(input.name) ? yearCharAllow : rollFields.has(input.name) ? rollCharAllow : textCharAllow;

        if (!isSelect) {
            input.addEventListener('beforeinput', function (e) {
                if (e.data && !Array.from(e.data).every(ch => allowChar.test(ch))) {
                    e.preventDefault();
                    showError(this, 'blocked', 'Disallowed special character removed/blocked.');
                }
            });

            input.addEventListener('input', function () {
                clearError(this, 'blocked');
                validateField(this, { sanitize: true });
            });

            input.addEventListener('blur', function () {
                this.value = this.value.trim();
                validateField(this, { sanitize: false });
            });
        } else {
            input.addEventListener('change', function () {
                validateField(this, { sanitize: false });
            });
        }
    });

    form.querySelectorAll('.marks-4digit').forEach(input => {
        ['input', 'change'].forEach(evt => input.addEventListener(evt, function () {
            clampMarksInput(this);
            recalculateAll();
        }));
    });

    form.addEventListener('submit', function (e) {
        toggleHsBetterment();
        recalculateAll();
        let valid = true;

        form.querySelectorAll('.text-validated').forEach(input => {
            if (!validateField(input, { sanitize: false })) valid = false;
        });

        sections.forEach(section => {
            const obtainedEl = form.querySelector(`[name="${section.obtained}"]`);
            if (obtainedEl && obtainedEl.validationMessage) valid = false;
        });

        if (!valid || !form.checkValidity()) {
            e.preventDefault();
            form.reportValidity();
        }
    });

    toggleHsBetterment();
    recalculateAll();

    const autoFillBtn = document.createElement('button');
    autoFillBtn.type = 'button';
    autoFillBtn.textContent = '⚡ Auto-Fill Test Data';
    autoFillBtn.className = 'bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold px-4 py-2 rounded shadow transition';

    autoFillBtn.onclick = function () {
        form.querySelectorAll('input, select, textarea').forEach(input => {
            if (input.type === 'hidden' || input.name === '_token' || input.readOnly || input.disabled) return;
            const name = input.name.toLowerCase();

            if (input.tagName === 'SELECT') {
                if (input.name === 'graduation_board') return;
                if (input.options.length > 1) {
                    input.selectedIndex = 1;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            } else if (input.type === 'number') {
                input.value = name.includes('total_marks') ? '500' : name.includes('marks_obtained') ? '425' : '100';
            } else if (input.type === 'text') {
                if (name.includes('roll')) input.value = 'ROLL123456';
                else if (name.includes('board') || name.includes('council')) input.value = 'SEBA - AHSEC';
                else if (name.includes('degree')) input.value = 'Bachelor of Arts';
                else if (name.includes('institute')) input.value = 'State College of Teacher Education';
                else if (name.includes('language')) input.value = 'English';
                else input.value = 'Test Value';
            }

            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });

        toggleHsBetterment();
        recalculateAll();
        form.querySelectorAll('.text-validated').forEach(el => validateField(el, { sanitize: false }));
    };

    formHeading.parentNode.appendChild(autoFillBtn);
});
</script>
</body>
</html>