<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmployeeAttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:employee']);
    }

    public function index()
    {
        return view('employee.attendance.index');
    }

    public function checkIn(Request $request)
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee profile not found']);
        }

        $today = Carbon::today('Asia/Dhaka');
        
        // Check if already checked in today
        $existingAttendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if ($existingAttendance && $existingAttendance->check_in) {
            return response()->json(['success' => false, 'message' => 'Already checked in today']);
        }

        // Check time restrictions (8 AM to 10 AM Dhaka time)
        $now = Carbon::now('Asia/Dhaka');
        $allowedStart = $today->copy()->setTime(8, 0, 0);
        $allowedEnd = $today->copy()->setTime(22, 0, 0); // Extended to 10 PM for flexibility

        if ($now->lt($allowedStart) || $now->gt($allowedEnd)) {
            return response()->json([
                'success' => false, 
                'message' => 'Check-in is only allowed between 8:00 AM and 10:00 PM'
            ]);
        }

        // Determine status and late fine
        $standardTime = $today->copy()->setTime(9, 0, 0);
        $isLate = $now->gt($standardTime);
        $status = $isLate ? 'late' : 'present';
        $lateFine = 0;

        if ($isLate) {
            $minutesLate = $now->diffInMinutes($standardTime);
            $lateFine = ceil($minutesLate / 30) * 50; // 50 BDT per 30 minutes
        }

        // Create or update attendance
        $attendanceData = [
            'employee_id' => $employee->id,
            'date' => $today,
            'check_in' => $now,
            'status' => $status,
            'is_late' => $isLate,
            'late_fine' => $lateFine,
            'is_weekend' => $today->isWeekend(),
            'is_holiday' => false,
            'check_in_note' => $request->note
        ];

        if ($existingAttendance) {
            $existingAttendance->update($attendanceData);
            $attendance = $existingAttendance;
        } else {
            $attendance = Attendance::create($attendanceData);
        }

        return response()->json([
            'success' => true,
            'message' => $isLate ? 'Checked in successfully (Late arrival)' : 'Checked in successfully',
            'data' => [
                'check_in_time' => $now->format('h:i A'),
                'status' => $status,
                'late_fine' => $lateFine
            ]
        ]);
    }

    public function checkOut(Request $request)
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee profile not found']);
        }

        $today = Carbon::today('Asia/Dhaka');
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in) {
            return response()->json(['success' => false, 'message' => 'You need to check in first']);
        }

        if ($attendance->check_out) {
            return response()->json(['success' => false, 'message' => 'Already checked out today']);
        }

        $now = Carbon::now('Asia/Dhaka');
        $checkIn = Carbon::parse($attendance->check_in);
        
        // Calculate work hours
        $totalMinutes = $now->diffInMinutes($checkIn);
        $hours = floor($totalMinutes / 60);
        $minutes = $totalMinutes % 60;
        $workHours = $hours . 'h ' . $minutes . 'm';

        // Calculate overtime (standard 8 hours)
        $overtimeMinutes = max(0, $totalMinutes - (8 * 60));
        $overtimeHours = floor($overtimeMinutes / 60) . 'h ' . ($overtimeMinutes % 60) . 'm';

        $attendance->update([
            'check_out' => $now,
            'work_hours' => $workHours,
            'overtime_hours' => $overtimeHours,
            'check_out_note' => $request->note
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Checked out successfully',
            'data' => [
                'check_out_time' => $now->format('h:i A'),
                'work_hours' => $workHours
            ]
        ]);
    }

    public function canCheckIn()
    {
        $today = Carbon::today('Asia/Dhaka');
        $now = Carbon::now('Asia/Dhaka');
        $allowedStart = $today->copy()->setTime(8, 0, 0);
        $allowedEnd = $today->copy()->setTime(22, 0, 0);

        return response()->json([
            'can_check_in' => $now->between($allowedStart, $allowedEnd),
            'allowed_start' => '8:00 AM',
            'allowed_end' => '10:00 PM',
            'current_time' => $now->format('h:i A')
        ]);
    }

    public function getTodayAttendance()
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee profile not found']);
        }

        $today = Carbon::today();
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $today)
            ->first();

        if (!$attendance) {
            return response()->json(['success' => false, 'message' => 'No attendance record for today']);
        }

        return response()->json([
            'success' => true,
            'attendance' => [
                'check_in' => $attendance->check_in ? $attendance->check_in->format('h:i A') : null,
                'check_out' => $attendance->check_out ? $attendance->check_out->format('h:i A') : null,
                'status' => $attendance->status,
                'work_hours' => $attendance->work_hours,
                'late_fine' => $attendance->late_fine
            ]
        ]);
    }

    public function getMonthlyStats()
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee profile not found']);
        }

        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $presentDays = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereIn('status', ['present', 'late', 'half_day'])
            ->count();

        $absentDays = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->whereIn('status', ['absent', 'leave'])
            ->count();

        $lateArrivals = Attendance::where('employee_id', $employee->id)
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->where('status', 'late')
            ->count();

        $totalDays = $presentDays + $absentDays;
        $attendanceRate = $totalDays > 0 ? round(($presentDays / $totalDays) * 100, 2) : 0;

        return response()->json([
            'success' => true,
            'stats' => [
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'late_arrivals' => $lateArrivals,
                'attendance_rate' => $attendanceRate
            ]
        ]);
    }

    public function filterHistory(Request $request)
    {
        $employee = auth()->user()->employee;
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee profile not found']);
        }

        $filter = $request->get('filter', 'this_month');
        $query = Attendance::where('employee_id', $employee->id);

        switch ($filter) {
            case 'today':
                $query->whereDate('date', Carbon::today());
                break;
            case 'this_week':
                $query->whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'this_month':
                $query->whereBetween('date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
                break;
            case 'all':
                // No additional filter
                break;
        }

        $attendances = $query->orderBy('date', 'desc')->limit(50)->get();

        $data = $attendances->map(function($attendance) {
            return [
                'date' => $attendance->date->format('M d, Y'),
                'check_in' => $attendance->check_in ? $attendance->check_in->format('h:i A') : '--',
                'check_out' => $attendance->check_out ? $attendance->check_out->format('h:i A') : '--',
                'work_hours' => $attendance->work_hours ?? '--',
                'status_badge' => '<span class="status-badge status-' . str_replace('_', '-', $attendance->status) . '">' . 
                                ucfirst(str_replace('_', ' ', $attendance->status)) . '</span>'
            ];
        });

        return response()->json(['success' => true, 'data' => $data]);
    }
}
