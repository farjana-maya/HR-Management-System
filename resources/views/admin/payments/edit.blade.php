@extends('admin.layouts.admin')

@section('title', 'Edit Payment')

@push('styles')
<style>
    .form-card {
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }
    .form-section {
        background: #f8f9fc;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    .form-section h5 {
        color: #4e73df;
        margin-bottom: 1rem;
        border-bottom: 2px solid #4e73df;
        padding-bottom: 0.5rem;
    }
    .required-field::after {
        content: " *";
        color: #dc3545;
    }
    .calculation-field {
        background-color: #e9ecef;
        font-weight: bold;
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit"></i> Edit Payment
        </h1>
        <div>
            <a href="{{ route('admin.payments.show', $payment) }}" class="btn btn-info btn-sm shadow-sm">
                <i class="fas fa-eye fa-sm text-white-50"></i> View Payment
            </a>
            <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Payments
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow form-card">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-credit-card"></i> Edit Payment Details
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.payments.update', $payment) }}" method="POST" id="paymentForm">
                        @csrf
                        @method('PUT')

                        <!-- Employee Selection -->
                        <div class="form-section">
                            <h5><i class="fas fa-user"></i> Employee Information</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="employee_id" class="form-label required-field">Employee</label>
                                        <select name="employee_id" id="employee_id" class="form-control @error('employee_id') is-invalid @enderror" required>
                                            <option value="">Select Employee</option>
                                            @foreach($employees as $employee)
                                                <option value="{{ $employee->id }}" {{ old('employee_id', $payment->employee_id) == $employee->id ? 'selected' : '' }}>
                                                    {{ $employee->name }} - {{ $employee->department->name ?? 'No Department' }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('employee_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pay Period -->
                        <div class="form-section">
                            <h5><i class="fas fa-calendar-alt"></i> Pay Period</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="pay_period_start" class="form-label required-field">Pay Period Start</label>
                                        <input type="date" name="pay_period_start" id="pay_period_start"
                                               class="form-control @error('pay_period_start') is-invalid @enderror"
                                               value="{{ old('pay_period_start', $payment->pay_period_start ? $payment->pay_period_start->format('Y-m-d') : '') }}" required>
                                        @error('pay_period_start')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="pay_period_end" class="form-label required-field">Pay Period End</label>
                                        <input type="date" name="pay_period_end" id="pay_period_end"
                                               class="form-control @error('pay_period_end') is-invalid @enderror"
                                               value="{{ old('pay_period_end', $payment->pay_period_end ? $payment->pay_period_end->format('Y-m-d') : '') }}" required>
                                        @error('pay_period_end')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Salary Components -->
                        <div class="form-section">
                            <h5><i class="fas fa-money-bill-wave"></i> Salary Components</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="basic_salary" class="form-label required-field">Basic Salary</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" name="basic_salary" id="basic_salary" step="0.01" min="0"
                                                   class="form-control calculation-field @error('basic_salary') is-invalid @enderror"
                                                   value="{{ old('basic_salary', $payment->basic_salary) }}" required>
                                        </div>
                                        @error('basic_salary')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="allowances" class="form-label">Allowances</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" name="allowances" id="allowances" step="0.01" min="0"
                                                   class="form-control calculation-field @error('allowances') is-invalid @enderror"
                                                   value="{{ old('allowances', $payment->allowances ?? 0) }}">
                                        </div>
                                        @error('allowances')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Overtime -->
                        <div class="form-section">
                            <h5><i class="fas fa-clock"></i> Overtime</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="overtime_hours" class="form-label">Overtime Hours</label>
                                        <input type="number" name="overtime_hours" id="overtime_hours" step="0.5" min="0"
                                               class="form-control @error('overtime_hours') is-invalid @enderror"
                                               value="{{ old('overtime_hours', $payment->overtime_hours ?? 0) }}">
                                        @error('overtime_hours')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="overtime_rate" class="form-label">Overtime Rate per Hour</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" name="overtime_rate" id="overtime_rate" step="0.01" min="0"
                                                   class="form-control @error('overtime_rate') is-invalid @enderror"
                                                   value="{{ old('overtime_rate', $payment->overtime_rate ?? 0) }}">
                                        </div>
                                        @error('overtime_rate')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Overtime Pay (Calculated)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="text" id="overtime_pay_display" class="form-control" readonly value="$0.00">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Compensation -->
                        <div class="form-section">
                            <h5><i class="fas fa-gift"></i> Additional Compensation</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="bonus" class="form-label">Bonus</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" name="bonus" id="bonus" step="0.01" min="0"
                                                   class="form-control calculation-field @error('bonus') is-invalid @enderror"
                                                   value="{{ old('bonus', $payment->bonus ?? 0) }}">
                                        </div>
                                        @error('bonus')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Deductions -->
                        <div class="form-section">
                            <h5><i class="fas fa-minus-circle"></i> Deductions</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="deductions" class="form-label">Deductions</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" name="deductions" id="deductions" step="0.01" min="0"
                                                   class="form-control calculation-field @error('deductions') is-invalid @enderror"
                                                   value="{{ old('deductions', $payment->deductions ?? 0) }}">
                                        </div>
                                        @error('deductions')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="tax" class="form-label">Tax</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="number" name="tax" id="tax" step="0.01" min="0"
                                                   class="form-control calculation-field @error('tax') is-invalid @enderror"
                                                   value="{{ old('tax', $payment->tax ?? 0) }}">
                                        </div>
                                        @error('tax')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Summary -->
                        <div class="form-section">
                            <h5><i class="fas fa-calculator"></i> Payment Summary</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Gross Pay (Calculated)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="text" id="gross_pay_display" class="form-control bg-light font-weight-bold" readonly value="$0.00">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label class="form-label">Net Pay (Calculated)</label>
                                        <div class="input-group">
                                            <span class="input-group-text">$</span>
                                            <input type="text" id="net_pay_display" class="form-control bg-success text-white font-weight-bold" readonly value="$0.00">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Status -->
                        <div class="form-section">
                            <h5><i class="fas fa-info-circle"></i> Payment Status</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="status" class="form-label required-field">Status</label>
                                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                            <option value="pending" {{ old('status', $payment->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="processed" {{ old('status', $payment->status) == 'processed' ? 'selected' : '' }}>Processed</option>
                                            <option value="paid" {{ old('status', $payment->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="pay_date" class="form-label">Pay Date</label>
                                        <input type="date" name="pay_date" id="pay_date"
                                               class="form-control @error('pay_date') is-invalid @enderror"
                                               value="{{ old('pay_date', $payment->pay_date ? $payment->pay_date->format('Y-m-d') : '') }}">
                                        @error('pay_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-group text-end">
                            <button type="button" class="btn btn-secondary me-2" onclick="calculatePayment()">
                                <i class="fas fa-calculator"></i> Calculate
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Calculate payment on input change
    $('#basic_salary, #allowances, #overtime_hours, #overtime_rate, #bonus, #deductions, #tax').on('input', function() {
        calculatePayment();
    });

    // Date validation
    $('#pay_period_start, #pay_period_end').change(function() {
        var startDate = $('#pay_period_start').val();
        var endDate = $('#pay_period_end').val();

        if (startDate && endDate && startDate > endDate) {
            alert('Pay period start date cannot be after end date');
            $(this).val('');
        }
    });

    $('#pay_date').change(function() {
        var payDate = $(this).val();
        var endDate = $('#pay_period_end').val();

        if (payDate && endDate && payDate < endDate) {
            alert('Pay date should be on or after the pay period end date');
            $(this).val('');
        }
    });

    // Calculate on page load
    calculatePayment();
});

function calculatePayment() {
    var basicSalary = parseFloat($('#basic_salary').val()) || 0;
    var allowances = parseFloat($('#allowances').val()) || 0;
    var overtimeHours = parseFloat($('#overtime_hours').val()) || 0;
    var overtimeRate = parseFloat($('#overtime_rate').val()) || 0;
    var bonus = parseFloat($('#bonus').val()) || 0;
    var deductions = parseFloat($('#deductions').val()) || 0;
    var tax = parseFloat($('#tax').val()) || 0;

    var overtimePay = overtimeHours * overtimeRate;
    var grossPay = basicSalary + allowances + overtimePay + bonus;
    var netPay = grossPay - deductions - tax;

    $('#overtime_pay_display').val('$' + overtimePay.toFixed(2));
    $('#gross_pay_display').val('$' + grossPay.toFixed(2));
    $('#net_pay_display').val('$' + netPay.toFixed(2));
}
</script>
@endpush
