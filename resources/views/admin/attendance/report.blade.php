<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Reports - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <style>
        body { background-color: #f8f9fa; }
        .main-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .stats-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .stats-card:hover { transform: translateY(-2px); }
        .chart-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 2rem;
            margin-bottom: 2rem;
        }
        .department-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        @media print {
            .no-print { display: none !important; }
            .main-header { background: #667eea !important; }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0"><i class="fas fa-chart-bar me-3"></i>Attendance Reports</h1>
                    <p class="mb-0 mt-2">Comprehensive attendance analytics and insights</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('admin.attendance.index') }}" class="btn btn-light me-2 no-print">
                        <i class="fas fa-arrow-left me-2"></i>Back to Attendance
                    </a>
                    <button class="btn btn-success no-print" onclick="window.print()">
                        <i class="fas fa-print me-2"></i>Print Report
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Today's Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-primary">Total Employees</div>
                            <h4 class="mb-0">{{ $todayStats['total_employees'] ?? 95 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-success">Present Today</div>
                            <h4 class="mb-0">{{ $todayStats['present_today'] ?? 83 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-times"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-danger">Absent Today</div>
                            <h4 class="mb-0">{{ $todayStats['absent_today'] ?? 12 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-warning">Late Today</div>
                            <h4 class="mb-0">{{ $todayStats['late_today'] ?? 7 }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stats-card p-4">
                    <h5 class="card-title mb-3"><i class="fas fa-calendar-month me-2"></i>This Month</h5>
                    <div class="row">
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-success">{{ $monthlyStats['total_present'] ?? 1,876 }}</h3>
                                <small class="text-muted">Total Present</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="text-danger">{{ $monthlyStats['total_absent'] ?? 224 }}</h3>
                                <small class="text-muted">Total Absent</small>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-center">
                        <h4 class="text-info">{{ $monthlyStats['average_attendance'] ?? 89.3 }}%</h4>
                        <small class="text-muted">Average Attendance Rate</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-8">
                <div class="chart-container">
                    <h5><i class="fas fa-chart-line me-2"></i>Weekly Attendance Trend</h5>
                    <canvas id="attendanceTrendChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Department-wise and Additional Charts -->
        <div class="row">
            <div class="col-md-6">
                <div class="chart-container">
                    <h5><i class="fas fa-building me-2"></i>Department-wise Attendance</h5>
                    <canvas id="departmentChart" width="400" height="300"></canvas>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="chart-container">
                    <h5><i class="fas fa-clock me-2"></i>Attendance Status Distribution</h5>
                    <canvas id="statusChart" width="400" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Department Table -->
        <div class="department-table mb-4">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Department</th>
                            <th>Total Employees</th>
                            <th>Present Today</th>
                            <th>Absent Today</th>
                            <th>Late Today</th>
                            <th>Attendance Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Information Technology</strong></td>
                            <td>50</td>
                            <td class="text-success">45</td>
                            <td class="text-danger">3</td>
                            <td class="text-warning">2</td>
                            <td><span class="badge bg-success">90%</span></td>
                        </tr>
                        <tr>
                            <td><strong>Human Resources</strong></td>
                            <td>20</td>
                            <td class="text-success">18</td>
                            <td class="text-danger">1</td>
                            <td class="text-warning">1</td>
                            <td><span class="badge bg-success">90%</span></td>
                        </tr>
                        <tr>
                            <td><strong>Finance & Accounting</strong></td>
                            <td>15</td>
                            <td class="text-success">12</td>
                            <td class="text-danger">2</td>
                            <td class="text-warning">1</td>
                            <td><span class="badge bg-warning">80%</span></td>
                        </tr>
                        <tr>
                            <td><strong>Marketing</strong></td>
                            <td>10</td>
                            <td class="text-success">8</td>
                            <td class="text-danger">1</td>
                            <td class="text-warning">1</td>
                            <td><span class="badge bg-warning">80%</span></td>
                        </tr>
                        <tr class="table-light">
                            <td><strong>Total</strong></td>
                            <td><strong>95</strong></td>
                            <td class="text-success"><strong>83</strong></td>
                            <td class="text-danger"><strong>7</strong></td>
                            <td class="text-warning"><strong>5</strong></td>
                            <td><span class="badge bg-success"><strong>87.4%</strong></span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Additional Insights -->
        <div class="row">
            <div class="col-md-6">
                <div class="stats-card p-4">
                    <h5><i class="fas fa-trophy me-2"></i>Best Performing Department</h5>
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">IT Department</h4>
                            <p class="mb-0 text-muted">90% attendance rate this month</p>
                            <small class="text-success">↑ 5% improvement from last month</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="stats-card p-4">
                    <h5><i class="fas fa-exclamation-triangle me-2"></i>Needs Attention</h5>
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                <i class="fas fa-chart-line-down"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4 class="mb-1">Marketing</h4>
                            <p class="mb-0 text-muted">80% attendance rate</p>
                            <small class="text-warning">↓ 3% decrease from last month</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Attendance Trend Chart
            const trendCtx = document.getElementById('attendanceTrendChart').getContext('2d');
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                    datasets: [{
                        label: 'Attendance Rate (%)',
                        data: [88, 92, 86, 90],
                        borderColor: 'rgb(102, 126, 234)',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function(value) {
                                    return value + '%';
                                }
                            }
                        }
                    }
                }
            });

            // Department Chart
            const deptCtx = document.getElementById('departmentChart').getContext('2d');
            new Chart(deptCtx, {
                type: 'doughnut',
                data: {
                    labels: ['IT Department', 'HR Department', 'Finance', 'Marketing'],
                    datasets: [{
                        data: [50, 20, 15, 10],
                        backgroundColor: [
                            'rgba(54, 162, 235, 0.8)',
                            'rgba(75, 192, 192, 0.8)',
                            'rgba(255, 206, 86, 0.8)',
                            'rgba(153, 102, 255, 0.8)'
                        ],
                        borderColor: [
                            'rgba(54, 162, 235, 1)',
                            'rgba(75, 192, 192, 1)',
                            'rgba(255, 206, 86, 1)',
                            'rgba(153, 102, 255, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // Status Distribution Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            new Chart(statusCtx, {
                type: 'pie',
                data: {
                    labels: ['Present', 'Absent', 'Late', 'Half Day', 'Leave'],
                    datasets: [{
                        data: [75, 10, 8, 4, 3],
                        backgroundColor: [
                            'rgba(40, 167, 69, 0.8)',
                            'rgba(220, 53, 69, 0.8)',
                            'rgba(255, 193, 7, 0.8)',
                            'rgba(23, 162, 184, 0.8)',
                            'rgba(108, 117, 125, 0.8)'
                        ],
                        borderColor: [
                            'rgba(40, 167, 69, 1)',
                            'rgba(220, 53, 69, 1)',
                            'rgba(255, 193, 7, 1)',
                            'rgba(23, 162, 184, 1)',
                            'rgba(108, 117, 125, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>