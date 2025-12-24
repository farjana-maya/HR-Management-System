<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\DesignationController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\SalaryController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SearchController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\LeaveController;
use App\Http\Controllers\Admin\TaskController;
use App\Http\Controllers\Admin\HolidayController;
use App\Http\Controllers\Admin\JobController;
use App\Http\Controllers\Admin\SettingController;

// HR Manager Controllers
use App\Http\Controllers\HrManager\HrDashboardController;
use App\Http\Controllers\HrManager\HrEmployeeController;
use App\Http\Controllers\HrManager\HrAttendanceController;
use App\Http\Controllers\HrManager\HrLeaveController;
use App\Http\Controllers\HrManager\HrPayrollController;
use App\Http\Controllers\HrManager\HrRecruitmentController;
use App\Http\Controllers\HrManager\HrReportController;
use App\Http\Controllers\HrManager\HrSystemController;

// Manager Controllers
use App\Http\Controllers\Manager\ManagerController;

// Employee Controllers
use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\Employee\EmployeeAttendanceController;
use App\Http\Controllers\Employee\EmployeeLeaveController;
use App\Http\Controllers\Employee\EmployeeProfileController;
use App\Http\Controllers\Employee\EmployeePayrollController;
use App\Http\Controllers\Employee\EmployeeTaskController;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::name('frontend.')->group(function () {
    Route::get('/', [FrontendController::class, 'index'])->name('index');
    Route::get('/about', [FrontendController::class, 'about'])->name('about');
    Route::get('/employees', [FrontendController::class, 'employees'])->name('employees');
    Route::get('/employees/search', [FrontendController::class, 'searchEmployees'])->name('employees.search');
    Route::get('/department/{id}/employees', [FrontendController::class, 'departmentEmployees'])->name('department.employees');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Outside Middleware)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Home Redirect (Role Based)
|--------------------------------------------------------------------------
*/
Route::get('/home', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    $user = auth()->user();

    switch ($user->role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'hr_manager':
            return redirect()->route('hr.dashboard');
        case 'manager':
            return redirect()->route('manager.dashboard');
        case 'employee':
            return redirect()->route('employee.dashboard');
        default:
            auth()->logout();
            return redirect()->route('login')->with('error', 'Invalid user role.');
    }
})->name('home');

