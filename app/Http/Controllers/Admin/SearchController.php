<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Company;
use App\Models\Designation;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return redirect()->route('admin.dashboard');
        }
        
        $results = [
            'employees' => Employee::where('name', 'LIKE', "%{$query}%")
                ->orWhere('email', 'LIKE', "%{$query}%")
                ->orWhere('employee_id', 'LIKE', "%{$query}%")
                ->with(['department', 'designation', 'company'])
                ->take(10)
                ->get(),
                
            'departments' => Department::where('name', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->with('company')
                ->take(10)
                ->get(),
                
            'companies' => Company::where('name', 'LIKE', "%{$query}%")
                ->orWhere('email', 'LIKE', "%{$query}%")
                ->take(10)
                ->get(),
                
            'designations' => Designation::where('title', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->with('department')
                ->take(10)
                ->get(),
        ];
        
        return view('admin.search.results', compact('results', 'query'));
    }
}