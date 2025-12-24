<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Leave;
use App\Models\Employee;
use Carbon\Carbon;

class EmployeeLeaveController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:employee']);
    }

    /**
     * Get the current employee record
     */
    private function getCurrentEmployee()
    {
        return Employee::where('user_id', auth()->id())->first();
    }

    /**
     * Get the current employee ID
     */
    private function getCurrentEmployeeId()
    {
        $employee = $this->getCurrentEmployee();
        return $employee ? $employee->id : null;
    }

    /**
     * Display a listing of employee's leaves
     */
    public function index()
    {
        $employeeId = $this->getCurrentEmployeeId();
        
        if (!$employeeId) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee profile not found.');
        }
        
        $leaves = Leave::where('employee_id', $employeeId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('employee.leaves.index', compact('leaves'));
    }

    /**
     * Show the form for creating a new leave request
     */
    public function create()
    {
        $employeeId = $this->getCurrentEmployeeId();
        
        if (!$employeeId) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee profile not found.');
        }

        $leaveTypes = $this->getLeaveTypes();
        $leaveBalance = $this->getLeaveBalance();
        
        return view('employee.leaves.create', compact('leaveTypes', 'leaveBalance'));
    }

    /**
     * Store a newly created leave request
     */
    public function store(Request $request)
    {
        $request->validate([
            'leave_type' => 'required|in:sick,annual,maternity,paternity,personal,emergency',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500'
        ]);

        $employeeId = $this->getCurrentEmployeeId();
        
        if (!$employeeId) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee profile not found.');
        }
        
        // Calculate total days
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $daysRequested = $startDate->diffInDays($endDate) + 1;

        // Check for overlapping leaves
        $overlapping = Leave::where('employee_id', $employeeId)
            ->where('status', '!=', 'rejected')
            ->where(function($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                      ->orWhere(function($q) use ($request) {
                          $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                      });
            })
            ->exists();

        if ($overlapping) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'You already have a leave request for the selected dates.');
        }

        Leave::create([
            'employee_id' => $employeeId,
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'days_requested' => $daysRequested,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return redirect()->route('employee.leaves.index')
            ->with('success', 'Leave request submitted successfully!');
    }

    /**
     * Display the specified leave
     */
    public function show(Leave $leave)
    {
        $employeeId = $this->getCurrentEmployeeId();
        
        if ($leave->employee_id !== $employeeId) {
            abort(403);
        }

        return view('employee.leaves.show', compact('leave'));
    }

    /**
     * Show the form for editing the specified leave
     */
    public function edit(Leave $leave)
    {
        $employeeId = $this->getCurrentEmployeeId();
        
        if ($leave->employee_id !== $employeeId || $leave->status !== 'pending') {
            abort(403);
        }

        $leaveTypes = $this->getLeaveTypes();
        $leaveBalance = $this->getLeaveBalance();
        
        return view('employee.leaves.edit', compact('leave', 'leaveTypes', 'leaveBalance'));
    }

    /**
     * Update the specified leave
     */
    public function update(Request $request, Leave $leave)
    {
        $employeeId = $this->getCurrentEmployeeId();
        
        if ($leave->employee_id !== $employeeId || $leave->status !== 'pending') {
            abort(403);
        }

        $request->validate([
            'leave_type' => 'required|in:sick,annual,maternity,paternity,personal,emergency',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500'
        ]);

        // Calculate total days
        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        $daysRequested = $startDate->diffInDays($endDate) + 1;

        $leave->update([
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'days_requested' => $daysRequested,
            'reason' => $request->reason
        ]);

        return redirect()->route('employee.leaves.index')
            ->with('success', 'Leave request updated successfully!');
    }

    /**
     * Remove the specified leave
     */
    public function destroy(Leave $leave)
    {
        $employeeId = $this->getCurrentEmployeeId();
        
        if ($leave->employee_id !== $employeeId || $leave->status !== 'pending') {
            abort(403);
        }

        $leave->delete();

        return redirect()->route('employee.leaves.index')
            ->with('success', 'Leave request cancelled successfully!');
    }

    /**
     * Show leave calendar
     */
    public function calendar()
    {
        $employeeId = $this->getCurrentEmployeeId();
        
        if (!$employeeId) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee profile not found.');
        }
        
        $leaves = Leave::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->get();

        $events = $leaves->map(function($leave) {
            return [
                'title' => ucfirst($leave->leave_type),
                'start' => $leave->start_date,
                'end' => Carbon::parse($leave->end_date)->addDay()->toDateString(),
                'backgroundColor' => $this->getLeaveColor($leave->leave_type),
                'borderColor' => $this->getLeaveColor($leave->leave_type),
            ];
        });

        return view('employee.leaves.calendar', compact('events'));
    }

    /**
     * Show leave balance
     */
    public function balance()
    {
        $leaveBalance = $this->getDetailedLeaveBalance();
        
        return view('employee.leaves.balance', compact('leaveBalance'));
    }

    /**
     * Get leave types (using enum values)
     */
    private function getLeaveTypes()
    {
        return collect([
            'sick' => 'Sick Leave',
            'annual' => 'Annual Leave', 
            'maternity' => 'Maternity Leave',
            'paternity' => 'Paternity Leave',
            'personal' => 'Personal Leave',
            'emergency' => 'Emergency Leave'
        ])->map(function($name, $value) {
            return (object)[
                'value' => $value,
                'name' => $name,
                'days_allowed' => $this->getDefaultDays($value)
            ];
        });
    }

    /**
     * Get default days for leave type
     */
    private function getDefaultDays($leaveType)
    {
        $defaults = [
            'annual' => 21,
            'sick' => 10,
            'personal' => 5,
            'emergency' => 3,
            'maternity' => 90,
            'paternity' => 15
        ];

        return $defaults[$leaveType] ?? 5;
    }

    /**
     * Get simple leave balance
     */
    private function getLeaveBalance()
    {
        return [
            'annual' => 15,
            'sick' => 8,
            'personal' => 3,
            'emergency' => 2,
            'maternity' => 90,
            'paternity' => 15
        ];
    }

    /**
     * Get detailed leave balance
     */
    private function getDetailedLeaveBalance()
    {
        $employeeId = $this->getCurrentEmployeeId();
        
        if (!$employeeId) {
            return collect();
        }
        
        $currentYear = date('Y');
        
        // Get used leave days for current year grouped by leave type
        $usedLeaves = Leave::where('employee_id', $employeeId)
            ->where('status', 'approved')
            ->whereYear('start_date', $currentYear)
            ->get()
            ->groupBy('leave_type')
            ->map(function($leaves) {
                return $leaves->sum('days_requested');
            });

        $leaveTypes = $this->getLeaveTypes();
        
        return $leaveTypes->map(function($type) use ($usedLeaves) {
            $used = $usedLeaves->get($type->value, 0);
            $allowed = $type->days_allowed;
            
            return [
                'type' => $type->name,
                'allowed' => $allowed,
                'used' => $used,
                'remaining' => max(0, $allowed - $used),
                'percentage' => $allowed > 0 ? round(($used / $allowed) * 100) : 0
            ];
        });
    }

    /**
     * Get leave color for calendar
     */
    private function getLeaveColor($leaveType)
    {
        $colors = [
            'annual' => '#10b981',    // Green
            'sick' => '#ef4444',      // Red
            'personal' => '#f59e0b',  // Orange
            'emergency' => '#8b5cf6', // Purple
            'maternity' => '#ec4899', // Pink
            'paternity' => '#06b6d4', // Cyan
        ];

        return $colors[$leaveType] ?? '#6b7280';
    }
}