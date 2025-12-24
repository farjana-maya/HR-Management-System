@extends('hr_manager.layouts.hr_layout')

@section('title', 'Edit Employee')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">
                <i class="fas fa-user-edit text-primary"></i> Edit Employee: {{ $employee->name }}
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hr.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('hr.employees.index') }}">Employees</a></li>
                    <li class="breadcrumb-item active">Edit {{ $employee->name }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('hr.employees.show', $employee) }}" class="btn btn-info">
                <i class="fas fa-eye me-2"></i>View Details
            </a>
            <a href="{{ route('hr.employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>
    </div>

    <!-- HR Notice -->
    <div class="alert alert-warning mb-4">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Note:</strong> You cannot change employee status (only Admin can). Admin will be notified of any changes you make.
    </div>

    <form action="{{ route('hr.employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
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
                                           id="name" name="name" value="{{ old('name', $employee->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $employee->email) }}" 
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
                                           id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" 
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
                                           id="emergency_phone" name="emergency_phone" 
                                           value="{{ old('emergency_phone', $employee->emergency_phone) }}"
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
                                        <option value="male" {{ old('gender', $employee->gender) == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender', $employee->gender) == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender', $employee->gender) == 'other' ? 'selected' : '' }}>Other</option>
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
                                           id="date_of_birth" name="date_of_birth" 
                                           value="{{ old('date_of_birth', $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '') }}">
                                    @error('date_of_birth')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="national_id" class="form-label">National ID</label>
                                    <input type="text" class="form-control @error('national_id') is-invalid @enderror" 
                                           id="national_id" name="national_id" 
                                           value="{{ old('national_id', $employee->national_id) }}"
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
                                      placeholder="Enter full address">{{ old('address', $employee->address) }}</textarea>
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
                                        @foreach($departments as $department)
                                            <option value="{{ $department->id }}" 
                                                {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                                {{ $department->name }}
                                            </option>
                                        @endforeach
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
                                        @foreach($designations as $designation)
                                            <option value="{{ $designation->id }}" 
                                                {{ old('designation_id', $employee->designation_id) == $designation->id ? 'selected' : '' }}>
                                                {{ $designation->title }}
                                            </option>
                                        @endforeach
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
                                           id="join_date" name="join_date" 
                                           value="{{ old('join_date', $employee->join_date ? $employee->join_date->format('Y-m-d') : '') }}">
                                    @error('join_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="salary" class="form-label">Monthly Salary (৳)</label>
                                    <input type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" 
                                           id="salary" name="salary" value="{{ old('salary', $employee->salary) }}" 
                                           placeholder="Enter salary amount">
                                    @error('salary')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Current Status Display -->
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            <strong>Current Status:</strong> 
                            @if($employee->status === 'active')
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-warning">Inactive</span>
                            @endif
                            <br><small>Only Admin can change employee status</small>
                        </div>
                    </div>
                </div>

                <!-- User Account Information -->
                @if($employee->hasUser())
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-user-lock"></i> User Account Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-success">
                            <i class="fas fa-user-check"></i>
                            <strong>Login Account:</strong> This employee has login access with email: <strong>{{ $employee->user->email }}</strong>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-info-circle"></i> User account details can only be modified by Admin for security purposes.
                        </div>
                    </div>
                </div>
                @endif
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
                            @if($employee->photo)
                                <div class="current-file mb-2">
                                    <div class="d-flex align-items-center justify-content-between p-2 bg-light border rounded">
                                        <div>
                                            <i class="fas fa-image text-primary"></i> Current Photo
                                        </div>
                                        <img src="{{ $employee->profile_photo }}" alt="Current photo" 
                                             style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.25rem;">
                                    </div>
                                </div>
                            @endif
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
                            @if($employee->certificate)
                                <div class="current-file mb-2">
                                    <div class="d-flex align-items-center justify-content-between p-2 bg-light border rounded">
                                        <div>
                                            <i class="fas fa-certificate text-warning"></i> Current Certificate
                                        </div>
                                        <a href="{{ route('hr.employees.download', ['employee' => $employee, 'type' => 'certificate']) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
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
                            @if($employee->experience_letter)
                                <div class="current-file mb-2">
                                    <div class="d-flex align-items-center justify-content-between p-2 bg-light border rounded">
                                        <div>
                                            <i class="fas fa-file-alt text-info"></i> Current Experience Letter
                                        </div>
                                        <a href="{{ route('hr.employees.download', ['employee' => $employee, 'type' => 'experience_letter']) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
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
                        <button type="submit" class="btn btn-warning btn-lg btn-block">
                            <i class="fas fa-save"></i> Update Employee
                        </button>
                        <a href="{{ route('hr.employees.show', $employee) }}" class="btn btn-secondary btn-lg btn-block mt-2">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                        <a href="{{ route('hr.employees.index') }}" class="btn btn-outline-secondary btn-lg btn-block mt-2">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-bell"></i> Admin will be notified of changes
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
.current-file {
    border: 1px solid #e3e6f0;
    border-radius: 0.25rem;
    background-color: #f8f9fc;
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
.badge {
    font-size: 0.875em;
    padding: 0.375em 0.75em;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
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
    $('form').submit(function(e) {
        let isValid = true;
        
        // Check required fields
        $('input[required], select[required]').each(function() {
            if (!$(this).val()) {
                isValid = false;
                $(this).addClass('is-invalid');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            $('html, body').animate({
                scrollTop: $('.is-invalid').first().offset().top - 100
            }, 500);
        }
    });
});
</script>
@endpush
@endsection