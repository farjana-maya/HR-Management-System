@extends('admin.layouts.admin')

@section('title', 'Payroll Report')

@push('styles')
<style>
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
    .badge-draft { background-color: #6c757d; }
    .badge-processed { background-color: #17a2b8; }
    .badge-paid { background-color: #28a745; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-money-check-alt"></i> Payroll Report
        </h1>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reports
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Payrolls</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_payrolls'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-file-invoice-dollar stat-icon"></i>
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
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Gross Pay</div>
                            <div class="h5 mb-0 font-weight-bold text-white">৳{{ number_format($stats['total_gross_pay'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-coins stat-icon"></i>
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
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Net Pay</div>
                            <div class="h5 mb-0 font-weight-bold text-white">৳{{ number_format($stats['total_net_pay'], 2) }}</div>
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
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Deductions</div>
                            <div class="h5 mb-0 font-weight-bold text-white">৳{{ number_format($stats['total_deductions'], 2) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-minus-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4 filter-card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.payroll') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group mb-2">
                            <label for="month" class="form-label">Month</label>
                            <select name="month" class="form-control form-control-sm">
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-2">
                            <label for="year" class="form-label">Year</label>
                            <select name="year" class="form-control form-control-sm">
                                @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                    <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group mb-2">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-sm btn-block">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Payroll Report Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Payroll Report - {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}
                ({{ $payrolls->total() }} records)
            </h6>
        </div>
        <div class="card-body">
            @if($payrolls->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Pay Period</th>
                                <th>Basic Salary</th>
                                <th>Gross Pay</th>
                                <th>Deductions</th>
                                <th>Net Pay</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payrolls as $payroll)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $payroll->employee->name ?? 'N/A' }}</td>
                                    <td>{{ $payroll->employee->department->name ?? 'N/A' }}</td>
                                    <td>
                                        {{ $payroll->pay_period_start ? $payroll->pay_period_start->format('M d') : 'N/A' }} - 
                                        {{ $payroll->pay_period_end ? $payroll->pay_period_end->format('M d, Y') : 'N/A' }}
                                    </td>
                                    <td>৳{{ number_format($payroll->basic_salary, 2) }}</td>
                                    <td>৳{{ number_format($payroll->gross_pay, 2) }}</td>
                                    <td>৳{{ number_format($payroll->deductions, 2) }}</td>
                                    <td>৳{{ number_format($payroll->net_pay, 2) }}</td>
                                    <td>
                                        @if($payroll->status === 'draft')
                                            <span class="badge badge-draft">Draft</span>
                                        @elseif($payroll->status === 'processed')
                                            <span class="badge badge-processed">Processed</span>
                                        @elseif($payroll->status === 'paid')
                                            <span class="badge badge-paid">Paid</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($payroll->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $payrolls->firstItem() }} to {{ $payrolls->lastItem() }}
                        of {{ $payrolls->total() }} results
                    </div>
                    {{ $payrolls->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No payroll records found</h5>
                    <p class="text-muted">No payroll data available for {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Department Breakdown -->
    @if(isset($stats['by_department']) && $stats['by_department']->count() > 0)
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Department Breakdown</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th>Department</th>
                            <th>Employees</th>
                            <th>Total Net Pay</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['by_department'] as $department => $data)
                            <tr>
                                <td>{{ $department ?: 'No Department' }}</td>
                                <td>{{ $data['count'] }}</td>
                                <td>৳{{ number_format($data['total_net_pay'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection