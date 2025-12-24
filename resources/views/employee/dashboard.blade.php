<?php
// File: resources/views/employee/dashboard.blade.php
?>
@extends('employee.layouts.em_layout')

@section('title', 'Employee Dashboard')
@section('page-title', 'My Dashboard')

@section('breadcrumb')
<li class="breadcrumb-item active">Dashboard</li>
@endsection

@push('styles')
<style>
    .stats-card {
        border-radius: 1rem;
        border: none;
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .stats-card .card-body {
        padding: 2rem;
        position: relative;
    }

    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin-bottom: 1rem;
    }

    .stats-number {
        font-size: 2.5rem;
        font-weight: 700;
        line-height: 1;
        margin: 0.5rem 0;
    }

    .stats-label {
        color: #64748b;
        font-size: 0.875rem;
        font-weight: 500;
        margin: 0;
    }

    .stats-change {
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 0.5rem;
    }

    .chart-container {
        position: relative;
        height: 300px;
    }

    .activity-item {
        padding: 1rem;
        border-left: 3px solid transparent;
        border-radius: 0 0.5rem 0.5rem 0;
        transition: all 0.2s ease;
    }

    .activity-item:hover {
        background-color: #f0fdf4;
        border-left-color: var(--primary-color);
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
    }

    .task-item {
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 0.5rem;
        transition: all 0.2s ease;
        border-left: 4px solid;
    }

    .task-item:hover {
        background-color: #f0fdf4;
    }

    .task-item.priority-high {
        border-left-color: #ef4444;
    }

    .task-item.priority-medium {
        border-left-color: #f59e0b;
    }

    .task-item.priority-low {
        border-left-color: #10b981;
    }

    .progress-ring {
        transform: rotate(-90deg);
    }

    .progress-ring-circle {
        transition: stroke-dasharray 0.35s;
        transform-origin: 50% 50%;
    }

    .metric-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        height: 100%;
        border: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .metric-card:hover {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .quick-action-card {
        background: linear-gradient(135deg, #059669, #047857);
        color: white;
        border: none;
        border-radius: 1rem;
        transition: all 0.3s ease;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }

    .quick-action-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(5, 150, 105, 0.3);
        color: white;
        text-decoration: none;
    }
</style>
@endpush

@section('content')
<!-- Welcome Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0" style="background: linear-gradient(135deg, #059669, #047857); color: white;">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="mb-2">Welcome back, {{ auth()->user()->name ?? 'Employee' }}!</h2>
                        <p class="mb-0 opacity-90">Here's what's happening with your work today.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <div class="text-white-50">
                            <i class="fas fa-calendar-day fa-2x"></i>
                        </div>
                        <div class="mt-2">
                            <strong>{{ date('l, F j, Y') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #059669, #047857);">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3 class="stats-number text-dark">{{ $stats['hours_this_month'] ?? '160' }}</h3>
                        <p class="stats-label">Hours This Month</p>
                        <div class="stats-change text-success">
                            <i class="fas fa-arrow-up"></i> {{ $stats['hours_today'] ?? '8' }} hours today
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h3 class="stats-number text-dark">{{ $stats['active_tasks'] ?? '8' }}</h3>
                        <p class="stats-label">Active Tasks</p>
                        <div class="stats-change text-info">
                            <i class="fas fa-check"></i> {{ $stats['completed_tasks'] ?? '12' }} completed this week
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                            <i class="fas fa-calendar-times"></i>
                        </div>
                        <h3 class="stats-number text-dark">{{ $stats['leave_balance'] ?? '15' }}</h3>
                        <p class="stats-label">Leave Balance</p>
                        <div class="stats-change text-warning">
                            <i class="fas fa-calendar"></i> {{ $stats['pending_leaves'] ?? '1' }} pending request
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                            <i class="fas fa-percentage"></i>
                        </div>
                        <h3 class="stats-number text-dark">{{ $stats['attendance_rate'] ?? '95' }}%</h3>
                        <p class="stats-label">Attendance Rate</p>
                        <div class="stats-change text-success">
                            <i class="fas fa-trophy"></i> Excellent performance
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <h5 class="mb-3">Quick Actions</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <a href="{{ route('employee.attendance.checkin') }}" class="quick-action-card card">
                    <div class="card-body text-center p-3">
                        <i class="fas fa-sign-in-alt fa-2x mb-2"></i>
                        <h6 class="mb-1">Check In/Out</h6>
                        <small class="opacity-90">Mark your attendance</small>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('employee.leaves.create') }}" class="quick-action-card card">
                    <div class="card-body text-center p-3">
                        <i class="fas fa-calendar-plus fa-2x mb-2"></i>
                        <h6 class="mb-1">Apply Leave</h6>
                        <small class="opacity-90">Request time off</small>
                    </div>
                </a>
            </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('employee.tasks.index') }}" class="quick-action-card card">
                    <div class="card-body text-center p-3">
                        <i class="fas fa-list-check fa-2x mb-2"></i>
                        <h6 class="mb-1">View Tasks</h6>
                        <small class="opacity-90">Check assignments</small>
                    </div>
                </a>
            </div>
            <div class="col-md-3">
                <a href="{{ route('employee.profile.edit') }}" class="quick-action-card card">
                    <div class="card-body text-center p-3">
                        <i class="fas fa-user-edit fa-2x mb-2"></i>
                        <h6 class="mb-1">Update Profile</h6>
                        <small class="opacity-90">Edit your information</small>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Data Row -->
