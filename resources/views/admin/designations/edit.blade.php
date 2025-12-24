@extends('admin.layouts.admin')

@section('title', 'Edit Designation')

@push('styles')
<style>
    .form-card {
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border-radius: 15px;
    }
    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
    }
    .required::after {
        content: " *";
        color: #e74a3b;
    }
    .current-info {
        background: linear-gradient(45deg, #f8f9fc, #e3e6f0);
        border-left: 4px solid #4e73df;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent p-0 mb-2">
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.designations.index') }}" class="text-decoration-none">Designations</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-edit text-warning mr-2"></i>Edit Designation
            </h1>
            <p class="text-muted mb-0">Update designation information</p>
        </div>
        <div>
            <a href="{{ route('admin.designations.show', $designation->id) }}" 
               class="btn btn-info shadow-sm mr-2">
                <i class="fas fa-eye mr-2"></i>View Details
            </a>
            <a href="{{ route('admin.designations.index') }}" class="btn btn-light shadow-sm">
                <i class="fas fa-arrow-left mr-2"></i>Back to List
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Current Info Card -->
            <div class="card mb-4 current-info">
                <div class="card-body p-3">
                    <h6 class="mb-1 font-weight-bold text-primary">
                        <i class="fas fa-info-circle mr-2"></i>Current Designation
                    </h6>
                    <p class="mb-0 text-dark">{{ $designation->title }}</p>
                </div>
            </div>

            <!-- Edit Form -->
            <div class="card form-card">
                <div class="card-header bg-gradient-warning text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-edit mr-2"></i>Update Designation Information
                    </h6>
                </div>

                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h6 class="alert-heading">
                                <i class="fas fa-exclamation-triangle mr-2"></i>Please fix the following errors:
                            </h6>
                            <hr>
                            <ul class="mb-0 pl-3">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    <form action="{{ route('admin.designations.update', $designation->id) }}" method="POST" id="designationForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Designation Title -->
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label font-weight-bold required">Designation Title</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-user-tag text-primary"></i>
                                        </span>
                                    </div>
                                    <input type="text" 
                                           class="form-control border-left-0 @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title', $designation->title) }}"
                                           placeholder="Enter designation title"
                                           required>
                                </div>
                                @error('title')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- Description -->
                            <div class="col-md-12 mb-4">
                                <label for="description" class="form-label font-weight-bold">Description</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0">
                                            <i class="fas fa-file-alt text-primary"></i>
                                        </span>
                                    </div>
                                    <textarea class="form-control border-left-0 @error('description') is-invalid @enderror" 
                                              id="description" 
                                              name="description" 
                                              rows="4"
                                              placeholder="Enter designation description (optional)">{{ old('description', $designation->description) }}</textarea>
                                </div>
                                @error('description')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <small class="text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Provide a brief description of the designation's role (optional)
                                </small>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.designations.index') }}" 
                                       class="btn btn-light border">
                                        <i class="fas fa-times mr-2"></i>Cancel
                                    </a>
                                    <div>
                                        <button type="button" 
                                                class="btn btn-info mr-2" 
                                                onclick="resetForm()">
                                            <i class="fas fa-undo mr-2"></i>Reset Changes
                                        </button>
                                        <button type="submit" class="btn btn-warning" id="updateBtn">
                                            <i class="fas fa-save mr-2"></i>Update Designation
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Store original values for change detection
const originalValues = {
    title: @json($designation->title),
    description: @json($designation->description)
};

// Change detection
function detectChanges() {
    const currentValues = {
        title: document.getElementById('title').value.trim(),
        description: document.getElementById('description').value.trim()
    };
    
    const changes = [];
    const changeAlert = document.getElementById('changeAlert');
    const changesList = document.getElementById('changesList');
    const updateBtn = document.getElementById('updateBtn');
    
    if (currentValues.title !== originalValues.title) changes.push('Title');
    if (currentValues.description !== (originalValues.description || '')) changes.push('Description');
    
    if (changes.length > 0) {
        changesList.textContent = changes.join(', ');
        changeAlert.style.display = 'block';
        updateBtn.classList.remove('btn-warning');
        updateBtn.classList.add('btn-success');
        updateBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Save Changes (' + changes.length + ')';
    } else {
        changeAlert.style.display = 'none';
        updateBtn.classList.remove('btn-success');
        updateBtn.classList.add('btn-warning');
        updateBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Update Designation';
    }
}

// Add event listeners
document.getElementById('title').addEventListener('input', detectChanges);
document.getElementById('description').addEventListener('input', detectChanges);

// Form validation
document.getElementById('designationForm').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    if (!title) {
        e.preventDefault();
        alert('Please fill in the required field: Designation Title');
        return false;
    }
});

// Reset form
function resetForm() {
    if (confirm('Are you sure you want to reset all changes?')) {
        document.getElementById('title').value = originalValues.title;
        document.getElementById('description').value = originalValues.description || '';
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.style.display = 'none');
        detectChanges();
    }
}

detectChanges();
</script>
@endpush
