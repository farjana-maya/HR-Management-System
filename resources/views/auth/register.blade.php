@extends('layouts.app')

@section('title', 'Register - HR Management System')

@section('content')
<div class="container py-5" style="margin-top: 80px;">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-user-plus text-primary" style="font-size: 4rem;"></i>
                        <h2 class="mt-3 mb-2">Create Account</h2>
                        <p class="text-muted">Join our HR Management System</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <!-- Name Field -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-2"></i>Full Name
                            </label>
                            <input id="name" type="text" 
                                   class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                   placeholder="Enter your full name">
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Email Address
                            </label>
                            <input id="email" type="email" 
                                   class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required autocomplete="email"
                                   placeholder="Enter your email address">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Phone Field -->
                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone me-2"></i>Phone Number <small class="text-muted">(Optional)</small>
                            </label>
                            <input id="phone" type="tel" 
                                   class="form-control form-control-lg @error('phone') is-invalid @enderror" 
                                   name="phone" value="{{ old('phone') }}"
                                   placeholder="Enter your phone number">
                            @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Role Selection -->
                        <div class="mb-3">
                            <label for="role" class="form-label">
                                <i class="fas fa-user-tag me-2"></i>Select Role
                            </label>
                            <select id="role" name="role" 
                                    class="form-select form-select-lg @error('role') is-invalid @enderror" required>
                                <option value="">Choose your role...</option>
                                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                    <i class="fas fa-user-shield"></i> Admin
                                </option>
                                <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>
                                    <i class="fas fa-users-cog"></i> Manager
                                </option>
                                <option value="employee" {{ old('role') == 'employee' ? 'selected' : '' }}>
                                    <i class="fas fa-user"></i> Employee
                                </option>
                            </select>
                            @error('role')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Address Field -->
                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="fas fa-map-marker-alt me-2"></i>Address <small class="text-muted">(Optional)</small>
                            </label>
                            <textarea id="address" 
                                      class="form-control @error('address') is-invalid @enderror" 
                                      name="address" rows="3"
                                      placeholder="Enter your address">{{ old('address') }}</textarea>
                            @error('address')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="mb-3">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <div class="input-group">
                                <input id="password" type="password" 
                                       class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="new-password"
                                       placeholder="Create a strong password">
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye" id="passwordIcon"></i>
                                </button>
                            </div>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Password must be at least 8 characters long
                            </div>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="mb-4">
                            <label for="password-confirm" class="form-label">
                                <i class="fas fa-lock me-2"></i>Confirm Password
                            </label>
                            <div class="input-group">
                                <input id="password-confirm" type="password" 
                                       class="form-control form-control-lg" 
                                       name="password_confirmation" required autocomplete="new-password"
                                       placeholder="Confirm your password">
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="fas fa-eye" id="confirmPasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="#" class="text-decoration-none">Terms of Service</a> 
                                    and <a href="#" class="text-decoration-none">Privacy Policy</a>
                                </label>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </div>

                        <!-- Login Link -->
                        <div class="text-center">
                            <p class="mb-0">Already have an account?</p>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary mt-2">
                                <i class="fas fa-sign-in-alt me-2"></i>Sign In Instead
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Role Information Card -->
            <div class="card mt-4 border-0" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                <div class="card-body p-4">
                    <h6 class="card-title text-center mb-3">
                        <i class="fas fa-info-circle text-info me-2"></i>Role Descriptions
                    </h6>
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            <i class="fas fa-user-shield text-danger mb-2" style="font-size: 2rem;"></i>
                            <h6>Admin</h6>
                            <p class="small text-muted">Full system access, manage all users and settings</p>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <i class="fas fa-users-cog text-warning mb-2" style="font-size: 2rem;"></i>
                            <h6>Manager</h6>
                            <p class="small text-muted">Manage team members, departments, and reports</p>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <i class="fas fa-user text-success mb-2" style="font-size: 2rem;"></i>
                            <h6>Employee</h6>
                            <p class="small text-muted">Access personal dashboard and company information</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordField = document.getElementById('password');
        const passwordIcon = document.getElementById('passwordIcon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            passwordIcon.classList.remove('fa-eye');
            passwordIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            passwordIcon.classList.remove('fa-eye-slash');
            passwordIcon.classList.add('fa-eye');
        }
    });

    // Toggle confirm password visibility
    document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
        const confirmPasswordField = document.getElementById('password-confirm');
        const confirmPasswordIcon = document.getElementById('confirmPasswordIcon');
        
        if (confirmPasswordField.type === 'password') {
            confirmPasswordField.type = 'text';
            confirmPasswordIcon.classList.remove('fa-eye');
            confirmPasswordIcon.classList.add('fa-eye-slash');
        } else {
            confirmPasswordField.type = 'password';
            confirmPasswordIcon.classList.remove('fa-eye-slash');
            confirmPasswordIcon.classList.add('fa-eye');
        }
    });

    // Password strength indicator
    const passwordField = document.getElementById('password');
    const confirmPasswordField = document.getElementById('password-confirm');
    
    passwordField.addEventListener('input', function() {
        const password = this.value;
        const strength = checkPasswordStrength(password);
        updatePasswordStrengthUI(strength);
    });

    // Password confirmation matching
    confirmPasswordField.addEventListener('input', function() {
        const password = passwordField.value;
        const confirmPassword = this.value;
        
        if (password !== confirmPassword) {
            this.setCustomValidity('Passwords do not match');
            this.classList.add('is-invalid');
        } else {
            this.setCustomValidity('');
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });

    function checkPasswordStrength(password) {
        let strength = 0;
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        return strength;
    }

    function updatePasswordStrengthUI(strength) {
        // You can add a password strength indicator here if needed
        const passwordField = document.getElementById('password');
        
        if (strength < 2) {
            passwordField.classList.remove('is-valid');
            passwordField.classList.add('is-invalid');
        } else {
            passwordField.classList.remove('is-invalid');
            passwordField.classList.add('is-valid');
        }
    }

    // Form validation and submission
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('password-confirm').value;
        const terms = document.getElementById('terms').checked;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            alert('Passwords do not match!');
            return;
        }
        
        if (!terms) {
            e.preventDefault();
            alert('Please accept the Terms of Service and Privacy Policy!');
            return;
        }
        
        const submitButton = this.querySelector('button[type="submit"]');
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Creating Account...';
        submitButton.disabled = true;
    });

    // Role selection change handler
    document.getElementById('role').addEventListener('change', function() {
        const selectedRole = this.value;
        const roleCards = document.querySelectorAll('.col-md-4');
        
        // Reset all cards
        roleCards.forEach(card => {
            card.style.opacity = '0.6';
            card.style.transform = 'scale(0.95)';
        });
        
        // Highlight selected role
        if (selectedRole) {
            const roleIndex = {
                'admin': 0,
                'manager': 1,
                'employee': 2
            }[selectedRole];
            
            if (roleIndex !== undefined && roleCards[roleIndex]) {
                roleCards[roleIndex].style.opacity = '1';
                roleCards[roleIndex].style.transform = 'scale(1.05)';
                roleCards[roleIndex].style.transition = 'all 0.3s ease';
            }
        }
    });
</script>
@endpush