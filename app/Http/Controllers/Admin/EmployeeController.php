<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'designation', 'user']);

        // Apply filters
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('department_id')) {
            $query->byDepartment($request->department_id);
        }

        if ($request->filled('designation_id')) {
            $query->byDesignation($request->designation_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('gender')) {
            $query->byGender($request->gender);
        }

        $employees = $query->paginate(15)->appends($request->all());
        
        $departments = Department::active()->get();
        $designations = Designation::all();
        
        return view('admin.employees.index', compact('employees', 'departments', 'designations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::active()->get();
        $designations = Designation::all();
        return view('admin.employees.create', compact('departments', 'designations'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Custom validation rules
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|unique:employees,email|max:100',
            'phone' => 'nullable|string|max:20',
            'emergency_phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date|before:today',
            'national_id' => 'nullable|string|max:50|unique:employees,national_id',
            'address' => 'nullable|string|max:500',
            'join_date' => 'nullable|date|before_or_equal:today',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'salary' => 'nullable|numeric|min:0|max:999999999.99',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'experience_letter' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'create_user' => 'nullable|boolean',
        ];

        // Add password validation only if create_user is checked
        if ($request->input('create_user') == '1' || $request->input('create_user') === true) {
            $rules['password'] = 'required|min:8|confirmed';
            $rules['email'] = 'required|email|unique:employees,email|unique:users,email|max:100';
        }

        $request->validate($rules);

        try {
            DB::beginTransaction();

            $employeeData = $request->only([
                'name', 'email', 'phone', 'emergency_phone', 'gender', 
                'date_of_birth', 'national_id', 'address', 'join_date', 
                'department_id', 'designation_id', 'salary', 'status'
            ]);

            // Handle file uploads
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $photoName = time() . '_photo_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $photo->storeAs('public/employees/photos', $photoName);
                $employeeData['photo'] = $photoName;
            }

            if ($request->hasFile('certificate')) {
                $certificate = $request->file('certificate');
                $certificateName = time() . '_cert_' . uniqid() . '.' . $certificate->getClientOriginalExtension();
                $certificate->storeAs('public/employees/certificates', $certificateName);
                $employeeData['certificate'] = $certificateName;
            }

            if ($request->hasFile('experience_letter')) {
                $experience = $request->file('experience_letter');
                $experienceName = time() . '_exp_' . uniqid() . '.' . $experience->getClientOriginalExtension();
                $experience->storeAs('public/employees/experience_letters', $experienceName);
                $employeeData['experience_letter'] = $experienceName;
            }

            // Create user account if requested
            if ($request->input('create_user') == '1' && $request->email) {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'role' => 'employee',
                    'phone' => $request->phone,
                    'status' => $request->status ?? 'active',
                ]);
                $employeeData['user_id'] = $user->id;
            }

            Employee::create($employeeData);

            DB::commit();

            return redirect()->route('admin.employees.index')
                            ->with('success', 'Employee created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            // Clean up uploaded files on error
            if (isset($employeeData['photo'])) {
                Storage::delete('public/employees/photos/' . $employeeData['photo']);
            }
            if (isset($employeeData['certificate'])) {
                Storage::delete('public/employees/certificates/' . $employeeData['certificate']);
            }
            if (isset($employeeData['experience_letter'])) {
                Storage::delete('public/employees/experience_letters/' . $employeeData['experience_letter']);
            }

            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to create employee. Error: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load(['department', 'designation', 'user', 'attendances']);
        return view('admin.employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $departments = Department::active()->get();
        $designations = Designation::all();
        return view('admin.employees.edit', compact('employee', 'departments', 'designations'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('employees')->ignore($employee->id)
            ],
            'phone' => 'nullable|string|max:20',
            'emergency_phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date|before:today',
            'national_id' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees')->ignore($employee->id)
            ],
            'address' => 'nullable|string|max:500',
            'join_date' => 'nullable|date|before_or_equal:today',
            'department_id' => 'nullable|exists:departments,id',
            'designation_id' => 'nullable|exists:designations,id',
            'salary' => 'nullable|numeric|min:0|max:999999999.99',
            'status' => 'required|in:active,inactive',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'certificate' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
            'experience_letter' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:5120',
        ]);

        try {
            DB::beginTransaction();

            $employeeData = $request->only([
                'name', 'email', 'phone', 'emergency_phone', 'gender', 
                'date_of_birth', 'national_id', 'address', 'join_date', 
                'department_id', 'designation_id', 'salary', 'status'
            ]);

            $oldFiles = [
                'photo' => $employee->photo,
                'certificate' => $employee->certificate,
                'experience_letter' => $employee->experience_letter
            ];

            // Handle file uploads
            if ($request->hasFile('photo')) {
                $photo = $request->file('photo');
                $photoName = time() . '_photo_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $photo->storeAs('public/employees/photos', $photoName);
                $employeeData['photo'] = $photoName;
            }

            if ($request->hasFile('certificate')) {
                $certificate = $request->file('certificate');
                $certificateName = time() . '_cert_' . uniqid() . '.' . $certificate->getClientOriginalExtension();
                $certificate->storeAs('public/employees/certificates', $certificateName);
                $employeeData['certificate'] = $certificateName;
            }

            if ($request->hasFile('experience_letter')) {
                $experience = $request->file('experience_letter');
                $experienceName = time() . '_exp_' . uniqid() . '.' . $experience->getClientOriginalExtension();
                $experience->storeAs('public/employees/experience_letters', $experienceName);
                $employeeData['experience_letter'] = $experienceName;
            }

            $employee->update($employeeData);

            // Delete old files if new ones were uploaded
            if ($request->hasFile('photo') && $oldFiles['photo']) {
                Storage::delete('public/employees/photos/' . $oldFiles['photo']);
            }
            if ($request->hasFile('certificate') && $oldFiles['certificate']) {
                Storage::delete('public/employees/certificates/' . $oldFiles['certificate']);
            }
            if ($request->hasFile('experience_letter') && $oldFiles['experience_letter']) {
                Storage::delete('public/employees/experience_letters/' . $oldFiles['experience_letter']);
            }

            // Update associated user if exists
            if ($employee->user) {
                $employee->user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'status' => $request->status,
                ]);
            }

            DB::commit();

            return redirect()->route('admin.employees.index')
                            ->with('success', 'Employee updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Failed to update employee. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        try {
            DB::beginTransaction();

            // Delete files
            if ($employee->photo) {
                Storage::delete('public/employees/photos/' . $employee->photo);
            }
            if ($employee->certificate) {
                Storage::delete('public/employees/certificates/' . $employee->certificate);
            }
            if ($employee->experience_letter) {
                Storage::delete('public/employees/experience_letters/' . $employee->experience_letter);
            }

            // Delete associated user if exists
            if ($employee->user) {
                $employee->user->delete();
            }

            $employee->delete();

            DB::commit();

            return redirect()->route('admin.employees.index')
                            ->with('success', 'Employee deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                            ->with('error', 'Failed to delete employee. Please try again.');
        }
    }

    /**
     * Toggle employee status
     */
    public function toggleStatus(Employee $employee)
    {
        try {
            $newStatus = $employee->status === 'active' ? 'inactive' : 'active';
            
            $employee->update(['status' => $newStatus]);
            
            // Update user status if exists
            if ($employee->user) {
                $employee->user->update(['status' => $newStatus]);
            }

            return redirect()->back()
                            ->with('success', "Employee status changed to {$newStatus}!");

        } catch (\Exception $e) {
            return redirect()->back()
                            ->with('error', 'Failed to update status. Please try again.');
        }
    }

    /**
     * Download employee files
     */
    public function downloadFile(Employee $employee, $type)
    {
        $file = null;
        $path = '';

        switch ($type) {
            case 'certificate':
                $file = $employee->certificate;
                $path = 'public/employees/certificates/';
                break;
            case 'experience_letter':
                $file = $employee->experience_letter;
                $path = 'public/employees/experience_letters/';
                break;
            default:
                abort(404);
        }

        if (!$file || !Storage::exists($path . $file)) {
            abort(404);
        }

        return Storage::download($path . $file);
    }
}