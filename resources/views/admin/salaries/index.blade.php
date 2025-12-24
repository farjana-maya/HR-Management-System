{{-- resources/views/admin/salaries/index.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Salary Management')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet">
<style>
    .salary-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(102, 126, 234, 0.3);
    }

    .salary-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 100%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="white" opacity="0.1"/></svg>') repeat;
        animation: float 15s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    .stats-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
        transition: all 0.3s ease;
        border: 1px solid #f1f3f4;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: linear-gradient(45deg, #667eea, #764ba2);
    }

    .stat-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15);
    }
    
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1.5rem;
        position: relative;
    }

    .stat-icon::after {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: 50%;
        background: inherit;
        opacity: 0.2;
        z-index: -1;
    }
    
    .filter-panel {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        border: 1px solid #f1f3f4;
    }

    .filter-panel .form-control,
    .filter-panel .form-select {
        border-radius: 12px;
        border: 2px solid #e9ecef;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .filter-panel .form-control:focus,
    .filter-panel .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .filter-title {
        color: #495057;
        font-weight: 600;
        margin-bottom: 1.5rem;
        font-size: 1.1rem;
    }
    
    .data-table-container {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 1px solid #f1f3f4;
    }

    .data-table-container .table {
        margin-bottom: 0;
    }

    .data-table-container .table thead th {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border: none;
        padding: 1.5rem 1rem;
        font-weight: 600;
        color: #495057;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .data-table-container .table tbody td {
        padding: 1.25rem 1rem;
        border-bottom: 1px solid #f8f9fa;
        vertical-align: middle;
    }

    .data-table-container .table tbody tr:hover {
        background-color: #f8f9fc;
    }
    
    .employee-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 1.1rem;
        margin-right: 1rem;
        position: relative;
    }

    .employee-avatar::after {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: 50%;
        background: inherit;
        opacity: 0.2;
        z-index: -1;
    }
    
    .salary-badge {
        padding: 0.5rem 1rem;
        border-radius: 25px;
        font-size: 0.875rem;
        font-weight: 500;
        letter-spacing: 0.5px;
    }
    
    .status-active {
        background: linear-gradient(45deg, #d1f2eb, #a7f3d0);
        color: #065f46;
        border: 1px solid #10b981;
    }
    
    .status-inactive {
        background: linear-gradient(45deg, #fed7d7, #fbb6ce);
        color: #742a2a;
        border: 1px solid #f56565;
    }

    .bonus-badge {
        background: linear-gradient(45deg, #ffeaa7, #fdcb6e);
        color: #e17055;
        border: 1px solid #e17055;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .action-buttons .btn {
        border-radius: 8px;
        padding: 0.5rem 0.75rem;
        margin: 0 0.25rem;
        transition: all 0.3s ease;
        border-width: 2px;
    }

    .action-buttons .btn:hover {
        transform: translateY(-2px);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 2rem;
        opacity: 0.5;
    }

    .department-badge {
        background: linear-gradient(45deg, #e3f2fd, #bbdefb);
        color: #1565c0;
        border: 1px solid #42a5f5;
        padding: 0.25rem 0.75rem;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .salary-amount {
        font-size: 1.1rem;
        font-weight: 700;
    }

    @media (max-width: 768px) {
        .salary-header { padding: 2rem 1rem; text-align: center; }
        .stats-container { grid-template-columns: 1fr; gap: 1rem; }
        .filter-panel { padding: 1.5rem; }
        .data-table-container { font-size: 0.9rem; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-4">
    <!-- Header Section -->
    <div class="salary-header">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="mb-3" style="font-size: 3rem; font-weight: 700;">
                    <i class="fas fa-money-bill-wave me-3"></i>Salary Management
                </h1>
                <p class="mb-0" style="font-size: 1.2rem; opacity: 0.9;">
                    Comprehensive salary management with bonus eligibility, tax calculations, and allowances
                </p>
            </div>
            <div class="col-lg-4">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('admin.salaries.create') }}" class="btn btn-light btn-lg rounded-pill px-4">
                        <i class="fas fa-plus me-2"></i>Add Salary
                    </a>
                    <a href="{{ route('admin.salaries.bulk-update') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                        <i class="fas fa-users-cog me-2"></i>Bulk Update
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="text-primary mb-2">{{ number_format($stats['total_employees'] ?? 0) }}</h3>
            <p class="text-muted mb-0 fw-medium">Total Employees</p>
            <small class="text-muted">Active salary structures</small>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="fas fa-rupee-sign"></i>
            </div>
            <h3 class="text-success mb-2">TK{{ number_format($stats['total_salary_cost'] ?? 0, 0) }}</h3>
            <p class="text-muted mb-0 fw-medium">Total Salary Cost</p>
            <small class="text-muted">Monthly expenditure</small>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="fas fa-chart-line"></i>
            </div>
            <h3 class="text-info mb-2">TK{{ number_format($stats['average_salary'] ?? 0, 0) }}</h3>
            <p class="text-muted mb-0 fw-medium">Average Salary</p>
            <small class="text-muted">Per employee</small>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="fas fa-award"></i>
            </div>
            <h3 class="text-warning mb-2">{{ $stats['bonus_eligible_count'] ?? 0 }}</h3>
            <p class="text-muted mb-0 fw-medium">Bonus Eligible</p>
            <small class="text-muted">1+ years service</small>
        </div>

        <div class="stat-card">
            <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                <i class="fas fa-calculator"></i>
            </div>
            <h3 class="text-danger mb-2">TK{{ number_format($stats['total_bonus_cost'] ?? 0, 0) }}</h3>
            <p class="text-muted mb-0 fw-medium">Total Bonus Cost</p>
            <small class="text-muted">Annual bonus liability</small>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-panel">
        <h5 class="filter-title">
            <i class="fas fa-filter me-2"></i>Filter & Search
        </h5>
        
        <form method="GET" action="{{ route('admin.salaries.index') }}" class="row g-3">
            <div class="col-lg-3 col-md-4 col-sm-6">
                <label class="form-label fw-medium">Search Employee</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-2">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" name="search" class="form-control" 
                           placeholder="Name, Phone or Email" 
                           value="{{ request('search') }}">
                </div>
            </div>
            
            <div class="col-lg-2 col-md-3 col-sm-6">
                <label class="form-label fw-medium">Department</label>
                <select name="department" class="form-select">
                    <option value="">All Departments</option>
                    @if(isset($filterOptions['departments']))
                        @foreach($filterOptions['departments'] as $dept)
                        <option value="{{ $dept->id }}" {{ request('department') == $dept->id ? 'selected' : '' }}>
                            {{ $dept->name }}
                        </option>
                        @endforeach
                    @endif
                </select>
            </div>
            
            <div class="col-lg-2 col-md-3 col-sm-6">
                <label class="form-label fw-medium">Designation</label>
                <select name="designation" class="form-select">
                    <option value="">All Designations</option>
                    @if(isset($filterOptions['designations']))
                        @foreach($filterOptions['designations'] as $designation)
                        <option value="{{ $designation->id }}" {{ request('designation') == $designation->id ? 'selected' : '' }}>
                            {{ $designation->title ?? $designation->name }}
                        </option>
                        @endforeach
                    @endif
                </select>
            </div>
            
            <div class="col-lg-2 col-md-3 col-sm-6">
                <label class="form-label fw-medium">Bonus Eligible</label>
                <select name="bonus_eligible" class="form-select">
                    <option value="">All Employees</option>
                    <option value="yes" {{ request('bonus_eligible') == 'yes' ? 'selected' : '' }}>Bonus Eligible</option>
                    <option value="no" {{ request('bonus_eligible') == 'no' ? 'selected' : '' }}>Not Eligible</option>
                </select>
            </div>
            
            <div class="col-lg-2 col-md-3 col-sm-6">
                <label class="form-label fw-medium">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            
            <div class="col-lg-1 col-md-2 col-sm-6 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100" style="border-radius: 12px;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- Enhanced Salary Table -->
    <div class="data-table-container">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">Employee Name</th>
                        <th scope="col">Department</th>
                        <th scope="col" class="text-end">Basic Salary</th>
                        <th scope="col" class="text-end">Transport Allowance</th>
                        <th scope="col" class="text-end">Medical Allowance</th>
                        <th scope="col" class="text-end">Bonus</th>
                        <th scope="col" class="text-end">Provident Fund</th>
                        <th scope="col" class="text-end">Tax</th>
                        <th scope="col" class="text-end">Net Salary</th>
                        <th scope="col" class="text-center">Status</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($salaries as $salary)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="employee-avatar bg-primary bg-opacity-10 text-primary">
                                    {{ substr($salary->employee->name ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $salary->employee->name ?? 'N/A' }}</h6>
                                    <small class="text-muted">
                                        ID: {{ $salary->employee->phone ?? 'N/A' }}
                                    </small>
                                    @if($salary->is_bonus_eligible ?? false)
                                        <br><small class="bonus-badge">
                                            <i class="fas fa-award me-1"></i>Bonus Eligible ({{ $salary->years_of_service ?? 0 }}Y)
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="department-badge">
                                {{ $salary->employee->department->name ?? 'No Department' }}
                            </span>
                            <div class="small text-muted mt-1">
                                {{ $salary->designation->title ?? $salary->designation->name ?? 'N/A' }}
                            </div>
                        </td>
                        <td class="text-end">
                            <span class="salary-amount text-primary">
                                TK{{ number_format($salary->basic_salary ?? 0, 0) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <span class="salary-amount text-info">
                                TK{{ number_format($salary->transport_allowance ?? 0, 0) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <span class="salary-amount text-success">
                                TK{{ number_format($salary->medical_allowance ?? 0, 0) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <span class="salary-amount text-warning">
                                TK{{ number_format($salary->special_allowance ?? 0, 0) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <span class="salary-amount text-danger">
                                TK{{ number_format($salary->provident_fund ?? 0, 0) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <span class="salary-amount text-danger">
                                TK{{ number_format(($salary->professional_tax ?? 0) + ($salary->income_tax ?? 0), 0) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <h6 class="mb-0 salary-amount text-primary">
                                TK{{ number_format($salary->net_salary ?? 0, 0) }}
                            </h6>
                            <small class="text-muted">
                                Gross: TK{{ number_format($salary->gross_salary ?? 0, 0) }}
                            </small>
                        </td>
                        <td class="text-center">
                            <span class="salary-badge status-{{ $salary->status ?? 'inactive' }}">
                                {{ ucfirst($salary->status ?? 'inactive') }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="action-buttons">
                                <a href="{{ route('admin.salaries.show', $salary) }}" 
                                   class="btn btn-outline-info btn-sm" 
                                   title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.salaries.edit', $salary) }}" 
                                   class="btn btn-outline-warning btn-sm" 
                                   title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" 
                                        class="btn btn-outline-danger btn-sm" 
                                        onclick="deleteSalary({{ $salary->id }})" 
                                        title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h5 class="fw-bold">No salary records found</h5>
                                <p class="mb-3">Get started by creating your first salary structure with automatic bonus and tax calculations</p>
                                <a href="{{ route('admin.salaries.create') }}" 
                                   class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Add First Salary Structure
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if(isset($salaries) && method_exists($salaries, 'hasPages') && $salaries->hasPages())
        <div class="p-3 border-top bg-light">
            {{ $salaries->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.3);">
            <div class="modal-header bg-danger text-white" style="border-radius: 15px 15px 0 0;">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-0">Are you sure you want to delete this salary structure? This action cannot be undone and will affect payroll calculations.</p>
            </div>
            <div class="modal-footer border-0 p-4">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 8px;">Cancel</button>
                <form id="deleteForm" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" style="border-radius: 8px;">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2 for better dropdowns
    if (typeof $.fn.select2 !== 'undefined') {
        $('.form-select').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: function() {
                return $(this).data('placeholder') || 'Select option...';
            }
        });
    }
});

function deleteSalary(id) {
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `/admin/salaries/${id}`;
    const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.2);';
    
    const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle';
    notification.innerHTML = `
        <i class="fas fa-${icon} me-2"></i>${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

// Show success/error messages from Laravel session
@if(session('success'))
    showNotification('{{ session('success') }}', 'success');
@endif

@if(session('error'))
    showNotification('{{ session('error') }}', 'error');
@endif
</script>
@endpush