@extends('admin.layouts.admin')

@section('title', 'Edit Employee')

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
    .current-file {
        background: #e2e6ea;
        padding: 0.5rem;
        border-radius: 0.35rem;
        margin-top: 0.5rem;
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
            <i class="fas fa-user-edit"></i> Edit Employee: {{ $employee->name }}
        </h1>
        <div>
            <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-info btn-sm shadow-sm">
                <i class="fas fa-eye fa-sm text-white-50"></i> View Details
            </a>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <form action="{{ route('admin.employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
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
                                               id="name" name="name" value="{{ old('name', $employee->name) }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                               id="email" name="email" value="{{ old('email', $employee->email) }}">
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
                                               id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" 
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
                                               id="emergency_phone" name="emergency_phone" 
                                               value="{{ old('emergency_phone', $employee->emergency_phone) }}"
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
                                    <div class="form-group">
                                        <label for="date_of_birth">Date of Birth</label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                               id="date_of_birth" name="date_of_birth" 
                                               value="{{ old('date_of_birth', $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '') }}">
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="national_id">National ID</label>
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

                            <div class="form-group">
                                <label for="address">Address</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                          id="address" name="address" rows="3" 
                                          placeholder="Enter full address">{{ old('address', $employee->address) }}</textarea>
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
                                    <div class="form-group">
                                        <label for="designation_id">Designation</label>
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
                                    <div class="form-group">
                                        <label for="join_date">Join Date</label>
                                        <input type="date" class="form-control @error('join_date') is-invalid @enderror" 
                                               id="join_date" name="join_date" 
                                               value="{{ old('join_date', $employee->join_date ? $employee->join_date->format('Y-m-d') : '') }}">
                                        @error('join_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="salary">Monthly Salary (৳)</label>
                                        <input type="number" step="0.01" class="form-control @error('salary') is-invalid @enderror" 
                                               id="salary" name="salary" value="{{ old('salary', $employee->salary) }}" 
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
                                    <option value="active" {{ old('status', $employee->status) == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status', $employee->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                            @if($employee->photo)
                                <div class="current-file">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <i class="fas fa-image"></i> Current Photo
                                        </div>
                                        <img src="{{ $employee->profile_photo }}" alt="Current photo" style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.25rem;">
                                    </div>
                                </div>
                            @endif
                            <div class="file-upload-wrapper">
                                <input type="file" id="photo" name="photo" accept="image/*" 
                                       class="@error('photo') is-invalid @enderror">
                                <label for="photo" class="file-upload-label">
                                    <i class="fas fa-camera"></i> {{ $employee->photo ? 'Change Photo' : 'Choose Photo' }}
                                </label>
                            </div>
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
                            @if($employee->certificate)
                                <div class="current-file">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <i class="fas fa-certificate"></i> Current Certificate
                                        </div>
                                        <a href="{{ route('admin.employees.download', ['employee' => $employee, 'type' => 'certificate']) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
                            <div class="file-upload-wrapper">
                                <input type="file" id="certificate" name="certificate" 
                                       accept=".pdf,.jpeg,.png,.jpg" 
                                       class="@error('certificate') is-invalid @enderror">
                                <label for="certificate" class="file-upload-label">
                                    <i class="fas fa-certificate"></i> {{ $employee->certificate ? 'Change Certificate' : 'Choose Certificate' }}
                                </label>
                            </div>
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
                            @if($employee->experience_letter)
                                <div class="current-file">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div>
                                            <i class="fas fa-file-alt"></i> Current Experience Letter
                                        </div>
                                        <a href="{{ route('admin.employees.download', ['employee' => $employee, 'type' => 'experience_letter']) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
                            <div class="file-upload-wrapper">
                                <input type="file" id="experience_letter" name="experience_letter" 
                                       accept=".pdf,.jpeg,.png,.jpg" 
                                       class="@error('experience_letter') is-invalid @enderror">
                                <label for="experience_letter" class="file-upload-label">
                                    <i class="fas fa-file-alt"></i> {{ $employee->experience_letter ? 'Change Experience Letter' : 'Choose Experience Letter' }}
                                </label>
                            </div>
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
                            <i class="fas fa-save"></i> Update Employee
                        </button>
                        <a href="{{ route('admin.employees.show', $employee) }}" class="btn btn-secondary btn-block">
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
        $(this).next('label').html('<i class="fas fa-camera"></i> Change Photo');
    });

    // Certificate preview
    $('#certificate').change(function() {
        previewFile(this, '#certificate-preview');
        $(this).next('label').html('<i class="fas fa-certificate"></i> Change Certificate');
    });

    // Experience letter preview
    $('#experience_letter').change(function() {
        previewFile(this, '#experience-preview');
        $(this).next('label').html('<i class="fas fa-file-alt"></i> Change Experience Letter');
    });

    // Form validation
    $('form').submit(function(e) {
        let isValid = true;
        
        // Check required fields
        $('.form-control[required]').each(function() {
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