@extends('admin.layouts.admin')

@section('title', 'Edit Payroll')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Edit Payroll</h3>
                    <a href="{{ route('admin.payrolls.index') }}" class="btn btn-secondary float-end">
                        <i class="fas fa-arrow-left"></i> Back to List
                    </a>
                </div>

                <form method="POST" action="{{ route('admin.payrolls.update', $payroll) }}">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Employee</label>
                                    <input type="text" class="form-control" value="{{ $payroll->employee->name }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Pay Period</label>
                                    <input type="text" class="form-control" value="{{ $payroll->formatted_pay_period }}" readonly>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="overtime_hours" class="form-label">Overtime Hours</label>
                                    <input type="number" name="overtime_hours" id="overtime_hours" 
                                           class="form-control @error('overtime_hours') is-invalid @enderror" 
                                           value="{{ old('overtime_hours', $payroll->overtime_hours) }}" step="0.5" min="0">
                                    @error('overtime_hours')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="bonus" class="form-label">Bonus</label>
                                    <input type="number" name="bonus" id="bonus" 
                                           class="form-control @error('bonus') is-invalid @enderror" 
                                           value="{{ old('bonus', $payroll->bonus) }}" step="0.01" min="0">
                                    @error('bonus')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="allowances" class="form-label">Additional Allowances</label>
                                    <input type="number" name="allowances" id="allowances" 
                                           class="form-control @error('allowances') is-invalid @enderror" 
                                           value="{{ old('allowances', $payroll->allowances) }}" step="0.01" min="0">
                                    @error('allowances')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-3">
                                    <label for="deductions" class="form-label">Additional Deductions</label>
                                    <input type="number" name="deductions" id="deductions" 
                                           class="form-control @error('deductions') is-invalid @enderror" 
                                           value="{{ old('deductions', $payroll->deductions) }}" step="0.01" min="0">
                                    @error('deductions')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="draft" {{ old('status', $payroll->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="processed" {{ old('status', $payroll->status) == 'processed' ? 'selected' : '' }}>Processed</option>
                                        <option value="paid" {{ old('status', $payroll->status) == 'paid' ? 'selected' : '' }}>Paid</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info">
                                    <h6>Current Calculation:</h6>
                                    <p class="mb-1">Gross Pay: ${{ number_format($payroll->gross_pay, 2) }}</p>
                                    <p class="mb-1">Tax: ${{ number_format($payroll->tax, 2) }}</p>
                                    <p class="mb-0"><strong>Net Pay: ${{ number_format($payroll->net_pay, 2) }}</strong></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Payroll
                        </button>
                        <a href="{{ route('admin.payrolls.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection