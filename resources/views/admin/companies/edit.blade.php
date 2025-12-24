@extends('admin.layouts.admin')

@section('title', 'Edit Company - ' . $company->name)
@section('page-title', 'Edit Company')

@section('styles')
<style>
    .form-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        text-align: center;
    }
    
    .form-body {
        padding: 2.5rem;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 0.5rem;
    }
    
    .form-control, .form-select {
        border-radius: 12px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background-color: white;
        outline: none;
    }
    
    .form-control.is-invalid {
        border-color: #dc3545;
        background-color: #fff5f5;
    }
    
    .invalid-feedback {
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 12px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    
    .btn-secondary {
        border-radius: 12px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        border: 2px solid #6c757d;
        background: transparent;
        color: #6c757d;
        transition: all 0.3s ease;
    }
    
    .btn-secondary:hover {
        background: #6c757d;
        color: white;
        transform: translateY(-2px);
    }
    
    .required {
        color: #dc3545;
    }
    
    .help-text {
        font-size: 0.875rem;
        color: #6c757d;
        margin-top: 0.25rem;
    }
    
    .icon-input {
        position: relative;
    }
    
    .icon-input i {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #6c757d;
        z-index: 3;
    }
    
    .icon-input .form-control {
        padding-left: 3rem;
    }
    
    .card-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.8;
    }
    
    .current-logo {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 12px;
        border: 3px solid #e9ecef;
    }
    
    .logo-preview {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 12px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.companies.index') }}">Companies</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.companies.show', $company) }}">{{ $company->name }}</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Form Container -->
    <div class="row justify-content-center">
        <div class="col-xl-8 col-lg-10">
            <div class="form-container">
                <!-- Form Header -->
                <div class="form-header">
                    <div class="card-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <h3 class="mb-2">Edit Company</h3>
                    <p class="mb-0 opacity-75">Update {{ $company->name }} information</p>
                </div>

                <!-- Form Body -->
                <div class="form-body">
                    <form action="{{ route('admin.companies.update', $company) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Company Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="form-label">
                                        Company Name <span class="required">*</span>
                                    </label>
                                    <div class="icon-input">
                                        <i class="fas fa-building"></i>
                                        <input 
                                            type="text" 
                                            class="form-control @error('name') is-invalid @enderror" 
                                            id="name" 
                                            name="name" 
                                            value="{{ old('name', $company->name) }}" 
                                            placeholder="Enter company name"
                                            required
                                        >
                                    </div>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email Address</label>
                                    <div class="icon-input">
                                        <i class="fas fa-envelope"></i>
                                        <input 
                                            type="email" 
                                            class="form-control @error('email') is-invalid @enderror" 
                                            id="email" 
                                            name="email" 
                                            value="{{ old('email', $company->email) }}" 
                                            placeholder="company@example.com"
                                        >
                                    </div>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Phone -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <div class="icon-input">
                                        <i class="fas fa-phone"></i>
                                        <input 
                                            type="tel" 
                                            class="form-control @error('phone') is-invalid @enderror" 
                                            id="phone" 
                                            name="phone" 
                                            value="{{ old('phone', $company->phone) }}" 
                                            placeholder="+1 (555) 123-4567"
                                        >
                                    </div>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Website -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="website" class="form-label">Website URL</label>
                                    <div class="icon-input">
                                        <i class="fas fa-globe"></i>
                                        <input 
                                            type="url" 
                                            class="form-control @error('website') is-invalid @enderror" 
                                            id="website" 
                                            name="website" 
                                            value="{{ old('website', $company->website) }}" 
                                            placeholder="https://www.company.com"
                                        >
                                    </div>
                                    @error('website')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="form-group">
                            <label for="address" class="form-label">Address</label>
                            <div class="icon-input">
                                <i class="fas fa-map-marker-alt"></i>
                                <textarea 
                                    class="form-control @error('address') is-invalid @enderror" 
                                    id="address" 
                                    name="address" 
                                    rows="3" 
                                    placeholder="Enter company address"
                                >{{ old('address', $company->address) }}</textarea>
                            </div>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="description" class="form-label">Company Description</label>
                            <textarea 
                                class="form-control @error('description') is-invalid @enderror" 
                                id="description" 
                                name="description" 
                                rows="4" 
                                placeholder="Brief description about the company..."
                            >{{ old('description', $company->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="help-text">Optional: Provide a brief overview of the company</div>
                        </div>

                        <!-- Company Logo -->
                        <div class="form-group">
                            <label for="logo" class="form-label">Company Logo</label>
                            
                            @if($company->logo || $company->logo_url)
                                <div class="logo-preview">
                                    <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="current-logo">
                                    <div>
                                        <h6 class="mb-1">Current Logo</h6>
                                        <small class="text-muted">Upload a new file to replace</small>
                                    </div>
                                </div>
                            @endif
                            
                            <input 
                                type="file" 
                                class="form-control @error('logo') is-invalid @enderror" 
                                id="logo" 
                                name="logo" 
                                accept="image/*"
                            >
                            @error('logo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="help-text">Upload company logo (Optional). Supported formats: JPG, PNG, GIF. Max size: 2MB</div>
                        </div>

                        <!-- Status -->
                        <div class="form-group">
                            <label for="status" class="form-label">Company Status</label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="1" {{ old('status', $company->status) == '1' ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('status', $company->status) == '0' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="help-text">Current status of the company</div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-group mb-0">
                            <div class="d-flex justify-content-end gap-3 pt-3">
                                <a href="{{ route('admin.companies.show', $company) }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Company
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form validation (same as create page)
    const form = document.querySelector('form');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const websiteInput = document.getElementById('website');

    // Real-time validation for company name
    nameInput.addEventListener('input', function() {
        const value = this.value.trim();
        if (value.length < 2) {
            this.classList.add('is-invalid');
            showFieldError(this, 'Company name must be at least 2 characters long');
        } else {
            this.classList.remove('is-invalid');
            hideFieldError(this);
        }
    });

    // Email validation
    emailInput.addEventListener('input', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const value = this.value.trim();
        
        if (value && !emailRegex.test(value)) {
            this.classList.add('is-invalid');
            showFieldError(this, 'Please enter a valid email address');
        } else {
            this.classList.remove('is-invalid');
            hideFieldError(this);
        }
    });

    // Phone validation
    phoneInput.addEventListener('input', function() {
        const phoneRegex = /^[\+]?[\d\s\-\(\)]{10,}$/;
        const value = this.value.trim();
        
        if (value && !phoneRegex.test(value)) {
            this.classList.add('is-invalid');
            showFieldError(this, 'Please enter a valid phone number');
        } else {
            this.classList.remove('is-invalid');
            hideFieldError(this);
        }
    });

    // Website URL validation
    websiteInput.addEventListener('input', function() {
        const urlRegex = /^https?:\/\/.+\..+/;
        const value = this.value.trim();
        
        if (value && !urlRegex.test(value)) {
            this.classList.add('is-invalid');
            showFieldError(this, 'Please enter a valid URL (e.g., https://www.example.com)');
        } else {
            this.classList.remove('is-invalid');
            hideFieldError(this);
        }
    });

    // Logo preview and validation
    const logoInput = document.getElementById('logo');
    logoInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            // Validate file size (2MB max)
            if (file.size > 2 * 1024 * 1024) {
                this.classList.add('is-invalid');
                showFieldError(this, 'File size must be less than 2MB');
                this.value = '';
                return;
            }
            
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                this.classList.add('is-invalid');
                showFieldError(this, 'Please select a valid image file (JPG, PNG, or GIF)');
                this.value = '';
                return;
            }
            
            this.classList.remove('is-invalid');
            hideFieldError(this);
            
            // Show preview of new image
            const reader = new FileReader();
            reader.onload = function(e) {
                const existingPreview = document.querySelector('.logo-preview img');
                if (existingPreview) {
                    existingPreview.src = e.target.result;
                }
            };
            reader.readAsDataURL(file);
        }
    });

    // Form submission
    form.addEventListener('submit', function(e) {
        // Final validation check
        let isValid = true;
        
        // Check required fields
        if (!nameInput.value.trim()) {
            nameInput.classList.add('is-invalid');
            showFieldError(nameInput, 'Company name is required');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            // Scroll to first error
            const firstError = document.querySelector('.is-invalid');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstError.focus();
            }
        } else {
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
            submitBtn.disabled = true;
            
            // Re-enable button after 5 seconds (in case of errors)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);
        }
    });

    function showFieldError(field, message) {
        hideFieldError(field);
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        field.parentNode.appendChild(errorDiv);
    }

    function hideFieldError(field) {
        const existingError = field.parentNode.querySelector('.invalid-feedback');
        if (existingError) {
            existingError.remove();
        }
    }
});
</script>
@endsection