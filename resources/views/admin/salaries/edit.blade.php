{{-- resources/views/admin/salaries/edit.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Edit Salary Structure - ' . $salary->employee->name)

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet">
<style>
    .edit-header {
        background: linear-gradient(135deg, #f6c23e 0%, #f4b942 100%);
        border-radius: 20px;
        color: white;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(246, 194, 62, 0.3);
    }

    .edit-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 100%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="white" opacity="0.1"/></svg>') repeat;
        animation: float 15s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }

    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 2rem;
        position: relative;
    }

    .form-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #f6c23e, #f4b942);
    }

    .section-card {
        border: 2px solid #e3e6f0;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        background: #f8f9fc;
        position: relative;
        transition: all 0.3s ease;
    }

    .section-card:hover {
        border-color: #f6c23e;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(246, 194, 62, 0.15);
    }

    .section-title {
        color: #5a5c69;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 3px solid #f6c23e;
        position: relative;
    }

    .section-title::before {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, #f6c23e, #f4b942);
    }

    .calculator-panel {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        position: sticky;
        top: 20px;
    }

    .calc-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }

    .calc-row:last-child {
        border-bottom: none;
        font-weight: bold;
        font-size: 1.1rem;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 2px solid #e3e6f0;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-control:focus, .form-select:focus {
        border-color: #f6c23e;
        box-shadow: 0 0 0 0.2rem rgba(246, 194, 62, 0.25);
        transform: translateY(-2px);
    }

    .input-group-text {
        background: linear-gradient(45deg, #f6c23e, #f4b942);
        color: white;
        border: none;
        border-radius: 12px 0 0 12px;
        font-weight: 600;
    }

    .comparison-panel {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        border: 2px solid #e3e6f0;
    }

    .comparison-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        border-bottom: 1px solid #f8f9fa;
    }

    .comparison-item:last-child {
        border-bottom: none;
    }

    .old-value {
        color: #dc3545;
        text-decoration: line-through;
        opacity: 0.7;
    }

    .new-value {
        color: #28a745;
        font-weight: bold;
    }

    .change-indicator {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
        text-align: center;
        margin-top: 0.5rem;
    }

    .change-positive {
        background: linear-gradient(45deg, #d4edda, #c3e6cb);
        color: #155724;
        border: 1px solid #c3e6cb;
    }

    .change-negative {
        background: linear-gradient(45deg, #f8d7da, #f5c6cb);
        color: #721c24;
        border: 1px solid #f5c6cb;
    }

    .change-neutral {
        background: linear-gradient(45deg, #e2e3e5, #d6d8db);
        color: #495057;
        border: 1px solid #d6d8db;
    }

    .template-btn {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        border: 2px solid #e3e6f0;
        background: white;
        color: #5a5c69;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        margin: 0.25rem;
    }

    .template-btn:hover {
        border-color: #f6c23e;
        background: linear-gradient(45deg, #f6c23e, #f4b942);
        color: white;
        transform: translateY(-2px);
    }

    .action-buttons {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 2px solid #e3e6f0;
    }

    .btn-primary {
        background: linear-gradient(45deg, #f6c23e, #f4b942);
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(246, 194, 62, 0.4);
    }

    .btn-secondary {
        background: #6c757d;
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: #5a6268;
        transform: translateY(-3px);
    }

    .validation-panel {
        background: linear-gradient(45deg, #fff3cd, #ffeaa7);
        color: #856404;
        border-radius: 15px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        border: 2px solid #ffeaa7;
        display: none;
    }

    @media (max-width: 768px) {
        .edit-header { padding: 2rem 1rem; text-align: center; }
        .section-card { padding: 1rem; }
        .calculator-panel { position: static; }
        .action-buttons { flex-direction: column; gap: 1rem; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="edit-header">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="mb-3" style="font-size: 3rem; font-weight: 700;">
                    <i class="fas fa-edit me-3"></i>Edit Salary Structure
                </h1>
                <p class="mb-0" style="font-size: 1.2rem; opacity: 0.9;">
                    Modify salary components for {{ $salary->employee->name }}
                </p>
                <div class="mt-3">
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill me-2">
                        <i class="fas fa-user me-1"></i>{{ $salary->employee->name }}
                    </span>
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill me-2">
                        <i class="fas fa-briefcase me-1"></i>{{ $salary->designation->title ?? $salary->designation->name }}
                    </span>
                    <span class="badge bg-light text-dark px-3 py-2 rounded-pill">
                        <i class="fas fa-calendar me-1"></i>{{ $salary->effective_from->format('M d, Y') }}
                    </span>
                </div>
            </div>
            <div class="col-lg-4 text-end">
                <a href="{{ route('admin.salaries.show', $salary) }}" class="btn btn-light btn-lg rounded-pill px-4 me-2">
                    <i class="fas fa-eye me-2"></i>View Details
                </a>
                <a href="{{ route('admin.salaries.index') }}" class="btn btn-outline-light btn-lg rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </a>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.salaries.update', $salary) }}" id="editSalaryForm">
        @csrf
        @method('PUT')
        
        <div class="row">
            <!-- Main Form -->
            <div class="col-lg-8">
                <div class="form-card position-relative">
                    <div class="p-4">
                        <!-- Basic Information -->
                        <div class="section-card">
                            <h4 class="section-title">
                                <i class="fas fa-user me-2"></i>Employee Information
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Employee <span class="text-danger">*</span></label>
                                    <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                                        @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ $employee->id == $salary->employee_id ? 'selected' : '' }}>
                                            {{ $employee->name }} ({{ $employee->phone ?? 'EMP-' . str_pad($employee->id, 4, '0', STR_PAD_LEFT) }})
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('employee_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Designation <span class="text-danger">*</span></label>
                                    <select name="designation_id" class="form-select @error('designation_id') is-invalid @enderror" required>
                                        @foreach($designations as $designation)
                                        <option value="{{ $designation->id }}" {{ $designation->id == $salary->designation_id ? 'selected' : '' }}>
                                            {{ $designation->title ?? $designation->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('designation_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Effective From <span class="text-danger">*</span></label>
                                    <input type="date" name="effective_from" 
                                           class="form-control @error('effective_from') is-invalid @enderror" 
                                           value="{{ old('effective_from', $salary->effective_from->format('Y-m-d')) }}" required>
                                    @error('effective_from')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Status</label>
                                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="active" {{ $salary->status == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="inactive" {{ $salary->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Basic Salary -->
                        <div class="section-card">
                            <h4 class="section-title">
                                <i class="fas fa-rupee-sign me-2"></i>Basic Salary & Allowances
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-medium">Basic Salary <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="basic_salary" 
                                               class="form-control salary-input @error('basic_salary') is-invalid @enderror" 
                                               step="0.01" min="0" value="{{ old('basic_salary', $salary->basic_salary) }}" required>
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->basic_salary, 0) }}</small>
                                    @error('basic_salary')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-medium">Quick Templates</label>
                                    <div class="d-flex flex-wrap">
                                        <button type="button" class="template-btn" onclick="applyBasicSalaryTemplate(25000)">25K</button>
                                        <button type="button" class="template-btn" onclick="applyBasicSalaryTemplate(35000)">35K</button>
                                        <button type="button" class="template-btn" onclick="applyBasicSalaryTemplate(50000)">50K</button>
                                        <button type="button" class="template-btn" onclick="applyBasicSalaryTemplate(75000)">75K</button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">House Rent Allowance (HRA)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="hra" 
                                               class="form-control allowance-input" 
                                               step="0.01" min="0" value="{{ old('hra', $salary->hra) }}">
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->hra, 0) }}</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Transport Allowance</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="transport_allowance" 
                                               class="form-control allowance-input" 
                                               step="0.01" min="0" value="{{ old('transport_allowance', $salary->transport_allowance) }}">
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->transport_allowance, 0) }}</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Medical Allowance</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="medical_allowance" 
                                               class="form-control allowance-input" 
                                               step="0.01" min="0" value="{{ old('medical_allowance', $salary->medical_allowance) }}">
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->medical_allowance, 0) }}</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Special Allowance (Bonus)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="special_allowance" 
                                               class="form-control allowance-input" 
                                               step="0.01" min="0" value="{{ old('special_allowance', $salary->special_allowance) }}">
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->special_allowance, 0) }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Deductions -->
                        <div class="section-card">
                            <h4 class="section-title">
                                <i class="fas fa-minus me-2"></i>Deductions
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Provident Fund (PF)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="provident_fund" 
                                               class="form-control deduction-input" 
                                               step="0.01" min="0" value="{{ old('provident_fund', $salary->provident_fund) }}">
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->provident_fund, 0) }}</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Professional Tax</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="professional_tax" 
                                               class="form-control deduction-input" 
                                               step="0.01" min="0" value="{{ old('professional_tax', $salary->professional_tax) }}">
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->professional_tax, 0) }}</small>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Income Tax</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="income_tax" 
                                               class="form-control deduction-input" 
                                               step="0.01" min="0" value="{{ old('income_tax', $salary->income_tax) }}">
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->income_tax, 0) }}</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Other Deductions</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="other_deductions" 
                                               class="form-control deduction-input" 
                                               step="0.01" min="0" value="{{ old('other_deductions', $salary->other_deductions) }}">
                                    </div>
                                    <small class="text-muted">Current: TK{{ number_format($salary->other_deductions, 0) }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <div>
                                <a href="{{ route('admin.salaries.show', $salary) }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-primary me-2" onclick="previewChanges()">
                                    <i class="fas fa-eye me-2"></i>Preview Changes
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Update Salary Structure
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Real-time Calculator -->
                <div class="calculator-panel">
                    <h5 class="mb-3">
                        <i class="fas fa-calculator me-2"></i>Updated Salary Calculator
                    </h5>
                    
                    <div class="calc-row">
                        <span>Basic Salary:</span>
                        <span id="display-basic">TK{{ number_format($salary->basic_salary, 0) }}</span>
                    </div>
                    
                    <div class="calc-row">
                        <span>Total Allowances:</span>
                        <span id="display-allowances" class="text-success">TK{{ number_format($salary->total_allowances, 0) }}</span>
                    </div>
                    
                    <div class="calc-row">
                        <span><strong>Gross Salary:</strong></span>
                        <span id="display-gross"><strong>TK{{ number_format($salary->gross_salary, 0) }}</strong></span>
                    </div>
                    
                    <div class="calc-row">
                        <span>Total Deductions:</span>
                        <span id="display-deductions" class="text-danger">TK{{ number_format($salary->total_deductions, 0) }}</span>
                    </div>
                    
                    <div class="calc-row">
                        <span><strong>Net Salary:</strong></span>
                        <span id="display-net"><strong>TK{{ number_format($salary->net_salary, 0) }}</strong></span>
                    </div>
                </div>

                <!-- Comparison Panel -->
                <div class="comparison-panel">
                    <h6 class="mb-3">
                        <i class="fas fa-balance-scale me-2"></i>Before vs After Comparison
                    </h6>
                    
                    <div class="comparison-item">
                        <span>Basic Salary</span>
                        <div>
                            <span class="old-value">TK{{ number_format($salary->basic_salary, 0) }}</span>
                            →
                            <span class="new-value" id="new-basic">TK{{ number_format($salary->basic_salary, 0) }}</span>
                        </div>
                    </div>
                    
                    <div class="comparison-item">
                        <span>Net Salary</span>
                        <div>
                            <span class="old-value">TK{{ number_format($salary->net_salary, 0) }}</span>
                            →
                            <span class="new-value" id="new-net">TK{{ number_format($salary->net_salary, 0) }}</span>
                        </div>
                    </div>
                    
                    <div class="text-center mt-3">
                        <div class="change-indicator change-neutral" id="change-indicator">
                            <i class="fas fa-equals me-1"></i>No Change Yet
                        </div>
                    </div>
                </div>

                <!-- Quick Templates -->
                <div class="comparison-panel">
                    <h6 class="mb-3">
                        <i class="fas fa-magic me-2"></i>Quick Salary Templates
                    </h6>
                    
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="applyTemplate('increment_5')">
                            <i class="fas fa-arrow-up me-1"></i>5% Salary Increment
                        </button>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="applyTemplate('increment_10')">
                            <i class="fas fa-arrow-up me-1"></i>10% Salary Increment
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTemplate('market_adjustment')">
                            <i class="fas fa-chart-line me-1"></i>Market Adjustment (8%)
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="resetToOriginal()">
                            <i class="fas fa-undo me-1"></i>Reset to Original
                        </button>
                    </div>
                </div>

                <!-- Validation Messages -->
                <div class="validation-panel" id="validationPanel">
                    <h6 class="mb-3 text-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>Validation Warnings
                    </h6>
                    <div id="validationMessages"></div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-4 border-0 shadow-lg">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>Preview Salary Changes
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <!-- Preview content will be loaded here -->
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary rounded-pill px-4" onclick="submitForm()">
                    <i class="fas fa-save me-2"></i>Save Changes
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
<script>
// Store original values
const originalSalary = {
    basic_salary: {{ $salary->basic_salary }},
    hra: {{ $salary->hra }},
    transport_allowance: {{ $salary->transport_allowance }},
    medical_allowance: {{ $salary->medical_allowance }},
    special_allowance: {{ $salary->special_allowance }},
    provident_fund: {{ $salary->provident_fund }},
    professional_tax: {{ $salary->professional_tax }},
    income_tax: {{ $salary->income_tax }},
    other_deductions: {{ $salary->other_deductions }},
    net_salary: {{ $salary->net_salary }}
};

$(document).ready(function() {
    // Initialize Select2
    $('.form-select').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });

    // Real-time calculation
    $('.salary-input, .allowance-input, .deduction-input').on('input', function() {
        updateCalculation();
        updateComparison();
        validateSalary();
    });

    // Initial calculation
    updateCalculation();
});

