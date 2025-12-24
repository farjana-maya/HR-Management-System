{{-- resources/views/admin/salaries/bulk-update.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Bulk Salary Update')

@push('styles')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet">
<style>
    .bulk-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        color: white;
        padding: 3rem 2rem;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
    }

    .bulk-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 100%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="white" opacity="0.1"/></svg>');
        animation: float 15s ease-in-out infinite;
    }

    .step-wizard {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
    }

    .step-wizard::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 20px 20px 0 0;
    }

    .step-nav {
        display: flex;
        justify-content: space-between;
        margin-bottom: 3rem;
        position: relative;
    }

    .step-nav::before {
        content: '';
        position: absolute;
        top: 25px;
        left: 50px;
        right: 50px;
        height: 2px;
        background: #e3e6f0;
        z-index: 1;
    }

    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
        background: white;
        padding: 0 1rem;
    }

    .step-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
        border: 3px solid #e3e6f0;
        background: white;
        color: #6c757d;
    }

    .step-circle.active {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
        border-color: #667eea;
        box-shadow: 0 0 20px rgba(102, 126, 234, 0.3);
    }

    .step-circle.completed {
        background: #28a745;
        color: white;
        border-color: #28a745;
    }

    .step-content {
        display: none;
        animation: fadeIn 0.5s ease-in-out;
    }

    .step-content.active {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .update-type-card {
        border: 2px solid #e3e6f0;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        background: white;
    }

    .update-type-card:hover {
        border-color: #667eea;
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.2);
    }

    .update-type-card.selected {
        border-color: #667eea;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .update-type-card .icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.8;
    }

    .selection-criteria {
        background: #f8f9fc;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .preview-card {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
    }

    .employee-preview {
        background: white;
        border-radius: 12px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        color: #333;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 2px solid #e3e6f0;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn-wizard {
        padding: 0.75rem 2rem;
        border-radius: 25px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-wizard:hover {
        transform: translateY(-2px);
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="bulk-header">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="mb-3" style="font-size: 3rem; font-weight: 700;">
                    <i class="fas fa-users-cog me-3"></i>Bulk Salary Update
                </h1>
                <p class="mb-0" style="font-size: 1.2rem; opacity: 0.9;">
                    Update salaries for multiple employees simultaneously with advanced filtering and preview
                </p>
            </div>
            <div class="col-lg-4 text-end">
                <a href="{{ route('admin.salaries.index') }}" class="btn btn-light btn-lg rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i>Back to Salaries
                </a>
            </div>
        </div>
    </div>

    <form id="bulkUpdateForm" method="POST" action="{{ route('admin.salaries.process-bulk-update') }}">
        @csrf

        <!-- Step Wizard -->
        <div class="step-wizard">
            <div class="step-nav">
                <div class="step-item">
                    <div class="step-circle active" id="step1-circle">1</div>
                    <span class="fw-bold">Update Type</span>
                </div>
                <div class="step-item">
                    <div class="step-circle" id="step2-circle">2</div>
                    <span class="fw-bold">Selection</span>
                </div>
                <div class="step-item">
                    <div class="step-circle" id="step3-circle">3</div>
                    <span class="fw-bold">Preview</span>
                </div>
                <div class="step-item">
                    <div class="step-circle" id="step4-circle">4</div>
                    <span class="fw-bold">Confirm</span>
                </div>
            </div>

            <!-- Step 1: Update Type Selection -->
            <div class="step-content active" id="step1">
                <h4 class="mb-4">Choose Update Type</h4>
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="update-type-card" data-type="percentage">
                            <div class="text-center">
                                <div class="icon">
                                    <i class="fas fa-percentage"></i>
                                </div>
                                <h5 class="mb-3">Percentage Increase</h5>
                                <p class="mb-0">Apply percentage-based salary increases across selected employees</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="update-type-card" data-type="fixed">
                            <div class="text-center">
                                <div class="icon">
                                    <i class="fas fa-rupee-sign"></i>
                                </div>
                                <h5 class="mb-3">Fixed Amount</h5>
                                <p class="mb-0">Add a fixed amount to basic salary for selected employees</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="update-type-card" data-type="component">
                            <div class="text-center">
                                <div class="icon">
                                    <i class="fas fa-puzzle-piece"></i>
                                </div>
                                <h5 class="mb-3">Component Update</h5>
                                <p class="mb-0">Update specific salary components like allowances or deductions</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4" id="updateValueSection" style="display: none;">
                    <div class="col-md-6">
                        <label class="form-label">Update Value <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text" id="valuePrefix">%</span>
                            <input type="number" name="update_value" class="form-control" step="0.01" min="0">
                        </div>
                    </div>
                    <div class="col-md-6" id="componentSection" style="display: none;">
                        <label class="form-label">Salary Component</label>
                        <select name="component" class="form-select">
                            <option value="">Select Component</option>
                            <option value="basic_salary">Basic Salary</option>
                            <option value="hra">House Rent Allowance</option>
                            <option value="transport_allowance">Transport Allowance</option>
                            <option value="medical_allowance">Medical Allowance</option>
                            <option value="special_allowance">Special Allowance</option>
                        </select>
                    </div>
                </div>

                <input type="hidden" name="update_type" id="updateType">
            </div>

            <!-- Step 2: Employee Selection -->
            <div class="step-content" id="step2">
                <h4 class="mb-4">Select Employees</h4>
                
                <div class="selection-criteria">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Apply To</label>
                            <select name="apply_to" id="applyTo" class="form-select">
                                <option value="all">All Active Employees</option>
                                <option value="department">Specific Department</option>
                                <option value="designation">Specific Designation</option>
                                <option value="individual">Individual Employees</option>
                            </select>
                        </div>
                        <div class="col-md-3" id="departmentSection" style="display: none;">
                            <label class="form-label">Department</label>
                            <select name="department_id" class="form-select">
                                <option value="">Select Department</option>
                                @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3" id="designationSection" style="display: none;">
                            <label class="form-label">Designation</label>
                            <select name="designation_id" class="form-select">
                                <option value="">Select Designation</option>
                                @foreach($designations as $designation)
                                <option value="{{ $designation->id }}">{{ $designation->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6" id="employeeSection" style="display: none;">
                            <label class="form-label">Employees</label>
                            <select name="employee_ids[]" class="form-select" multiple>
                                @foreach($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->name }} ({{ $employee->department->name ?? 'No Dept' }}) - 
                                    ₹{{ number_format($employee->activeSalaryStructure->net_salary ?? 0, 0) }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Effective From <span class="text-danger">*</span></label>
                            <input type="date" name="effective_from" class="form-control" 
                                   value="{{ date('Y-m-d', strtotime('first day of next month')) }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Reason for Update</label>
                            <input type="text" name="reason" class="form-control" 
                                   placeholder="e.g., Annual increment, Market adjustment, etc.">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3: Preview -->
            <div class="step-content" id="step3">
                <h4 class="mb-4">Preview Changes</h4>
                
                <div class="preview-card">
                    <h5 class="mb-3">
                        <i class="fas fa-eye me-2"></i>Update Summary
                    </h5>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h3 id="previewCount">0</h3>
                                <p class="mb-0">Employees Affected</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h3 id="previewType">-</h3>
                                <p class="mb-0">Update Type</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h3 id="previewValue">-</h3>
                                <p class="mb-0">Update Value</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h3 id="previewCost">₹0</h3>
                                <p class="mb-0">Additional Cost</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="employeePreview" class="mt-4">
                    <!-- Employee previews will be loaded here -->
                </div>
            </div>

            <!-- Step 4: Confirmation -->
            <div class="step-content" id="step4">
                <h4 class="mb-4">Confirm Update</h4>
                
                <div class="alert alert-warning">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Important</h5>
                    <ul class="mb-0">
                        <li>This action will create new salary structures for selected employees</li>
                        <li>Current active salary structures will be marked as inactive</li>
                        <li>Changes will be effective from the specified date</li>
                        <li>This action cannot be undone</li>
                    </ul>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="confirmUpdate" required>
                    <label class="form-check-label" for="confirmUpdate">
                        <strong>I confirm that I want to proceed with this bulk salary update</strong>
                    </label>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success btn-lg rounded-pill px-5" disabled id="submitBtn">
                        <i class="fas fa-check me-2"></i>Apply Salary Updates
                    </button>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-secondary btn-wizard" id="prevBtn" style="display: none;">
                    <i class="fas fa-arrow-left me-2"></i>Previous
                </button>
                <button type="button" class="btn btn-primary btn-wizard" id="nextBtn">
                    Next<i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>
<script>
let currentStep = 1;
const totalSteps = 4;

$(document).ready(function() {
    // Initialize Select2
    $('.form-select').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });

    // Update type selection
    $('.update-type-card').on('click', function() {
        $('.update-type-card').removeClass('selected');
        $(this).addClass('selected');
        
        const type = $(this).data('type');
        $('#updateType').val(type);
        $('#updateValueSection').show();
        
        // Update prefix and show/hide component section
        if (type === 'percentage') {
            $('#valuePrefix').text('%');
            $('#componentSection').hide();
        } else if (type === 'fixed') {
            $('#valuePrefix').text('₹');
            $('#componentSection').hide();
        } else if (type === 'component') {
            $('#valuePrefix').text('₹');
            $('#componentSection').show();
        }
    });

    // Apply to selection change
    $('#applyTo').on('change', function() {
        const value = $(this).val();
        
        $('#departmentSection, #designationSection, #employeeSection').hide();
        
        if (value === 'department') {
            $('#departmentSection').show();
        } else if (value === 'designation') {
            $('#designationSection').show();
        } else if (value === 'individual') {
            $('#employeeSection').show();
        }
    });

    // Step navigation
    $('#nextBtn').on('click', function() {
        if (validateCurrentStep()) {
            if (currentStep < totalSteps) {
                if (currentStep === 2) {
                    loadPreview();
                }
                nextStep();
            }
        }
    });

    $('#prevBtn').on('click', function() {
        if (currentStep > 1) {
            prevStep();
        }
    });

    // Confirmation checkbox
    $('#confirmUpdate').on('change', function() {
        $('#submitBtn').prop('disabled', !$(this).is(':checked'));
    });
});

function nextStep() {
    // Hide current step
    $(`#step${currentStep}`).removeClass('active');
    $(`#step${currentStep}-circle`).removeClass('active').addClass('completed');
    $(`#step${currentStep}-circle`).html('<i class="fas fa-check"></i>');
    
    currentStep++;
    
    // Show next step
    $(`#step${currentStep}`).addClass('active');
    $(`#step${currentStep}-circle`).addClass('active');
    
    // Update navigation buttons
    $('#prevBtn').show();
    if (currentStep === totalSteps) {
        $('#nextBtn').hide();
    }
}

function prevStep() {
    // Hide current step
    $(`#step${currentStep}`).removeClass('active');
    $(`#step${currentStep}-circle`).removeClass('active');
    
    currentStep--;
    
    // Show previous step
    $(`#step${currentStep}`).addClass('active');
    $(`#step${currentStep}-circle`).removeClass('completed').addClass('active');
    $(`#step${currentStep}-circle`).text(currentStep);
    
    // Update navigation buttons
    $('#nextBtn').show();
    if (currentStep === 1) {
        $('#prevBtn').hide();
    }
}

function validateCurrentStep() {
    let isValid = true;
    
    if (currentStep === 1) {
        // Validate update type and value
        if (!$('#updateType').val()) {
            showNotification('Please select an update type', 'error');
            isValid = false;
        } else if (!$('input[name="update_value"]').val()) {
            showNotification('Please enter update value', 'error');
            isValid = false;
        } else if ($('#updateType').val() === 'component' && !$('select[name="component"]').val()) {
            showNotification('Please select a salary component', 'error');
            isValid = false;
        }
    } else if (currentStep === 2) {
        // Validate selection criteria
        const applyTo = $('#applyTo').val();
        if (applyTo === 'department' && !$('select[name="department_id"]').val()) {
            showNotification('Please select a department', 'error');
            isValid = false;
        } else if (applyTo === 'designation' && !$('select[name="designation_id"]').val()) {
            showNotification('Please select a designation', 'error');
            isValid = false;
        } else if (applyTo === 'individual' && !$('select[name="employee_ids[]"]').val()) {
            showNotification('Please select employees', 'error');
            isValid = false;
        } else if (!$('input[name="effective_from"]').val()) {
            showNotification('Please select effective from date', 'error');
            isValid = false;
        }
    }
    
    return isValid;
}

function loadPreview() {
    const formData = new FormData($('#bulkUpdateForm')[0]);
    
    $('#employeePreview').html(`
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading preview...</span>
            </div>
            <p class="mt-2">Calculating salary changes...</p>
        </div>
    `);
    
    // Simulate API call for preview
    setTimeout(() => {
        const updateType = $('#updateType').val();
        const updateValue = $('input[name="update_value"]').val();
        const applyTo = $('#applyTo').val();
        
        // Update preview summary
        $('#previewType').text(updateType.charAt(0).toUpperCase() + updateType.slice(1));
        $('#previewValue').text(updateType === 'percentage' ? updateValue + '%' : '₹' + updateValue);
        
        // Mock employee data for preview
        const employees = generateMockPreview();
        $('#previewCount').text(employees.length);
        
        let totalCost = 0;
        let previewHtml = '';
        
        employees.forEach(employee => {
            const oldSalary = employee.currentSalary;
            let newSalary;
            
            if (updateType === 'percentage') {
                newSalary = oldSalary * (1 + parseFloat(updateValue) / 100);
            } else {
                newSalary = oldSalary + parseFloat(updateValue);
            }
            
            const increase = newSalary - oldSalary;
            totalCost += increase;
            
            previewHtml += `
                <div class="employee-preview">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    ${employee.name.charAt(0)}
                                </div>
                                <div>
                                    <h6 class="mb-0">${employee.name}</h6>
                                    <small class="text-muted">${employee.department}</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2 text-center">
                            <div class="text-muted">Current</div>
                            <div class="fw-bold">₹${oldSalary.toLocaleString()}</div>
                        </div>
                        <div class="col-md-2 text-center">
                            <div class="text-success">New</div>
                            <div class="fw-bold text-success">₹${newSalary.toLocaleString()}</div>
                        </div>
                        <div class="col-md-2 text-center">
                            <div class="text-primary">Increase</div>
                            <div class="fw-bold text-primary">₹${increase.toLocaleString()}</div>
                        </div>
                        <div class="col-md-2 text-center">
                            <div class="text-info">Percentage</div>
                            <div class="fw-bold text-info">+${((increase/oldSalary)*100).toFixed(1)}%</div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        $('#previewCost').text('₹' + totalCost.toLocaleString());
        $('#employeePreview').html(previewHtml);
        
    }, 1500);
}

function generateMockPreview() {
    const applyTo = $('#applyTo').val();
    
    // Mock employee data based on selection
    const mockEmployees = [
        { name: 'John Smith', department: 'IT', currentSalary: 50000 },
        { name: 'Sarah Johnson', department: 'HR', currentSalary: 45000 },
        { name: 'Mike Davis', department: 'Finance', currentSalary: 55000 },
        { name: 'Emily Brown', department: 'Marketing', currentSalary: 48000 },
        { name: 'David Wilson', department: 'IT', currentSalary: 52000 }
    ];
    
    if (applyTo === 'individual') {
        return mockEmployees.slice(0, 2); // Show selected employees
    } else if (applyTo === 'department') {
        return mockEmployees.filter(emp => emp.department === 'IT');
    } else {
        return mockEmployees; // All employees
    }
}

function showNotification(message, type = 'info') {
    const notification = $(`
        <div class="alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed" 
             style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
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

// Form submission
$('#bulkUpdateForm').on('submit', function(e) {
    e.preventDefault();
    
    if (!$('#confirmUpdate').is(':checked')) {
        showNotification('Please confirm the update to proceed', 'error');
        return;
    }
    
    const submitBtn = $('#submitBtn');
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
    
    // Simulate processing
    setTimeout(() => {
        showNotification('Bulk salary update completed successfully!', 'success');
        setTimeout(() => {
            window.location.href = '{{ route("admin.salaries.index") }}';
        }, 2000);
    }, 3000);
});
</script>
@endpush