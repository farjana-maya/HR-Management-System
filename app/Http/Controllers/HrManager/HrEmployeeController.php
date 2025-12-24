<?php

namespace App\Http\Controllers\HrManager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HrEmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:hr_manager']);
    }

    /**
     * Display a listing of employees
     */
    public function index()
    {
        $employees = Employee::with(['department', 'designation', 'user'])
            ->latest()
            ->paginate(15);
        
        $departments = Department::active()->get();
        $designations = Designation::all();

        return view('hr_manager.employees.index', compact('employees', 'departments', 'designations'));
    }

    /**
     * Show the form for creating a new employee
     */
    public function create()
    {
        $departments = Department::active()->get();
        $designations = Designation::all();

        return view('hr_manager.employees.create', compact('departments', 'designations'));
    }

    /**
     * Store a newly created employee
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // Fixed to min:8
            'phone' => ['nullable', 'string', 'max:20'],
            'emergency_phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', 'in:male,female,other'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'national_id' => ['required', 'string', 'unique:employees'],
            'address' => ['required', 'string', 'max:500'],
            'department_id' => ['required', 'exists:departments,id'],
            'designation_id' => ['required', 'exists:designations,id'],
            'join_date' => ['required', 'date'],
            'salary' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
            'experience_letter' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
            'create_user_account' => ['nullable', 'boolean'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Create User Account if requested
            $user = null;
            if ($request->has('create_user_account')) {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'employee',
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'status' => $request->status,
                ]);
            }

            // Handle file uploads
            $profilePath = null;
            $certificatePath = null;
            $experienceLetterPath = null;

            if ($request->hasFile('profile_photo')) {
                $profilePath = $request->file('profile_photo')->store('employees/profiles', 'public');
            }

            if ($request->hasFile('certificate')) {
                $certificatePath = $request->file('certificate')->store('employees/certificates', 'public');
            }

            if ($request->hasFile('experience_letter')) {
                $experienceLetterPath = $request->file('experience_letter')->store('employees/experience_letters', 'public');
            }

            // Create Employee
            $employee = Employee::create([
                'user_id' => $user ? $user->id : null,
                'employee_id' => $this->generateEmployeeId(),
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'emergency_phone' => $request->emergency_phone,
                'gender' => $request->gender,
                'date_of_birth' => $request->date_of_birth,
                'national_id' => $request->national_id,
                'address' => $request->address,
                'department_id' => $request->department_id,
                'designation_id' => $request->designation_id,
                'join_date' => $request->join_date,
                'salary' => $request->salary,
                'status' => $request->status,
                'profile_photo' => $profilePath,
                'certificate' => $certificatePath,
                'experience_letter' => $experienceLetterPath,
                'created_by' => auth()->id(),
            ]);

            // CREATE ADMIN NOTIFICATION - This is the key part you're missing
            AdminNotification::createNotification(
                'new_employee',
                'New Employee Added',
                "HR Manager has added a new employee: {$employee->name} ({$employee->employee_id}) in " . $employee->department->name . " department.",
                route('admin.employees.show', $employee->id), // Link to view employee details
                [
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->name,
                    'employee_code' => $employee->employee_id,
                    'department' => $employee->department->name,
                    'designation' => $employee->designation->name,
                    'added_by' => auth()->user()->name,
                ],
                auth()->id() // HR Manager who added the employee
            );

            DB::commit();

            return redirect()->route('hr_manager.employees.index')
                ->with('success', 'Employee created successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            
            // Delete uploaded files if employee creation failed
            if ($profilePath) Storage::disk('public')->delete($profilePath);
            if ($certificatePath) Storage::disk('public')->delete($certificatePath);
            if ($experienceLetterPath) Storage::disk('public')->delete($experienceLetterPath);

            return redirect()->back()
                ->with('error', 'Failed to create employee. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified employee
     */
    public function show(Employee $employee)
    {
        $employee->load(['department', 'designation', 'user', 'createdBy']);
        return view('hr_manager.employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified employee
     */
    public function edit(Employee $employee)
    {
        $departments = Department::active()->get();
        $designations = Designation::all();
        
        return view('hr_manager.employees.edit', compact('employee', 'departments', 'designations'));
    }

    /**
     * Update the specified employee
     */
    public function update(Request $request, Employee $employee)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . ($employee->user_id ?? 'NULL')],
            'phone' => ['nullable', 'string', 'max:20'],
            'emergency_phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['required', 'in:male,female,other'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'national_id' => ['required', 'string', 'unique:employees,national_id,' . $employee->id],
            'address' => ['required', 'string', 'max:500'],
            'department_id' => ['required', 'exists:departments,id'],
            'designation_id' => ['required', 'exists:designations,id'],
            'join_date' => ['required', 'date'],
            'salary' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'certificate' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
            'experience_letter' => ['nullable', 'file', 'mimes:pdf,jpeg,png,jpg', 'max:5120'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // Update User Account if exists
            if ($employee->user) {
                $employee->user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'status' => $request->status,
                ]);
            }

            // Handle file uploads
            if ($request->hasFile('profile_photo')) {
                // Delete old file
                if ($employee->profile_photo) {
                    Storage::disk('public')->delete($employee->profile_photo);
                }
                $employee->profile_photo = $request->file('profile_photo')->store('employees/profiles', 'public');
            }

            if ($request->hasFile('certificate')) {
                if ($employee->certificate) {
                    Storage::disk('public')->delete($employee->certificate);
                }
                $employee->certificate = $request->file('certificate')->store('employees/certificates', 'public');
            }

            if ($request->hasFile('experience_letter')) {
                if ($employee->experience_letter) {
                    Storage::disk('public')->delete($employee->experience_letter);
                }
                $employee->experience_letter = $request->file('experience_letter')->store('employees/experience_letters', 'public');
            }

            // Update Employee
            $employee->update($request->except(['profile_photo', 'certificate', 'experience_letter']));

            // CREATE ADMIN NOTIFICATION FOR UPDATE
            AdminNotification::createNotification(
                'employee_updated',
                'Employee Information Updated',
                "HR Manager has updated employee information for: {$employee->name} ({$employee->employee_id})",
                route('admin.employees.show', $employee->id),
                [
                    'employee_id' => $employee->id,
                    'employee_name' => $employee->name,
                    'employee_code' => $employee->employee_id,
                    'updated_by' => auth()->user()->name,
                ],
                auth()->id()
            );

            DB::commit();

            return redirect()->route('hr_manager.employees.index')
                ->with('success', 'Employee updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Failed to update employee. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified employee
     */
    public function destroy(Employee $employee)
    {
        try {
            DB::beginTransaction();

            $employeeName = $employee->name;
            $employeeId = $employee->employee_id;

            // Delete associated user if exists
            if ($employee->user) {
                $employee->user->delete();
            }

            // Delete uploaded files
            if ($employee->profile_photo) {
                Storage::disk('public')->delete($employee->profile_photo);
            }
            if ($employee->certificate) {
                Storage::disk('public')->delete($employee->certificate);
            }
            if ($employee->experience_letter) {
                Storage::disk('public')->delete($employee->experience_letter);
            }

            $employee->delete();

            // CREATE ADMIN NOTIFICATION FOR DELETION
            AdminNotification::createNotification(
                'employee_deleted',
                'Employee Deleted',
                "HR Manager has deleted employee: {$employeeName} ({$employeeId})",
                null, // No link since employee is deleted
                [
                    'employee_name' => $employeeName,
                    'employee_code' => $employeeId,
                    'deleted_by' => auth()->user()->name,
                ],
                auth()->id()
            );

            DB::commit();

            return redirect()->route('hr.employees.index')
                ->with('success', 'Employee deleted successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            
            return redirect()->back()
                ->with('error', 'Failed to delete employee. Please try again.');
        }
    }

    /**
     * Download employee file
     */
    public function downloadFile(Employee $employee, $type)
    {
        $filePath = null;
        $fileName = null;

        switch ($type) {
            case 'profile':
                $filePath = $employee->profile_photo;
                $fileName = "profile_{$employee->employee_id}." . pathinfo($filePath, PATHINFO_EXTENSION);
                break;
            case 'certificate':
                $filePath = $employee->certificate;
                $fileName = "certificate_{$employee->employee_id}." . pathinfo($filePath, PATHINFO_EXTENSION);
                break;
            case 'experience':
                $filePath = $employee->experience_letter;
                $fileName = "experience_{$employee->employee_id}." . pathinfo($filePath, PATHINFO_EXTENSION);
                break;
        }

        if (!$filePath || !Storage::disk('public')->exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return Storage::disk('public')->download($filePath, $fileName);
    }

    /**
     * Generate unique employee ID
     */
    private function generateEmployeeId()
    {
        $year = date('Y');
        $lastEmployee = Employee::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastEmployee) {
            $lastNumber = (int) substr($lastEmployee->employee_id, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "EMP{$year}{$newNumber}";
    }
}