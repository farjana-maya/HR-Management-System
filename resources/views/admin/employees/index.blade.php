@extends('admin.layouts.admin')

@section('title', 'Employees')

@push('styles')
<style>
    .employee-card {
        transition: transform 0.2s;
        border: 1px solid #e3e6f0;
    }
    .employee-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .employee-avatar {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 50%;
    }
    .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    .status-active {
        background-color: #28a745;
        color: white;
    }
    .status-inactive {
        background-color: #ffc107;
        color: #212529;
    }
    .filter-card {
        background: #f8f9fc;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }
    .btn-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
    }
    .table td, .table th {
        color: #212529;
    }
    .badge-light {
        background-color: #f8f9fa;
        color: #212529;
        border: 1px solid #dee2e6;
    }
    .badge-secondary {
        background-color: #6c757d;
        color: white;
    }
    .badge-info {
        background-color: #17a2b8;
        color: white;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-users"></i> Employee Management
        </h1>
        <a href="{{ route('admin.employees.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Add New Employee
        </a>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Filter Card -->
    <div class="card shadow mb-4 filter-card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.employees.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group mb-2">
                            <input type="text" name="search" class="form-control form-control-sm" 
                                   placeholder="Search employees..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group mb-2">
                            <select name="department_id" class="form-control form-control-sm">
                                <option value="">All Departments</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" 
                                        {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group mb-2">
                            <select name="designation_id" class="form-control form-control-sm">
                                <option value="">All Designations</option>
                                @foreach($designations as $designation)
                                    <option value="{{ $designation->id }}" 
                                        {{ request('designation_id') == $designation->id ? 'selected' : '' }}>
                                        {{ $designation->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group mb-2">
                            <select name="gender" class="form-control form-control-sm">
                                <option value="">All Genders</option>
                                <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="other" {{ request('gender') == 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group mb-2">
                            <select name="status" class="form-control form-control-sm">
                                <option value="">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="form-group mb-2">
                            <button type="submit" class="btn btn-primary btn-sm btn-block">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Employees Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Employee List ({{ $employees->total() }} employees)
            </h6>
        </div>
        <div class="card-body">
            @if($employees->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>Photo</th>
                                <th>Employee Info</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($employees as $employee)
                                <tr>
                                    <td class="text-center">
                                        <img src="{{ $employee->profile_photo }}" 
                                             alt="" 
                                             class="employee-avatar">
                                    </td>
                                    <td>
                                        <div class="font-weight-bold text-dark">{{ $employee->name }}</div>
                                        <div class="text-muted small">
                                            {{ $employee->email ?? 'No email' }}
                                        </div>
                                        @if($employee->gender)
                                            <span class="badge badge-secondary badge-sm">
                                                {{ ucfirst($employee->gender) }}
                                            </span>
                                        @endif
                                        @if($employee->hasUser())
    <span class="badge badge-info badge-sm">
        <i class="fas fa-user"></i> Has Login
    </span>
@endif

                                    </td>
                                    <td>
                                        <span class="text-dark" style="background-color: #f8f9fa; padding: 4px 8px; border-radius: 4px; border: 1px solid #dee2e6;">
                                            {{ $employee->getDepartmentName() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-dark" style="background-color: #f8f9fa; padding: 4px 8px; border-radius: 4px; border: 1px solid #dee2e6;">
                                            {{ $employee->getDesignationName() }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="small text-dark">
                                            <strong>Phone:</strong> {{ $employee->phone ?? 'N/A' }}<br>
                                            @if($employee->emergency_phone)
                                                <strong>Emergency:</strong> {{ $employee->emergency_phone }}
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($employee->status === 'active')
                                            <span class="badge" style="background-color: #28a745; color: white; font-size: 0.75rem; padding: 0.25rem 0.5rem;">Active</span>
                                        @else
                                            <span class="badge" style="background-color: #ffc107; color: #212529; font-size: 0.75rem; padding: 0.25rem 0.5rem;">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.employees.show', $employee) }}" 
                                               class="btn btn-info btn-icon" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.employees.edit', $employee) }}" 
                                               class="btn btn-warning btn-icon" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.employees.destroy', $employee) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-danger btn-icon" 
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this employee?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $employees->firstItem() }} to {{ $employees->lastItem() }} 
                        of {{ $employees->total() }} results
                    </div>
                    {{ $employees->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No employees found</h5>
                    <p class="text-muted">Start by adding your first employee.</p>
                    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Employee
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-submit form on filter change
    $('select[name="department_id"], select[name="designation_id"], select[name="gender"], select[name="status"]').change(function() {
        $(this).closest('form').submit();
    });

    // Clear filters
    if ($('.clear-filters').length === 0) {
        $('.filter-card .card-body form').append(`
            <div class="col-12 mt-2">
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary btn-sm clear-filters">
                    <i class="fas fa-times"></i> Clear Filters
                </a>
            </div>
        `);
    }
});
</script>
@endpush