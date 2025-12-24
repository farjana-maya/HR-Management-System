@extends('employee.layouts.em_layout')

@section('title', 'Edit Profile')

@section('page-title', 'Edit Profile')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('employee.profile.show') }}">Profile</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="card-title"><i class="fas fa-user-edit me-2"></i> Edit Profile</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('employee.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Basic Information Section -->
                    <h6 class="fw-bold text-secondary mb-3"><i class="fas fa-user me-2"></i>Basic Information</h6>
                    
                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Full Name <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="text" name="name" value="{{ old('name', $employee->name) }}" 
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Email <span class="text-danger">*</span></label>
                        <div class="col-sm-9">
                            <input type="email" name="email" value="{{ old('email', $employee->email) }}" 
                                   class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Phone</label>
                        <div class="col-sm-9">
                            <input type="tel" name="phone" value="{{ old('phone', $employee->phone) }}" 
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="e.g. +1234567890">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Address</label>
                        <div class="col-sm-9">
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                                      rows="3" placeholder="Enter your full address">{{ old('address', $employee->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Password Section -->
                    <hr class="my-4">
                    <h6 class="fw-bold text-secondary mb-3">
                        <i class="fas fa-lock me-2"></i>Change Password 
                        <small class="text-muted fw-normal">(Leave blank to keep current password)</small>
                    </h6>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">New Password</label>
                        <div class="col-sm-9">
                            <input type="password" name="password" 
                                   class="form-control @error('password') is-invalid @enderror"
                                   minlength="8" placeholder="At least 8 characters"
                                   autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Password must be at least 8 characters long.</div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Confirm Password</label>
                        <div class="col-sm-9">
                            <input type="password" name="password_confirmation" class="form-control"
                                   placeholder="Confirm your new password"
                                   autocomplete="new-password">
                        </div>
                    </div>

                    <!-- Profile Image Section -->
                    <hr class="my-4">
                    <h6 class="fw-bold text-secondary mb-3"><i class="fas fa-image me-2"></i>Profile Image</h6>

                    <div class="row mb-3">
                        <label class="col-sm-3 col-form-label">Upload New Image</label>
                        <div class="col-sm-9">
                            <input type="file" name="profile_image" 
                                   class="form-control @error('profile_image') is-invalid @enderror"
                                   accept="image/jpeg,image/jpg,image/png,image/gif">
                            
                            @if($employee->profile_image)
                                <div class="mt-3">
                                    <label class="form-label">Current Image:</label>
                                    <div>
                                        <img src="{{ asset('uploads/employees/'.$employee->profile_image) }}" 
                                             width="80" height="80" class="rounded border">
                                        <p class="small text-muted mt-2">Upload a new image to replace the current one.</p>
                                    </div>
                                </div>
                            @endif
                            
                            @error('profile_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Accepted formats: JPG, JPEG, PNG, GIF. Max size: 2MB.</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <hr class="my-4">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('employee.profile.show') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const passwordField = document.querySelector('input[name="password"]');
    const confirmPasswordField = document.querySelector('input[name="password_confirmation"]');
    
    form.addEventListener('submit', function(e) {
        const password = passwordField.value;
        const confirmPassword = confirmPasswordField.value;
        
        if (password && password !== confirmPassword) {
            e.preventDefault();
            alert('Password confirmation does not match.');
            confirmPasswordField.focus();
            return false;
        }
        
        if (password && password.length < 8) {
            e.preventDefault();
            alert('Password must be at least 8 characters long.');
            passwordField.focus();
            return false;
        }
    });
    
    // Real-time password confirmation validation
    confirmPasswordField.addEventListener('input', function() {
        const password = passwordField.value;
        const confirmPassword = this.value;
        
        if (password && confirmPassword && password !== confirmPassword) {
            this.setCustomValidity('Password confirmation does not match');
        } else {
            this.setCustomValidity('');
        }
    });
});
</script>
@endpush
@endsection