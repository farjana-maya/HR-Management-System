@extends('admin.layouts.admin')

@section('title', 'Payments Report')

@push('styles')
<style>
    .report-card {
        transition: transform 0.2s;
        border: 1px solid #e3e6f0;
    }
    .report-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.35rem;
    }
    .stat-icon {
        font-size: 2rem;
        opacity: 0.8;
    }
    .filter-card {
        background: #f8f9fc;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }
    .table td, .table th {
        color: #212529;
    }
    .print-btn {
        background-color: #17a2b8;
        border-color: #17a2b8;
    }
    .print-btn:hover {
        background-color: #138496;
        border-color: #117a8b;
    }
    @media (max-width: 768px) {
        .stat-card .h5 {
            font-size: 1.5rem;
        }
        .filter-card .row > div {
            margin-bottom: 1rem;
        }
        .table-responsive {
            font-size: 0.875rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-money-bill-wave"></i> Payments Report
        </h1>
        <div>
            <button onclick="window.print()" class="btn print-btn btn-sm shadow-sm">
                <i class="fas fa-print fa-sm text-white-50"></i> Print Report
            </button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reports
            </a>
        </div>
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

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Total Payments
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $totalPayments }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Total Amount Paid
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">${{ number_format($totalAmount, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Employees Paid
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $employeesPaid }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Average Salary
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">${{ number_format($averageSalary, 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4 filter-card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.payments') }}">
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group mb-2">
                            <input type="text" name="search" class="form-control form-control-sm"
                                   placeholder="Search employee..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group mb-2">
                            <select name="employee_id" class="form-control form-control-sm">
                                <option value="">All Employees</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group mb-2">
                            <input type="date" name="from_date" class="form-control form-control-sm"
                                   value="{{ request('from_date') }}" placeholder="From Date">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group mb-2">
                            <input type="date" name="to_date" class="form-control form-control-sm"
                                   value="{{ request('to_date') }}" placeholder="To Date">
                        </div>
                    </div>
                    <div class="col-md-1 col-sm-6">
                        <div class="form-group mb-2">
                            <button type="submit" class="btn btn-primary btn-sm btn-block">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-1 col-sm-6">
                        <div class="form-group mb-2">
                            <a href="{{ route('admin.reports.payments') }}" class="btn btn-secondary btn-sm btn-block">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Payments Report Card -->
    <div class="card shadow mb-4 report-card">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Payments Report ({{ $payments->total() }} payments)
            </h6>
        </div>
        <div class="card-body">
            @if($payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Pay Period</th>
                                <th>Basic Salary</th>
                                <th>Bonus</th>
                                <th>Overtime Pay</th>
                                <th>Deductions</th>
                                <th>Tax</th>
                                <th>Net Pay</th>
                                <th>Generated On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $payment->employee->name ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $payment->employee->email ?? '' }}</small>
                                    </td>
                                    <td>{{ $payment->employee->department->name ?? 'N/A' }}</td>
                                    <td>{{ $payment->pay_period_start ? $payment->pay_period_start->format('M d') : 'N/A' }} - {{ $payment->pay_period_end ? $payment->pay_period_end->format('M d, Y') : 'N/A' }}</td>
                                    <td>${{ number_format($payment->basic_salary ?? 0, 2) }}</td>
                                    <td>${{ number_format($payment->bonus ?? 0, 2) }}</td>
                                    <td>${{ number_format($payment->overtime_pay ?? 0, 2) }}</td>
                                    <td>${{ number_format($payment->deductions ?? 0, 2) }}</td>
                                    <td>${{ number_format($payment->tax ?? 0, 2) }}</td>
                                    <td><strong>${{ number_format($payment->net_pay ?? 0, 2) }}</strong></td>
                                    <td>{{ $payment->generated_at ? $payment->generated_at->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                    <div class="text-muted mb-2 mb-md-0">
                        Showing {{ $payments->firstItem() }} to {{ $payments->lastItem() }}
                        of {{ $payments->total() }} results
                    </div>
                    {{ $payments->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No payments found</h5>
                    <p class="text-muted">Try adjusting your filters.</p>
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
    $('select[name="employee_id"]').change(function() {
        $(this).closest('form').submit();
    });

    // Date validation
    $('input[name="from_date"], input[name="to_date"]').change(function() {
        var fromDate = $('input[name="from_date"]').val();
        var toDate = $('input[name="to_date"]').val();

        if (fromDate && toDate && fromDate > toDate) {
            alert('From date cannot be greater than to date');
            $(this).val('');
        }
    });
});
</script>
@endpush
