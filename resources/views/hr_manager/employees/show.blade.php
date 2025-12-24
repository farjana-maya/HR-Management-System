@extends('hr_manager.layouts.hr_layout')

@section('title', 'Employee Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-2 text-gray-800">
                <i class="fas fa-user text-primary"></i> Employee Details
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hr.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('hr.employees.index') }}">Employees</a></li>
                    <li class="breadcrumb-item active">{{ $employee->name }}</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('hr.employees.edit', $employee) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit Employee
            </a>
            <a href="{{ route('hr.employees.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
        </div>
    </div>

    <!-- Employee Profile Header -->
    <div class="card shadow mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div class="card-body py-4">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    <img src="{{ $employee->profile_photo }}" alt="{{ $employee->name }}" 
                         class="rounded-circle border border-white border-4"
                         style="width: 120px; height: 120px; object-fit: cover;">
                </div>
                <div class="col-md-9">
                    <h2 class="mb-2">{{ $employee->name }}</h2>
                    <p class="mb-2">
                        <i class="fas fa-building"></i> {{ $employee->getDepartmentName() }} - {{ $employee->getDesignationName() }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-envelope"></i> {{ $employee->email ?? 'No email provided' }}
                    </p>
                    <p class="mb-2">
                        <i class="fas fa-calendar-alt"></i> Joined: {{ $employee->join_date_format }}
                    </p>
                    <div class="d-flex align-items-center">
                        @if($employee->status === 'active')
                            <span class="badge badge-success badge-lg">Active</span>
                        @else
                            <span class="badge badge-warning badge-lg">Inactive</span>
                        @endif
                        @if($employee->hasUser())
                            <span class="badge badge-light ms-2">
                                <i class="fas fa-user-check"></i> Has Login Access
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Personal Information -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user"></i> Personal Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Full Name</small>
                                <div class="fw-bold">{{ $employee->name }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Email</small>
                                <div>{{ $employee->email ?? 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Phone</small>
                                <div>{{ $employee->phone ?? 'Not provided' }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Emergency Phone</small>
                                <div>{{ $employee->emergency_phone ?? 'Not provided' }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Gender</small>
                                <div>
                                    @if($employee->gender)
                                        <span class="badge badge-secondary">{{ ucfirst($employee->gender) }}</span>
                                    @else
                                        Not specified
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Date of Birth</small>
                                <div>
                                    {{ $employee->date_of_birth_format }}
                                    @if($employee->age)
                                        <small class="text-muted">({{ $employee->age }} years)</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">National ID</small>
                                <div>{{ $employee->national_id ?? 'Not provided' }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Employee ID</small>
                                <div><strong>#{{ str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}</strong></div>
                            </div>
                        </div>
                    </div>
                    
                    @if($employee->address)
                    <hr>
                    <div class="info-item">
                        <small class="text-muted">Address</small>
                        <div>{{ $employee->address }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Employment Information -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-briefcase"></i> Employment Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Department</small>
                                <div><span class="badge badge-primary">{{ $employee->getDepartmentName() }}</span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Designation</small>
                                <div><span class="badge badge-info">{{ $employee->getDesignationName() }}</span></div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Join Date</small>
                                <div>{{ $employee->join_date_format }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Monthly Salary</small>
                                <div class="fw-bold text-success">{{ $employee->formatted_salary }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Status</small>
                                <div>
                                    @if($employee->status === 'active')
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-warning">Inactive</span>
                                    @endif
                                </div>
                                <small class="text-muted">Only Admin can change status</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="info-item">
                                <small class="text-muted">Account Created</small>
                                <div>{{ $employee->created_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="info-item">
                        <small class="text-muted">Last Updated</small>
                        <div>{{ $employee->updated_at->format('M d, Y \a\t h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Section -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-alt"></i> Documents & Files
                    </h6>
                </div>
                <div class="card-body">
                    @if($employee->hasCertificate() || $employee->hasExperienceLetter())
                        <div class="row">
                            @if($employee->hasCertificate())
                                <div class="col-md-6 mb-3">
                                    <div class="card border-left-warning h-100">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <i class="fas fa-certificate fa-2x text-warning"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">Certificate</h6>
                                                    <a href="{{ route('hr.employees.download', ['employee' => $employee, 'type' => 'certificate']) }}" 
                                                       class="btn btn-outline-warning btn-sm">
                                                        <i class="fas fa-download"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            
                            @if($employee->hasExperienceLetter())
                                <div class="col-md-6 mb-3">
                                    <div class="card border-left-info h-100">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="me-3">
                                                    <i class="fas fa-file-alt fa-2x text-info"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">Experience Letter</h6>
                                                    <a href="{{ route('hr.employees.download', ['employee' => $employee, 'type' => 'experience_letter']) }}" 
                                                       class="btn btn-outline-info btn-sm">
                                                        <i class="fas fa-download"></i> Download
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No documents uploaded</h5>
                            <p class="text-muted">No certificates or experience letters have been uploaded for this employee.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- User Account Information -->
    @if($employee->hasUser())
        <div class="row">
            <div class="col-12">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">
                            <i class="fas fa-user-lock"></i> User Account Information
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <small class="text-muted">Username/Email</small>
                                    <div class="fw-bold">{{ $employee->user->email }}</div>
                                </div>
                                <div class="info-item mt-3">
                                    <small class="text-muted">Role</small>
                                    <div><span class="badge badge-success">{{ ucfirst($employee->user->role) }}</span></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <small class="text-muted">Account Status</small>
                                    <div>
                                        @if($employee->user->status === 'active')
                                            <span class="badge badge-success">Active</span>
                                        @else
                                            <span class="badge badge-warning">Inactive</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="info-item mt-3">
                                    <small class="text-muted">Account Created</small>
                                    <div>{{ $employee->user->created_at->format('M d, Y') }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle"></i>
                            <strong>Note:</strong> User account management (password reset, status changes, etc.) can only be performed by Admin users.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- HR Manager Access Notice -->
    <div class="alert alert-warning">
        <i class="fas fa-shield-alt"></i>
        <strong>HR Manager Access:</strong> You have view and edit permissions for this employee. 
        Employee deletion and status changes are restricted to Admin users for security purposes.
    </div>

    <!-- Action Buttons -->
    <div class="text-center mb-4">
        <a href="{{ route('hr.employees.edit', $employee) }}" class="btn btn-warning btn-lg me-2">
            <i class="fas fa-edit"></i> Edit Employee
        </a>
        <a href="{{ route('hr.employees.index') }}" class="btn btn-secondary btn-lg">
            <i class="fas fa-list"></i> Back to List
        </a>
    </div>
</div>

@push('styles')
<style>
.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}
.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}
.card {
    border: none;
    border-radius: 0.35rem;
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
}
.card-header {
    background-color: #f8f9fc;
    border-bottom: 1px solid #e3e6f0;
}
.info-item {
    padding: 0.5rem 0;
}
.badge {
    font-size: 0.875em;
    padding: 0.375em 0.75em;
}
.badge-lg {
    font-size: 1em;
    padding: 0.5em 1em;
}
.fw-bold {
    font-weight: 600 !important;
}
</style>
@endpush
@endsection