<div class="row g-4 mb-4">
    <!-- Attendance Chart -->
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">My Attendance (Last 7 Days)</h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('employee.attendance.history') }}">View History</a></li>
                        <li><a class="dropdown-item" href="{{ route('employee.attendance.checkin') }}">Check In/Out</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Metrics -->
    <div class="col-xl-4">
        <div class="row g-3">
            <div class="col-12">
                <div class="metric-card text-center">
                    <div class="d-flex justify-content-center mb-2">
                        <div style="position: relative; width: 80px; height: 80px;">
                            <svg class="progress-ring" width="80" height="80">
                                <circle
                                    class="progress-ring-circle"
                                    stroke="#e5e7eb"
                                    stroke-width="6"
                                    fill="transparent"
                                    r="34"
                                    cx="40"
                                    cy="40"/>
                                <circle
                                    class="progress-ring-circle"
                                    stroke="#059669"
                                    stroke-width="6"
                                    fill="transparent"
                                    r="34"
                                    cx="40"
                                    cy="40"
                                    stroke-dasharray="{{ 2 * pi() * 34 * ($stats['task_completion'] ?? 75) / 100 }} {{ 2 * pi() * 34 }}"
                                    stroke-linecap="round"/>
                            </svg>
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                <div class="fw-bold">{{ $stats['task_completion'] ?? '75' }}%</div>
                            </div>
                        </div>
                    </div>
                    <h6 class="mb-1">Task Completion</h6>
                    <small class="text-muted">This month's performance</small>
                </div>
            </div>
            <div class="col-12">
                <div class="metric-card text-center">
                    <div class="mb-3">
                        <i class="fas fa-award fa-2x text-warning"></i>
                    </div>
                    <h4 class="mb-1">{{ $stats['performance_score'] ?? '4.2' }}/5.0</h4>
                    <h6 class="mb-1">Performance Score</h6>
                    <small class="text-muted">Last evaluation</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row -->
