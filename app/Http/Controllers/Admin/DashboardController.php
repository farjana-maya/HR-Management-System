<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\Payroll;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $presentToday = Attendance::whereDate('check_in', now())->count();
      $monthlyPayroll = Payroll::whereMonth('created_at', now()->month)
    ->get()
    ->sum(function($payroll) {
        return $payroll->basic_salary + $payroll->bonus + $payroll->overtime - $payroll->deduction - $payroll->late_fine;
    });

        $recentActivities = [
            ['type' => 'primary', 'icon' => 'user-plus', 'message' => 'New employee added', 'time' => '2 hours ago'],
            ['type' => 'success', 'icon' => 'building', 'message' => 'New department created', 'time' => '1 day ago'],
        ];

        return view('admin.layouts.Dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'presentToday',
            'monthlyPayroll',
            'recentActivities'
        ));
    }
}