function updateCalculation() {
    const basic = parseFloat($('input[name="basic_salary"]').val()) || 0;
    const hra = parseFloat($('input[name="hra"]').val()) || 0;
    const transport = parseFloat($('input[name="transport_allowance"]').val()) || 0;
    const medical = parseFloat($('input[name="medical_allowance"]').val()) || 0;
    const special = parseFloat($('input[name="special_allowance"]').val()) || 0;
    
    const pf = parseFloat($('input[name="provident_fund"]').val()) || 0;
    const pt = parseFloat($('input[name="professional_tax"]').val()) || 0;
    const it = parseFloat($('input[name="income_tax"]').val()) || 0;
    const other = parseFloat($('input[name="other_deductions"]').val()) || 0;
    
    const totalAllowances = hra + transport + medical + special;
    const grossSalary = basic + totalAllowances;
    const totalDeductions = pf + pt + it + other;
    const netSalary = grossSalary - totalDeductions;
    
    $('#display-basic').text('TK' + basic.toLocaleString());
    $('#display-allowances').text('TK' + totalAllowances.toLocaleString());
    $('#display-gross').text('TK' + grossSalary.toLocaleString());
    $('#display-deductions').text('TK' + totalDeductions.toLocaleString());
    $('#display-net').text('TK' + netSalary.toLocaleString());
}

