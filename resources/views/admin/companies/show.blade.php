@extends('admin.layouts.admin')

@section('title', $company->name . ' - Company Details')
@section('page-title', 'Company Details')

@section('styles')
<style>
    .company-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        padding: 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }
    .company-header::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        transform: translate(50px, -50px);
    }
    .company-logo {
        width: 100px;
        height: 100px;
        border-radius: 20px;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,0.3);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    .info-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        border: none;
        height: 100%;
        transition: transform 0.3s ease;
    }
    .info-card:hover { transform: translateY(-5px); }
    .info-card h6 {
        color: #2c3e50;
        font-weight: 700;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f8f9fa;
    }
    .info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
        padding: 0.75rem;
        background: #f8f9fa;
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    .info-item:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }
    .info-item i {
        width: 20px;
        color: #667eea;
        margin-right: 1rem;
    }
    .info-item strong { color: #2c3e50; margin-right: 0.5rem; }
    .status-badge {
        font-size: 0.9rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
    }
    .status-badge i { margin-right: 0.5rem; }
    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .btn-action {
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .btn-action:hover { transform: translateY(-2px); text-decoration: none; }
    .btn-action i { margin-right: 0.5rem; }
    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #6c757d;
    }
    .empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: 0.5; }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Breadcrumb -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.companies.index') }}">Companies</a></li>
                    <li class="breadcrumb-item active">{{ $company->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Company Header -->
    <div class="row">
        <div class="col-12">
            <div class="company-header">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="company-logo me-4">
                            <div>
                                <h1 class="mb-2 fw-bold">{{ $company->name }}</h1>
                                <div class="d-flex align-items-center gap-3">
                                    @if($company->status)
                                        <span class="status-badge bg-success text-white">
                                            <i class="fas fa-check-circle"></i>Active
                                        </span>
                                    @else
                                        <span class="status-badge bg-secondary text-white">
                                            <i class="fas fa-pause-circle"></i>Inactive
                                        </span>
                                    @endif
                                    <small class="opacity-75">
                                        <i class="fas fa-calendar me-1"></i>
                                        Created {{ $company->created_at->format('M d, Y') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                        @if($company->description)
                            <p class="mb-0 opacity-90 fs-6">{{ $company->description }}</p>
                        @endif
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="action-buttons justify-content-end">
                            <a href="{{ route('admin.companies.edit', $company) }}" class="btn btn-light btn-action">
                                <i class="fas fa-edit"></i>Edit Company
                            </a>
                            <button class="btn btn-danger btn-action" onclick="confirmDelete()">
                                <i class="fas fa-trash"></i>Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Company Information -->
    <div class="row">
        <!-- Contact Information -->
        <div class="col-lg-6 mb-4">
            <div class="info-card">
                <h6><i class="fas fa-address-card me-2"></i>Contact Information</h6>
                @if($company->email)
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div><strong>Email:</strong>
                            <a href="mailto:{{ $company->email }}" class="text-decoration-none">{{ $company->email }}</a>
                        </div>
                    </div>
                @endif
                @if($company->phone)
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div><strong>Phone:</strong>
                            <a href="tel:{{ $company->phone }}" class="text-decoration-none">{{ $company->phone }}</a>
                        </div>
                    </div>
                @endif
                @if($company->website)
                    <div class="info-item">
                        <i class="fas fa-globe"></i>
                        <div><strong>Website:</strong>
                            <a href="{{ $company->website }}" target="_blank" class="text-decoration-none">{{ $company->website }}</a>
                        </div>
                    </div>
                @endif
                @if($company->address)
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div><strong>Address:</strong> {{ $company->address }}</div>
                    </div>
                @endif
                @if(!$company->email && !$company->phone && !$company->website && !$company->address)
                    <div class="empty-state">
                        <i class="fas fa-info-circle"></i>
                        <p class="mb-0">No contact information available</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Company Details -->
        <div class="col-lg-6 mb-4">
            <div class="info-card">
                <h6><i class="fas fa-info-circle me-2"></i>Company Details</h6>
                <div class="info-item"><i class="fas fa-tag"></i><div><strong>Company ID:</strong> #{{ $company->id }}</div></div>
                <div class="info-item"><i class="fas fa-calendar-plus"></i><div><strong>Created:</strong> {{ $company->created_at->format('F d, Y \a\t h:i A') }}</div></div>
                <div class="info-item"><i class="fas fa-calendar-edit"></i><div><strong>Last Updated:</strong> {{ $company->updated_at->format('F d, Y \a\t h:i A') }}</div></div>
                <div class="info-item"><i class="fas fa-toggle-on"></i><div><strong>Status:</strong>
                    @if($company->status)
                        <span class="text-success fw-semibold">Active</span>
                    @else
                        <span class="text-secondary fw-semibold">Inactive</span>
                    @endif
                </div></div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content" style="border-radius: 15px;">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-3">Are you sure you want to delete <strong>{{ $company->name }}</strong>?</p>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning:</strong> This action cannot be undone. The company record will be permanently removed.
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" style="display: inline;">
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
</div>
@endsection

@section('scripts')
<script>
function confirmDelete() {
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Auto-hide alerts after 5s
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
