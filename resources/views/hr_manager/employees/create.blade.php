   @extends('hr_manager.layouts.hr_layout')
@section('title', 'Add New Employee')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">
                <i class="fas fa-user-plus text-primary"></i> Add New Employee
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hr.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('hr.employees.index') }}">Employees</a></li>
                    <li class="breadcrumb-item active">Add New</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('hr.employees.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Employees
        </a>
    </div>

    <!-- HR Notice -->
    <div class="alert alert-info mb-4">
        <i class="fas fa-info-circle"></i>
        <strong>Note:</strong> New employees will be created with "Active" status. Admin will be automatically notified of this addition.
    </div>

    <!-- Debug Info -->
    @if(config('app.debug'))
    <div class="alert alert-warning">
        <strong>Debug Info:</strong>
        <ul>
            <li>Departments available: {{ $departments->count() }}</li>
            <li>Designations available: {{ $designations->count() }}</li>
            <li>Current user: {{ auth()->user()->name }} ({{ auth()->user()->role }})</li>
        </ul>
    </div>
    @endif

    <!-- Form Errors -->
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

    <form action="{{ route('hr.employees.store') }}" method="POST" enctype="multipart/form-data" id="employeeForm">
        @csrf
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Personal Information Section -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-user"></i> Personal Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">
                                        Full Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email') }}" 
                                           placeholder="employee@company.com">
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone') }}" 
                                           placeholder="01XXXXXXXXX">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="emergency_phone" class="form-label">Emergency Phone</label>
                                    <input type="text" class="form-control @error('emergency_phone') is-invalid @enderror" 
                                           id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone') }}"
                                           placeholder="01XXXXXXXXX">
                                    @error('emergency_phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-3">
                                    <label for="gender" class="form-label">Gender</label>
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
                                <div class="form-group mb-3">
                                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                                    <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                           id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="national_id" class="form-label">National ID</label>
                                    <input type="text" class="form-control @error('national_id') is-invalid @enderror" 
                                           id="national_id" name="national_id" value="{{ old('national_id') }}"
                                           placeholder="Enter NID number">
                                    @error('national_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="address" class="form-label">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" rows="3" 
                                      placeholder="Enter full address">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Employment Information Section -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-briefcase"></i> Employment Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="department_id" class="form-label">Department</label>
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
                                <div class="form-group mb-3">
                                    <label for="designation_id" class="form-label">Designation</label>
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
                                <div class="form-group mb-3">
                                    <label for="join_date" class="form-label">Join Date</label>
                                    <input type="date" class="form-control @error('join_date') is-invalid @enderror" 
                                           id="join_date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}">
                                    @error('join_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="salary" class="form-label">Monthly Salary (৳)</label>
                                    <input type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" 
                                           id="salary" name="salary" value="{{ old('salary') }}" 
                                           placeholder="Enter salary amount" min="0">
                                    @error('salary')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Status Info -->
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Employee Status:</strong> New employees will be automatically set as "Active"
                        </div>
                    </div>
                </div>

                <!-- User Account Section -->
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-user-lock"></i> User Account (Optional)
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       id="create_user" name="create_user" value="1" 
                                       {{ old('create_user') ? 'checked' : '' }}>
                                <label class="form-check-label" for="create_user">
                                    Create login account for this employee
                                </label>
                            </div>
                            <small class="form-text text-muted">
                                If checked, this employee will be able to login to the system with employee role
                            </small>
                        </div>

                        <div id="password-fields" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" 
                                               id="password_confirmation" name="password_confirmation">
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
                        <div class="form-group mb-4">
                            <label for="photo" class="form-label">Profile Photo</label>
                            <input type="file" id="photo" name="photo" accept="image/*" 
                                   class="form-control @error('photo') is-invalid @enderror">
                            <div id="photo-preview" class="mt-2"></div>
                            @error('photo')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Max file size: 2MB. Supported formats: JPEG, PNG, JPG, GIF
                            </small>
                        </div>

                        <!-- Certificate -->
                        <div class="form-group mb-4">
                            <label for="certificate" class="form-label">Certificate</label>
                            <input type="file" id="certificate" name="certificate" 
                                   accept=".pdf,.jpeg,.png,.jpg" 
                                   class="form-control @error('certificate') is-invalid @enderror">
                            <div id="certificate-preview" class="mt-2"></div>
                            @error('certificate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                Max file size: 5MB. Supported formats: PDF, JPEG, PNG, JPG
                            </small>
                        </div>

                        <!-- Experience Letter -->
                        <div class="form-group mb-4">
                            <label for="experience_letter" class="form-label">Experience Letter</label>
                            <input type="file" id="experience_letter" name="experience_letter" 
                                   accept=".pdf,.jpeg,.png,.jpg" 
                                   class="form-control @error('experience_letter') is-invalid @enderror">
                            <div id="experience-preview" class="mt-2"></div>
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
                        <button type="submit" class="btn btn-primary btn-lg btn-block">
                            <i class="fas fa-save"></i> Save Employee
                        </button>
                        <a href="{{ route('hr.employees.index') }}" class="btn btn-secondary btn-lg btn-block mt-2">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-bell"></i> Admin will be notified automatically
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('styles')
<style>
.card {
    border: none;
    border-radius: 0.35rem;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}
.card-header {
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
}
.form-label {
    font-weight: 600;
    color: #5a5c69;
    margin-bottom: 0.5rem;
}
.text-danger {
    color: #e74a3b !important;
}
.preview-image {
    max-width: 200px;
    max-height: 200px;
    border-radius: 0.35rem;
    border: 1px solid #d1d3e2;
}
.file-preview {
    background: #f8f9fc;
    padding: 0.75rem;
    border-radius: 0.35rem;
    border: 1px solid #e3e6f0;
}
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    console.log('Form loaded');
    
    // Toggle password fields based on create_user checkbox
    $('#create_user').change(function() {
        console.log('Create user checkbox changed:', $(this).is(':checked'));
        if ($(this).is(':checked')) {
            $('#password-fields').slideDown();
            $('#password').attr('required', true);
            $('#password_confirmation').attr('required', true);
        } else {
            $('#password-fields').slideUp();
            $('#password').attr('required', false);
            $('#password_confirmation').attr('required', false);
            $('#password, #password_confirmation').val('');
        }
    });

    // Check initial state
    if ($('#create_user').is(':checked')) {
        $('#password-fields').show();
        $('#password').attr('required', true);
        $('#password_confirmation').attr('required', true);
    }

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
                    <div class="file-preview">
                        <i class="fas fa-file"></i> ${file.name}
                        <br><small class="text-muted">${(file.size / 1024 / 1024).toFixed(2)} MB</small>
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
        console.log('Form submitting');
        let isValid = true;
        
        // Check required fields
        $('input[required], select[required]').each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('is-invalid');
                console.log('Required field missing:', $(this).attr('name'));
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // Check password confirmation if create_user is checked
        if ($('#create_user').is(':checked')) {
            const password = $('#password').val();
            const confirmPassword = $('#password_confirmation').val();
            
            if (!password) {
                isValid = false;
                $('#password').addClass('is-invalid');
                console.log('Password required when creating user');
            }
            
            if (password !== confirmPassword) {
                isValid = false;
                $('#password_confirmation').addClass('is-invalid');
                alert('Passwords do not match!');
                console.log('Passwords do not match');
            }
        }

        if (!isValid) {
            e.preventDefault();
            console.log('Form validation failed');
            $('html, body').animate({
                scrollTop: $('.is-invalid').first().offset().top - 100
            }, 500);
        } else {
            console.log('Form validation passed');
        }
    });
});
</script>
@endpush
@endsection