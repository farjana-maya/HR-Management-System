<?php


// 7. HrReportController.php
namespace App\Http\Controllers\HrManager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HrReportController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:hr_manager']);
    }

    public function index()
    {
        return view('hr_manager.reports.index');
    }

    public function employees()
    {
        return view('hr_manager.reports.employees');
    }

    public function departmentWise()
    {
        return view('hr_manager.reports.employees.department_wise');
    }

    public function performance()
    {
        return view('hr_manager.reports.employees.performance');
    }

    public function attendance()
    {
        return view('hr_manager.reports.attendance');
    }

    public function attendanceDaily()
    {
        return view('hr_manager.reports.attendance.daily');
    }

    public function attendanceMonthly()
    {
        return view('hr_manager.reports.attendance.monthly');
    }

    public function payroll()
    {
        return view('hr_manager.reports.payroll');
    }

    public function payrollMonthly()
    {
        return view('hr_manager.reports.payroll.monthly');
    }

    public function payrollYearly()
    {
        return view('hr_manager.reports.payroll.yearly');
    }
}
