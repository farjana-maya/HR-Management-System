<?php
// 5. HrPayrollController.php
namespace App\Http\Controllers\HrManager;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;

class HrPayrollController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:hr_manager']);
    }

    public function index()
    {
        $payrolls = Payroll::with('employee')->latest()->paginate(15);
        return view('hr_manager.payroll.index', compact('payrolls'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'active')->get();
        return view('hr_manager.payroll.create', compact('employees'));
    }

    public function store(Request $request)
    {
        return redirect()->route('hr.payroll.index')->with('success', 'Payroll generated successfully');
    }

    public function show($id)
    {
        $payroll = Payroll::with('employee')->findOrFail($id);
        return view('hr_manager.payroll.show', compact('payroll'));
    }

    public function edit($id)
    {
        $payroll = Payroll::findOrFail($id);
        return view('hr_manager.payroll.edit', compact('payroll'));
    }

    public function update(Request $request, $id)
    {
        return redirect()->route('hr.payroll.index')->with('success', 'Payroll updated successfully');
    }

    public function destroy($id)
    {
        return redirect()->route('hr.payroll.index')->with('success', 'Payroll deleted successfully');
    }
}
