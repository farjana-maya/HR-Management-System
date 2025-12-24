@extends('admin.layouts.admin')

@section('title', 'Create Department')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-plus-circle me-2"></i>Create New Department
                    </h1>
                    <p class="mb-0 text-muted">Add a new department to your organization</p>
                </div>
                <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i>Back to Departments
                </a>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Create Form Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-building me-2"></i>Department Information
                    </h6>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('admin.departments.store') }}" method="POST" id="createDepartmentForm">
                        @csrf
                        
                        <div class="row">
                            <!-- Department Name -->
                            <div class="col-md-8 mb-3">
                                <label for="name" class="form-label required">
                                    <i class="fas fa-building me-1"></i>Department Name
                                </label>
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       value="{{ old('name') }}" 
                                       placeholder="Enter department name"
                                       maxlength="100"
                                       required>
                                <div class="form-text">Maximum 100 characters allowed</div>
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label required">
                                    <i class="fas fa-toggle-on me-1"></i>Status
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" 
                                        name="status" 
                                        required>
                                    <option value="">Select Status</option>
                                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>
                                        <i class="fas fa-check"></i> Active
                                    </option>
                                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
                                        <i class="fas fa-pause"></i> Inactive
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Department Preview -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info" id="departmentPreview" style="display: none;">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-eye me-2"></i>Department Preview
                                    </h6>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <i class="fas fa-building text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1" id="previewName">Department Name</h6>
                                            <small class="text-muted">
                                                Status: <span class="badge" id="previewStatus">Active</span>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.departments.index') }}" class="btn btn-light">
                                        <i class="fas fa-times me-1"></i>Cancel
                                    </a>
                                    <div>
                                        <button type="reset" class="btn btn-outline-secondary me-2">
                                            <i class="fas fa-undo me-1"></i>Reset
                                        </button>
                                        <button type="submit" class="btn btn-primary" id="submitBtn">
                                            <i class="fas fa-save me-1"></i>Create Department
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Card -->
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-info-circle text-info me-2"></i>Quick Tips
                    </h6>
                    <ul class="mb-0 text-muted">
                        <li>Department names must be unique across the organization</li>
                        <li>Use descriptive names that clearly identify the department's function</li>
                        <li>Inactive departments will not appear in employee assignment dropdowns</li>
                        <li>You can change the status later from the departments list</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const statusSelect = document.getElementById('status');
    const preview = document.getElementById('departmentPreview');
    const previewName = document.getElementById('previewName');
    const previewStatus = document.getElementById('previewStatus');
    const form = document.getElementById('createDepartmentForm');
    const submitBtn = document.getElementById('submitBtn');

    // Update preview
    function updatePreview() {
        const name = nameInput.value.trim();
        const status = statusSelect.value;

        if (name || status) {
            preview.style.display = 'block';
            previewName.textContent = name || 'Department Name';
            
            if (status) {
                previewStatus.textContent = status.charAt(0).toUpperCase() + status.slice(1);
                previewStatus.className = status === 'active' ? 'badge bg-success' : 'badge bg-secondary';
            } else {
                previewStatus.textContent = 'Not Selected';
                previewStatus.className = 'badge bg-light text-dark';
            }
        } else {
            preview.style.display = 'none';
        }
    }

    // Event listeners
    nameInput.addEventListener('input', updatePreview);
    statusSelect.addEventListener('change', updatePreview);

    // Form validation
    form.addEventListener('submit', function(e) {
        const name = nameInput.value.trim();
        const status = statusSelect.value;

        if (!name || !status) {
            e.preventDefault();
            
            if (!name) {
                nameInput.classList.add('is-invalid');
                nameInput.focus();
            }
            if (!status) {
                statusSelect.classList.add('is-invalid');
            }
            
            return false;
        }

        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Creating...';
        submitBtn.disabled = true;
    });

    // Remove invalid class on input
    nameInput.addEventListener('input', function() {
        this.classList.remove('is-invalid');
    });

    statusSelect.addEventListener('change', function() {
        this.classList.remove('is-invalid');
    });

    // Auto-focus on name input
    nameInput.focus();
});
</script>
@endpush

@push('styles')
<style>
.required::after {
    content: ' *';
    color: #dc3545;
}

.avatar-sm {
    width: 40px;
    height: 40px;
}

.bg-opacity-20 {
    background-color: rgba(var(--bs-primary-rgb), 0.2) !important;
}

.form-control:focus,
.form-select:focus {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
}

.card {
    border: none;
    border-radius: 10px;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}
</style>
@endpush