function updateComparison() {
    const newBasic = parseFloat($('input[name="basic_salary"]').val()) || 0;
    const newNet = calculateNetSalary();
    
    $('#new-basic').text('TK' + newBasic.toLocaleString());
    $('#new-net').text('TK' + newNet.toLocaleString());
    
    const netChange = newNet - originalSalary.net_salary;
    const changePercentage = ((netChange / originalSalary.net_salary) * 100).toFixed(1);
    
    const indicator = $('#change-indicator');
    if (netChange > 0) {
        indicator.removeClass('change-negative change-neutral')
                .addClass('change-positive')
                .html(`<i class="fas fa-arrow-up me-1"></i>+TK${netChange.toLocaleString()} (+${changePercentage}%)`);
    } else if (netChange < 0) {
        indicator.removeClass('change-positive change-neutral')
                .addClass('change-negative')
                .html(`<i class="fas fa-arrow-down me-1"></i>TK${Math.abs(netChange).toLocaleString()} (${changePercentage}%)`);
    } else {
        indicator.removeClass('change-positive change-negative')
                .addClass('change-neutral')
                .html(`<i class="fas fa-equals me-1"></i>No Change`);
    }
}

function calculateNetSalary() {
    const basic = parseFloat($('input[name="basic_salary"]').val()) || 0;
    const allowances = (parseFloat($('input[name="hra"]').val()) || 0) +
                      (parseFloat($('input[name="transport_allowance"]').val()) || 0) +
                      (parseFloat($('input[name="medical_allowance"]').val()) || 0) +
                      (parseFloat($('input[name="special_allowance"]').val()) || 0);
    const deductions = (parseFloat($('input[name="provident_fund"]').val()) || 0) +
                      (parseFloat($('input[name="professional_tax"]').val()) || 0) +
                      (parseFloat($('input[name="income_tax"]').val()) || 0) +
                      (parseFloat($('input[name="other_deductions"]').val()) || 0);
    
    return basic + allowances - deductions;
}

