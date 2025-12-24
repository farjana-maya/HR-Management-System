@extends('admin.layouts.admin')

@section('title', 'Payroll Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Payroll Details</h3>
                    <div>
                        @if($payroll->canBeEdited())
                            <a href="{{ route('admin.payrolls.edit', $payroll) }}" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        @endif
                        <a href="{{ route('admin.payrolls.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Employee Information -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Employee Information</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td><strong>Name:</strong></td>
                                            <td>{{ $payroll->employee->name }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Employee ID:</strong></td>
                                            <td>{{ $payroll->employee->employee_id }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Department:</strong></td>
                                            <td>{{ $payroll->employee->department->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Designation:</strong></td>
                                            <td>{{ $payroll->employee->designation->title ?? 'N/A' }}</td>
                                        </tr>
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
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Payroll Breakdown -->
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Payroll Breakdown</h5>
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
                                            <td>Overtime ({{ $payroll->overtime_hours }}h @ ${{ number_format($payroll->overtime_rate, 2) }})</td>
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
                                            <td>Tax (5%)</td>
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

                    @if($payroll->pay_date)
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> 
                                This payroll was paid on {{ $payroll->pay_date->format('F d, Y') }}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="card-footer">
                    @if($payroll->status === 'draft')
                        <form method="POST" action="{{ route('admin.payrolls.update', $payroll) }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="processed">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Process
                            </button>
                        </form>
                    @endif
                    
                    @if($payroll->status === 'processed')
                        <form method="POST" action="{{ route('admin.payrolls.update', $payroll) }}" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="paid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-money-bill"></i> Mark as Paid
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection