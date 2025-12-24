@extends('admin.layouts.admin')
@section('title', 'Departments')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="fas fa-building me-2"></i>Departments
                    </h1>
                    <p class="mb-0 text-muted">Manage your organization departments</p>
                </div>
                <a href="{{ route('admin.departments.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i>Add New Department
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Departments Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Departments List</h6>
                <div class="d-flex align-items-center">
                    <span class="badge bg-info me-2">Total: {{ $departments->total() }}</span>
                </div>
            </div>
        </div>
        
        <div class="card-body p-0">
            @if($departments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0 px-4 py-3">#</th>
                                <th class="border-0 px-4 py-3">Department Name</th>
                                <th class="border-0 px-4 py-3">Description</th>
                                <th class="border-0 px-4 py-3">Status</th>
                                <th class="border-0 px-4 py-3">Employees Count</th>
                                <th class="border-0 px-4 py-3">Created Date</th>
                                <th class="border-0 px-4 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($departments as $index => $department)
                                <tr class="align-middle">
                                    <td class="px-4 py-3">
                                        <span class="text-muted">{{ $departments->firstItem() + $index }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <i class="fas fa-building text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 text-dark">{{ $department->name }}</h6>
                                                <small class="text-muted">ID: {{ $department->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <!-- FIXED: Show actual description here -->
                                    <td class="px-4 py-3">
                                        <div class="text-muted">
                                            {{ Str::limit($department->description, 50, '...') ?? 'No description' }}
                                        </div>
                                    </td>
                                    <!-- FIXED: Show status here -->
                                    <td class="px-4 py-3">
                                        @if($department->status === 'active')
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
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-users text-muted me-2"></i>
                                            <span class="fw-medium">{{ $department->employees_count ?? 0 }}</span>
                                            @if($department->employees_count > 0)
                                                <a href="{{ route('admin.departments.show', $department) }}" class="btn btn-outline-primary btn-xs ms-2">
                                                    View
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="text-muted">
                                            <small>{{ $department->created_at->format('M d, Y') }}</small><br>
                                            <small>{{ $department->created_at->format('h:i A') }}</small>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.departments.show', $department) }}" 
                                               class="btn btn-outline-info btn-sm" 
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.departments.edit', $department) }}" 
                                               class="btn btn-outline-warning btn-sm" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm" 
                                                    title="Delete"
                                                    onclick="confirmDelete({{ $department->id }}, '{{ $department->name }}', {{ $department->employees_count ?? 0 }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-building fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No Departments Found</h5>
                    <p class="text-muted mb-3">Get started by creating your first department.</p>
                    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-1"></i>Create Department
                    </a>
                </div>
            @endif
        </div>

        @if($departments->count() > 0)
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $departments->firstItem() }} to {{ $departments->lastItem() }} of {{ $departments->total() }} results
                    </div>
                    {{ $departments->links() }}
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-building fa-3x text-danger mb-3"></i>
                    <h6>Are you sure you want to delete this department?</h6>
                    <p class="text-muted mb-0" id="departmentName"></p>
                </div>
                <div class="alert alert-warning" id="employeeWarning" style="display: none;">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Warning:</strong> This department has employees assigned to it. Please reassign or remove employees before deleting.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" id="deleteButton">
                        <i class="fas fa-trash me-1"></i>Delete Department
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function confirmDelete(id, name, employeeCount) {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const form = document.getElementById('deleteForm');
    const departmentName = document.getElementById('departmentName');
    const employeeWarning = document.getElementById('employeeWarning');
    const deleteButton = document.getElementById('deleteButton');
    
    // Set department name
    departmentName.textContent = name;
    
    // Set form action
    form.action = `/admin/departments/${id}`;
    
    // Show/hide warning and disable button if has employees
    if (employeeCount > 0) {
        employeeWarning.style.display = 'block';
        deleteButton.disabled = true;
        deleteButton.innerHTML = '<i class="fas fa-ban me-1"></i>Cannot Delete';
        deleteButton.classList.remove('btn-danger');
        deleteButton.classList.add('btn-secondary');
    } else {
        employeeWarning.style.display = 'none';
        deleteButton.disabled = false;
        deleteButton.innerHTML = '<i class="fas fa-trash me-1"></i>Delete Department';
        deleteButton.classList.remove('btn-secondary');
        deleteButton.classList.add('btn-danger');
    }
    
    modal.show();
}
</script>
@endpush

@push('styles')
<style>
.avatar-sm {
    width: 40px;
    height: 40px;
}

.btn-xs {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 0, 0, 0.025);
}

.bg-opacity-10 {
    background-color: rgba(var(--bs-primary-rgb), 0.1) !important;
}
</style>
@endpush