function validateSalary() {
    const warnings = [];
    const basic = parseFloat($('input[name="basic_salary"]').val()) || 0;
    const netSalary = calculateNetSalary();
    
    if (netSalary <= 0) {
        warnings.push('Net salary cannot be zero or negative');
    }
    
    if (basic <= 0) {
        warnings.push('Basic salary must be greater than zero');
    }
    
    const hra = parseFloat($('input[name="hra"]').val()) || 0;
    if (hra > basic) {
        warnings.push('HRA should not exceed basic salary');
    }
    
    if (warnings.length > 0) {
        $('#validationPanel').show();
        $('#validationMessages').html(warnings.map(w => `<div class="alert alert-warning py-2 mb-2 border-0">${w}</div>`).join(''));
    } else {
        $('#validationPanel').hide();
    }
}

function applyTemplate(type) {
    switch(type) {
        case 'increment_5':
            applyPercentageIncrease(5);
            break;
        case 'increment_10':
            applyPercentageIncrease(10);
            break;
        case 'market_adjustment':
            applyMarketAdjustment();
            break;
    }
    
    updateCalculation();
    updateComparison();
    validateSalary();
}

function applyPercentageIncrease(percentage) {
    const newBasic = originalSalary.basic_salary * (1 + percentage / 100);
    $('input[name="basic_salary"]').val(newBasic.toFixed(0));
    
    // Adjust allowances proportionally
    const hraIncrease = originalSalary.hra * (1 + percentage / 100);
    $('input[name="hra"]').val(hraIncrease.toFixed(0));
    
    const specialIncrease = originalSalary.special_allowance * (1 + percentage / 100);
    $('input[name="special_allowance"]').val(specialIncrease.toFixed(0));
    
    // Adjust PF proportionally
    const pfIncrease = originalSalary.provident_fund * (1 + percentage / 100);
    $('input[name="provident_fund"]').val(pfIncrease.toFixed(0));
}

