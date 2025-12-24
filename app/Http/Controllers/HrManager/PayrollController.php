<?php

namespace App\Http\Controllers\HrManager;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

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
        
        $payrolls = $query->latest()->paginate(15);
        $employees = Employee::active()->get();
        
        return view('hr_manager.payrolls.index', compact('payrolls', 'employees'));
    }

    public function show(Payroll $payroll)
    {
        $payroll->load(['employee.department', 'employee.designation']);
        return view('hr_manager.payrolls.show', compact('payroll'));
    }

    public function approve(Payroll $payroll)
    {
        if ($payroll->status !== 'draft') {
            return back()->withErrors(['error' => 'Only draft payrolls can be approved.']);
        }
        
        $payroll->update(['status' => 'processed']);
        
        return redirect()->route('hr.payroll.index')
            ->with('success', 'Payroll approved successfully.');
    }

    public function reject(Request $request, Payroll $payroll)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        if ($payroll->status !== 'draft') {
            return back()->withErrors(['error' => 'Only draft payrolls can be rejected.']);
        }
        
        $payroll->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);
        
        return redirect()->route('hr.payroll.index')
            ->with('success', 'Payroll rejected.');
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'payroll_ids' => 'required|array',
            'payroll_ids.*' => 'exists:payrolls,id'
        ]);
        
        $updated = Payroll::whereIn('id', $request->payroll_ids)
            ->where('status', 'draft')
            ->update(['status' => 'processed']);
            
        return redirect()->route('hr.payroll.index')
            ->with('success', "Approved {$updated} payroll records.");
    }

    public function report(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        
        $payrolls = Payroll::with(['employee.department'])
            ->whereMonth('pay_period_start', $month)
            ->whereYear('pay_period_start', $year)
            ->get();
            
        $summary = [
            'total_employees' => $payrolls->count(),
            'total_gross_pay' => $payrolls->sum('gross_pay'),
            'total_net_pay' => $payrolls->sum('net_pay'),
            'total_deductions' => $payrolls->sum('deductions'),
            'total_tax' => $payrolls->sum('tax'),
            'by_department' => $payrolls->groupBy('employee.department.name')
                ->map(function($group) {
                    return [
                        'count' => $group->count(),
                        'total_net_pay' => $group->sum('net_pay')
                    ];
                })
        ];
        
        return view('hr_manager.payrolls.report', compact('payrolls', 'summary', 'month', 'year'));
    }
}