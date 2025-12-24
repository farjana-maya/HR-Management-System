@extends('admin.layouts.admin')

@section('title', 'Create Payroll')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Create New Payroll</h3>
                    <a href="{{ route('admin.payrolls.index') }}" class="btn btn-secondary float-end">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>

                <form method="POST" action="{{ route('admin.payrolls.store') }}">
                    @csrf
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="employee_id" class="form-label">Employee *</label>
                                    <select name="employee_id" id="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                                        <option value="">Select Employee</option>
                                        @foreach($employees as $employee)
                                            <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}
                                                data-basic-salary="{{ $employee->currentSalaryStructure->basic_salary ?? 0 }}"
                                                data-allowances="{{ $employee->currentSalaryStructure->total_allowances ?? 0 }}"
                                                data-deductions="{{ $employee->currentSalaryStructure->total_deductions ?? 0 }}">
                                                {{ $employee->name }} - {{ $employee->department->name ?? 'N/A' }}
                                                @if($employee->currentSalaryStructure)
                                                    (Basic: ${{ number_format($employee->currentSalaryStructure->basic_salary, 2) }})
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('employee_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="pay_period_start" class="form-label">Pay Period Start *</label>
                                    <input type="date" name="pay_period_start" id="pay_period_start" 
                                           class="form-control @error('pay_period_start') is-invalid @enderror" 
                                           value="{{ old('pay_period_start', date('Y-m-01')) }}" required>
                                    @error('pay_period_start')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="pay_period_end" class="form-label">Pay Period End *</label>
                                    <input type="date" name="pay_period_end" id="pay_period_end" 
                                           class="form-control @error('pay_period_end') is-invalid @enderror" 
                                           value="{{ old('pay_period_end', date('Y-m-t')) }}" required>
                                    @error('pay_period_end')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Salary Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="basic_salary" class="form-label">Basic Salary</label>
                                            <input type="number" name="basic_salary" id="basic_salary" 
                                                   class="form-control" step="0.01" readonly>
                                            <small class="text-muted">Auto-filled from employee's salary structure</small>
                                        </div>

                                        <div class="mb-3">
                                            <label for="overtime_hours" class="form-label">Overtime Hours</label>
                                            <input type="number" name="overtime_hours" id="overtime_hours" 
                                                   class="form-control @error('overtime_hours') is-invalid @enderror" 
                                                   value="{{ old('overtime_hours', 0) }}" step="0.5" min="0">
                                            @error('overtime_hours')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="bonus" class="form-label">Bonus</label>
                                            <input type="number" name="bonus" id="bonus" 
                                                   class="form-control @error('bonus') is-invalid @enderror" 
                                                   value="{{ old('bonus', 0) }}" step="0.01" min="0">
                                            @error('bonus')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Allowances & Deductions</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="allowances" class="form-label">Additional Allowances</label>
                                            <input type="number" name="allowances" id="allowances" 
                                                   class="form-control @error('allowances') is-invalid @enderror" 
                                                   value="{{ old('allowances', 0) }}" step="0.01" min="0">
                                            <small class="text-muted">Base allowances will be auto-added</small>
                                            @error('allowances')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-3">
                                            <label for="deductions" class="form-label">Additional Deductions</label>
                                            <input type="number" name="deductions" id="deductions" 
                                                   class="form-control @error('deductions') is-invalid @enderror" 
                                                   value="{{ old('deductions', 0) }}" step="0.01" min="0">
                                            <small class="text-muted">Base deductions will be auto-added</small>
                                            @error('deductions')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="alert alert-info">
                                            <h6>Calculation Preview:</h6>
                                            <div id="calculation-preview">
                                                <p class="mb-1">Gross Pay: $<span id="preview-gross">0.00</span></p>
                                                <p class="mb-1">Tax (5%): $<span id="preview-tax">0.00</span></p>
                                                <p class="mb-0"><strong>Net Pay: $<span id="preview-net">0.00</span></strong></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Create Payroll
                        </button>
                        <a href="{{ route('admin.payrolls.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const employeeSelect = document.getElementById('employee_id');
    const basicSalaryInput = document.getElementById('basic_salary');
    const overtimeHoursInput = document.getElementById('overtime_hours');
    const bonusInput = document.getElementById('bonus');
    const allowancesInput = document.getElementById('allowances');
    const deductionsInput = document.getElementById('deductions');

    function updateCalculation() {
        const selectedOption = employeeSelect.options[employeeSelect.selectedIndex];
        const basicSalary = parseFloat(selectedOption.dataset.basicSalary || 0);
        const baseAllowances = parseFloat(selectedOption.dataset.allowances || 0);
        const baseDeductions = parseFloat(selectedOption.dataset.deductions || 0);
        
        const overtimeHours = parseFloat(overtimeHoursInput.value || 0);
        const overtimeRate = basicSalary / 160; // Assuming 160 working hours per month
        const overtimePay = overtimeHours * overtimeRate;
        
        const bonus = parseFloat(bonusInput.value || 0);
        const additionalAllowances = parseFloat(allowancesInput.value || 0);
        const additionalDeductions = parseFloat(deductionsInput.value || 0);
        
        const grossPay = basicSalary + overtimePay + bonus + baseAllowances + additionalAllowances;
        const tax = grossPay * 0.05; // 5% tax
        const totalDeductions = baseDeductions + additionalDeductions + tax;
        const netPay = grossPay - totalDeductions;
        
        document.getElementById('preview-gross').textContent = grossPay.toFixed(2);
        document.getElementById('preview-tax').textContent = tax.toFixed(2);
        document.getElementById('preview-net').textContent = netPay.toFixed(2);
    }

    employeeSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const basicSalary = selectedOption.dataset.basicSalary || 0;
        basicSalaryInput.value = basicSalary;
        updateCalculation();
    });

    [overtimeHoursInput, bonusInput, allowancesInput, deductionsInput].forEach(input => {
        input.addEventListener('input', updateCalculation);
    });

    // Initial calculation
    if (employeeSelect.value) {
        updateCalculation();
    }
});
</script>
@endpush
@endsection