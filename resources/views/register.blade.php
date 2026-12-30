


<!-- views/register.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center py-3 rounded-top-3">
                    <h4 class="mb-0 fw-bold">Registration Form</h4>
                </div>
                <div class="card-body p-4">

                    <!-- Success Alert -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Validation Errors Alert -->
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong class="d-block mb-1">Please fix the following errors:</strong>
                            <ul class="mb-0 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Registration Form -->
                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            
                            <!-- Post Category -->                            
                            <div class="col-md-6">
                                <label for="post_category" class="form-label fw-semibold">Post Category <span class="text-danger">*</span></label>
                                <select class="form-select @error('post_category') is-invalid @enderror" id="post_category" name="post_category" required>
                                    <option value="" disabled selected>Select category</option>
                                    <option value="LOWER PRIMARY" {{ old('post_category') == 'LOWER PRIMARY' ? 'selected' : '' }}>LOWER PRIMARY</option>
                                    <option value="UPPER PRIMARY" {{ old('post_category') == 'UPPER PRIMARY' ? 'selected' : '' }}>UPPER PRIMARY</option>
                                </select>
                                @error('post_category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Post Applied For -->
                            <div class="col-md-6">
                                <label for="post_applied_for" class="form-label fw-semibold">Post Applied For <span class="text-danger">*</span></label>
                                <select class="form-select @error('post_applied_for') is-invalid @enderror" id="post_applied_for" name="post_applied_for" required>
                                    <option value="" disabled selected>Select post applied for</option>
                                    <option value="ASSISTANT TEACHER OF LOWER PRIMARY SCHOOL" data-category="LOWER PRIMARY" {{ old('post_applied_for') == 'ASSISTANT TEACHER OF LOWER PRIMARY SCHOOL' ? 'selected' : '' }}>ASSISTANT TEACHER OF LOWER PRIMARY SCHOOL</option>
                                    <option value="ASSISTANT TEACHER OF UPPER PRIMARY SCHOOL" data-category="UPPER PRIMARY" {{ old('post_applied_for') == 'ASSISTANT TEACHER OF UPPER PRIMARY SCHOOL' ? 'selected' : '' }}>ASSISTANT TEACHER OF UPPER PRIMARY SCHOOL</option>
                                    <option value="HINDI TEACHER OF UPPER PRIMARY SCHOOL" data-category="UPPER PRIMARY" {{ old('post_applied_for') == 'HINDI TEACHER OF UPPER PRIMARY SCHOOL' ? 'selected' : '' }}>HINDI TEACHER OF UPPER PRIMARY SCHOOL</option>
                                    <option value="SCIENCE TEACHER OF UPPER PRIMARY SCHOOL" data-category="UPPER PRIMARY" {{ old('post_applied_for') == 'SCIENCE TEACHER OF UPPER PRIMARY SCHOOL' ? 'selected' : '' }}>SCIENCE TEACHER OF UPPER PRIMARY SCHOOL</option>
                                </select>
                                @error('post_applied_for')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            <!-- Applied TET -->
                            <div class="col-12">
                                <label for="applied_tet" class="form-label fw-semibold">Applied TET <span class="text-danger">*</span></label>
                                <select class="form-select @error('applied_tet') is-invalid @enderror" id="applied_tet" name="applied_tet" required>
                                    <option value="" disabled selected>Select TET type</option>
                                    <option value="Assam TET" {{ old('applied_tet') == 'Assam TET' ? 'selected' : '' }}>Assam TET</option>
                                    <option value="Central TET" {{ old('applied_tet') == 'Central TET' ? 'selected' : '' }}>Central TET</option>
                                </select>
                                @error('applied_tet')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>


                            
                            

                            <!-- First Name -->
                            <div class="col-md-6">
                                <label for="first_name" class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                    id="first_name" name="first_name" value="{{ old('first_name') }}" 
                                    placeholder="John" pattern="[a-zA-ZÀ-ÿ\s\-\']+" title="Only letters, spaces, hyphens, and apostrophes are allowed" required>
                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Middle / Last Name -->
                            <div class="col-md-6">
                                <label for="middle_last_name" class="form-label fw-semibold">Middle & Last Name</label>
                                <input type="text" class="form-control @error('middle_last_name') is-invalid @enderror" 
                                    id="middle_last_name" name="middle_last_name" value="{{ old('middle_last_name') }}" 
                                    placeholder="Doe" pattern="[a-zA-ZÀ-ÿ\s\-\']+" title="Only letters, spaces, hyphens, and apostrophes are allowed">
                                @error('middle_last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Mobile Number -->
                            <div class="col-md-6">
                                <label for="mobile_number" class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('mobile_number') is-invalid @enderror" 
                                    id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" 
                                    placeholder="10-digit mobile number" pattern="[6-9][0-9]{9}" maxlength="10" 
                                    title="Enter a valid 10-digit mobile number starting with 6, 7, 8, or 9" required>
                                @error('mobile_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email Address -->
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                    id="email" name="email" value="{{ old('email') }}" 
                                    placeholder="name@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                           



                            <!-- Password -->
                            <div class="col-12">
                                <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                        id="password" name="password" placeholder="Enter secure password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">Show</button>
                                </div>
                                
                                <!-- Real-time Password Strength Checklist -->
                                <ul id="password-requirements" class="list-unstyled mt-2 small text-muted">
                                    <li id="length" class="text-danger">❌ At least 8 characters</li>
                                    <li id="lowercase" class="text-danger">❌ At least one lowercase letter</li>
                                    <li id="uppercase" class="text-danger">❌ At least one uppercase letter</li>
                                    <li id="number" class="text-danger">❌ At least one number</li>
                                    <li id="special" class="text-danger">❌ At least one special character (@$!%*#?&)</li>
                                </ul>

                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>



                            <!-- Confirm Password -->
                            <div class="col-12">
                                <label for="password_confirmation" class="form-label fw-semibold">Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Re-enter password" required>
                                <div id="confirm-feedback" class="small mt-1"></div>
                            </div>




                            <!-- Submit Button -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary w-100 py-2 fs-6 fw-bold">Submit Registration</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Dependent Dropdown JavaScript -->


<!-- Dependent Dropdown & Live Validation JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    // --- 1. DEPENDENT DROPDOWN LOGIC ---
    const categorySelect = document.getElementById('post_category');
    const postSelect = document.getElementById('post_applied_for');
    const allPostOptions = Array.from(postSelect.querySelectorAll('option:not([disabled])'));

    function filterPosts() {
        const selectedCategory = categorySelect.value;
        const currentPostValue = postSelect.value;

        postSelect.innerHTML = '<option value="" disabled selected>Select post applied for</option>';

        allPostOptions
            .filter(o => !selectedCategory || o.dataset.category === selectedCategory)
            .forEach(o => postSelect.appendChild(o.cloneNode(true)));

        if (currentPostValue) {
            const match = postSelect.querySelector(`option[value="${currentPostValue}"]`);
            if (match) postSelect.value = currentPostValue;
        }
    }

    categorySelect.addEventListener('change', filterPosts);

    postSelect.addEventListener('change', function () {
        const selectedOption = postSelect.options[postSelect.selectedIndex];
        const category = selectedOption.dataset.category;
        if (category && categorySelect.value !== category) {
            categorySelect.value = category;
            filterPosts();
        }
    });

    if (categorySelect.value) {
        filterPosts();
    }


    // --- 2. LIVE INPUT VALIDATION LOGIC ---
    const firstName = document.getElementById('first_name');
    const middleLastName = document.getElementById('middle_last_name');
    const mobileNumber = document.getElementById('mobile_number');
    const email = document.getElementById('email');

    // Regex patterns
    const nameRegex = /^[A-Za-z\s\-']+$/;
    const mobileRegex = /^\d{10}$/;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Validation helper function
    function validateInput(input, regex, isRequired = true) {
        const value = input.value.trim();

        if (!isRequired && value === '') {
            input.classList.remove('is-valid', 'is-invalid');
            return;
        }

        if (regex.test(value)) {
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        } else {
            input.classList.remove('is-valid');
            input.classList.add('is-invalid');
        }
    }

    // First Name Live Check
    firstName.addEventListener('input', () => validateInput(firstName, nameRegex, true));

    // Middle/Last Name Live Check (Optional field)
    middleLastName.addEventListener('input', () => validateInput(middleLastName, nameRegex, false));

    // Mobile Number Live Check & Restriction (Only numbers, max 10 digits)
    mobileNumber.addEventListener('input', function () {
        // Strip out non-numeric characters automatically as they type
        this.value = this.value.replace(/\D/g, '').slice(0, 10);
        validateInput(mobileNumber, mobileRegex, true);
    });

    // Email Live Check
    email.addEventListener('input', () => validateInput(email, emailRegex, true));









    // --- PASSWORD REAL-TIME VALIDATION & TOGGLE ---
    const passwordInput = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    // Checklist elements
    const reqLength = document.getElementById('length');
    const reqLowercase = document.getElementById('lowercase');
    const reqUppercase = document.getElementById('uppercase');
    const reqNumber = document.getElementById('number');
    const reqSpecial = document.getElementById('special');

    // Show/Hide Password functionality
    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.textContent = type === 'password' ? 'Show' : 'Hide';
    });

    // Live typing validation
    passwordInput.addEventListener('input', function () {
        const val = passwordInput.value;

        // 1. Length check
        const hasLength = val.length >= 8;
        updateRequirement(reqLength, hasLength);

        // 2. Lowercase check
        const hasLower = /[a-z]/.test(val);
        updateRequirement(reqLowercase, hasLower);

        // 3. Uppercase check
        const hasUpper = /[A-Z]/.test(val);
        updateRequirement(reqUppercase, hasUpper);

        // 4. Number check
        const hasNum = /[0-9]/.test(val);
        updateRequirement(reqNumber, hasNum);

        // 5. Special character check
        const hasSpecial = /[@$!%*#?&]/.test(val);
        updateRequirement(reqSpecial, hasSpecial);

        // Overall Bootstrap visual feedback for input field border
        if (hasLength && hasLower && hasUpper && hasNum && hasSpecial) {
            passwordInput.classList.remove('is-invalid');
            passwordInput.classList.add('is-valid');
        } else {
            passwordInput.classList.remove('is-valid');
            passwordInput.classList.add('is-invalid');
        }
    });

    // Helper function to update checklist UI
    function updateRequirement(element, isValid) {
        if (isValid) {
            element.classList.remove('text-danger');
            element.classList.add('text-success');
            element.textContent = element.textContent.replace('❌', '✅');
        } else {
            element.classList.remove('text-success');
            element.classList.add('text-danger');
            element.textContent = element.textContent.replace('✅', '❌');
        }
    }



            // --- CONFIRM PASSWORD LIVE CHECK ---
        const confirmInput = document.getElementById('password_confirmation');
        const confirmFeedback = document.getElementById('confirm-feedback');

        function checkConfirm() {
            if (confirmInput.value === '') {
                confirmInput.classList.remove('is-valid', 'is-invalid');
                confirmFeedback.textContent = '';
                return;
            }
            if (confirmInput.value === passwordInput.value) {
                confirmInput.classList.remove('is-invalid');
                confirmInput.classList.add('is-valid');
                confirmFeedback.className = 'small mt-1 text-success';
                confirmFeedback.textContent = '✅ Passwords match';
            } else {
                confirmInput.classList.remove('is-valid');
                confirmInput.classList.add('is-invalid');
                confirmFeedback.className = 'small mt-1 text-danger';
                confirmFeedback.textContent = '❌ Passwords do not match';
            }
        }

        confirmInput.addEventListener('input', checkConfirm);
        passwordInput.addEventListener('input', checkConfirm);





});
</script>

</body>
</html>