@extends('admin.layouts.admin')

@section('title', 'Create Designation')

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
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-gray-800">
                <i class="fas fa-plus text-success mr-2"></i>Create New Designation
            </h1>
            <p class="text-muted mb-0">Add a new designation to your company</p>
        </div>
        <a href="{{ route('admin.designations.index') }}" class="btn btn-light shadow-sm">
            <i class="fas fa-arrow-left mr-2"></i>Back to List
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card form-card">
                <div class="card-header bg-gradient-primary text-white border-0">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-user-tag mr-2"></i>Designation Information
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

                    <form action="{{ route('admin.designations.store') }}" method="POST" id="designationForm">
                        @csrf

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
                                           value="{{ old('title') }}"
                                           placeholder="Enter designation title (e.g., Software Engineer)"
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
                                              placeholder="Enter designation description and responsibilities (optional)">{{ old('description') }}</textarea>
                                </div>
                                @error('description')
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </div>
                                @enderror
                                <small class="text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Provide a brief description of the designation's role and responsibilities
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
                                            <i class="fas fa-redo mr-2"></i>Reset
                                        </button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-save mr-2"></i>Create Designation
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
// Form validation
document.getElementById('designationForm').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    
    if (!title) {
        e.preventDefault();
        alert('Please fill in the required field: Designation Title');
        return false;
    }
});

// Reset form function
function resetForm() {
    if (confirm('Are you sure you want to reset all fields?')) {
        document.getElementById('designationForm').reset();
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.style.display = 'none');
    }
}

// Character counter for description
const descriptionField = document.getElementById('description');
if (descriptionField) {
    const maxLength = 500;
    const counterElement = document.createElement('small');
    counterElement.className = 'text-muted float-right mt-1';
    descriptionField.parentNode.parentNode.appendChild(counterElement);
    
    function updateCounter() {
        const currentLength = descriptionField.value.length;
        counterElement.textContent = `${currentLength}/${maxLength} characters`;
        counterElement.className = currentLength > maxLength*0.9 ? 'text-warning float-right mt-1' : 'text-muted float-right mt-1';
    }
    
    descriptionField.addEventListener('input', updateCounter);
    updateCounter();
}

// Auto hide alerts after 5 seconds
setTimeout(function() {
    $('.alert').fadeOut('slow');
}, 8000);
</script>
@endpush