function applyMarketAdjustment() {
    const newBasic = originalSalary.basic_salary * 1.08; // 8% increase
    $('input[name="basic_salary"]').val(newBasic.toFixed(0));
    
    // Adjust HRA to 40% of new basic
    $('input[name="hra"]').val((newBasic * 0.4).toFixed(0));
    
    // Adjust PF to 10% of new basic
    $('input[name="provident_fund"]').val((newBasic * 0.10).toFixed(0));
    
    // Keep transport and medical as is or adjust to limits
    $('input[name="transport_allowance"]').val(Math.min(3000, newBasic * 0.10).toFixed(0));
    $('input[name="medical_allowance"]').val(Math.min(2500, newBasic * 0.08).toFixed(0));
}

function applyBasicSalaryTemplate(amount) {
    $('input[name="basic_salary"]').val(amount);
    
    // Auto-calculate standard allowances
    $('input[name="hra"]').val(Math.round(amount * 0.40));
    $('input[name="transport_allowance"]').val(Math.min(3000, Math.round(amount * 0.10)));
    $('input[name="medical_allowance"]').val(Math.min(2500, Math.round(amount * 0.08)));
    $('input[name="provident_fund"]').val(Math.round(amount * 0.10));
    
    updateCalculation();
    updateComparison();
    validateSalary();
}

