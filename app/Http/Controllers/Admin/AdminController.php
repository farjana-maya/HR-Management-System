<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;   

class AdminController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Show the admin dashboard.
     */
    public function dashboard()
    {
        try {
            // Get basic statistics
            $totalEmployees = Employee::where('status', 'active')->count();
            $totalDepartments = Department::where('status', 'active')->count();
            
            // Get today's attendance (employees who checked in)
            $presentToday = Attendance::whereDate('date', Carbon::today())
                                    ->whereNotNull('check_in')
                                    ->count();
            
            // Calculate monthly payroll (sum of all active employee salaries)
            $monthlyPayroll = Employee::where('status', 'active')
                                    ->whereNotNull('salary')
                                    ->sum('salary');

            // Get recent activities
            $recentActivities = $this->getRecentActivities();

            // Get employee growth data (last 6 months)
            $employeeGrowthData = $this->getEmployeeGrowthData();

            // Get department distribution data
            $departmentData = $this->getDepartmentDistribution();

            return view('admin.dashboard', compact(
                'totalEmployees',
                'totalDepartments', 
                'presentToday',
                'monthlyPayroll',
                'recentActivities',
                'employeeGrowthData',
                'departmentData'
            ));
            
        } catch (\Exception $e) {
            // Fallback with default values if any error occurs
            return view('admin.dashboard', [
                'totalEmployees' => 0,
                'totalDepartments' => 0,
                'presentToday' => 0,
                'monthlyPayroll' => 0,
                'recentActivities' => [],
                'employeeGrowthData' => ['labels' => [], 'data' => []],
                'departmentData' => ['labels' => [], 'data' => []]
            ]);
        }
    }

    /**
     * Get recent activities for dashboard
     */
    private function getRecentActivities()
    {
        $activities = [];

        try {
            // Get recent employee additions
            $recentEmployees = Employee::latest()
                                     ->take(5)
                                     ->get();
            
            foreach ($recentEmployees as $employee) {
                $departmentName = $employee->department ? $employee->department->name : 'Unknown';
                
                $activities[] = [
                    'type' => 'success',
                    'icon' => 'user-plus',
                    'message' => "New employee {$employee->name} added to {$departmentName} department",
                    'time' => $employee->created_at->diffForHumans(),
                    'created_at' => $employee->created_at
                ];
            }

            // Get recent department additions
            $recentDepartments = Department::latest()
                                         ->take(3)
                                         ->get();
            
            foreach ($recentDepartments as $department) {
                $activities[] = [
                    'type' => 'info',
                    'icon' => 'building',
                    'message' => "New department '{$department->name}' created",
                    'time' => $department->created_at->diffForHumans(),
                    'created_at' => $department->created_at
                ];
            }

            // Sort activities by creation time (newest first)
            usort($activities, function($a, $b) {
                return $b['created_at'] <=> $a['created_at'];
            });

            return array_slice($activities, 0, 10);
            
        } catch (\Exception $e) {
            return [];
        }
    }

    /**
     * Get employee growth data for chart
     */
    private function getEmployeeGrowthData()
    {
        try {
            $months = [];
            $data = [];
            
            for ($i = 5; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $months[] = $date->format('M');
                
                // Count employees created up to this month
                $count = Employee::whereDate('created_at', '<=', $date->endOfMonth())
                               ->count();
                $data[] = $count;
            }

            return [
                'labels' => $months,
                'data' => $data
            ];
            
        } catch (\Exception $e) {
            return ['labels' => [], 'data' => []];
        }
    }

    /**
     * Get department distribution data
     */
    private function getDepartmentDistribution()
    {
        try {
            $departments = Department::withCount('employees')
                                    ->having('employees_count', '>', 0)
                                    ->get();

            $labels = $departments->pluck('name')->toArray();
            $data = $departments->pluck('employees_count')->toArray();

            return [
                'labels' => $labels,
                'data' => $data
            ];
            
        } catch (\Exception $e) {
            return ['labels' => [], 'data' => []];
        }
    }
}