@extends('employee.layouts.em_layout')

@section('title', 'Payroll Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Payroll Details</h3>
                    <div>
                        @if($payroll->status === 'paid')
                            <a href="{{ route('employee.payroll.download', $payroll) }}" class="btn btn-primary">
                                <i class="fas fa-download"></i> Download Payslip
                            </a>
                        @endif
                        <a href="{{ route('employee.payroll.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Pay Period Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Pay Period:</strong></td>
                                            <td>{{ $payroll->formatted_pay_period }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status:</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $payroll->status_color }}">
                                                    {{ ucfirst($payroll->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @if($payroll->pay_date)
                                        <tr>
                                            <td><strong>Pay Date:</strong></td>
                                            <td>{{ $payroll->pay_date->format('F d, Y') }}</td>
                                        </tr>
                                        @endif
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Earnings & Deductions</h5>
                                </div>
                                <div class="card-body">
                                    <h6>Earnings</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Basic Salary</td>
                                            <td class="text-end">${{ number_format($payroll->basic_salary, 2) }}</td>
                                        </tr>
                                        @if($payroll->overtime_hours > 0)
                                        <tr>
                                            <td>Overtime ({{ $payroll->overtime_hours }}h)</td>
                                            <td class="text-end">${{ number_format($payroll->overtime_pay, 2) }}</td>
                                        </tr>
                                        @endif
                                        @if($payroll->bonus > 0)
                                        <tr>
                                            <td>Bonus</td>
                                            <td class="text-end">${{ number_format($payroll->bonus, 2) }}</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td>Allowances</td>
                                            <td class="text-end">${{ number_format($payroll->allowances, 2) }}</td>
                                        </tr>
                                        <tr class="table-success">
                                            <td><strong>Gross Pay</strong></td>
                                            <td class="text-end"><strong>${{ number_format($payroll->gross_pay, 2) }}</strong></td>
                                        </tr>
                                    </table>

                                    <h6 class="mt-3">Deductions</h6>
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Tax</td>
                                            <td class="text-end">${{ number_format($payroll->tax, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Other Deductions</td>
                                            <td class="text-end">${{ number_format($payroll->deductions, 2) }}</td>
                                        </tr>
                                        <tr class="table-danger">
                                            <td><strong>Total Deductions</strong></td>
                                            <td class="text-end"><strong>${{ number_format($payroll->tax + $payroll->deductions, 2) }}</strong></td>
                                        </tr>
                                    </table>

                                    <table class="table table-sm">
                                        <tr class="table-primary">
                                            <td><strong>Net Pay</strong></td>
                                            <td class="text-end"><strong>${{ number_format($payroll->net_pay, 2) }}</strong></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection