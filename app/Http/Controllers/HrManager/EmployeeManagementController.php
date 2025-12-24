<?php

namespace App\Http\Controllers\HrManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;

class EmployeeManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:hr_manager']);
    }

    // সব employee দেখাবে (শুধু HR Manager এর scope এ)
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'designation', 'user']);

        // HR Manager হলে নিজের department এর employee গুলো দেখবে
        if (auth()->user()->role === 'hr_manager') {
            $query->where('department_id', auth()->user()->department_id);
        }

        // Filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('first_name', 'like', '%' . $request->search . '%')
                  ->orWhere('last_name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->paginate(15)->appends($request->all());

        $departments = Department::active()->get();
        $designations = Designation::all();

        return view('hr_manager.employees.index', compact('employees', 'departments', 'designations'));
    }

    // নতুন employee add form
    public function create()
    {
        $departments = Department::active()->get();
        $designations = Designation::all();
        return view('hr_manager.employees.create', compact('departments', 'designations'));
    }

    // employee save
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:employees,email',
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
        ]);

        Employee::create($request->all());

        return redirect()->route('hr_manager.employees.index')
                         ->with('success', 'Employee added successfully.');
    }

    // edit employee
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        $departments = Department::active()->get();
        $designations = Designation::all();
        return view('hr_manager.employees.edit', compact('employee', 'departments', 'designations'));
    }

    // update employee
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:employees,email,' . $employee->id,
            'department_id' => 'required|exists:departments,id',
            'designation_id' => 'required|exists:designations,id',
        ]);

        $employee->update($request->all());

        return redirect()->route('hr_manager.employees.index')
                         ->with('success', 'Employee updated successfully.');
    }

    // delete employee
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('hr_manager.employees.index')
                         ->with('success', 'Employee deleted successfully.');
    }
}
