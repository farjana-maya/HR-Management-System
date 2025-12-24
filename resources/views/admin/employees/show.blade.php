@extends('admin.layouts.admin')

@section('title', 'Employee Details')

@push('styles')
<style>
    .employee-profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.35rem;
        padding: 2rem;
        margin-bottom: 2rem;
    }
    .employee-avatar-large {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.3);
    }
    .info-card {
        border: none;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        margin-bottom: 1.5rem;
    }
    .info-card .card-header {
        background: #f8f9fc;
        border-bottom: 1px solid #e3e6f0;
        font-weight: 600;
        color: #5a5c69;
    }
    .info-item {
        padding: 0.75rem 0;
        border-bottom: 1px solid #e3e6f0;
    }
    .info-item:last-child {
        border-bottom: none;
    }
    .info-label {
        font-weight: 600;
        color: #5a5c69;
        margin-bottom: 0.25rem;
    }
    .info-value {
        color: #858796;
    }
    .document-link {
        display: inline-block;
        padding: 0.5rem 1rem;
        background: #4e73df;
        color: white;
        text-decoration: none;
        border-radius: 0.35rem;
        transition: all 0.2s;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .document-link:hover {
        background: #2e59d9;
        color: white;
        text-decoration: none;
    }
    .status-active {
        background: #1cc88a;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-size: 0.875rem;
        font-weight: 600;
    }
    .status-inactive {
        background: #e74a3b;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-size: 0.875rem;
        font-weight: 600;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user"></i> Employee Details
        </h1>
        <div>
            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-warning btn-sm shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit Employee
            </a>
            <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to List
            </a>
        </div>
    </div>

    <!-- Employee Profile Header -->
    <div class="employee-profile-header">
        <div class="row align-items-center">
            <div class="col-md-3 text-center">
                <img src="{{ $employee->profile_photo }}" alt="{{ $employee->name }}" class="employee-avatar-large">
            </div>
            <div class="col-md-9">
                <h2 class="mb-2">{{ $employee->name }}</h2>
                <p class="mb-2">
                    <i class="fas fa-building"></i> {{ $employee->getDepartmentName() }} - {{ $employee->getDesignationName() }}
                </p>
                <p class="mb-2">
                    <i class="fas fa-envelope"></i> {{ $employee->email ?? 'No email provided' }}
                </p>
                <div class="d-flex align-items-center">
                    <span class="status-{{ $employee->status }}">{{ ucfirst($employee->status) }}</span>
                    @if($employee->hasUser())
                        <span class="badge badge-light ml-2">
                            <i class="fas fa-user-check"></i> Has Login Access
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Personal Information -->
        <div class="col-lg-6">
            <div class="card info-card">
                <div class="card-header">
                    <i class="fas fa-user"></i> Personal Information
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <div class="info-label">Full Name</div>
                        <div class="info-value">{{ $employee->name }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Email Address</div>
                        <div class="info-value">{{ $employee->email ?? 'Not provided' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Phone Number</div>
                        <div class="info-value">{{ $employee->phone ?? 'Not provided' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Emergency Phone</div>
                        <div class="info-value">{{ $employee->emergency_phone ?? 'Not provided' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Gender</div>
                        <div class="info-value">
                            @if($employee->gender)
                                <span class="badge badge-secondary">{{ ucfirst($employee->gender) }}</span>
                            @else
                                Not specified
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Date of Birth</div>
                        <div class="info-value">
                            {{ $employee->date_of_birth_format }}
                            @if($employee->age)
                                <small class="text-muted">({{ $employee->age }} years old)</small>
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">National ID</div>
                        <div class="info-value">{{ $employee->national_id ?? 'Not provided' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Address</div>
                        <div class="info-value">{{ $employee->address ?? 'Not provided' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employment Information -->
        <div class="col-lg-6">
            <div class="card info-card">
                <div class="card-header">
                    <i class="fas fa-briefcase"></i> Employment Information
                </div>
                <div class="card-body">
                    <div class="info-item">
                        <div class="info-label">Employee ID</div>
                        <div class="info-value">#{{ str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Department</div>
                        <div class="info-value">
                            <span class="badge badge-primary">{{ $employee->getDepartmentName() }}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Designation</div>
                        <div class="info-value">
                            <span class="badge badge-info">{{ $employee->getDesignationName() }}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Join Date</div>
                        <div class="info-value">{{ $employee->join_date_format }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Monthly Salary</div>
                        <div class="info-value">
                            <strong>{{ $employee->formatted_salary }}</strong>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Employment Status</div>
                        <div class="info-value">
                            <span class="status-{{ $employee->status }}">{{ ucfirst($employee->status) }}</span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Created</div>
                        <div class="info-value">{{ $employee->created_at->format('d M, Y \a\t h:i A') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Last Updated</div>
                        <div class="info-value">{{ $employee->updated_at->format('d M, Y \a\t h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Documents Section -->
    <div class="row">
        <div class="col-12">
            <div class="card info-card">
                <div class="card-header">
                    <i class="fas fa-file-alt"></i> Documents & Files
                </div>
                <div class="card-body">
                    @if($employee->hasCertificate() || $employee->hasExperienceLetter())
                        <div class="row">
                            @if($employee->hasCertificate())
                                <div class="col-md-6">
                                    <h6>Certificate</h6>
                                    <a href="{{ route('admin.employees.download', ['employee' => $employee, 'type' => 'certificate']) }}" 
                                       class="document-link">
                                        <i class="fas fa-certificate"></i> Download Certificate
                                    </a>
                                </div>
                            @endif
                            
                            @if($employee->hasExperienceLetter())
                                <div class="col-md-6">
                                    <h6>Experience Letter</h6>
                                    <a href="{{ route('admin.employees.download', ['employee' => $employee, 'type' => 'experience_letter']) }}" 
                                       class="document-link">
                                        <i class="fas fa-file-alt"></i> Download Experience Letter
                                    </a>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-file-alt fa-2x mb-3"></i>
                            <p>No documents uploaded</p>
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
                <div class="card info-card">
                    <div class="card-header">
                        <i class="fas fa-user-lock"></i> User Account Information
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Username/Email</div>
                                    <div class="info-value">{{ $employee->user->email }}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Role</div>
                                    <div class="info-value">
                                        <span class="badge badge-success">{{ ucfirst($employee->user->role) }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item">
                                    <div class="info-label">Account Status</div>
                                    <div class="info-value">
                                        <span class="status-{{ $employee->user->status }}">{{ ucfirst($employee->user->status) }}</span>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">Last Login</div>
                                    <div class="info-value">{{ $employee->user->last_login_at ?? 'Never logged in' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="text-center mb-4">
                <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit Employee
                </a>
                <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" class="d-inline ml-2">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete this employee? This action cannot be undone.')">
                        <i class="fas fa-trash"></i> Delete Employee
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection