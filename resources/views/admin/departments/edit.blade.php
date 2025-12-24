@extends('admin.layouts.admin')


@section('title', 'Edit Department')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-edit me-2"></i>Edit Department
                    </h1>
                    <p class="mb-0 text-muted">Update department information</p>
                </div>
                <div>
                    <a href="{{ route('admin.departments.show', $department) }}" class="btn btn-info btn-sm me-2">
                        <i class="fas fa-eye me-1"></i>View Details
                    </a>
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Current Department Info -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-md bg-primary bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center me-3">
                            <i class="fas fa-building text-primary fa-lg"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-1">{{ $department->name }}</h5>
                            <div class="d-flex align-items-center text-muted">
                                <span class="badge {{ $department->status === 'active' ? 'bg-success' : 'bg-secondary' }} me-3">
                                    {{ ucfirst($department->status) }}
                                </span>
                                <small>
                                    <i class="fas fa-users me-1"></i>{{ $department->employees_count ?? 0 }} Employees
                                </small>
                                <span class="mx-2">•</span>
                                <small>
                                    <i class="fas fa-calendar me-1"></i>Created {{ $department->created_at->format('M d, Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Form Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-white py-3">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-edit me-2"></i>Update Department Information
                    </h6>
                </div>
                
                <div class="card-body p-4">
                    <form action="{{ route('admin.departments.update', $department) }}" method="POST" id="editDepartmentForm">
                        @csrf
                        @method('PUT')
                        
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
                                       value="{{ old('name', $department->name) }}" 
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
                                    <option value="active" {{ old('status', $department->status) === 'active' ? 'selected' : '' }}>
                                        Active
                                    </option>
                                    <option value="inactive" {{ old('status', $department->status) === 'inactive' ? 'selected' : '' }}>
                                        Inactive
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Changes Preview -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info" id="changesPreview" style="display: none;">
                                    <h6 class="alert-heading">
                                        <i class="fas fa-eye me-2"></i>Preview Changes
                                    </h6>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center me-3">
                                            <i class="fas fa-building text-primary"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-1" id="previewName">{{ $department->name }}</h6>
                                            <small class="text-muted">
                                                Status: <span class="badge" id="previewStatus">{{ ucfirst($department->status) }}</span>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Warning for Status Change -->
                        @if($department->employees_count > 0)
                        <div class="alert alert-warning" id="statusWarning" style="display: none;">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Warning:</strong> Changing this department to inactive will affect {{ $department->employees_count }} employee(s) assigned to it.
                        </div>
                        @endif

                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.departments.index') }}" class="btn btn-light">
                                        <i class="fas fa-times me-1"></i>Cancel
                                    </a>
                                    <div>
                                        <button type="reset" class="btn btn-outline-secondary me-2" id="resetBtn">
                                            <i class="fas fa-undo me-1"></i>Reset Changes
                                        </button>
                                        <button type="submit" class="btn btn-warning" id="submitBtn" disabled>
                                            <i class="fas fa-save me-1"></i>Update Department
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Department Statistics -->
            @if($department->employees_count > 0)
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>Department Statistics
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4">
                            <div class="p-3 border-end">
                                <h4 class="text-primary mb-1">{{ $department->employees_count }}</h4>
                                <small class="text-muted">Total Employees</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border-end">
                                <h4 class="text-success mb-1">{{ $department->active_employee_count ?? 0 }}</h4>
                                <small class="text-muted">Active Employees</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3">
                                <h4 class="text-info mb-1">{{ $department->created_at->diffInDays(now()) }}</h4>
                                <small class="text-muted">Days Old</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Help Card -->
            <div class="card mt-4">
                <div class="card-body">
                    <h6 class="card-title">
                        <i class="fas fa-info-circle text-info me-2"></i>Update Guidelines
                    </h6>
                    <ul class="mb-0 text-muted">
                        <li>Department names must remain unique across the organization</li>
                        <li>Setting status to inactive will hide it from new employee assignments</li>
                        <li>Existing employees will remain assigned even if department becomes inactive</li>
                        <li>All changes are tracked and logged for audit purposes</li>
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
    const preview = document.getElementById('changesPreview');
    const previewName = document.getElementById('previewName');
    const previewStatus = document.getElementById('previewStatus');
    const statusWarning = document.getElementById('statusWarning');
    const form = document.getElementById('editDepartmentForm');
    const submitBtn = document.getElementById('submitBtn');
    const resetBtn = document.getElementById('resetBtn');

    // Original values
    const originalName = "{{ $department->name }}";
    const originalStatus = "{{ $department->status }}";
    const employeeCount = {{ $department->employees_count ?? 0 }};

    // Check for changes and update preview
    function checkChanges() {
        const currentName = nameInput.value.trim();
        const currentStatus = statusSelect.value;
        
        const nameChanged = currentName !== originalName;
        const statusChanged = currentStatus !== originalStatus;
        const hasChanges = nameChanged || statusChanged;

        // Update submit button
        submitBtn.disabled = !hasChanges || !currentName || !currentStatus;
        
        if (hasChanges && currentName && currentStatus) {
            submitBtn.classList.remove('btn-outline-warning');
            submitBtn.classList.add('btn-warning');
        } else {
            submitBtn.classList.remove('btn-warning');
            submitBtn.classList.add('btn-outline-warning');
        }

        // Show/hide preview
        if (hasChanges) {
            preview.style.display = 'block';
            previewName.textContent = currentName || originalName;
            
            if (currentStatus) {
                previewStatus.textContent = currentStatus.charAt(0).toUpperCase() + currentStatus.slice(1);
                previewStatus.className = currentStatus === 'active' ? 'badge bg-success' : 'badge bg-secondary';
            }
        } else {
            preview.style.display = 'none';
        }

        // Show/hide status warning
        if (statusWarning && employeeCount > 0 && statusChanged && currentStatus === 'inactive') {
            statusWarning.style.display = 'block';
        } else if (statusWarning) {
            statusWarning.style.display = 'none';
        }
    }

    // Event listeners
    nameInput.addEventListener('input', checkChanges);
    statusSelect.addEventListener('change', checkChanges);

    // Reset form
    resetBtn.addEventListener('click', function(e) {
        e.preventDefault();
        nameInput.value = originalName;
        statusSelect.value = originalStatus;
        checkChanges();
        nameInput.classList.remove('is-invalid');
        statusSelect.classList.remove('is-invalid');
    });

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
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Updating...';
        submitBtn.disabled = true;
    });

    // Remove invalid class on input
    nameInput.addEventListener('input', function() {
        this.classList.remove('is-invalid');
    });

    statusSelect.addEventListener('change', function() {
        this.classList.remove('is-invalid');
    });

    // Initial check
    checkChanges();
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

.avatar-md {
    width: 50px;
    height: 50px;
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

.btn-outline-warning:disabled {
    color: #6c757d;
    border-color: #6c757d;
}
</style>
@endpush