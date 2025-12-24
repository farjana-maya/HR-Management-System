<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments (using Payroll as payments).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Payroll::with(['employee.department', 'employee.designation'])
                        ->orderBy('pay_period_end', 'desc');

        // Apply filters
        if ($request->filled('search')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->where('pay_period_start', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->where('pay_period_end', '<=', $request->to_date);
        }

        $payments = $query->paginate(25)->appends($request->all());

        // Stats
        $totalPayments = Payroll::count();
        $totalAmount = Payroll::sum('net_pay');
        $employeesPaid = Payroll::distinct('employee_id')->count('employee_id');
        $pendingPayments = Payroll::where('status', 'pending')->count();

        $employees = Employee::active()->get();
        $statuses = ['pending', 'processed', 'paid'];

        return view('admin.payments.index', compact(
            'payments',
            'employees',
            'statuses',
            'totalPayments',
            'totalAmount',
            'employeesPaid',
            'pendingPayments'
        ));
    }

    /**
     * Show the form for creating a new payment.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $employees = Employee::active()->with('department')->get();
        return view('admin.payments.create', compact('employees'));
    }

    /**
     * Store a newly created payment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'pay_period_start' => 'required|date',
            'pay_period_end' => 'required|date|after_or_equal:pay_period_start',
            'basic_salary' => 'required|numeric|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,processed,paid',
            'pay_date' => 'nullable|date|after_or_equal:pay_period_end',
        ]);

        DB::beginTransaction();
        try {
            $overtime_pay = 0;
            if ($request->overtime_hours && $request->overtime_rate) {
                $overtime_pay = $request->overtime_hours * $request->overtime_rate;
            }

            $gross_pay = $request->basic_salary + $overtime_pay + ($request->bonus ?? 0) + ($request->allowances ?? 0);
            $net_pay = $gross_pay - ($request->deductions ?? 0) - ($request->tax ?? 0);

            Payroll::create([
                'employee_id' => $request->employee_id,
                'pay_period_start' => $request->pay_period_start,
                'pay_period_end' => $request->pay_period_end,
                'basic_salary' => $request->basic_salary,
                'overtime_hours' => $request->overtime_hours ?? 0,
                'overtime_rate' => $request->overtime_rate ?? 0,
                'overtime_pay' => $overtime_pay,
                'bonus' => $request->bonus ?? 0,
                'allowances' => $request->allowances ?? 0,
                'deductions' => $request->deductions ?? 0,
                'tax' => $request->tax ?? 0,
                'gross_pay' => $gross_pay,
                'net_pay' => $net_pay,
                'status' => $request->status,
                'pay_date' => $request->pay_date,
            ]);

            DB::commit();
            return redirect()->route('admin.payments.index')->with('success', 'Payment created successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Failed to create payment: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified payment.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $payment = Payroll::with(['employee.department', 'employee.designation'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Show the form for editing the specified payment.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $payment = Payroll::findOrFail($id);
        $employees = Employee::active()->with('department')->get();
        return view('admin.payments.edit', compact('payment', 'employees'));
    }

    /**
     * Update the specified payment in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $payment = Payroll::findOrFail($id);

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'pay_period_start' => 'required|date',
            'pay_period_end' => 'required|date|after_or_equal:pay_period_start',
            'basic_salary' => 'required|numeric|min:0',
            'overtime_hours' => 'nullable|numeric|min:0',
            'overtime_rate' => 'nullable|numeric|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'allowances' => 'nullable|numeric|min:0',
            'deductions' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,processed,paid',
            'pay_date' => 'nullable|date|after_or_equal:pay_period_end',
        ]);

        DB::beginTransaction();
        try {
            $overtime_pay = 0;
            if ($request->overtime_hours && $request->overtime_rate) {
                $overtime_pay = $request->overtime_hours * $request->overtime_rate;
            }

            $gross_pay = $request->basic_salary + $overtime_pay + ($request->bonus ?? 0) + ($request->allowances ?? 0);
            $net_pay = $gross_pay - ($request->deductions ?? 0) - ($request->tax ?? 0);

            $payment->update([
                'employee_id' => $request->employee_id,
                'pay_period_start' => $request->pay_period_start,
                'pay_period_end' => $request->pay_period_end,
                'basic_salary' => $request->basic_salary,
                'overtime_hours' => $request->overtime_hours ?? 0,
                'overtime_rate' => $request->overtime_rate ?? 0,
                'overtime_pay' => $overtime_pay,
                'bonus' => $request->bonus ?? 0,
                'allowances' => $request->allowances ?? 0,
                'deductions' => $request->deductions ?? 0,
                'tax' => $request->tax ?? 0,
                'gross_pay' => $gross_pay,
                'net_pay' => $net_pay,
                'status' => $request->status,
                'pay_date' => $request->pay_date,
            ]);

            DB::commit();
            return redirect()->route('admin.payments.index')->with('success', 'Payment updated successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->withInput()->with('error', 'Failed to update payment: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified payment from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $payment = Payroll::findOrFail($id);
        $payment->delete();

        return redirect()->route('admin.payments.index')->with('success', 'Payment deleted successfully.');
    }
}
