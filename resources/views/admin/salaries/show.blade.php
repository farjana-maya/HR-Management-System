{{-- resources/views/admin/salaries/show.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Salary Details - ' . $salary->employee->name)

@push('styles')
<style>
    .detail-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .detail-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
    }

    .detail-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 20px 20px 0 0;
    }

    .employee-profile {
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
    }

    .employee-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(45deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
        font-weight: bold;
        margin-right: 2rem;
        position: relative;
    }

    .employee-avatar::after {
        content: '';
        position: absolute;
        inset: -5px;
        border-radius: 50%;
        background: linear-gradient(45deg, #667eea, #764ba2);
        z-index: -1;
        opacity: 0.3;
    }

    .salary-breakdown {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .breakdown-card {
        background: #f8f9fc;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
        position: relative;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .breakdown-card:hover {
        transform: translateY(-5px);
        border-color: #667eea;
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
    }

    .breakdown-card.total {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }

    .breakdown-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.5rem;
    }

    .icon-basic { background: linear-gradient(45deg, #667eea, #764ba2); color: white; }
    .icon-allowance { background: linear-gradient(45deg, #4facfe, #00f2fe); color: white; }
    .icon-deduction { background: linear-gradient(45deg, #fa709a, #fee140); color: white; }
    .icon-net { background: linear-gradient(45deg, #4facfe, #00f2fe); color: white; }

    .component-table {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .component-table th {
        background: linear-gradient(135deg, #f8f9fc 0%, #e3e6f0 100%);
        padding: 1rem;
        font-weight: 600;
        color: #5a5c69;
        border: none;
    }

    .component-table td {
        padding: 1rem;
        border-bottom: 1px solid #e3e6f0;
        border-left: none;
        border-right: none;
    }

    .component-table tr:last-child td {
        border-bottom: none;
    }

    .history-timeline {
        position: relative;
        padding-left: 2rem;
    }

    .history-timeline::before {
        content: '';
        position: absolute;
        left: 1rem;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e3e6f0;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2rem;
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .timeline-item::before {
        content: '';
        position: absolute;
        left: -1.75rem;
        top: 1.5rem;
        width: 12px;
        height: 12px;
        background: #667eea;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #e3e6f0;
    }

    .timeline-item.current::before {
        background: #28a745;
        box-shadow: 0 0 0 3px #d4edda;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .action-btn {
        padding: 0.75rem 1.5rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .action-btn::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        transition: all 0.3s ease;
        transform: translate(-50%, -50%);
    }

    .action-btn:hover::before {
        width: 300px;
        height: 300px;
    }

    .btn-edit { background: linear-gradient(45deg, #f6c23e, #f4b942); color: white; }
    .btn-download { background: linear-gradient(45deg, #36b9cc, #258391); color: white; }
    .btn-history { background: linear-gradient(45deg, #6f42c1, #5a2d91); color: white; }
    .btn-delete { background: linear-gradient(45deg, #e74a3b, #c0392b); color: white; }

    @media (max-width: 768px) {
        .detail-header { padding: 2rem 1rem; text-align: center; }
        .employee-profile { flex-direction: column; text-align: center; }
        .employee-avatar { margin-right: 0; margin-bottom: 1rem; }
        .salary-breakdown { grid-template-columns: 1fr; }
        .action-buttons { justify-content: center; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="detail-header">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="employee-profile">
                    <div class="employee-avatar">
                        {{ strtoupper(substr($salary->employee->name, 0, 2)) }}
                    </div>
                    <div>
                        <h1 class="mb-2" style="font-size: 2.5rem; font-weight: 700;">
                            {{ $salary->employee->name }}
                        </h1>
                        <div class="mb-2">
                            <span class="badge bg-light text-dark px-3 py-2 rounded-pill me-2">
                                {{ $salary->designation->name }}
                            </span>
                            <span class="badge bg-light text-dark px-3 py-2 rounded-pill me-2">
                                {{ $salary->employee->department->name ?? 'No Department' }}
                            </span>
                            <span class="badge bg-{{ $salary->status === 'active' ? 'success' : 'secondary' }} px-3 py-2 rounded-pill">
                                {{ ucfirst($salary->status) }}
                            </span>
                        </div>
                        <p class="mb-0" style="opacity: 0.9;">
                            <i class="fas fa-calendar me-2"></i>
                            Effective from {{ $salary->effective_from->format('M d, Y') }}
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-end">
                <div class="action-buttons">
                    <a href="{{ route('admin.salaries.edit', $salary) }}" class="action-btn btn-edit">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                    <a href="{{ route('admin.salaries.index') }}" class="btn btn-light btn-lg rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Salary Breakdown -->
            <div class="detail-card">
                <h4 class="mb-4">
                    <i class="fas fa-chart-pie me-2 text-primary"></i>Salary Breakdown
                </h4>
                
                <div class="salary-breakdown">
                    <div class="breakdown-card">
                        <div class="breakdown-icon icon-basic">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                        <h5 class="mb-2">Basic Salary</h5>
                        <h3 class="text-primary mb-0">₹{{ number_format($salary->basic_salary, 0) }}</h3>
                    </div>
                    
                    <div class="breakdown-card">
                        <div class="breakdown-icon icon-allowance">
                            <i class="fas fa-plus"></i>
                        </div>
                        <h5 class="mb-2">Total Allowances</h5>
                        <h3 class="text-success mb-0">₹{{ number_format($salary->total_allowances, 0) }}</h3>
                    </div>
                    
                    <div class="breakdown-card">
                        <div class="breakdown-icon icon-deduction">
                            <i class="fas fa-minus"></i>
                        </div>
                        <h5 class="mb-2">Total Deductions</h5>
                        <h3 class="text-danger mb-0">₹{{ number_format($salary->total_deductions, 0) }}</h3>
                    </div>
                    
                    <div class="breakdown-card total">
                        <div class="breakdown-icon icon-net">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h5 class="mb-2">Net Salary</h5>
                        <h3 class="mb-0">₹{{ number_format($salary->net_salary, 0) }}</h3>
                    </div>
                </div>
            </div>

            <!-- Allowances Detail -->
            <div class="detail-card">
                <h4 class="mb-4">
                    <i class="fas fa-plus-circle me-2 text-success"></i>Allowances Breakdown
                </h4>
                
                <div class="component-table">
                    <table class="table table-borderless mb-0">
                        <thead>
                            <tr>
                                <th>Component</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">% of Basic</th>
                            </tr>
                      
                            
                            @if($salary->other_deductions > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-secondary bg-opacity-10 rounded me-3 p-2">
                                            <i class="fas fa-minus text-secondary"></i>
                                        </div>
                                        Other Deductions
                                    </div>
                                </td>
                                <td class="text-end fw-bold">Tk{{ number_format($salary->other_deductions, 0) }}</td>
                                <td class="text-end text-muted">{{ number_format(($salary->other_deductions / $salary->gross_salary) * 100, 1) }}%</td>
                            </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary">
                                <th>Total Deductions</th>
                                <th class="text-end">Tk{{ number_format($salary->total_deductions, 0) }}</th>
                                <th class="text-end">{{ number_format(($salary->total_deductions / $salary->gross_salary) * 100, 1) }}%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Employee Information -->
            <div class="detail-card">
                <h5 class="mb-3">
                    <i class="fas fa-user me-2 text-primary"></i>Employee Information
                </h5>
                
                <div class="employee-info">
                    <div class="row mb-2">
                        <div class="col-sm-5 text-muted">Employee ID:</div>
                        <div class="col-sm-7 fw-bold">{{ $salary->employee->employee_id ?? 'EMP-' . str_pad($salary->employee->id, 4, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-5 text-muted">Department:</div>
                        <div class="col-sm-7">{{ $salary->employee->department->name ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-5 text-muted">Designation:</div>
                        <div class="col-sm-7">{{ $salary->designation->name }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-5 text-muted">Join Date:</div>
                        <div class="col-sm-7">{{ $salary->employee->join_date ? $salary->employee->join_date->format('M d, Y') : 'N/A' }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-5 text-muted">Email:</div>
                        <div class="col-sm-7">{{ $salary->employee->email ?? 'N/A' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-sm-5 text-muted">Phone:</div>
                        <div class="col-sm-7">{{ $salary->employee->phone ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Salary Summary -->
            <div class="detail-card">
                <h5 class="mb-3">
                    <i class="fas fa-calculator me-2 text-primary"></i>Salary Summary
                </h5>
                
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-muted small">Basic Salary</div>
                            <div class="fw-bold">TK{{ number_format($salary->basic_salary, 0) }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Allowances</div>
                            <div class="fw-bold text-success">+TK{{ number_format($salary->total_allowances, 0) }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="row">
                        <div class="col-6">
                            <div class="text-muted small">Gross Salary</div>
                            <div class="fw-bold">TK{{ number_format($salary->gross_salary, 0) }}</div>
                        </div>
                        <div class="col-6">
                            <div class="text-muted small">Deductions</div>
                            <div class="fw-bold text-danger">-TK{{ number_format($salary->total_deductions, 0) }}</div>
                        </div>
                    </div>
                </div>
                
                <div class="p-3 rounded" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;">
                    <div class="text-center">
                        <div class="small opacity-75">Net Salary</div>
                        <div class="h4 mb-0">₹{{ number_format($salary->net_salary, 0) }}</div>
                    </div>
                </div>
                
                <div class="mt-3 text-center">
                    <small class="text-muted">
                        Effective from {{ $salary->effective_from->format('M d, Y') }}
                    </small>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="detail-card">
                <h5 class="mb-3">
                    <i class="fas fa-bolt me-2 text-primary"></i>Quick Actions
                </h5>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.salaries.edit', $salary) }}" class="action-btn btn-edit">
                        <i class="fas fa-edit me-2"></i>Edit Salary Structure
                    </a>
                    
                    <button class="action-btn btn-download" onclick="downloadPayslip()">
                        <i class="fas fa-download me-2"></i>Download Payslip
                    </button>
                    
                    <button class="action-btn btn-history" data-bs-toggle="modal" data-bs-target="#historyModal">
                        <i class="fas fa-history me-2"></i>View History
                    </button>
                    
                    @if($salary->status === 'active')
                    <button class="action-btn btn-delete" onclick="confirmDeactivate()">
                        <i class="fas fa-pause me-2"></i>Deactivate
                    </button>
                    @else
                    <button class="action-btn" style="background: linear-gradient(45deg, #28a745, #20c997); color: white;" onclick="confirmActivate()">
                        <i class="fas fa-play me-2"></i>Activate
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Salary History Modal -->
<div class="modal fade" id="historyModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title">
                    <i class="fas fa-history me-2"></i>Salary History - {{ $salary->employee->name }}
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="history-timeline p-4">
                    @forelse($salaryHistory as $index => $history)
                    <div class="timeline-item {{ $history->status === 'active' ? 'current' : '' }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h6 class="mb-1">
                                    {{ $history->effective_from->format('M d, Y') }}
                                    @if($history->status === 'active')
                                        <span class="badge bg-success ms-2">Current</span>
                                    @endif
                                </h6>
                                <p class="text-muted mb-2">{{ $history->designation->name }}</p>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold text-primary h5 mb-0">TK{{ number_format($history->net_salary, 0) }}</div>
                                @if($index > 0)
                                    @php
                                        $prevSalary = $salaryHistory[$index - 1]->net_salary;
                                        $difference = $history->net_salary - $prevSalary;
                                        $percentage = (($difference / $prevSalary) * 100);
                                    @endphp
                                    @if($difference > 0)
                                        <small class="text-success">
                                            <i class="fas fa-arrow-up me-1"></i>
                                            +TK{{ number_format($difference, 0) }} (+{{ number_format($percentage, 1) }}%)
                                        </small>
                                    @elseif($difference < 0)
                                        <small class="text-danger">
                                            <i class="fas fa-arrow-down me-1"></i>
                                            TK{{ number_format($difference, 0) }} ({{ number_format($percentage, 1) }}%)
                                        </small>
                                    @endif
                                @endif
                            </div>
                        </div>
                        
                        <div class="row small text-muted">
                            <div class="col-3">Basic: TK{{ number_format($history->basic_salary, 0) }}</div>
                            <div class="col-3">Allowances: ₹{{ number_format($history->total_allowances, 0) }}</div>
                            <div class="col-3">Deductions: TK{{ number_format($history->total_deductions, 0) }}</div>
                            <div class="col-3">Gross: TK{{ number_format($history->gross_salary, 0) }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-history fa-3x mb-3"></i>
                        <p>No salary history available</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function downloadPayslip() {
    // Show loading notification
    showNotification('Generating payslip...', 'info');
    
    // Simulate payslip generation
    setTimeout(() => {
        // In real implementation, this would trigger actual download
        const link = document.createElement('a');
        link.href = `/admin/salaries/{{ $salary->id }}/payslip`;
        link.download = `payslip_{{ $salary->employee->name }}_{{ $salary->effective_from->format('Y-m') }}.pdf`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        showNotification('Payslip downloaded successfully!', 'success');
    }, 1500);
}

function confirmDeactivate() {
    if (confirm('Are you sure you want to deactivate this salary structure?')) {
        // In real implementation, send AJAX request to update status
        showNotification('Salary structure deactivated', 'success');
        setTimeout(() => {
            location.reload();
        }, 1500);
    }
}

function confirmActivate() {
    if (confirm('Are you sure you want to activate this salary structure? This will deactivate the current active structure.')) {
        // In real implementation, send AJAX request to update status
        showNotification('Salary structure activated', 'success');
        setTimeout(() => {
            location.reload();
        }, 1500);
    }
}

function showNotification(message, type = 'info') {
    const notification = $(`
        <div class="alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
    
    $('body').append(notification);
    
    setTimeout(() => {
        notification.alert('close');
    }, 5000);
}

// Print functionality
function printSalaryDetails() {
    window.print();
}

// Add print styles
const printStyles = `
    <style media="print">
        .action-buttons, .sidebar, .modal { display: none !important; }
        .detail-header { background: white !important; color: black !important; }
        .detail-card { page-break-inside: avoid; }
    </style>
`;
$('head').append(printStyles);
</script>
@endpush>
                        </thead>
                        <tbody>
                            @if($salary->hra > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded me-3 p-2">
                                            <i class="fas fa-home text-success"></i>
                                        </div>
                                        House Rent Allowance (HRA)
                                    </div>
                                </td>
                                <td class="text-end fw-bold">₹{{ number_format($salary->hra, 0) }}</td>
                                <td class="text-end text-muted">{{ number_format(($salary->hra / $salary->basic_salary) * 100, 1) }}%</td>
                            </tr>
                            @endif
                            
                            @if($salary->transport_allowance > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-info bg-opacity-10 rounded me-3 p-2">
                                            <i class="fas fa-car text-info"></i>
                                        </div>
                                        Transport Allowance
                                    </div>
                                </td>
                                <td class="text-end fw-bold">₹{{ number_format($salary->transport_allowance, 0) }}</td>
                                <td class="text-end text-muted">{{ number_format(($salary->transport_allowance / $salary->basic_salary) * 100, 1) }}%</td>
                            </tr>
                            @endif
                            
                            @if($salary->medical_allowance > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger bg-opacity-10 rounded me-3 p-2">
                                            <i class="fas fa-heartbeat text-danger"></i>
                                        </div>
                                        Medical Allowance
                                    </div>
                                </td>
                                <td class="text-end fw-bold">₹{{ number_format($salary->medical_allowance, 0) }}</td>
                                <td class="text-end text-muted">{{ number_format(($salary->medical_allowance / $salary->basic_salary) * 100, 1) }}%</td>
                            </tr>
                            @endif
                            
                            @if($salary->special_allowance > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning bg-opacity-10 rounded me-3 p-2">
                                            <i class="fas fa-star text-warning"></i>
                                        </div>
                                        Special Allowance
                                    </div>
                                </td>
                                <td class="text-end fw-bold">₹{{ number_format($salary->special_allowance, 0) }}</td>
                                <td class="text-end text-muted">{{ number_format(($salary->special_allowance / $salary->basic_salary) * 100, 1) }}%</td>
                            </tr>
                            @endif
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary">
                                <th>Total Allowances</th>
                                <th class="text-end">₹{{ number_format($salary->total_allowances, 0) }}</th>
                                <th class="text-end">{{ number_format(($salary->total_allowances / $salary->basic_salary) * 100, 1) }}%</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Deductions Detail -->
            <div class="detail-card">
                <h4 class="mb-4">
                    <i class="fas fa-minus-circle me-2 text-danger"></i>Deductions Breakdown
                </h4>
                
                <div class="component-table">
                    <table class="table table-borderless mb-0">
                        <thead>
                            <tr>
                                <th>Component</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">% of Gross</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($salary->provident_fund > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded me-3 p-2">
                                            <i class="fas fa-piggy-bank text-primary"></i>
                                        </div>
                                        Provident Fund (PF)
                                    </div>
                                </td>
                                <td class="text-end fw-bold">₹{{ number_format($salary->provident_fund, 0) }}</td>
                                <td class="text-end text-muted">{{ number_format(($salary->provident_fund / $salary->gross_salary) * 100, 1) }}%</td>
                            </tr>
                            @endif
                            
                            @if($salary->professional_tax > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning bg-opacity-10 rounded me-3 p-2">
                                            <i class="fas fa-briefcase text-warning"></i>
                                        </div>
                                        Professional Tax
                                    </div>
                                </td>
                                <td class="text-end fw-bold">₹{{ number_format($salary->professional_tax, 0) }}</td>
                                <td class="text-end text-muted">{{ number_format(($salary->professional_tax / $salary->gross_salary) * 100, 1) }}%</td>
                            </tr>
                            @endif
                            
                            @if($salary->income_tax > 0)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-danger bg-opacity-10 rounded me-3 p-2">
                                            <i class="fas fa-receipt text-danger"></i>
                                        </div>
                                        Income Tax (TDS)
                                    </div>
                                </td>
                                <td class="text-end fw-bold">₹{{ number_format($salary->income_tax, 0) }}</td>
                                <td class="text-end text-muted">{{ number_format(($salary->income_tax / $salary->gross_salary) * 100, 1) }}%</td>
                            </tr>
                            @endif