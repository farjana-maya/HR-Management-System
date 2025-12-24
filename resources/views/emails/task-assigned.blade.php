<!DOCTYPE html>
<html>
<head>
    <title>New Task Assigned</title>
</head>
<body>
    <h2>New Task Assigned</h2>
    
    <p>Dear {{ $employee->name }},</p>
    
    <p>You have been assigned a new task:</p>
    
    <div style="border: 1px solid #ddd; padding: 15px; margin: 20px 0;">
        <h3>{{ $task->title }}</h3>
        <p><strong>Description:</strong> {{ $task->description }}</p>
        <p><strong>Priority:</strong> {{ ucfirst($task->priority) }}</p>
        <p><strong>Deadline:</strong> {{ $task->deadline->format('F d, Y') }}</p>
        <p><strong>Assigned by:</strong> {{ $task->assignedBy->name ?? 'Admin' }}</p>
    </div>
    
    <p>Please log in to your dashboard to view the task details and update your progress.</p>
    
    <p>Best regards,<br>{{ config('app.name') }} Team</p>
</body>
</html>