<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\Leave;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_employees' => Employee::count(),
            'active_employees' => Employee::where('status', 'active')->count(),
            'total_departments' => Department::count(),
            'total_payrolls' => Payroll::count(),
            'total_leaves' => Leave::count(),
            'pending_leaves' => Leave::where('status', 'pending')->count(),
            'total_tasks' => Task::count(),
            'completed_tasks' => Task::where('status', 'completed')->count(),
            'monthly_payroll' => Payroll::whereMonth('created_at', now()->month)->sum('net_pay'),
            'attendance_rate' => $this->calculateAttendanceRate(),
        ];
        
        return view('admin.reports.index', compact('stats'));
    }

    public function employee(Request $request)
    {
        $query = Employee::with(['department', 'designation', 'currentSalaryStructure']);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->paginate(20);
        $departments = Department::all();
        $designations = Designation::all();
        
        $totalEmployees = Employee::count();
        $activeCount = Employee::where('status', 'active')->count();
        $inactiveCount = Employee::where('status', 'inactive')->count();
        $departmentsCount = Department::count();

        return view('admin.reports.employee', compact('employees', 'departments', 'designations', 'totalEmployees', 'activeCount', 'inactiveCount', 'departmentsCount'));
    }

    public function attendance(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        
        $attendances = Attendance::with('employee')
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->paginate(20);
            
        $stats = [
            'total_records' => Attendance::whereMonth('date', $month)->whereYear('date', $year)->count(),
            'present_count' => Attendance::whereMonth('date', $month)->whereYear('date', $year)->where('status', 'present')->count(),
            'absent_count' => Attendance::whereMonth('date', $month)->whereYear('date', $year)->where('status', 'absent')->count(),
            'late_count' => Attendance::whereMonth('date', $month)->whereYear('date', $year)->where('status', 'late')->count(),
        ];

        return view('admin.reports.attendance', compact('attendances', 'stats', 'month', 'year'));
    }

    public function payroll(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        
        $payrolls = Payroll::with(['employee.department'])
            ->whereMonth('pay_period_start', $month)
            ->whereYear('pay_period_start', $year)
            ->paginate(20);
            
        $stats = [
            'total_payrolls' => $payrolls->total(),
            'total_gross_pay' => Payroll::whereMonth('pay_period_start', $month)->whereYear('pay_period_start', $year)->sum('gross_pay'),
            'total_net_pay' => Payroll::whereMonth('pay_period_start', $month)->whereYear('pay_period_start', $year)->sum('net_pay'),
            'total_deductions' => Payroll::whereMonth('pay_period_start', $month)->whereYear('pay_period_start', $year)->sum('deductions'),
            'by_department' => Payroll::with('employee.department')
                ->whereMonth('pay_period_start', $month)
                ->whereYear('pay_period_start', $year)
                ->get()
                ->groupBy('employee.department.name')
                ->map(function($group) {
                    return [
                        'count' => $group->count(),
                        'total_net_pay' => $group->sum('net_pay')
                    ];
                })
        ];

        return view('admin.reports.payroll', compact('payrolls', 'stats', 'month', 'year'));
    }

    public function leaves(Request $request)
    {
        $query = Leave::with(['employee.department']);
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('leave_type')) {
            $query->where('leave_type', $request->leave_type);
        }

        $leaves = $query->latest()->paginate(20);
        
        $stats = [
            'total' => Leave::count(),
            'pending' => Leave::where('status', 'pending')->count(),
            'approved' => Leave::where('status', 'approved')->count(),
            'rejected' => Leave::where('status', 'rejected')->count(),
            'by_type' => Leave::select('leave_type', DB::raw('count(*) as total'))
                ->groupBy('leave_type')
                ->get()
        ];

        return view('admin.reports.leaves', compact('leaves', 'stats'));
    }

    public function tasks(Request $request)
    {
        $query = Task::with(['employee', 'assignedBy']);
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tasks = $query->latest()->paginate(20);
        
        $stats = [
            'total' => Task::count(),
            'pending' => Task::where('status', 'pending')->count(),
            'in_progress' => Task::where('status', 'in_progress')->count(),
            'completed' => Task::where('status', 'completed')->count(),
            'by_priority' => Task::select('priority', DB::raw('count(*) as total'))
                ->groupBy('priority')
                ->get()
        ];

        return view('admin.reports.tasks', compact('tasks', 'stats'));
    }

    public function departments()
    {
        $departments = Department::withCount(['employees'])->get();
        
        $stats = [
            'total_departments' => $departments->count(),
            'total_employees' => $departments->sum('employees_count'),
            'avg_employees_per_dept' => $departments->count() > 0 ? round($departments->sum('employees_count') / $departments->count(), 1) : 0
        ];

        return view('admin.reports.departments', compact('departments', 'stats'));
    }

    private function calculateAttendanceRate()
    {
        $thisMonth = now()->startOfMonth();
        $workingDays = now()->diffInWeekdays($thisMonth) + 1;
        $totalEmployees = Employee::where('status', 'active')->count();
        
        if ($totalEmployees == 0 || $workingDays == 0) return 0;
        
        $presentDays = Attendance::where('date', '>=', $thisMonth)
            ->whereIn('status', ['present', 'late'])
            ->count();
            
        return round(($presentDays / ($totalEmployees * $workingDays)) * 100, 1);
    }
}