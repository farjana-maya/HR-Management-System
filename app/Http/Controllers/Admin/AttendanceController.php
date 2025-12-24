<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Department;
use App\Models\AttendanceAdjustment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $query = Attendance::with(['employee.department'])
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('department_id')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->paginate(20);

        // Get statistics for today
        $todayStats = $this->getTodayStats();

        // Get filter data
        $employees = Employee::where('status', 'active')->get();
        $departments = Department::all();

        return view('admin.attendance.index', compact(
            'attendances', 
            'todayStats', 
            'employees', 
            'departments'
        ));
    }

    public function show($id)
    {
        $attendance = Attendance::with(['employee.department', 'adjustmentRequests'])
            ->findOrFail($id);

        // Get employee's monthly stats
        $monthlyStats = $this->getEmployeeMonthlyStats($attendance->employee_id);
        
        // Get recent attendance history
        $recentHistory = Attendance::where('employee_id', $attendance->employee_id)
            ->where('id', '!=', $id)
            ->orderBy('date', 'desc')
            ->limit(5)
            ->get();

        return view('admin.attendance.show', compact(
            'attendance',
            'monthlyStats',
            'recentHistory'
        ));
    }

    public function create()
    {
        $employees = Employee::where('status', 'active')->get();
        $departments = Department::all();

        return view('admin.attendance.create', compact('employees', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:present,absent,late,half_day,leave',
            'check_in_note' => 'nullable|string|max:255',
            'check_out_note' => 'nullable|string|max:255',
        ]);

        // Check if attendance already exists
        $existingAttendance = Attendance::where('employee_id', $request->employee_id)
            ->whereDate('date', $request->date)
            ->first();

        if ($existingAttendance) {
            return redirect()->back()
                ->withErrors(['date' => 'Attendance record already exists for this employee on this date.'])
                ->withInput();
        }

        $attendanceData = $this->processAttendanceData($request);
        Attendance::create($attendanceData);

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance record created successfully.');
    }

    public function edit($id)
    {
        $attendance = Attendance::with('employee')->findOrFail($id);
        $employees = Employee::where('status', 'active')->get();
        $departments = Department::all();

        return view('admin.attendance.edit', compact('attendance', 'employees', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:present,absent,late,half_day,leave',
        ]);

        $attendanceData = $this->processAttendanceData($request);
        $attendance->update($attendanceData);

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance record updated successfully.');
    }

    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return redirect()->route('admin.attendance.index')
            ->with('success', 'Attendance record deleted successfully.');
    }

    public function markAllPresent(Request $request)
    {
        $request->validate(['date' => 'required|date']);

        $date = Carbon::parse($request->date);
        $employees = Employee::where('status', 'active')->get();
        $created = 0;

        foreach ($employees as $employee) {
            $exists = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->exists();

            if (!$exists) {
                Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $date,
                    'check_in' => $date->copy()->setTime(9, 0, 0),
                    'check_out' => $date->copy()->setTime(18, 0, 0),
                    'work_hours' => '9h 0m',
                    'overtime_hours' => '1h 0m',
                    'status' => 'present',
                    'is_late' => false,
                    'is_weekend' => $date->isWeekend(),
                    'is_holiday' => false,
                    'late_fine' => 0
                ]);
                $created++;
            }
        }

        return redirect()->back()
            ->with('success', "Marked {$created} employees as present for " . $date->format('M d, Y'));
    }

    // New Export Method
    public function export(Request $request)
    {
        $query = Attendance::with(['employee.department']);

        // Apply same filters as index
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->filled('department_id')) {
            $query->whereHas('employee', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $attendances = $query->orderBy('date', 'desc')->get();

        // Generate CSV
        $filename = 'attendance_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($attendances) {
            $file = fopen('php://output', 'w');
            
            // CSV Headers
            fputcsv($file, [
                'Employee Name',
                'Employee ID', 
                'Department',
                'Date',
                'Check In',
                'Check Out',
                'Work Hours',
                'Status',
                'Late Fine'
            ]);

            // Data rows
            foreach ($attendances as $attendance) {
                fputcsv($file, [
                    $attendance->employee->name ?? 'N/A',
                    $attendance->employee->employee_id ?? 'N/A',
                    $attendance->employee->department->name ?? 'N/A',
                    $attendance->date->format('Y-m-d'),
                    $attendance->check_in ? $attendance->check_in->format('H:i') : '--',
                    $attendance->check_out ? $attendance->check_out->format('H:i') : '--',
                    $attendance->work_hours ?? '--',
                    ucfirst($attendance->status),
                    $attendance->late_fine ?? 0
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // New Report Method
    public function report()
    {
        // Basic attendance statistics
        $totalEmployees = Employee::where('status', 'active')->count();
        $today = Carbon::today();
        
        $todayStats = [
            'total_employees' => $totalEmployees,
            'present_today' => Attendance::whereDate('date', $today)
                ->whereIn('status', ['present', 'late'])
                ->count(),
            'absent_today' => Attendance::whereDate('date', $today)
                ->whereIn('status', ['absent', 'leave'])
                ->count(),
            'late_today' => Attendance::whereDate('date', $today)
                ->where('status', 'late')
                ->count()
        ];

        // Monthly stats
        $startOfMonth = Carbon::now()->startOfMonth();
        $monthlyStats = [
            'total_present' => Attendance::whereBetween('date', [$startOfMonth, $today])
                ->whereIn('status', ['present', 'late'])
                ->count(),
            'total_absent' => Attendance::whereBetween('date', [$startOfMonth, $today])
                ->whereIn('status', ['absent', 'leave'])
                ->count(),
            'average_attendance' => 0
        ];

        if ($totalEmployees > 0) {
            $workingDays = $startOfMonth->diffInDaysFiltered(function($date) {
                return !$date->isWeekend();
            }, $today);
            
            $monthlyStats['average_attendance'] = $workingDays > 0 
                ? round(($monthlyStats['total_present'] / ($totalEmployees * $workingDays)) * 100, 2)
                : 0;
        }

        return view('admin.attendance.report', compact('todayStats', 'monthlyStats'));
    }

    // Helper Methods - FIXED VERSION
    private function processAttendanceData(Request $request)
    {
        $attendanceData = $request->only([
            'employee_id', 'date', 'check_in_note', 'check_out_note', 'status'
        ]);

        // Process check-in and check-out times
        if ($request->check_in) {
            $attendanceData['check_in'] = Carbon::parse($request->date . ' ' . $request->check_in);
        }

        if ($request->check_out) {
            $attendanceData['check_out'] = Carbon::parse($request->date . ' ' . $request->check_out);
        }

        // Calculate work hours and other fields
        if (isset($attendanceData['check_in']) && isset($attendanceData['check_out'])) {
            $checkIn = Carbon::parse($attendanceData['check_in']);
            $checkOut = Carbon::parse($attendanceData['check_out']);
            
            $totalMinutes = $checkOut->diffInMinutes($checkIn);
            $hours = floor($totalMinutes / 60);
            $minutes = $totalMinutes % 60;
            $attendanceData['work_hours'] = $hours . 'h ' . $minutes . 'm';

            // Calculate overtime (assuming 8 hours standard)
            $overtimeMinutes = max(0, $totalMinutes - (8 * 60));
            $attendanceData['overtime_hours'] = floor($overtimeMinutes / 60) . 'h ' . ($overtimeMinutes % 60) . 'm';
        }

        // Check if late and calculate fine - BUT DON'T OVERRIDE STATUS OR FINE IF ADMIN CHOSE PRESENT
        if ($attendanceData['check_in'] ?? false) {
            $standardTime = Carbon::parse($request->date . ' 09:00:00');
            $checkInTime = Carbon::parse($attendanceData['check_in']);
            
            if ($checkInTime->gt($standardTime)) {
                $attendanceData['is_late'] = true;
                $lateMinutes = $checkInTime->diffInMinutes($standardTime);
                
                // Only apply late fine if admin specifically chose 'late' status
                // If admin chose 'present', don't apply late fine (admin override)
                if ($attendanceData['status'] === 'late') {
                    $attendanceData['late_fine'] = ceil($lateMinutes / 30) * 50;
                } else {
                    $attendanceData['late_fine'] = 0; // Admin chose present, so no fine
                }
            } else {
                $attendanceData['is_late'] = false;
                $attendanceData['late_fine'] = 0;
            }
        } else {
            // No check-in time, so not late and no fine
            $attendanceData['is_late'] = false;
            $attendanceData['late_fine'] = 0;
        }

        // Set weekend and holiday flags
        $date = Carbon::parse($request->date);
        $attendanceData['is_weekend'] = $date->isWeekend();
        $attendanceData['is_holiday'] = false;

        return $attendanceData;
    }

    private function getTodayStats()
    {
        $today = Carbon::today();
        
        $totalEmployees = Employee::where('status', 'active')->count();
        $presentToday = Attendance::whereDate('date', $today)
            ->whereIn('status', ['present', 'late'])
            ->count();
        $lateArrivals = Attendance::whereDate('date', $today)
            ->where('status', 'late')
            ->count();
        $absentToday = $totalEmployees - $presentToday;

        $attendanceRate = $totalEmployees > 0 ? round(($presentToday / $totalEmployees) * 100, 2) : 0;

        return [
            'present_today' => $presentToday,
            'absent_today' => $absentToday,
            'late_arrivals' => $lateArrivals,
            'attendance_rate' => $attendanceRate,
        ];
    }

    private function getEmployeeMonthlyStats($employeeId)
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $totalDays = Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->count();

        $presentDays = Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereIn('status', ['present', 'late', 'half_day'])
            ->count();

        $absentDays = Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereIn('status', ['absent', 'leave'])
            ->count();

        $lateArrivals = Attendance::where('employee_id', $employeeId)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->where('status', 'late')
            ->count();

        $attendanceRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;

        return [
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'late_arrivals' => $lateArrivals,
            'attendance_rate' => $attendanceRate
        ];
    }
}