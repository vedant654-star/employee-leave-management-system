<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Employee Leave Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .register-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.05);
        }
        .brand-icon {
            font-size: 2.5rem;
            color: #0d6efd;
        }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
        }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <!-- Card Wrapper -->
            <div class="card register-card p-4 p-sm-5 bg-white">

                <!-- Header / Brand -->
                <div class="text-center mb-4">
                    <div class="mb-2">
                        <i class="bi bi-calendar2-check-fill brand-icon"></i>
                    </div>
                    <h3 class="fw-bold text-dark">Create an Account</h3>
                    <p class="text-muted small">Leave Management System</p>
                </div>

                <!-- Laravel Validation Errors (Standard Blade directive) -->
                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 small rounded-3 mb-4">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Form -->
                <form action="{{ route('registerSave') }}" method="POST" id="registrationForm" novalidate>
                    @csrf

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold">Full Name</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-person"></i></span>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="John Doe"
                                   required>
                        </div>
                    </div>

                    <!-- Email Address -->
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="name@company.com"
                                   required>
                        </div>
                    </div>

                    <!-- Role Dropdown (Specific to Leave Management) -->
                    <div class="mb-3">
                        <label for="role_id" class="form-label small fw-semibold">System Role</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-briefcase"></i></span>
                            <select class="form-select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required>
                                <option value="" selected disabled>Select your role...</option>
                                <!-- ADD THIS LOOP -->
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach

                            </select>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-lock"></i></span>
                            <input type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   id="password"
                                   name="password"
                                   placeholder="Minimum 8 characters"
                                   required>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-lock-fill"></i></span>
                            <input type="password"
                                   class="form-control"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Repeat password"
                                   required>
                        </div>
                        <div id="passwordMismatchError" class="text-danger small mt-1 d-none">
                            <i class="bi bi-exclamation-circle-fill me-1"></i> Passwords do not match.
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary fw-semibold py-2">
                            <i class="bi bi-person-plus-fill me-2"></i> Register Account
                        </button>
                    </div>

                    <!-- Login Link -->
                    <div class="text-center">
                        <p class="text-muted small mb-0">Already have an account?
                            <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Sign In</a>
                        </p>
                    </div>

                </form>

            </div> <!-- /Card -->

        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom Client-Side JS Verification -->
<script>
    document.getElementById('registrationForm').addEventListener('submit', function (event) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password_confirmation').value;
        const errorDiv = document.getElementById('passwordMismatchError');

        // Simple client side check before hitting the Laravel server backend
        if (password !== confirmPassword) {
            event.preventDefault(); // Stop form submission
            errorDiv.classList.remove('d-none');
            document.getElementById('password_confirmation').classList.add('is-invalid');
        } else {
            errorDiv.classList.add('d-none');
            document.getElementById('password_confirmation').classList.remove('is-invalid');
        }
    });
</script>
</body>
</html>
