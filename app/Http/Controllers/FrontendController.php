<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Company;
use App\Models\User;

class FrontendController extends Controller
{
    /**
     * Display the homepage
     */
    public function index()
    {
        // Get departments for navigation dropdown
        $departments = Department::all();
        
        // Get statistics for the stats section
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
       // $totalCompanies = Company::count();
        
        return view('frontend.index', compact(
            'departments',
            'totalEmployees', 
            'totalDepartments', 
            //'totalCompanies'
        ));
    }

    /**
     * Display about page
     */
    public function about()
    {
        $departments = Department::active()->get();
        
        return view('frontend.about', compact('departments'));
    }

    /**
     * Display all employees
     */
    public function employees()
    {
        $departments = Department::active()->get();
        $employees = Employee::with(['department', 'designation'])
                           ->active()
                           ->paginate(12);
        
        return view('frontend.employees', compact('departments', 'employees'));
    }

    /**
     * Display employees by department
     */
    public function departmentEmployees($departmentId)
    {
        $departments = Department::active()->get();
        $department = Department::findOrFail($departmentId);
        
        $employees = Employee::with(['department', 'designation'])
                           ->where('department_id', $departmentId)
                           ->active()
                           ->paginate(12);
        
        return view('frontend.department-employees', compact(
            'departments', 
            'department', 
            'employees'
        ));
    }

    /**
     * Search employees
     */
    public function searchEmployees(Request $request)
    {
        $departments = Department::active()->get();
        $query = $request->get('search');
        
        $employees = Employee::with(['department', 'designation'])
                           ->where(function($q) use ($query) {
                               $q->where('first_name', 'LIKE', "%{$query}%")
                                 ->orWhere('last_name', 'LIKE', "%{$query}%")
                                 ->orWhere('email', 'LIKE', "%{$query}%")
                                 ->orWhere('employee_id', 'LIKE', "%{$query}%");
                           })
                           ->active()
                           ->paginate(12);
        
        return view('frontend.employees', compact('departments', 'employees', 'query'));
    }
}