@extends('admin.layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 bg-gradient-primary text-white">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2">
                                <i class="fas fa-tachometer-alt me-3"></i>
                                Welcome back, {{ Auth::user()->name }}!
                            </h2>
                            <p class="mb-0 opacity-75">
                                Here's what's happening with your HR system today.
                            </p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="d-inline-block">
                                <i class="fas fa-user-shield" style="font-size: 4rem; opacity: 0.3;"></i>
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
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-gradient rounded-3 p-3">
                                <i class="fas fa-users text-white" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Total Employees</h6>
                            <h3 class="mb-0">{{ $totalEmployees ?? 0 }}</h3>
                            <small class="text-success">
                                <i class="fas fa-arrow-up me-1"></i>
                                +5% from last month
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-gradient rounded-3 p-3">
                                <i class="fas fa-building text-white" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Departments</h6>
                            <h3 class="mb-0">{{ $totalDepartments ?? 0 }}</h3>
                            <small class="text-info">
                                <i class="fas fa-info-circle me-1"></i>
                                All active
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-gradient rounded-3 p-3">
                                <i class="fas fa-calendar-check text-white" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Present Today</h6>
                            <h3 class="mb-0">{{ $presentToday ?? 0 }}</h3>
                            <small class="text-muted">
                                Out of {{ $totalEmployees ?? 0 }} employees
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-gradient rounded-3 p-3">
                                <i class="fas fa-dollar-sign text-white" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="text-muted mb-1">Monthly Payroll</h6>
                            <h3 class="mb-0">${{ number_format($monthlyPayroll ?? 0, 2) }}</h3>
                            <small class="text-muted">
                                Current month
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Recent Activity -->
    <div class="row g-4 mb-4">
        <!-- Employee Growth Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-line text-primary me-2"></i>
                            Employee Growth
                        </h5>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary active" data-period="6months">6M</button>
                            <button class="btn btn-outline-primary" data-period="1year">1Y</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="employeeGrowthChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Department Distribution -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        Department Distribution
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="departmentChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities and Quick Actions -->
    <div class="row g-4">
        <!-- Recent Activities -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-clock text-info me-2"></i>
                            Recent Activities
                        </h5>
                        <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="activity-timeline">
                        @forelse($recentActivities ?? [] as $activity)
                            <div class="d-flex mb-3">
                                <div class="flex-shrink-0">
                                    <div class="activity-icon bg-{{ $activity['type'] ?? 'primary' }} bg-gradient rounded-circle p-2">
                                        <i class="fas fa-{{ $activity['icon'] ?? 'info' }} text-white"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="mb-1">{{ $activity['message'] ?? 'Activity message' }}</p>
                                    <small class="text-muted">{{ $activity['time'] ?? 'Just now' }}</small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-history text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">No recent activities</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="{{ route('admin.employees.create') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="fas fa-user-plus d-block mb-2" style="font-size: 1.5rem;"></i>
                                Add Employee
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('admin.departments.create') }}" class="btn btn-outline-success w-100 py-3">
                                <i class="fas fa-building d-block mb-2" style="font-size: 1.5rem;"></i>
                                Add Department
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('admin.payrolls.index') }}" class="btn btn-outline-warning w-100 py-3">
                                <i class="fas fa-money-bill-wave d-block mb-2" style="font-size: 1.5rem;"></i>
                                Manage Payroll
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="fas fa-chart-bar d-block mb-2" style="font-size: 1.5rem;"></i>
                                View Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- System Status -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-transparent border-0 pb-0">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-server text-secondary me-2"></i>
                        System Status
                    </h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Database</span>
                        <span class="badge bg-success">Online</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Storage</span>
                        <span class="badge bg-warning">85% Used</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Backup</span>
                        <span class="badge bg-success">Up to date</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Employee Growth Chart
    const employeeCtx = document.getElementById('employeeGrowthChart').getContext('2d');
    new Chart(employeeCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Total Employees',
                data: [45, 52, 48, 61, 55, 67],
                borderColor: 'rgb(52, 152, 219)',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                tension: 0.4,
                fill: true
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
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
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

    // Department Distribution Chart
    const deptCtx = document.getElementById('departmentChart').getContext('2d');
    new Chart(deptCtx, {
        type: 'doughnut',
        data: {
            labels: ['IT', 'HR', 'Sales', 'Marketing', 'Finance'],
            datasets: [{
                data: [30, 15, 25, 20, 10],
                backgroundColor: [
                    '#3498db',
                    '#2ecc71',
                    '#f39c12',
                    '#e74c3c',
                    '#9b59b6'
                ],
                borderWidth: 0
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
            }
        }
    });

    // Auto-refresh dashboard data every 5 minutes
    setInterval(function() {
        // You can implement AJAX calls here to refresh data
        console.log('Refreshing dashboard data...');
    }, 300000); // 5 minutes

    // Time period buttons for employee growth chart
    document.querySelectorAll('[data-period]').forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('[data-period]').forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            // Here you would typically make an AJAX call to get new data
            console.log('Loading data for period:', this.dataset.period);
        });
    });
</script>
@endpush