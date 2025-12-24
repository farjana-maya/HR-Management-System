<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EmployeePayrollController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        if (!$employee) {
            return redirect()->route('employee.dashboard')
                ->withErrors(['error' => 'Employee profile not found.']);
        }

        $query = Payroll::where('employee_id', $employee->id)
            ->with(['employee.department', 'employee.designation']);
        
        if ($request->filled('year')) {
            $query->whereYear('pay_period_start', $request->year);
        }
        
        if ($request->filled('month')) {
            $query->whereMonth('pay_period_start', $request->month);
        }
        
        $payrolls = $query->latest()->paginate(12);
        
        // Get current month payroll
        $currentPayroll = Payroll::where('employee_id', $employee->id)
            ->whereMonth('pay_period_start', now()->month)
            ->whereYear('pay_period_start', now()->year)
            ->first();
            
        // Get yearly summary
        $yearlyStats = Payroll::where('employee_id', $employee->id)
            ->whereYear('pay_period_start', now()->year)
            ->selectRaw('
                COUNT(*) as total_payrolls,
                SUM(gross_pay) as total_gross,
                SUM(net_pay) as total_net,
                SUM(tax) as total_tax,
                SUM(deductions) as total_deductions,
                AVG(net_pay) as avg_net_pay
            ')
            ->first();
        
        return view('employee.payrolls.index', compact('payrolls', 'currentPayroll', 'yearlyStats', 'employee'));
    }

    public function current()
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        if (!$employee) {
            return redirect()->route('employee.dashboard')
                ->withErrors(['error' => 'Employee profile not found.']);
        }

        $currentPayroll = Payroll::where('employee_id', $employee->id)
            ->whereMonth('pay_period_start', now()->month)
            ->whereYear('pay_period_start', now()->year)
            ->first();
            
        return view('employee.payrolls.current', compact('currentPayroll', 'employee'));
    }

    public function show(Payroll $payroll)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        // Ensure employee can only view their own payroll
        if (!$employee || $payroll->employee_id !== $employee->id) {
            abort(403, 'Unauthorized access to payroll information.');
        }
        
        $payroll->load(['employee.department', 'employee.designation']);
        
        return view('employee.payrolls.show', compact('payroll'));
    }

    public function downloadPayslip(Payroll $payroll)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        // Ensure employee can only download their own payslip
        if (!$employee || $payroll->employee_id !== $employee->id) {
            abort(403, 'Unauthorized access to payroll information.');
        }
        
        if ($payroll->status !== 'paid') {
            return back()->withErrors(['error' => 'Payslip is only available for paid payrolls.']);
        }
        
        $payroll->load(['employee.department', 'employee.designation']);
        
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('employee.payrolls.payslip', compact('payroll'));
        
        $filename = "payslip_{$payroll->employee->name}_{$payroll->pay_period_start->format('Y_m')}.pdf";
        
        return $pdf->download($filename);
    }

    public function yearlyStatement(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        if (!$employee) {
            return redirect()->route('employee.dashboard')
                ->withErrors(['error' => 'Employee profile not found.']);
        }

        $year = $request->get('year', now()->year);
        
        $payrolls = Payroll::where('employee_id', $employee->id)
            ->whereYear('pay_period_start', $year)
            ->orderBy('pay_period_start')
            ->get();
            
        $summary = [
            'total_gross_pay' => $payrolls->sum('gross_pay'),
            'total_net_pay' => $payrolls->sum('net_pay'),
            'total_tax' => $payrolls->sum('tax'),
            'total_deductions' => $payrolls->sum('deductions'),
            'total_overtime_pay' => $payrolls->sum('overtime_pay'),
            'total_bonus' => $payrolls->sum('bonus'),
            'months_paid' => $payrolls->where('status', 'paid')->count(),
        ];
        
        return view('employee.payrolls.yearly_statement', compact('payrolls', 'summary', 'year', 'employee'));
    }

    public function taxDocuments(Request $request)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        if (!$employee) {
            return redirect()->route('employee.dashboard')
                ->withErrors(['error' => 'Employee profile not found.']);
        }

        $year = $request->get('year', now()->year);
        
        $taxSummary = Payroll::where('employee_id', $employee->id)
            ->whereYear('pay_period_start', $year)
            ->where('status', 'paid')
            ->selectRaw('
                SUM(gross_pay) as total_gross_income,
                SUM(tax) as total_tax_deducted,
                SUM(deductions) as total_other_deductions,
                SUM(net_pay) as total_net_income
            ')
            ->first();
            
        return view('employee.payrolls.tax_documents', compact('taxSummary', 'year', 'employee'));
    }
}