function resetToOriginal() {
    $('input[name="basic_salary"]').val(originalSalary.basic_salary);
    $('input[name="hra"]').val(originalSalary.hra);
    $('input[name="transport_allowance"]').val(originalSalary.transport_allowance);
    $('input[name="medical_allowance"]').val(originalSalary.medical_allowance);
    $('input[name="special_allowance"]').val(originalSalary.special_allowance);
    $('input[name="provident_fund"]').val(originalSalary.provident_fund);
    $('input[name="professional_tax"]').val(originalSalary.professional_tax);
    $('input[name="income_tax"]').val(originalSalary.income_tax);
    $('input[name="other_deductions"]').val(originalSalary.other_deductions);
    
    updateCalculation();
    updateComparison();
    validateSalary();
}

function previewChanges() {
    const previewData = {
        employee: '{{ $salary->employee->name }}',
        designation: '{{ $salary->designation->title ?? $salary->designation->name }}',
        old_basic: originalSalary.basic_salary,
        new_basic: parseFloat($('input[name="basic_salary"]').val()) || 0,
        old_net: originalSalary.net_salary,
        new_net: calculateNetSalary(),
        effective_from: $('input[name="effective_from"]').val()
    };
    
    const change = previewData.new_net - previewData.old_net;
    const changePercent = ((change / previewData.old_net) * 100).toFixed(1);
    
    $('#previewContent').html(`
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary mb-3">Employee Details</h6>
                <table class="table table-sm table-borderless">
                    <tr><td><strong>Name:</strong></td><td>${previewData.employee}</td></tr>
                    <tr><td><strong>Designation:</strong></td><td>${previewData.designation}</td></tr>
                    <tr><td><strong>Effective From:</strong></td><td>${previewData.effective_from}</td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-success mb-3">Salary Changes</h6>
                <table class="table table-sm table-borderless">
                    <tr><td><strong>Basic Salary:</strong></td><td>TK${previewData.old_basic.toLocaleString()} → TK${previewData.new_basic.toLocaleString()}</td></tr>
                    <tr><td><strong>Net Salary:</strong></td><td>TK${previewData.old_net.toLocaleString()} → TK${previewData.new_net.toLocaleString()}</td></tr>
                    <tr><td><strong>Change:</strong></td><td><span class="${change >= 0 ? 'text-success' : 'text-danger'}">
                        ${change >= 0 ? '+' : ''}TK${change.toLocaleString()} (${changePercent}%)
                    </span></td></tr>
                </table>
            </div>
        </div>
        <div class="alert alert-info mt-3">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Note:</strong> This preview shows the changes that will be applied. Review carefully before saving.
        </div>
    `);
    
    $('#previewModal').modal('show');
}

function submitForm() {
    if (calculateNetSalary() <= 0) {
        alert('Net salary cannot be zero or negative. Please adjust the values.');
        return;
    }
    
    $('#editSalaryForm').submit();
}

// Form validation before submission
$('#editSalaryForm').on('submit', function(e) {
    if (calculateNetSalary() <= 0) {
        e.preventDefault();
        alert('Net salary cannot be zero or negative. Please adjust the values.');
        return false;
    }
    
    return true;
});

function showNotification(message, type = 'info') {
    const notification = $(`
        <div class="alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px; border-radius: 10px;">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `);
    
    $('body').append(notification);
    
    setTimeout(() => {
        notification.alert('close');
    }, 5000);
}
</script>
@endpush