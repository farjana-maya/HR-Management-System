<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\SalaryStructure;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $query = Payroll::with(['employee.department', 'employee.designation']);
        
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('pay_period_start', $request->month)
                  ->whereYear('pay_period_start', $request->year);
        }
        
        $payrolls = $query->latest()->paginate(15);
        $employees = Employee::active()->get();
        
        return view('admin.payrolls.index', compact('payrolls', 'employees'));
    }

    public function create()
    {
        $employees = Employee::active()->with(['department', 'designation', 'currentSalaryStructure'])->get();
        return view('admin.payrolls.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'pay_period_start' => 'required|date',
            'pay_period_end' => 'required|date|after:pay_period_start',
            'overtime_hours' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
        ]);

        $employee = Employee::with('currentSalaryStructure')->findOrFail($request->employee_id);
        $salaryStructure = $employee->currentSalaryStructure;
        
        if (!$salaryStructure) {
            return back()->withErrors(['employee_id' => 'Employee does not have an active salary structure.']);
        }

        $exists = Payroll::where('employee_id', $request->employee_id)
            ->where('pay_period_start', $request->pay_period_start)
            ->where('pay_period_end', $request->pay_period_end)
            ->exists();
            
        if ($exists) {
            return back()->withErrors(['employee_id' => 'Payroll already exists for this period.']);
        }

        $basicSalary = $salaryStructure->basic_salary;
        $overtimeHours = $request->overtime_hours ?? 0;
        $overtimeRate = $salaryStructure->basic_salary / 160;
        $overtimePay = $overtimeHours * $overtimeRate;
        $bonus = $request->bonus ?? 0;
        $allowances = $request->allowances ?? $salaryStructure->total_allowances;
        $deductions = $request->deductions ?? $salaryStructure->total_deductions;
        
        $grossPay = $basicSalary + $overtimePay + $bonus + $allowances;
        $tax = $grossPay * 0.05;
        $netPay = $grossPay - $deductions - $tax;

        Payroll::create([
            'employee_id' => $request->employee_id,
            'pay_period_start' => $request->pay_period_start,
            'pay_period_end' => $request->pay_period_end,
            'basic_salary' => $basicSalary,
            'overtime_hours' => $overtimeHours,
            'overtime_rate' => $overtimeRate,
            'overtime_pay' => $overtimePay,
            'bonus' => $bonus,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'tax' => $tax,
            'gross_pay' => $grossPay,
            'net_pay' => $netPay,
            'status' => 'draft',
            'pay_date' => null,
        ]);

        return redirect()->route('admin.payrolls.index')
            ->with('success', 'Payroll created successfully.');
    }

    public function show(Payroll $payroll)
    {
        $payroll->load(['employee.department', 'employee.designation']);
        return view('admin.payrolls.show', compact('payroll'));
    }

    public function edit(Payroll $payroll)
    {
        $employees = Employee::active()->with(['department', 'designation'])->get();
        return view('admin.payrolls.edit', compact('payroll', 'employees'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $request->validate([
            'overtime_hours' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'status' => 'required|in:draft,processed,paid',
        ]);

        $overtimeHours = $request->overtime_hours ?? 0;
        $overtimePay = $overtimeHours * $payroll->overtime_rate;
        $bonus = $request->bonus ?? 0;
        $allowances = $request->allowances ?? 0;
        $deductions = $request->deductions ?? 0;
        
        $grossPay = $payroll->basic_salary + $overtimePay + $bonus + $allowances;
        $tax = $grossPay * 0.05;
        $netPay = $grossPay - $deductions - $tax;

        $payroll->update([
            'overtime_hours' => $overtimeHours,
            'overtime_pay' => $overtimePay,
            'bonus' => $bonus,
            'allowances' => $allowances,
            'deductions' => $deductions,
            'tax' => $tax,
            'gross_pay' => $grossPay,
            'net_pay' => $netPay,
            'status' => $request->status,
            'pay_date' => $request->status === 'paid' ? now() : null,
        ]);

        return redirect()->route('admin.payrolls.index')
            ->with('success', 'Payroll updated successfully.');
    }

    public function destroy(Payroll $payroll)
    {
        if ($payroll->status === 'paid') {
            return back()->withErrors(['error' => 'Cannot delete paid payroll.']);
        }
        
        $payroll->delete();
        return redirect()->route('admin.payrolls.index')
            ->with('success', 'Payroll deleted successfully.');
    }

    public function bulkGenerate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020',
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'exists:employees,id',
        ]);

        $startDate = Carbon::create($request->year, $request->month, 1);
        $endDate = $startDate->copy()->endOfMonth();
        
        $generated = 0;
        $errors = [];

        foreach ($request->employee_ids as $employeeId) {
            $employee = Employee::with('currentSalaryStructure')->find($employeeId);
            
            if (!$employee->currentSalaryStructure) {
                $errors[] = "Employee {$employee->name} has no active salary structure.";
                continue;
            }

            $exists = Payroll::where('employee_id', $employeeId)
                ->where('pay_period_start', $startDate)
                ->where('pay_period_end', $endDate)
                ->exists();
                
            if ($exists) {
                $errors[] = "Payroll already exists for {$employee->name}.";
                continue;
            }

            $salaryStructure = $employee->currentSalaryStructure;
            $basicSalary = $salaryStructure->basic_salary;
            $allowances = $salaryStructure->total_allowances;
            $deductions = $salaryStructure->total_deductions;
            $grossPay = $basicSalary + $allowances;
            $tax = $grossPay * 0.05;
            $netPay = $grossPay - $deductions - $tax;

            Payroll::create([
                'employee_id' => $employeeId,
                'pay_period_start' => $startDate,
                'pay_period_end' => $endDate,
                'basic_salary' => $basicSalary,
                'overtime_hours' => 0,
                'overtime_rate' => $basicSalary / 160,
                'overtime_pay' => 0,
                'bonus' => 0,
                'allowances' => $allowances,
                'deductions' => $deductions,
                'tax' => $tax,
                'gross_pay' => $grossPay,
                'net_pay' => $netPay,
                'status' => 'draft',
            ]);
            
            $generated++;
        }

        $message = "Generated {$generated} payroll records.";
        if (!empty($errors)) {
            $message .= ' Errors: ' . implode(', ', $errors);
        }

        return redirect()->route('admin.payrolls.index')
            ->with('success', $message);
    }
}
