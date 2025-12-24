@extends('admin.layouts.admin')

@section('title', 'Department Details')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-building me-2"></i>{{ $department->name }}
                    </h1>
                    <p class="mb-0 text-muted">Department details and employee information</p>
                </div>
                <div>
                    <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-warning btn-sm me-2">
                        <i class="fas fa-edit me-1"></i>Edit Department
                    </a>
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Department Overview -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <div class="avatar-xl bg-primary bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center mx-auto">
                                <i class="fas fa-building text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h2 class="h4 mb-2">{{ $department->name }}</h2>
                            <div class="d-flex align-items-center mb-2">
                                <span class="badge {{ $department->status === 'active' ? 'bg-success' : 'bg-secondary' }} me-3">
                                    <i class="fas {{ $department->status === 'active' ? 'fa-check' : 'fa-pause' }} me-1"></i>
                                    {{ ucfirst($department->status) }}
                                </span>
                                <small class="text-muted">
                                    Department ID: #{{ $department->id }}
                                </small>
                            </div>
                            <div class="text-muted">
                                <small>
                                    <i class="fas fa-calendar me-1"></i>Created on {{ $department->created_at->format('F d, Y \a\t g:i A') }}
                                </small>
                                @if($department->updated_at != $department->created_at)
                                <br>
                                <small>
                                    <i class="fas fa-edit me-1"></i>Last updated {{ $department->updated_at->diffForHumans() }}
                                </small>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-center">
                                <h3 class="text-primary mb-1">{{ $department->employees->count() }}</h3>
                                <p class="text-muted mb-0">Total Employees</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="avatar-sm bg-success bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                        <i class="fas fa-user-check text-success"></i>
                    </div>
                    <h4 class="text-success mb-1">{{ $department->employees->where('status', 'active')->count() }}</h4>
                    <small class="text-muted">Active Employees</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="avatar-sm bg-secondary bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                        <i class="fas fa-user-times text-secondary"></i>
                    </div>
                    <h4 class="text-secondary mb-1">{{ $department->employees->where('status', 'inactive')->count() }}</h4>
                    <small class="text-muted">Inactive Employees</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="avatar-sm bg-info bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                        <i class="fas fa-calendar text-info"></i>
                    </div>
                    <h4 class="text-info mb-1">{{ $department->created_at->diffInDays(now()) }}</h4>
                    <small class="text-muted">Days Active</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="avatar-sm bg-warning bg-opacity-20 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                        <i class="fas fa-percentage text-warning"></i>
                    </div>
                    <h4 class="text-warning mb-1">
                        {{ $department->employees->count() > 0 ? round(($department->employees->where('status', 'active')->count() / $department->employees->count()) * 100) : 0 }}%
                    </h4>
                    <small class="text-muted">Activity Rate</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Employees List -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users me-2"></i>Department Employees
                </h6>
                @if($department->employees->count() > 0)
                <span class="badge bg-info">{{ $department->employees->count() }} Employee(s)</span>
                @endif
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($department->employees->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 px-4 py-3">#</th>
                                <th class="border-0 px-4 py-3">Employee</th>
                                <th class="border-0 px-4 py-3">Designation</th>
                                <th class="border-0 px-4 py-3">Status</th>
                                <th class="border-0 px-4 py-3">Joined Date</th>
                                <th class="border-0 px-4 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($department->employees as $index => $employee)
                                <tr class="align-middle">
                                    <td class="px-4 py-3">
                                        <span class="text-muted">{{ $index + 1 }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 text-dark">{{ $employee->first_name }} {{ $employee->last_name }}</h6>
                                                <small class="text-muted">{{ $employee->email ?? 'No email' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($employee->designation)
                                            <span class="badge bg-light text-dark">{{ $employee->designation->name }}</span>
                                        @else
                                            <span class="text-muted">Not assigned</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        @if($employee->status === 'active')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check me-1"></i>Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-pause me-1"></i>Inactive
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-muted">
                                            <small>{{ $employee->created_at->format('M d, Y') }}</small>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.employees.show', $employee) }}" 
                                               class="btn btn-outline-info btn-sm" 
                                               title="View Employee">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.employees.edit', $employee) }}" 
                                               class="btn btn-outline-warning btn-sm" 
                                               title="Edit Employee">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Employees Assigned</h5>
                    <p class="text-muted mb-3">This department doesn't have any employees assigned yet.</p>
                    <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Add First Employee
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-bolt me-2"></i>Quick Actions
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.employees.create') }}?department={{ $department->id }}" class="btn btn-outline-primary btn-sm w-100">
                                <i class="fas fa-user-plus me-1"></i>Add Employee
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-outline-warning btn-sm w-100">
                                <i class="fas fa-edit me-1"></i>Edit Department
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.reports.employee') }}?department={{ $department->id }}" class="btn btn-outline-info btn-sm w-100">
                                <i class="fas fa-chart-bar me-1"></i>View Reports
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            @if($department->employees->count() === 0)
                                <button type="button" 
                                        class="btn btn-outline-danger btn-sm w-100" 
                                        onclick="confirmDelete()">
                                    <i class="fas fa-trash me-1"></i>Delete Department
                                </button>
                            @else
                                <button type="button" 
                                        class="btn btn-outline-secondary btn-sm w-100" 
                                        disabled
                                        title="Cannot delete department with employees">
                                    <i class="fas fa-ban me-1"></i>Cannot Delete
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
@if($department->employees->count() === 0)
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <i class="fas fa-building fa-3x text-danger mb-3"></i>
                <h6>Are you sure you want to delete this department?</h6>
                <p class="text-muted mb-0">
                    <strong>{{ $department->name }}</strong><br>
                    This action cannot be undone.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.departments.destroy', $department) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i>Delete Department
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function confirmDelete() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Auto-hide alerts
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);
});
</script>
@endpush

@push('styles')
<style>
.avatar-sm {
    width: 40px;
    height: 40px;
}

.avatar-xl {
    width: 80px;
    height: 80px;
}

.bg-opacity-10 {
    background-color: rgba(var(--bs-primary-rgb), 0.1) !important;
}

.bg-opacity-20 {
    background-color: rgba(var(--bs-primary-rgb), 0.2) !important;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.025);
}

.card {
    border: none;
    border-radius: 10px;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}

.btn-sm {
    font-size: 0.875rem;
}
</style>
@endpush