<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Employee;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['employee', 'assignedBy'])->latest()->paginate(15);
        return view('admin.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $employees = Employee::active()->with('user')->get();
        return view('admin.tasks.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date|after:today',
            'priority' => 'required|in:low,medium,high',
        ]);

        $task = Task::create([
            'employee_id' => $request->employee_id,
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'priority' => $request->priority,
            'assigned_by' => auth()->id(),
            'assigned_at' => now(),
            'status' => 'pending',
            'progress' => 0,
        ]);

        $employee = Employee::with('user')->find($request->employee_id);
        
        // Create notification
        Notification::create([
            'user_id' => $employee->user_id,
            'title' => 'New Task Assigned',
            'message' => "You have been assigned a new task: {$task->title}",
            'type' => 'task',
            'data' => json_encode(['task_id' => $task->id]),
        ]);

        // Send email
        if ($employee->user && $employee->user->email) {
            try {
                Mail::send('emails.task-assigned', compact('task', 'employee'), function($message) use ($employee) {
                    $message->to($employee->user->email)
                           ->subject('New Task Assigned - ' . config('app.name'));
                });
            } catch (\Exception $e) {
                // Log email error but don't fail the request
            }
        }

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task assigned successfully and notification sent.');
    }

    public function show(Task $task)
    {
        $task->load(['employee.user', 'assignedBy']);
        return view('admin.tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
            'progress' => 'required|integer|min:0|max:100',
        ]);

        $oldStatus = $task->status;
        $task->update([
            'status' => $request->status,
            'progress' => $request->progress,
        ]);

        // Notify admin if task is completed
        if ($request->status === 'completed' && $oldStatus !== 'completed') {
            Notification::create([
                'user_id' => $task->assigned_by,
                'title' => 'Task Completed',
                'message' => "Task '{$task->title}' has been completed by {$task->employee->name}",
                'type' => 'task_completed',
                'data' => json_encode(['task_id' => $task->id]),
            ]);
        }

        return redirect()->back()->with('success', 'Task status updated successfully.');
    }
}