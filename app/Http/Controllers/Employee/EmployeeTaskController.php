<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Employee;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeTaskController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        if (!$employee) {
            return redirect()->route('employee.dashboard')
                ->withErrors(['error' => 'Employee profile not found.']);
        }

        $tasks = Task::where('employee_id', $employee->id)
            ->with('assignedBy')
            ->latest()
            ->paginate(10);

        return view('employee.tasks.index', compact('tasks'));
    }

    public function show(Task $task)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        if (!$employee || $task->employee_id !== $employee->id) {
            abort(403, 'Unauthorized access to task.');
        }

        $task->load(['assignedBy']);
        return view('employee.tasks.show', compact('task'));
    }

    public function updateProgress(Request $request, Task $task)
    {
        $user = Auth::user();
        $employee = Employee::where('user_id', $user->id)->first();
        
        if (!$employee || $task->employee_id !== $employee->id) {
            abort(403, 'Unauthorized access to task.');
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
            'progress' => 'required|integer|min:0|max:100',
        ]);

        $oldStatus = $task->status;
        $task->update([
            'status' => $request->status,
            'progress' => $request->progress,
        ]);

        // Notify admin of progress update
        Notification::create([
            'user_id' => $task->assigned_by,
            'title' => 'Task Progress Updated',
            'message' => "Task '{$task->title}' progress updated to {$request->progress}% by {$employee->name}",
            'type' => 'task_progress',
            'data' => json_encode(['task_id' => $task->id, 'progress' => $request->progress]),
        ]);

        // Special notification for completion
        if ($request->status === 'completed' && $oldStatus !== 'completed') {
            Notification::create([
                'user_id' => $task->assigned_by,
                'title' => 'Task Completed',
                'message' => "Task '{$task->title}' has been completed by {$employee->name}",
                'type' => 'task_completed',
                'data' => json_encode(['task_id' => $task->id]),
            ]);
        }

        return redirect()->back()->with('success', 'Task progress updated successfully.');
    }
}