<div class="row g-4">
    <!-- Recent Activities -->
    <div class="col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Activities</h5>
                <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                @forelse($recentActivities ?? [] as $activity)
                <div class="activity-item d-flex align-items-start">
                    <div class="activity-icon bg-{{ $activity['color'] ?? 'primary' }} bg-opacity-10 text-{{ $activity['color'] ?? 'primary' }}">
                        <i class="{{ $activity['icon'] ?? 'fas fa-info' }}"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="fw-semibold">{{ $activity['message'] ?? 'Activity' }}</div>
                        <div class="text-muted small">{{ $activity['time'] ?? 'Recently' }}</div>
                    </div>
                </div>
                @empty
                <div class="activity-item d-flex align-items-start">
                    <div class="activity-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="fw-semibold">Task completed: Website Updates</div>
                        <div class="text-muted small">2 hours ago</div>
                    </div>
                </div>
                <div class="activity-item d-flex align-items-start">
                    <div class="activity-icon bg-info bg-opacity-10 text-info">
                        <i class="fas fa-sign-in-alt"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="fw-semibold">Checked in for today</div>
                        <div class="text-muted small">8 hours ago</div>
                    </div>
                </div>
                <div class="activity-item d-flex align-items-start">
                    <div class="activity-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <div class="ms-3 flex-grow-1">
                        <div class="fw-semibold">Leave request approved</div>
                        <div class="text-muted small">1 day ago</div>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- My Tasks -->
    <div class="col-xl-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">My Tasks</h5>
                <a href="{{ route('employee.tasks.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body">
                @forelse(($myTasks ?? collect())->take(4) as $task)
                <div class="task-item priority-{{ $task['priority'] ?? 'medium' }} d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $task['title'] ?? 'Sample Task' }}</div>
                        <div class="text-muted small d-flex align-items-center">
                            <i class="fas fa-calendar me-1"></i>
                            Due: {{ $task['due_date'] ?? 'Tomorrow' }}
                            <span class="badge badge-{{ $task['priority'] ?? 'warning' }} ms-2">
                                {{ ucfirst($task['priority'] ?? 'medium') }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <div class="progress" style="width: 60px; height: 6px;">
                            <div class="progress-bar bg-success" style="width: {{ $task['progress'] ?? '60' }}%"></div>
                        </div>
                        <small class="text-muted">{{ $task['progress'] ?? '60' }}%</small>
                    </div>
                </div>
                @empty
                <div class="task-item priority-high d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Complete quarterly report</div>
                        <div class="text-muted small d-flex align-items-center">
                            <i class="fas fa-calendar me-1"></i>
                            Due: Tomorrow
                            <span class="badge badge-danger ms-2">High</span>
                        </div>
                    </div>
                    <div>
                        <div class="progress" style="width: 60px; height: 6px;">
                            <div class="progress-bar bg-danger" style="width: 80%"></div>
                        </div>
                        <small class="text-muted">80%</small>
                    </div>
                </div>
                <div class="task-item priority-medium d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Update client presentation</div>
                        <div class="text-muted small d-flex align-items-center">
                            <i class="fas fa-calendar me-1"></i>
                            Due: Next week
                            <span class="badge badge-warning ms-2">Medium</span>
                        </div>
                    </div>
                    <div>
                        <div class="progress" style="width: 60px; height: 6px;">
                            <div class="progress-bar bg-warning" style="width: 45%"></div>
                        </div>
                        <small class="text-muted">45%</small>
                    </div>
                </div>
                <div class="task-item priority-low d-flex align-items-center">
                    <div class="flex-grow-1">
                        <div class="fw-semibold">Team meeting preparation</div>
                        <div class="text-muted small d-flex align-items-center">
                            <i class="fas fa-calendar me-1"></i>
                            Due: Friday
                            <span class="badge badge-success ms-2">Low</span>
                        </div>
                    </div>
                    <div>
                        <div class="progress" style="width: 60px; height: 6px;">
                            <div class="progress-bar bg-success" style="width: 20%"></div>
                        </div>
                        <small class="text-muted">20%</small>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Attendance Chart
    const attendanceCtx = document.getElementById('attendanceChart');
    if (attendanceCtx) {
        // Default attendance data
        const defaultAttendanceData = [
            {date: 'Sep 15', hours: 8, status: 'present'},
            {date: 'Sep 16', hours: 8, status: 'present'},
            {date: 'Sep 17', hours: 7.5, status: 'present'},
            {date: 'Sep 18', hours: 8, status: 'present'},
            {date: 'Sep 19', hours: 8, status: 'present'},
            {date: 'Sep 20', hours: 0, status: 'absent'},
            {date: 'Sep 21', hours: 4, status: 'half-day'}
        ];

        // Get attendance data from controller or use default
        const attendanceData = @json($charts['attendance_trend'] ?? null) || defaultAttendanceData;
        
        new Chart(attendanceCtx, {
            type: 'bar',
            data: {
                labels: attendanceData.map(item => item.date || ''),
                datasets: [{
                    label: 'Hours Worked',
                    data: attendanceData.map(item => item.hours || 0),
                    backgroundColor: attendanceData.map(item => {
                        if (item.hours >= 8) return '#10b981';
                        if (item.hours >= 4) return '#f59e0b';
                        return '#ef4444';
                    }),
                    borderWidth: 2,
                    borderRadius: 4,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 10,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
                        },
                        ticks: {
                            callback: function(value) {
                                return value + 'h';
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush