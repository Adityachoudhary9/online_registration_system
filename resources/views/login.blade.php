


<!-- views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Login</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center py-3 rounded-top-3">
                    <h4 class="mb-0 fw-bold">Candidate Login</h4>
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

                    <!-- Login Form -->
                    <form action="{{ route('login.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            <!-- Post Applied For -->
                            <div class="col-12">
                                <label for="post_applied_for" class="form-label fw-semibold">Post Applied For <span class="text-danger">*</span></label>
                                <select class="form-select @error('post_applied_for') is-invalid @enderror" id="post_applied_for" name="post_applied_for" required>
                                    <option value="" disabled selected>Select post applied for</option>
                                    <option value="ASSISTANT TEACHER OF LOWER PRIMARY SCHOOL" {{ old('post_applied_for') == 'ASSISTANT TEACHER OF LOWER PRIMARY SCHOOL' ? 'selected' : '' }}>ASSISTANT TEACHER OF LOWER PRIMARY SCHOOL</option>
                                    <option value="ASSISTANT TEACHER OF UPPER PRIMARY SCHOOL" {{ old('post_applied_for') == 'ASSISTANT TEACHER OF UPPER PRIMARY SCHOOL' ? 'selected' : '' }}>ASSISTANT TEACHER OF UPPER PRIMARY SCHOOL</option>
                                    <option value="HINDI TEACHER OF UPPER PRIMARY SCHOOL" {{ old('post_applied_for') == 'HINDI TEACHER OF UPPER PRIMARY SCHOOL' ? 'selected' : '' }}>HINDI TEACHER OF UPPER PRIMARY SCHOOL</option>
                                    <option value="SCIENCE TEACHER OF UPPER PRIMARY SCHOOL" {{ old('post_applied_for') == 'SCIENCE TEACHER OF UPPER PRIMARY SCHOOL' ? 'selected' : '' }}>SCIENCE TEACHER OF UPPER PRIMARY SCHOOL</option>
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

                            <!-- Email Address -->
                            <div class="col-12">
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
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" placeholder="Enter password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary w-100 py-2 fs-6 fw-bold">Log In</button>
                            </div>

                            <!-- Link to Register -->
                            <div class="col-12 text-center mt-3">
                                <p class="small text-muted mb-0">Don't have an account? <a href="{{ route('register') }}" class="text-primary text-decoration-none fw-semibold">Register here</a></p>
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
</body>
</html>