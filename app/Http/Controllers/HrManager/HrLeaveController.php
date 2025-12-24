<?php

// 4. HrLeaveController.php
namespace App\Http\Controllers\HrManager;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Http\Request;

class HrLeaveController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:hr_manager']);
    }

    public function index()
    {
        $leaves = Leave::with('employee')->latest()->paginate(15);
        return view('hr_manager.leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'active')->get();
        return view('hr_manager.leaves.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|in:sick,annual,maternity,paternity,personal,emergency',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        $days_requested = now()->parse($request->start_date)->diffInDays(now()->parse($request->end_date)) + 1;

        Leave::create([
            ...$validated,
            'days_requested' => $days_requested,
            'status' => 'pending'
        ]);

        return redirect()->route('hr.leaves.index')->with('success', 'Leave created successfully');
    }

    public function show($id)
    {
        $leave = Leave::with(['employee', 'approver'])->findOrFail($id);
        return view('hr_manager.leaves.show', compact('leave'));
    }

    public function edit($id)
    {
