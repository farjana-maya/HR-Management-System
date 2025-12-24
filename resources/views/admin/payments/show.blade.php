@extends('admin.layouts.admin')

@section('title', 'Payment Details')

@push('styles')
<style>
    .detail-card {
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }
    .detail-section {
        background: #f8f9fc;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .detail-section h5 {
        color: #4e73df;
        margin-bottom: 1rem;
        border-bottom: 2px solid #4e73df;
        padding-bottom: 0.5rem;
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .info-row:last-child {
        border-bottom: none;
    }
    .info-label {
        font-weight: 600;
        color: #5a5c69;
    }
    .info-value {
        font-weight: 500;
        color: #212529;
    }
    .status-badge {
        padding: 0.5em 1em;
        border-radius: 0.25rem;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .status-pending { background-color: #fff3cd; color: #856404; }
    .status-processed { background-color: #d1ecf1; color: #0c5460; }
    .status-paid { background-color: #d4edda; color: #155724; }
    .summary-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.35rem;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-credit-card"></i> Payment Details
        </h1>
        <div>
            <a href="{{ route('admin.payments.edit', $payment) }}" class="btn btn-warning btn-sm shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50"></i> Edit Payment
            </a>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Payments
            </a>
        </div>
    </div>

    <div class="row">
        <!-- Payment Summary -->
        <div class="col-lg-4">
            <div class="card shadow summary-card mb-4">
                <div class="card-body">
                    <div class="text-center">
                        <h3 class="font-weight-bold">${{ number_format($payment->net_pay, 2) }}</h3>
                        <p class="mb-1">Net Pay</p>
                        <span class="status-badge status-{{ $payment->status }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Employee Info -->
            <div class="card shadow detail-card mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user"></i> Employee Information
                    </h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($payment->employee->name) }}&background=4e73df&color=fff&size=80"
                             alt="Avatar" class="rounded-circle mb-2">
                        <h5 class="font-weight-bold">{{ $payment->employee->name }}</h5>
                        <p class="text-muted">{{ $payment->employee->email }}</p>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Department:</span>
                        <span class="info-value">{{ $payment->employee->department->name ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Designation:</span>
                        <span class="info-value">{{ $payment->employee->designation->name ?? 'N/A' }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Employee ID:</span>
                        <span class="info-value">{{ $payment->employee->id }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Details -->
        <div class="col-lg-8">
            <!-- Pay Period -->
            <div class="detail-section">
                <h5><i class="fas fa-calendar-alt"></i> Pay Period</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Start Date:</span>
                            <span class="info-value">{{ $payment->pay_period_start ? $payment->pay_period_start->format('M d, Y') : 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">End Date:</span>
                            <span class="info-value">{{ $payment->pay_period_end ? $payment->pay_period_end->format('M d, Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Salary Components -->
            <div class="detail-section">
                <h5><i class="fas fa-money-bill-wave"></i> Salary Components</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Basic Salary:</span>
                            <span class="info-value">${{ number_format($payment->basic_salary, 2) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Allowances:</span>
                            <span class="info-value">${{ number_format($payment->allowances ?? 0, 2) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Overtime Hours:</span>
                            <span class="info-value">{{ $payment->overtime_hours ?? 0 }} hrs</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Overtime Rate:</span>
                            <span class="info-value">${{ number_format($payment->overtime_rate ?? 0, 2) }}/hr</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Overtime Pay:</span>
                            <span class="info-value">${{ number_format($payment->overtime_pay ?? 0, 2) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Bonus:</span>
                            <span class="info-value">${{ number_format($payment->bonus ?? 0, 2) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Gross Pay:</span>
                            <span class="info-value font-weight-bold">${{ number_format($payment->gross_pay ?? 0, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Deductions -->
            <div class="detail-section">
                <h5><i class="fas fa-minus-circle"></i> Deductions & Tax</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Deductions:</span>
                            <span class="info-value text-danger">-${{ number_format($payment->deductions ?? 0, 2) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Tax:</span>
                            <span class="info-value text-danger">-${{ number_format($payment->tax ?? 0, 2) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Total Deductions:</span>
                            <span class="info-value text-danger font-weight-bold">-${{ number_format(($payment->deductions ?? 0) + ($payment->tax ?? 0), 2) }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Net Pay:</span>
                            <span class="info-value font-weight-bold text-success">${{ number_format($payment->net_pay, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Status & Dates -->
            <div class="detail-section">
                <h5><i class="fas fa-info-circle"></i> Payment Information</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Status:</span>
                            <span class="status-badge status-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Pay Date:</span>
                            <span class="info-value">{{ $payment->pay_date ? $payment->pay_date->format('M d, Y') : 'Not Set' }}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <span class="info-label">Created:</span>
                            <span class="info-value">{{ $payment->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Last Updated:</span>
                            <span class="info-value">{{ $payment->updated_at->format('M d, Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow detail-card">
                <div class="card-body text-center">
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.payments.edit', $payment) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Payment
                        </a>
                        <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this payment?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Payment
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
