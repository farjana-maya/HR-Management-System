<?php
// File: resources/views/hr_manager/dashboard.blade.php
?>
@extends('hr_manager.layouts.hr_layout')

@section('title', 'HR Dashboard')
@section('page-title', 'Dashboard')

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
        background-color: #f8fafc;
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

    .event-item {
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 0.5rem;
        transition: all 0.2s ease;
    }

    .event-item:hover {
        background-color: #f1f5f9;
    }

    .event-date {
        width: 50px;
        height: 50px;
        border-radius: 0.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        font-weight: 600;
        background: linear-gradient(135deg, var(--primary-color), var(--info-color));
        color: white;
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
</style>
@endpush

@section('content')
<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stats-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="stats-number text-dark">{{ $stats['total_employees'] ?? 0 }}</h3>
                        <p class="stats-label">Total Employees</p>
                        <div class="stats-change text-success">
                            <i class="fas fa-arrow-up"></i> +{{ $stats['new_employees_this_month'] ?? 0 }} this month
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
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h3 class="stats-number text-dark">{{ $stats['present_today'] ?? 0 }}</h3>
                        <p class="stats-label">Present Today</p>
                        <div class="stats-change text-success">
                            <i class="fas fa-percentage"></i> {{ $stats['attendance_rate'] ?? 0 }}% attendance rate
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
                        <h3 class="stats-number text-dark">{{ $stats['pending_leaves'] ?? 0 }}</h3>
                        <p class="stats-label">Pending Leaves</p>
                        <div class="stats-change text-warning">
                            <i class="fas fa-clock"></i> {{ $stats['approved_leaves_today'] ?? 0 }} on leave today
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
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h3 class="stats-number text-dark">${{ number_format($stats['monthly_payroll'] ?? 0, 0) }}</h3>
                        <p class="stats-label">Monthly Payroll</p>
                        <div class="stats-change text-info">
                            <i class="fas fa-calendar"></i> {{ date('F Y') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-4 mb-4">
    <!-- Employee Distribution -->
    <div class="col-xl-4 col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Employee by Department</h5>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="departmentChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Trend -->
    <div class="col-xl-8 col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Attendance Trend (Last 7 Days)</h5>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-ellipsis-v"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Daily Report</a></li>
                        <li><a class="dropdown-item" href="#">Monthly Report</a></li>
                        <li><a class="dropdown-item" href="#">View All Reports</a></li>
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
                <div class="text-center py-4 text-muted">
                    <i class="fas fa-inbox fa-2x mb-3"></i>
                    <p>No recent activities</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Stats & Upcoming Events -->
    <div class="col-xl-6">
        <div class="row g-3">
            <!-- Quick Metrics -->
            <div class="col-12">
                <div class="row g-3">
                    <div class="col-6">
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
                                            stroke="#10b981"
                                            stroke-width="6"
                                            fill="transparent"
                                            r="34"
                                            cx="40"
                                            cy="40"
                                            stroke-dasharray="{{ 2 * pi() * 34 * ($stats['attendance_rate'] ?? 0) / 100 }} {{ 2 * pi() * 34 }}"
                                            stroke-linecap="round"/>
                                    </svg>
                                    <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                                        <div class="fw-bold">{{ $stats['attendance_rate'] ?? 0 }}%</div>
                                    </div>
                                </div>
                            </div>
                            <h6 class="mb-1">Attendance Rate</h6>
                            <small class="text-muted">Today's attendance</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="metric-card text-center">
                            <div class="mb-3">
                                <i class="fas fa-building fa-2x text-primary"></i>
                            </div>
                            <h4 class="mb-1">{{ $stats['departments_count'] ?? 0 }}</h4>
                            <h6 class="mb-1">Departments</h6>
                            <small class="text-muted">Active departments</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Events -->
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="card-title mb-0">Upcoming Events</h6>
                        <a href="#" class="btn btn-sm btn-outline-primary">View Calendar</a>
                    </div>
                    <div class="card-body">
                        @forelse(($upcomingEvents ?? collect())->take(4) as $event)
                        <div class="event-item d-flex align-items-center">
                            <div class="event-date">
                                <div>{{ \Carbon\Carbon::parse($event['date'])->format('d') }}</div>
                                <div>{{ \Carbon\Carbon::parse($event['date'])->format('M') }}</div>
                            </div>
                            <div class="ms-3 flex-grow-1">
                                <div class="fw-semibold">{{ $event['title'] ?? 'Event' }}</div>
                                <div class="text-muted small">
                                    <i class="{{ $event['icon'] ?? 'fas fa-calendar' }} me-1"></i>
                                    {{ ucfirst($event['type'] ?? 'event') }}
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-calendar-check fa-2x mb-2"></i>
                            <p class="mb-0">No upcoming events</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Department Chart
    const departmentCtx = document.getElementById('departmentChart');
    if (departmentCtx) {
        const departmentData = @json($charts['employee_by_department'] ?? []);
        
        new Chart(departmentCtx, {
            type: 'doughnut',
            data: {
                labels: departmentData.map(item => item.name || 'Unknown'),
                datasets: [{
                    data: departmentData.map(item => item.count || 0),
                    backgroundColor: departmentData.map(item => item.color || '#3b82f6'),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                },
                cutout: '70%'
            }
        });
    }

    // Attendance Chart
    const attendanceCtx = document.getElementById('attendanceChart');
    if (attendanceCtx) {
        const attendanceData = @json($charts['attendance_trend'] ?? []);
        
        new Chart(attendanceCtx, {
            type: 'line',
            data: {
                labels: attendanceData.map(item => item.date || ''),
                datasets: [
                    {
                        label: 'Present',
                        data: attendanceData.map(item => item.present || 0),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Absent',
                        data: attendanceData.map(item => item.absent || 0),
                        borderColor: '#ef4444',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Late',
                        data: attendanceData.map(item => item.late || 0),
                        borderColor: '#f59e0b',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.05)'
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

    // Real-time data updates (optional)
    // Uncomment if you have API endpoints
    /*
    setInterval(function() {
        fetch('/hr/api/stats')
            .then(response => response.json())
            .then(data => {
                // Update stats cards with new data
                console.log('Stats updated:', data);
            })
            .catch(error => console.error('Error updating stats:', error));
    }, 30000); // Update every 30 seconds
    */
});
</script>
@endpush