/*
|--------------------------------------------------------------------------
| Protected Routes (Auth + Role Middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // ------------------ Admin Routes ------------------
    
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/search', [SearchController::class, 'search'])->name('search');
        
        // Complete Notification Routes
        Route::prefix('notifications')->name('notifications.')->group(function () {
            Route::get('/', [NotificationController::class, 'index'])->name('index');
            Route::get('/latest', [NotificationController::class, 'latest'])->name('latest');
            Route::post('/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('mark-read');
            Route::post('/{notification}/mark-unread', [NotificationController::class, 'markAsUnread'])->name('mark-unread');
            Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
            Route::delete('/{notification}', [NotificationController::class, 'destroy'])->name('destroy');
            Route::delete('/clear-read', [NotificationController::class, 'clearRead'])->name('clear-read');
            Route::get('/unread-count', [NotificationController::class, 'getUnreadCount'])->name('unread-count');
        });

        Route::resource('companies', CompanyController::class);
        Route::resource('departments', DepartmentController::class);
        Route::resource('designations', DesignationController::class);
        Route::resource('employees', EmployeeController::class);
        Route::post('employees/{employee}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('employees.toggle-status');
        Route::get('employees/{employee}/download/{type}', [EmployeeController::class, 'downloadFile'])->name('employees.download');

        Route::resource('payrolls', PayrollController::class);
        Route::post('payrolls/bulk-generate', [PayrollController::class, 'bulkGenerate'])->name('payrolls.bulk-generate');
        // Enhanced Salary Management Routes
Route::prefix('salaries')->name('salaries.')->group(function () {
    Route::get('/', [SalaryController::class, 'index'])->name('index');
    Route::get('/create', [SalaryController::class, 'create'])->name('create');
    Route::post('/', [SalaryController::class, 'store'])->name('store');
    Route::get('/{salary}', [SalaryController::class, 'show'])->name('show');
    Route::get('/{salary}/edit', [SalaryController::class, 'edit'])->name('edit');
    Route::put('/{salary}', [SalaryController::class, 'update'])->name('update');
    Route::delete('/{salary}', [SalaryController::class, 'destroy'])->name('destroy');
    
    // Bulk Operations
    Route::get('/bulk/update', [SalaryController::class, 'bulkUpdate'])->name('bulk-update');
    Route::post('/bulk/process', [SalaryController::class, 'processBulkUpdate'])->name('process-bulk-update');
    
    // API Endpoints for AJAX
    Route::get('/api/stats', [SalaryController::class, 'getStats'])->name('stats');
    Route::get('/api/search', [SalaryController::class, 'search'])->name('search');
    
    // Export Functions
    Route::get('/export/csv', [SalaryController::class, 'export'])->name('export');
    Route::get('/export/pdf', [SalaryController::class, 'exportPDF'])->name('export.pdf');
    
    // Payslip Generation
    Route::get('/{salary}/payslip', [SalaryController::class, 'generatePayslip'])->name('payslip');
    Route::post('/payslips/bulk', [SalaryController::class, 'generateBulkPayslips'])->name('payslips.bulk');
    
    // Salary History
    Route::get('/{employee}/history', [SalaryController::class, 'salaryHistory'])->name('history');
    
    // Salary Comparison
    Route::get('/compare', [SalaryController::class, 'compareView'])->name('compare');
    Route::post('/compare/data', [SalaryController::class, 'compareData'])->name('compare.data');
});

        Route::resource('payments', PaymentController::class);
        Route::resource('groups', GroupController::class);
        // Attendance Routes
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/create', [AttendanceController::class, 'create'])->name('create');
        Route::post('/', [AttendanceController::class, 'store'])->name('store');
        Route::get('/{attendance}', [AttendanceController::class, 'show'])->name('show');
        Route::get('/{attendance}/edit', [AttendanceController::class, 'edit'])->name('edit');
        Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('update');
        Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('destroy');
        
        // Add these missing routes:
        Route::get('/export/csv', [AttendanceController::class, 'export'])->name('export');
        Route::get('/reports/dashboard', [AttendanceController::class, 'report'])->name('report');
        Route::post('/mark-all-present', [AttendanceController::class, 'markAllPresent'])->name('mark-all-present');
    });
    

        Route::get('/leaves', [App\Http\Controllers\Admin\LeaveController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/{id}', [App\Http\Controllers\Admin\LeaveController::class, 'show'])->name('leaves.show');
    Route::post('/leaves/{id}/status', [App\Http\Controllers\Admin\LeaveController::class, 'updateStatus'])->name('leaves.updateStatus');

        Route::resource('tasks', TaskController::class);
        Route::put('tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.update-status');
        Route::resource('holidays', HolidayController::class);
        Route::resource('jobs', JobController::class);

        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

        // Reports Routes - Updated with leaves and payments routes
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/employee', [ReportController::class, 'employee'])->name('reports.employee');
        Route::get('/reports/attendance', [ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('/reports/payroll', [ReportController::class, 'payroll'])->name('reports.payroll');
        Route::get('/reports/leaves', [ReportController::class, 'leaves'])->name('reports.leaves');
        Route::get('/reports/tasks', [ReportController::class, 'tasks'])->name('reports.tasks');
        Route::get('/reports/departments', [ReportController::class, 'departments'])->name('reports.departments');
    });

    // ------------------ HR Manager Routes ------------------
    Route::middleware(['role:hr_manager'])->prefix('hr')->name('hr.')->group(function () {
        Route::get('/dashboard', [HrDashboardController::class, 'dashboard'])->name('dashboard');

        // API Routes for Dashboard
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('/stats', [HrDashboardController::class, 'getStats'])->name('stats');
            Route::get('/charts', [HrDashboardController::class, 'getCharts'])->name('charts');
        });

        // Employee Management
        Route::prefix('employees')->name('employees.')->group(function () {
            Route::get('/', [HrEmployeeController::class, 'index'])->name('index');
            Route::get('/create', [HrEmployeeController::class, 'create'])->name('create');
            Route::post('/', [HrEmployeeController::class, 'store'])->name('store');
            Route::get('/{employee}', [HrEmployeeController::class, 'show'])->name('show');
            Route::get('/{employee}/edit', [HrEmployeeController::class, 'edit'])->name('edit');
            Route::put('/{employee}', [HrEmployeeController::class, 'update'])->name('update');
            Route::delete('/{employee}', [HrEmployeeController::class, 'destroy'])->name('destroy');
            Route::get('/{employee}/download/{type}', [HrEmployeeController::class, 'downloadFile'])->name('download');
        });
        
        // Attendance Management
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [HrAttendanceController::class, 'index'])->name('index');
            Route::get('/create', [HrAttendanceController::class, 'create'])->name('create');
            Route::post('/', [HrAttendanceController::class, 'store'])->name('store');
            Route::get('/daily-report', [HrAttendanceController::class, 'dailyReport'])->name('daily-report');
            Route::get('/monthly-report', [HrAttendanceController::class, 'monthlyReport'])->name('monthly-report');
        });

        // Leave Management
        Route::prefix('leaves')->name('leaves.')->group(function () {
            Route::get('/', [HrLeaveController::class, 'index'])->name('index');
            Route::get('/create', [HrLeaveController::class, 'create'])->name('create');
            Route::post('/', [HrLeaveController::class, 'store'])->name('store');
            Route::get('/{leave}', [HrLeaveController::class, 'show'])->name('show');
            Route::put('/{leave}', [HrLeaveController::class, 'update'])->name('update');
            Route::get('/calendar', [HrLeaveController::class, 'calendar'])->name('calendar');
            Route::get('/balance-report', [HrLeaveController::class, 'balanceReport'])->name('balance-report');
        });

        // Payroll Management
        Route::prefix('payroll')->name('payroll.')->group(function () {
            Route::get('/', [HrPayrollController::class, 'index'])->name('index');
            Route::get('/{payroll}', [HrPayrollController::class, 'show'])->name('show');
            Route::post('/{payroll}/approve', [HrPayrollController::class, 'approve'])->name('approve');
            Route::post('/{payroll}/reject', [HrPayrollController::class, 'reject'])->name('reject');
            Route::post('/bulk-approve', [HrPayrollController::class, 'bulkApprove'])->name('bulk-approve');
            Route::get('/reports/monthly', [HrPayrollController::class, 'report'])->name('report');
        });

        // Recruitment Management
        Route::prefix('recruitment')->name('recruitment.')->group(function () {
            Route::get('/', [HrRecruitmentController::class, 'index'])->name('index');
            Route::get('/jobs', [HrRecruitmentController::class, 'jobs'])->name('jobs');
            Route::get('/jobs/create', [HrRecruitmentController::class, 'createJob'])->name('jobs.create');
            Route::get('/candidates', [HrRecruitmentController::class, 'candidates'])->name('candidates');
            Route::get('/interviews', [HrRecruitmentController::class, 'interviews'])->name('interviews');
        });

        // Reports & Analytics
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [HrReportController::class, 'index'])->name('index');
            
            // Employee Reports
            Route::get('/employees', [HrReportController::class, 'employees'])->name('employees');
            Route::get('/employees/department-wise', [HrReportController::class, 'employeesDepartmentWise'])->name('employees.department-wise');
            Route::get('/employees/performance', [HrReportController::class, 'employeesPerformance'])->name('employees.performance');
            
            // Attendance Reports
            Route::get('/attendance', [HrReportController::class, 'attendance'])->name('attendance');
            Route::get('/attendance/daily', [HrReportController::class, 'attendanceDaily'])->name('attendance.daily');
            Route::get('/attendance/monthly', [HrReportController::class, 'attendanceMonthly'])->name('attendance.monthly');
            
            // Payroll Reports
            Route::get('/payroll', [HrReportController::class, 'payroll'])->name('payroll');
            Route::get('/payroll/monthly', [HrReportController::class, 'payrollMonthly'])->name('payroll.monthly');
            Route::get('/payroll/yearly', [HrReportController::class, 'payrollYearly'])->name('payroll.yearly');
        });

        // System Management
        Route::prefix('system')->name('system.')->group(function () {
            Route::get('/', [HrSystemController::class, 'index'])->name('index');
            Route::get('/departments', [HrSystemController::class, 'departments'])->name('departments');
            Route::get('/designations', [HrSystemController::class, 'designations'])->name('designations');
            Route::get('/holidays', [HrSystemController::class, 'holidays'])->name('holidays');
            Route::get('/leave-types', [HrSystemController::class, 'leaveTypes'])->name('leave-types');
            Route::get('/settings', [HrSystemController::class, 'settings'])->name('settings');
        });
    });

    // ------------------ Manager Routes ------------------
    Route::middleware(['role:manager'])->prefix('manager')->name('manager.')->group(function () {
        Route::get('/dashboard', [ManagerController::class, 'dashboard'])->name('dashboard');
    });

   // ------------------ Employee Routes (Fixed Version) ------------------
    Route::middleware(['role:employee'])->prefix('employee')->name('employee.')->group(function () {
        Route::get('/dashboard', [EmployeeDashboardController::class, 'dashboard'])->name('dashboard');

      // Profile Routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [App\Http\Controllers\Employee\EmployeeProfileController::class, 'show'])->name('show');
        Route::get('/edit', [App\Http\Controllers\Employee\EmployeeProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [App\Http\Controllers\Employee\EmployeeProfileController::class, 'update'])->name('update');
        
        // Alternative route name for backward compatibility
        Route::get('/index', [App\Http\Controllers\Employee\EmployeeProfileController::class, 'show'])->name('index');
    });



        // Attendance Management - Add these missing routes
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [EmployeeAttendanceController::class, 'index'])->name('index');
            Route::get('/checkin', [EmployeeDashboardController::class, 'checkin'])->name('checkin');
            Route::post('/process-checkin', [EmployeeDashboardController::class, 'processCheckin'])->name('process-checkin');
            
            // Add these missing API routes that your JavaScript needs:
            Route::post('/check-in', [EmployeeAttendanceController::class, 'checkIn'])->name('check-in');
            Route::post('/check-out', [EmployeeAttendanceController::class, 'checkOut'])->name('check-out');
            Route::get('/can-check-in', [EmployeeAttendanceController::class, 'canCheckIn'])->name('can-check-in');
            Route::get('/today', [EmployeeAttendanceController::class, 'getTodayAttendance'])->name('today');
            Route::get('/monthly-stats', [EmployeeAttendanceController::class, 'getMonthlyStats'])->name('monthly-stats');
            Route::get('/history', [EmployeeAttendanceController::class, 'filterHistory'])->name('history');
        });
        // Fixed Leave Management - Changed to match your existing views path
        Route::prefix('leaves')->name('leaves.')->group(function () {
            Route::get('/', [EmployeeLeaveController::class, 'index'])->name('index');
            Route::get('/create', [EmployeeLeaveController::class, 'create'])->name('create');
            Route::post('/', [EmployeeLeaveController::class, 'store'])->name('store');
            Route::get('/{leave}', [EmployeeLeaveController::class, 'show'])->name('show');
            Route::get('/{leave}/edit', [EmployeeLeaveController::class, 'edit'])->name('edit');
            Route::put('/{leave}', [EmployeeLeaveController::class, 'update'])->name('update');
            Route::delete('/{leave}', [EmployeeLeaveController::class, 'destroy'])->name('destroy');
            Route::get('/calendar', [EmployeeLeaveController::class, 'calendar'])->name('calendar');
            Route::get('/balance', [EmployeeLeaveController::class, 'balance'])->name('balance');
        });

        // Task Management
        Route::prefix('tasks')->name('tasks.')->group(function () {
            Route::get('/', [EmployeeTaskController::class, 'index'])->name('index');
            Route::get('/{task}', [EmployeeTaskController::class, 'show'])->name('show');
            Route::put('/{task}/progress', [EmployeeTaskController::class, 'updateProgress'])->name('update-progress');
        });

        // Payroll Management
        Route::prefix('payroll')->name('payroll.')->group(function () {
            Route::get('/', [EmployeePayrollController::class, 'index'])->name('index');
            Route::get('/current', [EmployeePayrollController::class, 'current'])->name('current');
            Route::get('/{payroll}', [EmployeePayrollController::class, 'show'])->name('show');
            Route::get('/download/{payroll}', [EmployeePayrollController::class, 'downloadPayslip'])->name('download');
            Route::get('/yearly-statement', [EmployeePayrollController::class, 'yearlyStatement'])->name('yearly-statement');
            Route::get('/tax-documents', [EmployeePayrollController::class, 'taxDocuments'])->name('tax-documents');
        });

        // Company Information
        Route::prefix('company')->name('company.')->group(function () {
            Route::get('/directory', [EmployeeDashboardController::class, 'employeeDirectory'])->name('directory');
            Route::get('/holidays', [EmployeeDashboardController::class, 'companyHolidays'])->name('holidays');
            Route::get('/policies', [EmployeeDashboardController::class, 'companyPolicies'])->name('policies');
        });
    });


/*
|--------------------------------------------------------------------------
| Additional CSRF Token Route for Meta Tag
|--------------------------------------------------------------------------
*/
Route::get('/csrf-token', function () {
    return response()->json(['token' => csrf_token()]);
});

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return redirect()->route('frontend.index')->with('error', 'Page not found.');
});
});