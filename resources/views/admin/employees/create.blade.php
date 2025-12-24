@extends('admin.layouts.admin')

@section('title', 'Add New Employee')

@section('page-title', 'Add New Employee')

@push('styles')
<style>
    .form-section {
        background: #f8f9fc;
        border-left: 4px solid #4e73df;
        margin-bottom: 1.5rem;
        padding: 1rem;
        border-radius: 0.35rem;
    }
    .form-section h5 {
        color: #5a5c69;
        font-weight: 700;
        margin-bottom: 1rem;
    }
    .file-upload-wrapper {
        position: relative;
        overflow: hidden;
        display: inline-block;
        width: 100%;
    }
    .file-upload-wrapper input[type=file] {
        position: absolute;
        left: -9999px;
    }
    .file-upload-label {
        cursor: pointer;
        display: block;
        padding: 0.375rem 0.75rem;
        border: 1px solid #d1d3e2;
        border-radius: 0.35rem;
        background: white;
        transition: all 0.2s;
    }
    .file-upload-label:hover {
        background: #f8f9fc;
        border-color: #4e73df;
    }
    .preview-image {
        max-width: 150px;
        max-height: 150px;
        margin-top: 10px;
        border-radius: 0.35rem;
        border: 1px solid #d1d3e2;
    }
    .required-field {
        color: #e74a3b;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-plus"></i> Add New Employee
        </h1>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Employees
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <h5><i class="fas fa-exclamation-triangle"></i> Please fix the following errors:</h5>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.employees.store') }}" method="POST" enctype="multipart/form-data" id="employeeForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Personal Information Section -->
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <div class="form-section">
                            <h5><i class="fas fa-user"></i> Personal Information</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Full Name <span class="required-field">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                               id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email') }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                               id="phone" name="phone" value="{{ old('phone') }}" 
                                               placeholder="01XXXXXXXXX">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="emergency_phone">Emergency Phone</label>
                                        <input type="text" class="form-control @error('emergency_phone') is-invalid @enderror" 
                                               id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone') }}"
                                               placeholder="01XXXXXXXXX">
                                        @error('emergency_phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="gender">Gender</label>
                                        <select class="form-control @error('gender') is-invalid @enderror" 
                                                id="gender" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                            <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_birth">Date of Birth</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                               id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="national_id">National ID</label>
                                        <input type="text" class="form-control @error('national_id') is-invalid @enderror" 
                                               id="national_id" name="national_id" value="{{ old('national_id') }}"
                                               placeholder="Enter NID number">
                                        @error('national_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="3" 
                                          placeholder="Enter full address">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Employment Information Section -->
                        <div class="form-section">
                            <h5><i class="fas fa-briefcase"></i> Employment Information</h5>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="department_id">Department</label>
                                        <select class="form-control @error('department_id') is-invalid @enderror" 
                                                id="department_id" name="department_id">
                                            <option value="">Select Department</option>
                                            @forelse($departments as $department)
                                                <option value="{{ $department->id }}" 
                                                    {{ old('department_id') == $department->id ? 'selected' : '' }}>
                                                    {{ $department->name }}
                                                </option>
                                            @empty
                                                <option value="">No departments available</option>
                                            @endforelse
                                        </select>
                                        @error('department_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="designation_id">Designation</label>
                                        <select class="form-control @error('designation_id') is-invalid @enderror" 
                                                id="designation_id" name="designation_id">
                                            <option value="">Select Designation</option>
                                            @forelse($designations as $designation)
                                                <option value="{{ $designation->id }}" 
                                                    {{ old('designation_id') == $designation->id ? 'selected' : '' }}>
                                                    {{ $designation->title }}
                                                </option>
                                            @empty
                                                <option value="">No designations available</option>
                                            @endforelse
                                        </select>
                                        @error('designation_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="join_date">Join Date</label>
                                        <input type="date" class="form-control @error('join_date') is-invalid @enderror" 
                                               id="join_date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}">
                                        @error('join_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="salary">Monthly Salary (₹)</label>
                                        <input type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" 
                                               id="salary" name="salary" value="{{ old('salary') }}" 
                                               placeholder="Enter salary amount">
                                        @error('salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="status">Status <span class="required-field">*</span></label>
                                <select class="form-control @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- User Account Section -->
                        <div class="form-section">
                            <h5><i class="fas fa-user-lock"></i> User Account</h5>
                            
                            <div class="form-group">
                                <div class="form-check">
                                    <input type="hidden" name="create_user" value="0">
                                    <input class="form-check-input" type="checkbox" 
                                           id="create_user" name="create_user" value="1" 
                                           {{ old('create_user') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="create_user">
                                        Create login account for this employee
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    If checked, this employee will be able to login to the system
                                </small>
                            </div>

                            <div id="password-fields" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Password <span class="required-field">*</span></label>
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                                   id="password" name="password" minlength="8">
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">Minimum 8 characters</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password_confirmation">Confirm Password <span class="required-field">*</span></label>
                                            <input type="password" class="form-control" 
                                                   id="password_confirmation" name="password_confirmation" minlength="8">
                                            <small class="form-text text-muted">Re-enter the password</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- File Uploads Section -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-upload"></i> Documents & Photo
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Profile Photo -->
                        <div class="form-group">
                            <label for="photo">Profile Photo</label>
                            <input type="file" id="photo" name="photo" accept="image/*" 
                                   class="form-control @error('photo') is-invalid @enderror">
                            <div id="photo-preview"></div>
                            @error('photo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Max file size: 2MB. Supported formats: JPEG, PNG, JPG, GIF
                            </small>
                        </div>

                        <!-- Certificate -->
                        <div class="form-group">
                            <label for="certificate">Certificate</label>
                            <input type="file" id="certificate" name="certificate" 
                                   accept=".pdf,.jpeg,.png,.jpg" 
                                   class="form-control @error('certificate') is-invalid @enderror">
                            <div id="certificate-preview"></div>
                            @error('certificate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Max file size: 5MB. Supported formats: PDF, JPEG, PNG, JPG
                            </small>
                        </div>

                        <!-- Experience Letter -->
                        <div class="form-group">
                            <label for="experience_letter">Experience Letter</label>
                            <input type="file" id="experience_letter" name="experience_letter" 
                                   accept=".pdf,.jpeg,.png,.jpg" 
                                   class="form-control @error('experience_letter') is-invalid @enderror">
                            <div id="experience-preview"></div>
                            @error('experience_letter')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Max file size: 5MB. Supported formats: PDF, JPEG, PNG, JPG
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card shadow">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save"></i> Save Employee
                        </button>
                        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Toggle password fields based on create_user checkbox
    function togglePasswordFields() {
        if ($('#create_user').is(':checked')) {
            $('#password-fields').slideDown();
            $('#password').prop('required', true);
            $('#password_confirmation').prop('required', true);
        } else {
            $('#password-fields').slideUp();
            $('#password').prop('required', false);
            $('#password_confirmation').prop('required', false);
            $('#password, #password_confirmation').val('').removeClass('is-invalid');
        }
    }

    // Initialize on page load
    togglePasswordFields();

    // Handle checkbox change
    $('#create_user').change(function() {
        togglePasswordFields();
    });

    // File preview functionality
    function previewFile(input, previewContainer, isImage = false) {
        const file = input.files[0];
        const container = $(previewContainer);
        
        if (file) {
            container.empty();
            
            if (isImage && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    container.html(`
                        <img src="${e.target.result}" class="preview-image" alt="Preview">
                        <div class="text-center mt-2">
                            <small class="text-muted">${file.name}</small>
                        </div>
                    `);
                };
                reader.readAsDataURL(file);
            } else {
                container.html(`
                    <div class="alert alert-info mt-2">
                        <i class="fas fa-file"></i> ${file.name}
                        <br><small>${(file.size / 1024 / 1024).toFixed(2)} MB</small>
                    </div>
                `);
            }
        } else {
            container.empty();
        }
    }

    // Photo preview
    $('#photo').change(function() {
        previewFile(this, '#photo-preview', true);
    });

    // Certificate preview
    $('#certificate').change(function() {
        previewFile(this, '#certificate-preview');
    });

    // Experience letter preview
    $('#experience_letter').change(function() {
        previewFile(this, '#experience-preview');
    });

    // Form validation
    $('#employeeForm').submit(function(e) {
        let isValid = true;
        let firstInvalidField = null;
        
        // Remove all previous validation errors
        $('.is-invalid').removeClass('is-invalid');
        
        // Check required fields
        $('input[required], select[required]').each(function() {
            if (!$(this).val().trim()) {
                isValid = false;
                $(this).addClass('is-invalid');
                if (!firstInvalidField) {
                    firstInvalidField = $(this);
                }
            }
        });

        // Special validation for password fields when create_user is checked
        if ($('#create_user').is(':checked')) {
            const password = $('#password').val();
            const confirmPassword = $('#password_confirmation').val();
            
            if (!password) {
                isValid = false;
                $('#password').addClass('is-invalid');
                if (!firstInvalidField) {
                    firstInvalidField = $('#password');
                }
                alert('Password is required when creating user account!');
            } else if (password.length < 8) {
                isValid = false;
                $('#password').addClass('is-invalid');
                if (!firstInvalidField) {
                    firstInvalidField = $('#password');
                }
                alert('Password must be at least 8 characters long!');
            } else if (password !== confirmPassword) {
                isValid = false;
                $('#password_confirmation').addClass('is-invalid');
                if (!firstInvalidField) {
                    firstInvalidField = $('#password_confirmation');
                }
                alert('Passwords do not match!');
            }
        }

        if (!isValid) {
            e.preventDefault();
            if (firstInvalidField) {
                $('html, body').animate({
                    scrollTop: firstInvalidField.offset().top - 100
                }, 500);
                firstInvalidField.focus();
            }
        }
    });

    // Real-time password validation
    $('#password_confirmation').on('keyup', function() {
        const password = $('#password').val();
        const confirmPassword = $(this).val();
        
        if (confirmPassword && password !== confirmPassword) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });
});
</script>
@endpush