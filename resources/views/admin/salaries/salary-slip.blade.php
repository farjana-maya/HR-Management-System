{{-- resources/views/admin/salaries/salary-slip.blade.php --}}
@extends('admin.layouts.admin')

@section('title', 'Salary Slip - ' . $salary->employee->name)

@push('styles')
<style>
    @media print {
        body { font-size: 12px; }
        .no-print { display: none !important; }
        .print-only { display: block !important; }
        .salary-slip { box-shadow: none !important; margin: 0 !important; }
        .page-break { page-break-before: always; }
        .slip-header { background: #667eea !important; }
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .salary-slip {
        max-width: 800px;
        margin: 2rem auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .slip-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        position: relative;
        overflow: hidden;
    }

    .slip-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 100%;
        height: 200%;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="white" opacity="0.1"/></svg>') repeat;
        animation: float 20s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(180deg); }
    }

    .company-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }

    .company-logo {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        font-weight: bold;
    }

    .slip-title {
        text-align: center;
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .employee-info {
        background: #f8f9fc;
        padding: 2rem;
        border-bottom: 3px solid #e3e6f0;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }

    .info-item {
        background: white;
        padding: 1rem;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border-left: 4px solid #667eea;
    }

    .info-label {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .info-value {
        font-size: 1.1rem;
        font-weight: 700;
        color: #333;
    }

    .breakdown-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1rem;
    }

    .breakdown-table th,
    .breakdown-table td {
        padding: 0.75rem 1rem;
        text-align: left;
        border-bottom: 1px solid #e3e6f0;
    }

    .breakdown-table th {
        background: #f8f9fc;
        font-weight: 600;
        color: #495057;
    }

    .breakdown-table td:last-child,
    .breakdown-table th:last-child {
        text-align: right;
    }

    .amount-positive { color: #28a745; font-weight: 600; }
    .amount-negative { color: #dc3545; font-weight: 600; }

    .total-row {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        font-weight: 700;
    }

    .net-salary {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        margin: 2rem 0;
        border-radius: 15px;
    }

    .net-amount {
        font-size: 3rem;
        font-weight: 700;
        margin: 0.5rem 0;
        text-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .action-buttons {
        position: fixed;
        top: 20px;
        right: 20px;
        display: flex;
        gap: 0.5rem;
        z-index: 1000;
    }

    .btn-action {
        padding: 0.75rem;
        border-radius: 50%;
        border: none;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        color: white;
    }

    .btn-print { background: linear-gradient(45deg, #667eea, #764ba2); }
    .btn-download { background: linear-gradient(45deg, #28a745, #20c997); }
    .btn-back { background: linear-gradient(45deg, #6c757d, #5a6268); }

    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }
</style>
@endpush

@section('content')
<div class="no-print">
    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="{{ route('admin.salaries.show', $salary) }}" class="btn-action btn-back" title="Back to Details">
            <i class="fas fa-arrow-left"></i>
        </a>
        <button class="btn-action btn-print" onclick="printSlip()" title="Print Salary Slip">
            <i class="fas fa-print"></i>
        </button>
        <button class="btn-action btn-download" onclick="downloadPDF()" title="Download PDF">
            <i class="fas fa-download"></i>
        </button>
    </div>
</div>

<div class="salary-slip">
    <!-- Slip Header -->
    <div class="slip-header">
        <div class="company-info">
            <div class="company-logo">
                <i class="fas fa-building"></i>
            </div>
            <div class="company-details">
                <h3 style="margin: 0; font-size: 1.5rem;">{{ config('app.name', 'Company Name') }}</h3>
                <p style="margin: 0; opacity: 0.9;">123 Business Street, Dhaka-1000, Bangladesh</p>
                <p style="margin: 0; opacity: 0.9;">Phone: +880-2-123456789 | Email: hr@company.com</p>
            </div>
        </div>
        
        <h1 class="slip-title">SALARY SLIP</h1>
        <div class="slip-period">
            <i class="fas fa-calendar-alt me-2"></i>
            For the month of <strong>{{ $salary->effective_from->format('F Y') }}</strong>
        </div>
    </div>

    <!-- Employee Information -->
    <div class="employee-info">
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Employee Name</div>
                <div class="info-value">{{ $salary->employee->name }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Employee ID</div>
                <div class="info-value">{{ $salary->employee->employee_id ?? 'EMP-' . str_pad($salary->employee->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Designation</div>
                <div class="info-value">{{ $salary->designation->title ?? $salary->designation->name }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Department</div>
                <div class="info-value">{{ $salary->employee->department->name ?? 'No Department' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Date of Joining</div>
                <div class="info-value">{{ $salary->employee->join_date ? $salary->employee->join_date->format('F d, Y') : 'N/A' }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Pay Period</div>
                <div class="info-value">{{ $salary->effective_from->format('M Y') }}</div>
            </div>
            <div class="info-item">
                <div class="info-label">Working Days</div>
                <div class="info-value">{{ $salary->working_days ?? 30 }} Days</div>
            </div>
            <div class="info-item">
                <div class="info-label">Status</div>
                <div class="info-value">{{ ucfirst($salary->status) }}</div>
            </div>
        </div>
    </div>

    <!-- Salary Breakdown -->
    <div class="salary-breakdown p-4">
        <!-- Earnings Section -->
        <div class="breakdown-section mb-4">
            <h3 class="section-title mb-3">
                <i class="fas fa-plus-circle text-success me-2"></i>
                Earnings
            </h3>
            <table class="breakdown-table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th>Amount (TK)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Basic Salary</td>
                        <td class="amount-positive">{{ number_format($salary->basic_salary, 0) }}</td>
                    </tr>
                    @if($salary->hra > 0)
                    <tr>
                        <td>House Rent Allowance (HRA)</td>
                        <td class="amount-positive">{{ number_format($salary->hra, 0) }}</td>
                    </tr>
                    @endif
                    @if($salary->transport_allowance > 0)
                    <tr>
                        <td>Transport Allowance</td>
                        <td class="amount-positive">{{ number_format($salary->transport_allowance, 0) }}</td>
                    </tr>
                    @endif
                    @if($salary->medical_allowance > 0)
                    <tr>
                        <td>Medical Allowance</td>
                        <td class="amount-positive">{{ number_format($salary->medical_allowance, 0) }}</td>
                    </tr>
                    @endif
                    @if($salary->special_allowance > 0)
                    <tr>
                        <td>Special Allowance (Bonus)</td>
                        <td class="amount-positive">{{ number_format($salary->special_allowance, 0) }}</td>
                    </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td><strong>Total Earnings</strong></td>
                        <td><strong>{{ number_format($salary->gross_salary, 0) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Deductions Section -->
        <div class="breakdown-section mb-4">
            <h3 class="section-title mb-3">
                <i class="fas fa-minus-circle text-danger me-2"></i>
                Deductions
            </h3>
            <table class="breakdown-table">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th>Amount (TK)</th>
                    </tr>
                </thead>
                <tbody>
                    @if($salary->provident_fund > 0)
                    <tr>
                        <td>Provident Fund</td>
                        <td class="amount-negative">{{ number_format($salary->provident_fund, 0) }}</td>
                    </tr>
                    @endif
                    @if($salary->income_tax > 0)
                    <tr>
                        <td>Income Tax (TDS)</td>
                        <td class="amount-negative">{{ number_format($salary->income_tax, 0) }}</td>
                    </tr>
                    @endif
                    @if($salary->professional_tax > 0)
                    <tr>
                        <td>Professional Tax</td>
                        <td class="amount-negative">{{ number_format($salary->professional_tax, 0) }}</td>
                    </tr>
                    @endif
                    @if($salary->other_deductions > 0)
                    <tr>
                        <td>Other Deductions</td>
                        <td class="amount-negative">{{ number_format($salary->other_deductions, 0) }}</td>
                    </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr class="total-row">
                        <td><strong>Total Deductions</strong></td>
                        <td><strong>{{ number_format($salary->total_deductions, 0) }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Net Salary -->
        <div class="net-salary">
            <h3 style="margin: 0; font-size: 1.5rem; opacity: 0.9;">NET SALARY</h3>
            <div class="net-amount">TK {{ number_format($salary->net_salary, 0) }}</div>
            <div class="amount-words">
                ({{ ucwords(\NumberToWords\NumberToWords::transformNumber('en', $salary->net_salary)) }} Taka Only)
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="slip-footer bg-light p-4">
        <div class="row">
            <div class="col-md-6">
                <h6><i class="fas fa-info-circle me-2 text-info"></i>Payment Details</h6>
                <p class="mb-1"><strong>Payment Method:</strong> Bank Transfer</p>
                <p class="mb-1"><strong>Payment Date:</strong> {{ $salary->effective_from->format('F d, Y') }}</p>
                <p class="mb-1"><strong>Generated On:</strong> {{ now()->format('F d, Y H:i:s') }}</p>
                <p class="mb-0"><strong>Status:</strong> {{ ucfirst($salary->status) }}</p>
            </div>
            <div class="col-md-6">
                <h6><i class="fas fa-shield-alt me-2 text-warning"></i>Important Note</h6>
                <p class="mb-0 small text-muted">
                    This is a computer-generated salary slip. No signature is required. 
                    For any queries, please contact HR department at hr@company.com.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function printSlip() {
    window.print();
}

function downloadPDF() {
    showNotification('Generating PDF...', 'info');
    
    // Create a form to submit for PDF generation
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '{{ route("admin.salaries.generate-pdf", $salary) }}';
    form.target = '_blank';
    
    // Add CSRF token
    const csrfInput = document.createElement('input');
    csrfInput.type = 'hidden';
    csrfInput.name = '_token';
    csrfInput.value = '{{ csrf_token() }}';
    form.appendChild(csrfInput);
    
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
    
    setTimeout(() => {
        showNotification('PDF generated successfully!', 'success');
    }, 1000);
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; left: 50%; transform: translateX(-50%); z-index: 9999; min-width: 300px; border-radius: 10px;';
    
    const icon = type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-triangle' : 'info-circle';
    notification.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}
</script>
@endpush