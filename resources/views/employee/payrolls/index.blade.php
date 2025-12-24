@extends('employee.layouts.em_layout')

@section('title', 'My Payrolls')

@section('content')
<div class="container-fluid">
    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>${{ number_format($yearlyStats->total_net ?? 0, 2) }}</h4>
                            <p class="mb-0">Total Earnings ({{ date('Y') }})</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>${{ number_format($yearlyStats->avg_net_pay ?? 0, 2) }}</h4>
                            <p class="mb-0">Average Monthly Pay</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>${{ number_format($yearlyStats->total_tax ?? 0, 2) }}</h4>
                            <p class="mb-0">Total Tax Deducted</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-receipt fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $yearlyStats->total_payrolls ?? 0 }}</h4>
                            <p class="mb-0">Payrolls This Year</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-file-invoice fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Month Payroll -->
    @if($currentPayroll)
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-alt"></i> Current Month Payroll - {{ $currentPayroll->formatted_pay_period }}
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <h6>Basic Salary</h6>
                            <h4 class="text-primary">${{ number_format($currentPayroll->basic_salary, 2) }}</h4>
                        </div>
                        <div class="col-md-3">
                            <h6>Gross Pay</h6>
                            <h4 class="text-success">${{ number_format($currentPayroll->gross_pay, 2) }}</h4>
                        </div>
                        <div class="col-md-3">
                            <h6>Deductions</h6>
                            <h4 class="text-danger">${{ number_format($currentPayroll->deductions + $currentPayroll->tax, 2) }}</h4>
                        </div>
                        <div class="col-md-3">
                            <h6>Net Pay</h6>
                            <h4 class="text-info">${{ number_format($currentPayroll->net_pay, 2) }}</h4>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="badge bg-{{ $currentPayroll->status_color }} me-2">{{ ucfirst($currentPayroll->status) }}</span>
                        @if($currentPayroll->status === 'paid')
                            <a href="{{ route('employee.payroll.download', $currentPayroll) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download"></i> Download Payslip
                            </a>
                        @endif
                        <a href="{{ route('employee.payroll.show', $currentPayroll) }}" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-eye"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Payroll History -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Payroll History</h3>
                    <div>
                        <a href="{{ route('employee.payroll.yearly-statement') }}" class="btn btn-outline-primary">
                            <i class="fas fa-file-alt"></i> Yearly Statement
                        </a>
                        <a href="{{ route('employee.payroll.tax-documents') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-file-invoice"></i> Tax Documents
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <select name="year" class="form-select">
                                <option value="">All Years</option>
                                @for($year = date('Y'); $year >= 2020; $year--)
                                    <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="month" class="form-select">
                                <option value="">All Months</option>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-outline-primary">Filter</button>
                            <a href="{{ route('employee.payroll.index') }}" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>

                    <!-- Payroll Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Pay Period</th>
                                    <th>Basic Salary</th>
                                    <th>Overtime</th>
                                    <th>Bonus</th>
                                    <th>Gross Pay</th>
                                    <th>Deductions</th>
                                    <th>Net Pay</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($payrolls as $payroll)
                                    <tr>
                                        <td>{{ $payroll->formatted_pay_period }}</td>
                                        <td>${{ number_format($payroll->basic_salary, 2) }}</td>
                                        <td>
                                            @if($payroll->overtime_hours > 0)
                                                {{ $payroll->overtime_hours }}h<br>
                                                <small class="text-muted">${{ number_format($payroll->overtime_pay, 2) }}</small>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($payroll->bonus > 0)
                                                ${{ number_format($payroll->bonus, 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>${{ number_format($payroll->gross_pay, 2) }}</td>
                                        <td>${{ number_format($payroll->deductions + $payroll->tax, 2) }}</td>
                                        <td><strong>${{ number_format($payroll->net_pay, 2) }}</strong></td>
                                        <td>
                                            <span class="badge bg-{{ $payroll->status_color }}">
                                                {{ ucfirst($payroll->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('employee.payroll.show', $payroll) }}" class="btn btn-sm btn-outline-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($payroll->status === 'paid')
                                                    <a href="{{ route('employee.payroll.download', $payroll) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No payroll records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    {{ $payrolls->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection