<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $payroll->employee->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .company-name { font-size: 24px; font-weight: bold; margin-bottom: 5px; }
        .payslip-title { font-size: 18px; color: #666; }
        .employee-info { margin-bottom: 20px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
        .info-label { font-weight: bold; }
        .earnings-deductions { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .earnings, .deductions { width: 48%; }
        .section-title { font-size: 14px; font-weight: bold; background-color: #f0f0f0; padding: 5px; margin-bottom: 10px; }
        .amount-table { width: 100%; border-collapse: collapse; }
        .amount-table td { padding: 5px; border-bottom: 1px solid #ddd; }
        .amount-table .amount { text-align: right; }
        .total-row { font-weight: bold; background-color: #f9f9f9; }
        .net-pay { text-align: center; margin-top: 20px; padding: 15px; background-color: #e8f5e8; border: 2px solid #4CAF50; }
        .net-pay-amount { font-size: 20px; font-weight: bold; color: #2E7D32; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <div class="company-name">{{ config('app.name', 'HRMS Company') }}</div>
        <div class="payslip-title">Employee Payslip</div>
    </div>

    <div class="employee-info">
        <div class="info-row">
            <span><span class="info-label">Employee Name:</span> {{ $payroll->employee->name }}</span>
            <span><span class="info-label">Employee ID:</span> {{ $payroll->employee->employee_id }}</span>
        </div>
        <div class="info-row">
            <span><span class="info-label">Department:</span> {{ $payroll->employee->department->name ?? 'N/A' }}</span>
            <span><span class="info-label">Designation:</span> {{ $payroll->employee->designation->title ?? 'N/A' }}</span>
        </div>
        <div class="info-row">
            <span><span class="info-label">Pay Period:</span> {{ $payroll->formatted_pay_period }}</span>
            <span><span class="info-label">Pay Date:</span> {{ $payroll->pay_date ? $payroll->pay_date->format('M d, Y') : 'Not Paid' }}</span>
        </div>
    </div>

    <div class="earnings-deductions">
        <div class="earnings">
            <div class="section-title">EARNINGS</div>
            <table class="amount-table">
                <tr>
                    <td>Basic Salary</td>
                    <td class="amount">${{ number_format($payroll->basic_salary, 2) }}</td>
                </tr>
                @if($payroll->overtime_hours > 0)
                <tr>
                    <td>Overtime ({{ $payroll->overtime_hours }}h @ ${{ number_format($payroll->overtime_rate, 2) }})</td>
                    <td class="amount">${{ number_format($payroll->overtime_pay, 2) }}</td>
                </tr>
                @endif
                @if($payroll->bonus > 0)
                <tr>
                    <td>Bonus</td>
                    <td class="amount">${{ number_format($payroll->bonus, 2) }}</td>
                </tr>
                @endif
                <tr>
                    <td>Allowances</td>
                    <td class="amount">${{ number_format($payroll->allowances, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td><strong>GROSS PAY</strong></td>
                    <td class="amount"><strong>${{ number_format($payroll->gross_pay, 2) }}</strong></td>
                </tr>
            </table>
        </div>

        <div class="deductions">
            <div class="section-title">DEDUCTIONS</div>
            <table class="amount-table">
                <tr>
                    <td>Tax (5%)</td>
                    <td class="amount">${{ number_format($payroll->tax, 2) }}</td>
                </tr>
                <tr>
                    <td>Other Deductions</td>
                    <td class="amount">${{ number_format($payroll->deductions, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td><strong>TOTAL DEDUCTIONS</strong></td>
                    <td class="amount"><strong>${{ number_format($payroll->tax + $payroll->deductions, 2) }}</strong></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="net-pay">
        <div>NET PAY</div>
        <div class="net-pay-amount">${{ number_format($payroll->net_pay, 2) }}</div>
    </div>

    <div class="footer">
        <p>This is a computer-generated payslip and does not require a signature.</p>
        <p>Generated on {{ now()->format('F d, Y \a\t g:i A') }}</p>
    </div>
</body>
</html>