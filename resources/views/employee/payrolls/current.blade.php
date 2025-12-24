@extends('employee.layouts.em_layout')

@section('title', 'Current Month Payroll')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Current Month Payroll - {{ date('F Y') }}</h3>
                    <a href="{{ route('employee.payroll.index') }}" class="btn btn-secondary float-end">
                        <i class="fas fa-arrow-left"></i> Back to All Payrolls
                    </a>
                </div>

                <div class="card-body">
                    @if($currentPayroll)
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card bg-primary text-white">
                                    <div class="card-body text-center">
                                        <h4>${{ number_format($currentPayroll->basic_salary, 2) }}</h4>
                                        <p class="mb-0">Basic Salary</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h4>${{ number_format($currentPayroll->gross_pay, 2) }}</h4>
                                        <p class="mb-0">Gross Pay</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card bg-info text-white">
                                    <div class="card-body text-center">
                                        <h4>${{ number_format($currentPayroll->net_pay, 2) }}</h4>
                                        <p class="mb-0">Net Pay</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Earnings Breakdown</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm">
                                            <tr>
                                                <td>Basic Salary</td>
                                                <td class="text-end">${{ number_format($currentPayroll->basic_salary, 2) }}</td>
                                            </tr>
                                            @if($currentPayroll->overtime_hours > 0)
                                            <tr>
                                                <td>Overtime ({{ $currentPayroll->overtime_hours }}h)</td>
                                                <td class="text-end">${{ number_format($currentPayroll->overtime_pay, 2) }}</td>
                                            </tr>
                                            @endif
                                            @if($currentPayroll->bonus > 0)
                                            <tr>
                                                <td>Bonus</td>
                                                <td class="text-end">${{ number_format($currentPayroll->bonus, 2) }}</td>
                                            </tr>
                                            @endif
                                            <tr>
                                                <td>Allowances</td>
                                                <td class="text-end">${{ number_format($currentPayroll->allowances, 2) }}</td>
                                            </tr>
                                            <tr class="table-success">
                                                <td><strong>Total Earnings</strong></td>
                                                <td class="text-end"><strong>${{ number_format($currentPayroll->gross_pay, 2) }}</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Deductions Breakdown</h5>
                                    </div>
                                    <div class="card-body">
                                        <table class="table table-sm">
                                            <tr>
                                                <td>Tax</td>
                                                <td class="text-end">${{ number_format($currentPayroll->tax, 2) }}</td>
                                            </tr>
                                            <tr>
                                                <td>Other Deductions</td>
                                                <td class="text-end">${{ number_format($currentPayroll->deductions, 2) }}</td>
                                            </tr>
                                            <tr class="table-danger">
                                                <td><strong>Total Deductions</strong></td>
                                                <td class="text-end"><strong>${{ number_format($currentPayroll->tax + $currentPayroll->deductions, 2) }}</strong></td>
                                            </tr>
                                        </table>
                                        
                                        <hr>
                                        
                                        <table class="table table-sm">
                                            <tr class="table-primary">
                                                <td><strong>Net Pay</strong></td>
                                                <td class="text-end"><strong>${{ number_format($currentPayroll->net_pay, 2) }}</strong></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6>Status: 
                                                    <span class="badge bg-{{ $currentPayroll->status_color }}">
                                                        {{ ucfirst($currentPayroll->status) }}
                                                    </span>
                                                </h6>
                                                <p class="mb-0">Pay Period: {{ $currentPayroll->formatted_pay_period }}</p>
                                            </div>
                                            <div>
                                                @if($currentPayroll->status === 'paid')
                                                    <a href="{{ route('employee.payroll.download', $currentPayroll) }}" class="btn btn-primary">
                                                        <i class="fas fa-download"></i> Download Payslip
                                                    </a>
                                                @endif
                                                <a href="{{ route('employee.payroll.show', $currentPayroll) }}" class="btn btn-outline-info">
                                                    <i class="fas fa-eye"></i> View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-file-invoice fa-3x text-muted mb-3"></i>
                            <h4>No Payroll Found</h4>
                            <p class="text-muted">No payroll has been generated for the current month yet.</p>
                            <a href="{{ route('employee.payroll.index') }}" class="btn btn-primary">
                                <i class="fas fa-history"></i> View Previous Payrolls
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection