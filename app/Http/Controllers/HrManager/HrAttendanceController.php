<?php

namespace App\Http\Controllers\HrManager;


use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\AttendanceAdjustment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class HrAttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:hr_manager']);
    }

    /**
     * Display attendance records for HR manager's department
     */
    public function index(Request $request)
    {
        // Get HR manager's department
        $hrManager = Auth::user();
        $hrDepartmentId = $hrManager->employee->department_id ?? null;

        // Build query for department employees only
        $query = Attendance::with(['employee.department', 'employee.designation'])
            ->whereHas('employee', function($q) use ($hrDepartmentId) {
                if ($hrDepartmentId) {
                    $q->where('department_id', $hrDepartmentId)
                      ->where('status', 'active');
                }
            })
            ->orderBy('date', 'desc')
            ->orderBy('check_in', 'desc');

        // Apply filters
        if ($request->filled('date_range')) {
            $dates = explode(' to ', $request->date_range);
            if (count($dates) == 2) {
                $query->whereBetween('date', [$dates[0], $dates[1]]);
            } else {
                $query->whereDate('date', $dates[0]);
            }
        } else {
            // Default to current week
            $query->whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('approval_status')) {
            $query->whereHas('adjustmentRequests', function($q) use ($request) {
                $q->where('status', $request->approval_status);
            });
        }

        // Get paginated results
        $attendances = $query->paginate(20)->appends($request->all());

        // Get department employees for filter
        $employees = Employee::active()
            ->where('department_id', $hrDepartmentId)
            ->orderBy('name')
            ->get();

        // Get department statistics
        $departmentStats = $this->getDepartmentStats($hrDepartmentId);

        // Get pending adjustment requests
        $pendingAdjustments = $this->getPendingAdjustments($hrDepartmentId);

        return view('hr_manager.attendance.index', compact(
            'attendances',
            'employees', 
            'departmentStats',
            'pendingAdjustments'
        ));
    }

    /**
     * Get department attendance statistics
     */
    private function getDepartmentStats($departmentId)
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        
        $totalDeptEmployees = Employee::active()
            ->where('department_id', $departmentId)
            ->count();

        $todayAttendances = Attendance::whereDate('date', $today)
            ->whereHas('employee', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })->get();

        $monthlyAttendances = Attendance::where('date', '>=', $thisMonth)
            ->whereHas('employee', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })->get();

        return [
            'total_employees' => $totalDeptEmployees,
            'present_today' => $todayAttendances->whereIn('status', ['present', 'late', 'half_day'])->count(),
            'absent_today' => $todayAttendances->whereIn('status', ['absent', 'leave'])->count(),
            'pending_requests' => AttendanceAdjustment::where('status', 'pending')
                ->whereHas('attendance.employee', function($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                })->count(),
            'monthly_attendance_rate' => $monthlyAttendances->count() > 0 
                ? round(($monthlyAttendances->whereIn('status', ['present', 'late', 'half_day'])->count() / $monthlyAttendances->count()) * 100, 1)
                : 0
        ];
    }

    /**
     * Get pending adjustment requests for the department
     */
    private function getPendingAdjustments($departmentId)
    {
        return AttendanceAdjustment::with(['attendance.employee'])
            ->where('status', 'pending')
            ->whereHas('attendance.employee', function($q) use ($departmentId) {
                $q->where('department_id', $departmentId);
            })
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Show the form for creating attendance record
     */
    public function create()
    {
        $hrDepartmentId = Auth::user()->employee->department_id ?? null;
        
        $employees = Employee::active()
            ->where('department_id', $hrDepartmentId)
            ->with('department')
            ->orderBy('name')
            ->get();
            
        return view('hr_manager.attendance.create', compact('employees'));
    }

    /**
     * Store a new attendance record
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date|before_or_equal:today',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,half_day,leave',
            'late_fine' => 'nullable|numeric|min:0',
            'check_in_note' => 'nullable|string|max:500',
            'check_out_note' => 'nullable|string|max:500'
        ]);

        // Verify employee is in HR manager's department
        $employee = Employee::findOrFail($request->employee_id);
        $hrDepartmentId = Auth::user()->employee->department_id;
        
        if ($employee->department_id !== $hrDepartmentId) {
            return redirect()->back()
                ->with('error', 'You can only manage attendance for employees in your department.');
        }

        // Check for existing record
        $existing = Attendance::where('employee_id', $request->employee_id)
            ->whereDate('date', $request->date)
            ->first();
            
        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Attendance record already exists for this employee on this date.');
        }

        // Prepare data
        $data = $request->all();
        
        // Convert times
        if ($request->check_in) {
            $data['check_in'] = Carbon::createFromFormat('Y-m-d H:i', $request->date . ' ' . $request->check_in);
        }
        
        if ($request->check_out) {
            $data['check_out'] = Carbon::createFromFormat('Y-m-d H:i', $request->date . ' ' . $request->check_out);
        }

        // Calculate work hours
        if ($request->check_in && $request->check_out) {
            $checkIn = Carbon::createFromFormat('Y-m-d H:i', $request->date . ' ' . $request->check_in);
            $checkOut = Carbon::createFromFormat('Y-m-d H:i', $request->date . ' ' . $request->check_out);
            
            $totalMinutes = $checkOut->diffInMinutes($checkIn);
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            
            $data['work_hours'] = $hours . 'h ' . $minutes . 'm';
            
            $overtimeMinutes = max(0, $totalMinutes - (8 * 60));
            $data['overtime_hours'] = floor($overtimeMinutes / 60) . 'h ' . ($overtimeMinutes % 60) . 'm';
        }

        // Set additional fields
        $data['is_late'] = in_array($request->status, ['late']);
        $data['is_weekend'] = Carbon::parse($request->date)->isWeekend();
        
        Attendance::create($data);

        return redirect()->route('hr.attendance.index')
            ->with('success', 'Attendance recorded successfully for ' . $employee->name);
    }

    /**
     * Display the specified attendance record
     */
    public function show($id)
    {
        $attendance = Attendance::with([
            'employee.department', 
            'employee.designation',
            'adjustmentRequests' => function($q) {
                $q->orderBy('created_at', 'desc');
            }
        ])->findOrFail($id);

        // Verify employee is in HR manager's department
        $hrDepartmentId = Auth::user()->employee->department_id;
        if ($attendance->employee->department_id !== $hrDepartmentId) {
            return redirect()->route('hr.attendance.index')
                ->with('error', 'Access denied. You can only view attendance records for your department.');
        }

        // Get employee monthly stats
        $monthlyStats = $this->getEmployeeMonthlyStats($attendance->employee_id);
        
        // Get recent attendance
        $recentAttendance = Attendance::where('employee_id', $attendance->employee_id)
            ->where('date', '!=', $attendance->date)
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        return view('hr_manager.attendance.show', compact(
            'attendance', 
            'monthlyStats', 
            'recentAttendance'
        ));
    }

    /**
     * Get employee monthly statistics
     */
    private function getEmployeeMonthlyStats($employeeId)
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();
        
        $attendances = Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$currentMonth, $endOfMonth])
            ->get();
        
        return [
            'present_days' => $attendances->whereIn('status', ['present', 'late', 'half_day'])->count(),
            'absent_days' => $attendances->whereIn('status', ['absent', 'leave'])->count(),
            'late_arrivals' => $attendances->where('status', 'late')->count(),
            'total_fine' => $attendances->sum('late_fine'),
            'attendance_rate' => $attendances->count() > 0 
                ? round(($attendances->whereIn('status', ['present', 'late', 'half_day'])->count() / $attendances->count()) * 100, 1)
                : 0
        ];
    }

    /**
     * Approve attendance adjustment request
     */
    public function approveAdjustment(Request $request, $adjustmentId)
    {
        $request->validate([
            'hr_comments' => 'nullable|string|max:1000'
        ]);

        $adjustment = AttendanceAdjustment::with('attendance.employee')
            ->findOrFail($adjustmentId);

        // Verify department access
        $hrDepartmentId = Auth::user()->employee->department_id;
        if ($adjustment->attendance->employee->department_id !== $hrDepartmentId) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        // Update adjustment request
        $adjustment->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'hr_comments' => $request->hr_comments,
        ]);

        // Apply the adjustment to the attendance record
        $this->applyAdjustment($adjustment);

        return response()->json([
            'success' => true,
            'message' => 'Attendance adjustment approved successfully!'
        ]);
    }

    /**
     * Reject attendance adjustment request
     */
    public function rejectAdjustment(Request $request, $adjustmentId)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000'
        ]);

        $adjustment = AttendanceAdjustment::with('attendance.employee')
            ->findOrFail($adjustmentId);

        // Verify department access
        $hrDepartmentId = Auth::user()->employee->department_id;
        if ($adjustment->attendance->employee->department_id !== $hrDepartmentId) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        // Update adjustment request
        $adjustment->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'hr_comments' => $request->rejection_reason,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Attendance adjustment rejected successfully!'
        ]);
    }

    /**
     * Apply approved adjustment to attendance record
     */
    private function applyAdjustment($adjustment)
    {
        $attendance = $adjustment->attendance;
        $adjustmentData = json_decode($adjustment->requested_changes, true);

        // Apply the requested changes
        foreach ($adjustmentData as $field => $value) {
            switch ($field) {
                case 'check_in':
                case 'check_out':
                    $attendance->$field = $value ? Carbon::parse($value) : null;
                    break;
                case 'status':
                    $attendance->status = $value;
                    $attendance->is_late = ($value === 'late');
                    break;
                case 'late_fine':
                    $attendance->late_fine = $value;
                    break;
                default:
                    if (in_array($field, $attendance->getFillable())) {
                        $attendance->$field = $value;
                    }
                    break;
            }
        }

        // Recalculate work hours if both check-in and check-out exist
        if ($attendance->check_in && $attendance->check_out) {
            $totalMinutes = $attendance->check_out->diffInMinutes($attendance->check_in);
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            
            $attendance->work_hours = $hours . 'h ' . $minutes . 'm';
            
            $overtimeMinutes = max(0, $totalMinutes - (8 * 60));
            $attendance->overtime_hours = floor($overtimeMinutes / 60) . 'h ' . ($overtimeMinutes % 60) . 'm';
        }

        $attendance->save();
    }

    /**
     * Generate daily report
     */
    public function dailyReport(Request $request)
    {
        $date = $request->date ?? Carbon::today()->toDateString();
        $hrDepartmentId = Auth::user()->employee->department_id;

        $attendances = Attendance::with(['employee.department', 'employee.designation'])
            ->whereDate('date', $date)
            ->whereHas('employee', function($q) use ($hrDepartmentId) {
                $q->where('department_id', $hrDepartmentId)
                  ->where('status', 'active');
            })
            ->orderBy('check_in')
            ->get();

        // Calculate daily statistics
        $stats = [
            'total_employees' => Employee::active()->where('department_id', $hrDepartmentId)->count(),
            'present' => $attendances->whereIn('status', ['present', 'late', 'half_day'])->count(),
            'absent' => $attendances->whereIn('status', ['absent', 'leave'])->count(),
            'late' => $attendances->where('status', 'late')->count(),
            'on_leave' => $attendances->where('status', 'leave')->count(),
            'total_fines' => $attendances->sum('late_fine'),
            'attendance_rate' => $attendances->count() > 0 
                ? round(($attendances->whereIn('status', ['present', 'late', 'half_day'])->count() / $attendances->count()) * 100, 1)
                : 0
        ];

        return view('hr_manager.attendance.daily_report', compact('attendances', 'stats', 'date'));
    }

    /**
     * Generate monthly report
     */
    public function monthlyReport(Request $request)
    {
        $month = $request->month ?? Carbon::now()->format('Y-m');
        $startDate = Carbon::parse($month)->startOfMonth();
        $endDate = Carbon::parse($month)->endOfMonth();
        $hrDepartmentId = Auth::user()->employee->department_id;

        $attendances = Attendance::with(['employee.department'])
            ->whereBetween('date', [$startDate, $endDate])
            ->whereHas('employee', function($q) use ($hrDepartmentId) {
                $q->where('department_id', $hrDepartmentId)
                  ->where('status', 'active');
            })
            ->get();

        // Group by employee
        $employeeStats = [];
        $employees = Employee::active()->where('department_id', $hrDepartmentId)->get();

        foreach ($employees as $employee) {
            $empAttendances = $attendances->where('employee_id', $employee->id);
            
            $employeeStats[$employee->id] = [
                'employee' => $employee,
                'total_days' => $empAttendances->count(),
                'present_days' => $empAttendances->whereIn('status', ['present', 'late', 'half_day'])->count(),
                'absent_days' => $empAttendances->whereIn('status', ['absent', 'leave'])->count(),
                'late_days' => $empAttendances->where('status', 'late')->count(),
                'total_fines' => $empAttendances->sum('late_fine'),
                'attendance_rate' => $empAttendances->count() > 0 
                    ? round(($empAttendances->whereIn('status', ['present', 'late', 'half_day'])->count() / $empAttendances->count()) * 100, 1)
                    : 0
            ];
        }

        // Overall department statistics
        $overallStats = [
            'total_records' => $attendances->count(),
            'present_count' => $attendances->whereIn('status', ['present', 'late', 'half_day'])->count(),
            'absent_count' => $attendances->whereIn('status', ['absent', 'leave'])->count(),
            'late_count' => $attendances->where('status', 'late')->count(),
            'total_fines' => $attendances->sum('late_fine'),
            'department_attendance_rate' => $attendances->count() > 0 
                ? round(($attendances->whereIn('status', ['present', 'late', 'half_day'])->count() / $attendances->count()) * 100, 1)
                : 0
        ];

        return view('hr_manager.attendance.monthly_report', compact(
            'employeeStats', 
            'overallStats', 
            'month',
            'startDate',
            'endDate'
        ));
    }

    /**
     * View all pending adjustment requests
     */
    public function pendingAdjustments()
    {
        $hrDepartmentId = Auth::user()->employee->department_id;
        
        $pendingAdjustments = AttendanceAdjustment::with([
            'attendance.employee.department',
            'requestedBy'
        ])
        ->where('status', 'pending')
        ->whereHas('attendance.employee', function($q) use ($hrDepartmentId) {
            $q->where('department_id', $hrDepartmentId);
        })
        ->orderBy('created_at', 'desc')
        ->paginate(15);

        return view('hr_manager.attendance.pending_adjustments', compact('pendingAdjustments'));
    }

    /**
     * Export department attendance data
     */
    public function export(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? Carbon::now()->endOfMonth()->toDateString();
        $hrDepartmentId = Auth::user()->employee->department_id;

        $attendances = Attendance::with(['employee.department', 'employee.designation'])
            ->whereBetween('date', [$startDate, $endDate])
            ->whereHas('employee', function($q) use ($hrDepartmentId) {
                $q->where('department_id', $hrDepartmentId)
                  ->where('status', 'active');
            })
            ->orderBy('date', 'desc')
            ->get();

        $filename = 'department_attendance_' . $startDate . '_to_' . $endDate . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($attendances) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'Employee Name',
                'Employee ID',
                'Designation',
                'Date',
                'Check In',
                'Check Out', 
                'Status',
                'Work Hours',
                'Overtime Hours',
                'Late Fine',
                'Check In Note',
                'Check Out Note'
            ]);
            
            // Add data rows
            foreach ($attendances as $attendance) {
                fputcsv($file, [
                    $attendance->employee->name,
                    $attendance->employee->employee_id ?? 'N/A',
                    $attendance->employee->designation->name ?? 'N/A',
                    $attendance->date->format('Y-m-d'),
                    $attendance->check_in ? $attendance->check_in->format('H:i') : 'N/A',
                    $attendance->check_out ? $attendance->check_out->format('H:i') : 'N/A',
                    ucfirst(str_replace('_', ' ', $attendance->status)),
                    $attendance->work_hours ?? 'N/A',
                    $attendance->overtime_hours ?? 'N/A',
                    number_format($attendance->late_fine, 2),
                    $attendance->check_in_note ?? '',
                    $attendance->check_out_note ?? ''
                ]);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk approve multiple adjustment requests
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'adjustment_ids' => 'required|array',
            'adjustment_ids.*' => 'exists:attendance_adjustments,id',
            'bulk_comments' => 'nullable|string|max:1000'
        ]);

        $hrDepartmentId = Auth::user()->employee->department_id;
        $approvedCount = 0;

        foreach ($request->adjustment_ids as $adjustmentId) {
            $adjustment = AttendanceAdjustment::with('attendance.employee')
                ->where('id', $adjustmentId)
                ->where('status', 'pending')
                ->whereHas('attendance.employee', function($q) use ($hrDepartmentId) {
                    $q->where('department_id', $hrDepartmentId);
                })
                ->first();

            if ($adjustment) {
                $adjustment->update([
                    'status' => 'approved',
                    'approved_by' => Auth::id(),
                    'approved_at' => now(),
                    'hr_comments' => $request->bulk_comments ?? 'Bulk approved by HR Manager',
                ]);

                $this->applyAdjustment($adjustment);
                $approvedCount++;
            }
        }

        return redirect()->back()
            ->with('success', "Successfully approved {$approvedCount} adjustment request(s).");
    }
}