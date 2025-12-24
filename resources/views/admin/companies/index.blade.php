@extends('admin.layouts.admin')

@section('title', 'Companies Management')


@section('styles')
<style>
    .company-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        border-radius: 15px;
        overflow: hidden;
    }
    
    .company-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }
    
    .company-logo {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        object-fit: cover;
        border: 3px solid #f8f9fa;
    }
    
    .status-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stats-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        color: white;
        padding: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .btn-action {
        padding: 0.4rem 0.8rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        margin: 0 0.2rem;
        border: none;
        transition: all 0.3s ease;
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
    }
    
    .search-box {
        border-radius: 50px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1.5rem;
        background: white;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .search-box:focus {
        border-color: #667eea;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.15);
        outline: none;
    }
    
    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    }
    
    .table thead th {
        background: #f8f9fa;
        border: none;
        font-weight: 600;
        color: #2c3e50;
        padding: 1rem;
    }
    
    .table tbody td {
        padding: 1rem;
        border-top: 1px solid #f1f3f4;
        vertical-align: middle;
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #6c757d;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2 class="fw-bold text-dark mb-2">Companies Management</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Companies</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.companies.create') }}" class="btn btn-primary px-4 py-2" style="border-radius: 10px;">
                        <i class="fas fa-plus me-2"></i>Add New Company
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card stats-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold mb-1">{{ $companies->total() }}</h3>
                            <p class="mb-0 opacity-75">Total Companies</p>
                        </div>
                        <div class="fs-1 opacity-75">
                            <i class="fas fa-building"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card h-100" style="background: linear-gradient(135deg, #56ab2f 0%, #a8e6cf 100%); color: white; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold mb-1">{{ $companies->where('status', true)->count() }}</h3>
                            <p class="mb-0 opacity-75">Active Companies</p>
                        </div>
                        <div class="fs-1 opacity-75">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold mb-1">{{ $companies->sum('departments_count') }}</h3>
                            <p class="mb-0 opacity-75">Total Departments</p>
                        </div>
                        <div class="fs-1 opacity-75">
                            <i class="fas fa-sitemap"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; border-radius: 15px;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold mb-1">{{ $companies->sum('employees_count') }}</h3>
                            <p class="mb-0 opacity-75">Total Employees</p>
                        </div>
                        <div class="fs-1 opacity-75">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter Section - Replace your existing one -->
<div class="row mb-4">
    <div class="col-md-6">
        <form method="GET" class="d-flex" id="searchForm">
            <input 
                type="text" 
                name="search" 
                class="form-control search-box me-3" 
                placeholder="Search companies by name, email, or phone..."
                value="{{ request('search') }}"
            >
            <input type="hidden" name="status" value="{{ request('status') }}">
            <button type="submit" class="btn btn-primary px-4" style="border-radius: 10px;">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
    <div class="col-md-6">
        <div class="d-flex justify-content-end gap-2">
            <select class="form-select" id="statusFilter" style="max-width: 200px; border-radius: 10px;">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
</div>


    <!-- Companies Table -->
    <div class="row">
        <div class="col-12">
            @if($companies->count() > 0)
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="15%">Company</th>
                                    <th width="20%">Contact Information</th>
                                    <th width="15%">Departments</th>
                                    <th width="15%">Employees</th>
                                    <th width="10%">Status</th>
                                    <th width="10%">Created</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($companies as $index => $company)
                                <tr>
                                    <td class="fw-semibold">{{ $companies->firstItem() + $index }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="company-logo me-3">
                                            <div>
                                                <h6 class="mb-1 fw-semibold">{{ $company->name }}</h6>
                                                @if($company->website)
                                                    <a href="{{ $company->website }}" target="_blank" class="text-muted text-decoration-none small">
                                                        <i class="fas fa-external-link-alt me-1"></i>{{ parse_url($company->website, PHP_URL_HOST) }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="small">
                                            @if($company->email)
                                                <div class="mb-1">
                                                    <i class="fas fa-envelope text-muted me-2"></i>{{ $company->email }}
                                                </div>
                                            @endif
                                            @if($company->phone)
                                                <div class="mb-1">
                                                    <i class="fas fa-phone text-muted me-2"></i>{{ $company->phone }}
                                                </div>
                                            @endif
                                            @if($company->address)
                                                <div>
                                                    <i class="fas fa-map-marker-alt text-muted me-2"></i>{{ Str::limit($company->address, 30) }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-primary rounded-pill me-2">{{ $company->departments_count }}</span>
                                            <span class="small text-muted">Departments</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-success rounded-pill me-2">{{ $company->employees_count }}</span>
                                            <span class="small text-muted">Employees</span>
                                        </div>
                                    </td>
                                    <td>
                                        @if($company->status)
                                            <span class="status-badge bg-success text-white">Active</span>
                                        @else
                                            <span class="status-badge bg-secondary text-white">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">
                                        {{ $company->created_at->format('M d, Y') }}
                                    </td>
                                    <td>
                                        <div class="d-flex">
                                            <a href="{{ route('admin.companies.show', $company) }}" class="btn btn-sm btn-outline-primary btn-action" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-sm btn-outline-warning btn-action" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger btn-action" title="Delete" 
                                                    onclick="confirmDelete({{ $company->id }}, '{{ $company->name }}')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($companies->hasPages())
                        <div class="d-flex justify-content-center align-items-center py-4">
                            {{ $companies->links() }}
                        </div>
                    @endif
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-building"></i>
                    <h4 class="fw-semibold mb-3">No Companies Found</h4>
                    <p class="mb-4">Start by adding your first company to the system.</p>
                    <a href="{{ route('admin.companies.create') }}" class="btn btn-primary px-4 py-2" style="border-radius: 10px;">
                        <i class="fas fa-plus me-2"></i>Add Your First Company
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius: 15px;">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Are you sure you want to delete <strong id="companyName"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-info-circle me-2"></i>
                    This action cannot be undone. All related data will be permanently removed.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Delete Company
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function confirmDelete(companyId, companyName) {
    document.getElementById('companyName').textContent = companyName;
    
    // Use Laravel route with placeholder
    const deleteUrl = "{{ route('admin.companies.destroy', ':id') }}".replace(':id', companyId);
    document.getElementById('deleteForm').action = deleteUrl;
    
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});
</script>
@endsection