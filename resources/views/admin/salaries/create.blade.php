{{-- resources/views/admin/salaries/create.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Add New Salary Structure')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet">
<style>
    .form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .form-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 3rem 2rem;
        position: relative;
        overflow: hidden;
    }

    .form-header::before {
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
        border-color: #667eea;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.15);
    }
    
    .section-title {
        color: #5a5c69;
        font-size: 1.2rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 3px solid #667eea;
        position: relative;
    }

    .section-title::before {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, #667eea, #764ba2);
    }
    
    .input-group-text {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        border: none;
        font-weight: 600;
        border-radius: 12px 0 0 12px;
    }
    
    .salary-calculator {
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
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        transform: translateY(-2px);
    }
    
    .calculator-section {
        position: sticky;
        top: 20px;
    }

    .template-card {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        margin-top: 1.5rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border: 2px solid #e3e6f0;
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
        border-color: #667eea;
        background: linear-gradient(45deg, #667eea, #764ba2);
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
        background: linear-gradient(45deg, #667eea, #764ba2);
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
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

    @media (max-width: 768px) {
        .form-header { padding: 2rem 1rem; text-align: center; }
        .section-card { padding: 1rem; }
        .calculator-section { position: static; }
        .action-buttons { flex-direction: column; gap: 1rem; }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="form-card">
        <div class="form-header">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="mb-3" style="font-size: 3rem; font-weight: 700;">
                        <i class="fas fa-plus-circle me-3"></i>Add New Salary Structure
                    </h1>
                    <p class="mb-0" style="font-size: 1.2rem; opacity: 0.9;">
                        Create a comprehensive salary structure with automatic bonus and tax calculations
                    </p>
                </div>
                <div class="col-lg-4 text-end">
                    <a href="{{ route('admin.salaries.index') }}" class="btn btn-light btn-lg rounded-pill px-4">
                        <i class="fas fa-arrow-left me-2"></i>Back to Salaries
                    </a>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.salaries.store') }}" id="salaryForm">
            @csrf
            <div class="row">
                <!-- Left Column - Form Fields -->
                <div class="col-lg-8">
                    <div class="p-4">
                        
                        <!-- Basic Information -->
                        <div class="section-card">
                            <h4 class="section-title">
                                <i class="fas fa-user me-2"></i>Employee Information
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Select Employee <span class="text-danger">*</span></label>
                                    <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                                        <option value="">Choose Employee...</option>
                                        @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }} ({{ $employee->phone }})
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
                                        <option value="">Select Designation...</option>
                                        @foreach($designations as $designation)
                                        <option value="{{ $designation->id }}" {{ old('designation_id') == $designation->id ? 'selected' : '' }}>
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
                                    <input type="date" name="effective_from" class="form-control @error('effective_from') is-invalid @enderror" 
                                           value="{{ old('effective_from', date('Y-m-d')) }}" required>
                                    @error('effective_from')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Basic Salary -->
                        <div class="section-card">
                            <h4 class="section-title">
                                <i class="fas fa-rupee-sign me-2"></i>Basic Salary
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-8 mb-3">
                                    <label class="form-label fw-medium">Basic Salary <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="basic_salary" class="form-control salary-input @error('basic_salary') is-invalid @enderror" 
                                               step="0.01" min="0" value="{{ old('basic_salary') }}" required 
                                               placeholder="Enter basic salary amount">
                                    </div>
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
                        </div>

                        <!-- Allowances -->
                        <div class="section-card">
                            <h4 class="section-title">
                                <i class="fas fa-plus me-2"></i>Allowances
                            </h4>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">House Rent Allowance (HRA)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="hra" class="form-control allowance-input" 
                                               step="0.01" min="0" value="{{ old('hra', 0) }}" 
                                               placeholder="Auto-calculated at 40%">
                                    </div>
                                    <small class="text-muted">Recommended: 40% of basic salary</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Transport Allowance</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="transport_allowance" class="form-control allowance-input" 
                                               step="0.01" min="0" value="{{ old('transport_allowance', 0) }}" 
                                               placeholder="Max TK3,000">
                                    </div>
                                    <small class="text-muted">10% of basic or max TK3,000</small>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Medical Allowance</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="medical_allowance" class="form-control allowance-input" 
                                               step="0.01" min="0" value="{{ old('medical_allowance', 0) }}" 
                                               placeholder="Max TK2,500">
                                    </div>
                                    <small class="text-muted">8% of basic or max TK2,500</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Special Allowance (Bonus)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="special_allowance" class="form-control allowance-input" 
                                               step="0.01" min="0" value="{{ old('special_allowance', 0) }}" 
                                               placeholder="1 month basic for eligible employees">
                                    </div>
                                    <small class="text-muted">Auto-calculated for 1+ years service</small>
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
                                        <input type="number" name="provident_fund" class="form-control deduction-input" 
                                               step="0.01" min="0" value="{{ old('provident_fund', 0) }}" 
                                               placeholder="Auto-calculated at 10%">
                                    </div>
                                    <small class="text-muted">Recommended: 10% of basic salary</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Professional Tax</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="professional_tax" class="form-control deduction-input" 
                                               step="0.01" min="0" value="{{ old('professional_tax', 200) }}" 
                                               placeholder="200">
                                    </div>
                                    <small class="text-muted">Standard: TK200 per month</small>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Income Tax</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="income_tax" class="form-control deduction-input" 
                                               step="0.01" min="0" value="{{ old('income_tax', 0) }}" 
                                               placeholder="Auto-calculated">
                                    </div>
                                    <small class="text-muted">Calculated based on Bangladesh tax slabs</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-medium">Other Deductions</label>
                                    <div class="input-group">
                                        <span class="input-group-text">TK</span>
                                        <input type="number" name="other_deductions" class="form-control deduction-input" 
                                               step="0.01" min="0" value="{{ old('other_deductions', 0) }}" 
                                               placeholder="0">
                                    </div>
                                    <small class="text-muted">Additional deductions if any</small>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="action-buttons">
                            <div>
                                <a href="{{ route('admin.salaries.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-primary me-2" onclick="previewSalary()">
                                    <i class="fas fa-eye me-2"></i>Preview
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Create Salary Structure
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Salary Calculator -->
                <div class="col-lg-4">
                    <div class="p-4">
                        <div class="calculator-section">
                            <div class="salary-calculator">
                                <h5 class="mb-3">
                                    <i class="fas fa-calculator me-2"></i>Salary Calculator
                                </h5>
                                
                                <div class="calc-row">
                                    <span>Basic Salary:</span>
                                    <span id="display-basic">TK0</span>
                                </div>
                                
                                <div class="calc-row">
                                    <span>HRA (40%):</span>
                                    <span id="display-hra" class="text-success">TK0</span>
                                </div>
                                
                                <div class="calc-row">
                                    <span>Transport Allow:</span>
                                    <span id="display-transport" class="text-info">TK0</span>
                                </div>
                                
                                <div class="calc-row">
                                    <span>Medical Allow:</span>
                                    <span id="display-medical" class="text-warning">TK0</span>
                                </div>
                                
                                <div class="calc-row">
                                    <span>Bonus:</span>
                                    <span id="display-bonus" class="text-warning">TK0</span>
                                </div>
                                
                                <div class="calc-row" style="border-top: 1px solid rgba(255,255,255,0.3); padding-top: 1rem; margin-top: 1rem;">
                                    <span><strong>Gross Salary:</strong></span>
                                    <span id="display-gross"><strong>TK0</strong></span>
                                </div>
                                
                                <div class="calc-row">
                                    <span>PF (10%):</span>
                                    <span id="display-pf" class="text-danger">TK0</span>
                                </div>
                                
                                <div class="calc-row">
                                    <span>Professional Tax:</span>
                                    <span id="display-pt" class="text-danger">TK0</span>
                                </div>
                                
                                <div class="calc-row">
                                    <span>Income Tax:</span>
                                    <span id="display-it" class="text-danger">TK0</span>
                                </div>
                                
                                <div class="calc-row" style="border-top: 1px solid rgba(255,255,255,0.3); padding-top: 1rem; margin-top: 1rem;">
                                    <span><strong>Net Salary:</strong></span>
                                    <span id="display-net"><strong>TK0</strong></span>
                                </div>
                            </div>

                            <!-- Quick Templates -->
                            <div class="template-card">
                                <h6 class="mb-3">
                                    <i class="fas fa-magic me-2"></i>Salary Templates
                                </h6>
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="applyTemplate('junior')">
                                        <i class="fas fa-user me-2"></i>Junior Level (TK25-35K)
                                    </button>
                                    <button type="button" class="btn btn-outline-success btn-sm" onclick="applyTemplate('senior')">
                                        <i class="fas fa-user-tie me-2"></i>Senior Level (TK50-70K)
                                    </button>
                                    <button type="button" class="btn btn-outline-warning btn-sm" onclick="applyTemplate('manager')">
                                        <i class="fas fa-crown me-2"></i>Manager Level (TK75K+)
                                    </button>
                                </div>
                            </div>

                            <!-- Bonus Eligibility Info -->
                            <div class="template-card">
                                <h6 class="mb-3 text-warning">
                                    <i class="fas fa-award me-2"></i>Bonus Eligibility
                                </h6>
                                <div class="small">
                                    <p class="mb-2"><strong>Auto-calculated based on:</strong></p>
                                    <ul class="mb-0 ps-3">
                                        <li>1+ years of service = 1 month basic salary bonus</li>
                                        <li>Less than 1 year = No bonus</li>
                                        <li>Bonus added to Special Allowance</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.form-select').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });

    // Real-time salary calculation
    function updateCalculation() {
        const basic = parseFloat($('input[name="basic_salary"]').val()) || 0;
        const hra = parseFloat($('input[name="hra"]').val()) || (basic * 0.40);
        const transport = parseFloat($('input[name="transport_allowance"]').val()) || Math.min(3000, basic * 0.10);
        const medical = parseFloat($('input[name="medical_allowance"]').val()) || Math.min(2500, basic * 0.08);
        const special = parseFloat($('input[name="special_allowance"]').val()) || 0;
        
        const pf = parseFloat($('input[name="provident_fund"]').val()) || (basic * 0.10);
        const pt = parseFloat($('input[name="professional_tax"]').val()) || 200;
        const it = parseFloat($('input[name="income_tax"]').val()) || calculateIncomeTax((basic + hra + transport + medical + special) * 12) / 12;
        const other = parseFloat($('input[name="other_deductions"]').val()) || 0;
        
        const grossSalary = basic + hra + transport + medical + special;
        const totalDeductions = pf + pt + it + other;
        const netSalary = grossSalary - totalDeductions;
        
        $('#display-basic').text('TK' + basic.toLocaleString());
        $('#display-hra').text('TK' + hra.toLocaleString());
        $('#display-transport').text('TK' + transport.toLocaleString());
        $('#display-medical').text('TK' + medical.toLocaleString());
        $('#display-bonus').text('TK' + special.toLocaleString());
        $('#display-gross').text('TK' + grossSalary.toLocaleString());
        $('#display-pf').text('TK' + pf.toLocaleString());
        $('#display-pt').text('TK' + pt.toLocaleString());
        $('#display-it').text('TK' + it.toLocaleString());
        $('#display-net').text('TK' + netSalary.toLocaleString());

        // Auto-fill calculated values if empty
        if (!$('input[name="hra"]').val()) $('input[name="hra"]').val(Math.round(hra));
        if (!$('input[name="transport_allowance"]').val()) $('input[name="transport_allowance"]').val(Math.round(transport));
        if (!$('input[name="medical_allowance"]').val()) $('input[name="medical_allowance"]').val(Math.round(medical));
        if (!$('input[name="provident_fund"]').val()) $('input[name="provident_fund"]').val(Math.round(pf));
        if (!$('input[name="income_tax"]').val()) $('input[name="income_tax"]').val(Math.round(it));
    }

    // Income tax calculation based on Bangladesh tax slabs
    function calculateIncomeTax(annualIncome) {
        const taxableIncome = Math.max(0, annualIncome - 350000);
        if (taxableIncome <= 0) return 0;
        
        let tax = 0;
        const slabs = [
            {min: 0, max: 100000, rate: 0.05},
            {min: 100000, max: 300000, rate: 0.10},
            {min: 300000, max: 400000, rate: 0.15},
            {min: 400000, max: 500000, rate: 0.20},
            {min: 500000, max: Infinity, rate: 0.25}
        ];
        
        let remainingIncome = taxableIncome;
        for (let slab of slabs) {
            const slabAmount = Math.min(remainingIncome, slab.max - slab.min);
            if (slabAmount > 0) {
                tax += slabAmount * slab.rate;
                remainingIncome -= slabAmount;
            }
            if (remainingIncome <= 0) break;
        }
        
        return Math.round(tax);
    }

    // Bind calculation to all input changes
    $('.salary-input, .allowance-input, .deduction-input').on('input', updateCalculation);

    // Initial calculation
    updateCalculation();
});

// Quick salary templates
function applyBasicSalaryTemplate(amount) {
    $('input[name="basic_salary"]').val(amount).trigger('input');
}

function applyTemplate(level) {
    const templates = {
        junior: {
            basic: 30000,
            hra_percent: 0.40,
            transport: 2000,
            medical: 1500,
            special: 0,
            pf_percent: 0.10,
            pt: 200
        },
        senior: {
            basic: 60000,
            hra_percent: 0.45,
            transport: 3000,
            medical: 2500,
            special: 5000,
            pf_percent: 0.10,
            pt: 200
        },
        manager: {
            basic: 80000,
            hra_percent: 0.50,
            transport: 3000,
            medical: 2500,
            special: 10000,
            pf_percent: 0.10,
            pt: 200
        }
    };

    const template = templates[level];
    if (!template) return;

    $('input[name="basic_salary"]').val(template.basic);
    $('input[name="hra"]').val(Math.round(template.basic * template.hra_percent));
    $('input[name="transport_allowance"]').val(template.transport);
    $('input[name="medical_allowance"]').val(template.medical);
    $('input[name="special_allowance"]').val(template.special);
    $('input[name="provident_fund"]').val(Math.round(template.basic * template.pf_percent));
    $('input[name="professional_tax"]').val(template.pt);

    // Trigger calculation update
    $('.salary-input').first().trigger('input');
}

function previewSalary() {
    const basic = parseFloat($('input[name="basic_salary"]').val()) || 0;
    const netSalary = parseFloat($('#display-net').text().replace('TK', '').replace(/,/g, '')) || 0;
    
    if (basic <= 0) {
        alert('Please enter a basic salary amount first.');
        return;
    }
    
    if (netSalary <= 0) {
        alert('Net salary cannot be negative. Please check your allowances and deductions.');
        return;
    }
    
    alert(`Salary Preview:\nBasic: TK${basic.toLocaleString()}\nNet: TK${netSalary.toLocaleString()}\n\nThis looks good to save!`);
}

// Form validation
$('#salaryForm').on('submit', function(e) {
    const basic = parseFloat($('input[name="basic_salary"]').val()) || 0;
    const netSalary = parseFloat($('#display-net').text().replace('TK', '').replace(/,/g, '')) || 0;

    if (basic <= 0) {
        e.preventDefault();
        alert('Basic salary must be greater than 0');
        return false;
    }

    if (netSalary <= 0) {
        e.preventDefault();
        alert('Net salary cannot be negative or zero. Please adjust allowances and deductions.');
        return false;
    }

    return true;
});
</script>
@endpush