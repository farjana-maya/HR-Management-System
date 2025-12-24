@extends('admin.layouts.admin')

@section('title', 'Reports Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Stats Overview -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['total_employees'] }}</h4>
                            <p class="mb-0">Total Employees</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>${{ number_format($stats['monthly_payroll'], 0) }}</h4>
                            <p class="mb-0">Monthly Payroll</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-dollar-sign fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['pending_leaves'] }}</h4>
                            <p class="mb-0">Pending Leaves</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calendar-times fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['attendance_rate'] }}%</h4>
                            <p class="mb-0">Attendance Rate</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-percentage fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Grid -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Available Reports</h3>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Employee Reports -->
                        <div class="col-md-4">
                            <div class="card h-100 border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-3x text-primary mb-3"></i>
                                    <h5>Employee Reports</h5>
                                    <p class="text-muted">View employee statistics, department-wise distribution, and detailed employee information.</p>
                                    <a href="{{ route('admin.reports.employee') }}" class="btn btn-primary">View Report</a>
                                </div>
                            </div>
                        </div>

                        <!-- Attendance Reports -->
                        <div class="col-md-4">
                            <div class="card h-100 border-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-3x text-success mb-3"></i>
                                    <h5>Attendance Reports</h5>
                                    <p class="text-muted">Track attendance patterns, monthly summaries, and employee presence statistics.</p>
                                    <a href="{{ route('admin.reports.attendance') }}" class="btn btn-success">View Report</a>
                                </div>
                            </div>
                        </div>

                        <!-- Payroll Reports -->
                        <div class="col-md-4">
                            <div class="card h-100 border-warning">
                                <div class="card-body text-center">
                                    <i class="fas fa-money-bill-wave fa-3x text-warning mb-3"></i>
                                    <h5>Payroll Reports</h5>
                                    <p class="text-muted">Analyze salary distributions, monthly payroll summaries, and payment statistics.</p>
                                    <a href="{{ route('admin.reports.payroll') }}" class="btn btn-warning">View Report</a>
                                </div>
                            </div>
                        </div>

                        <!-- Leave Reports -->
                        <div class="col-md-4">
                            <div class="card h-100 border-info">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-times fa-3x text-info mb-3"></i>
                                    <h5>Leave Reports</h5>
                                    <p class="text-muted">Monitor leave requests, approval rates, and leave type distributions.</p>
                                    <a href="{{ route('admin.reports.leaves') }}" class="btn btn-info">View Report</a>
                                </div>
                            </div>
                        </div>

                        <!-- Task Reports -->
                        <div class="col-md-4">
                            <div class="card h-100 border-secondary">
                                <div class="card-body text-center">
                                    <i class="fas fa-tasks fa-3x text-secondary mb-3"></i>
                                    <h5>Task Reports</h5>
                                    <p class="text-muted">Track task completion rates, priority distributions, and employee productivity.</p>
                                    <a href="{{ route('admin.reports.tasks') }}" class="btn btn-secondary">View Report</a>
                                </div>
                            </div>
                        </div>

                        <!-- Department Reports -->
                        <div class="col-md-4">
                            <div class="card h-100 border-dark">
                                <div class="card-body text-center">
                                    <i class="fas fa-building fa-3x text-dark mb-3"></i>
                                    <h5>Department Reports</h5>
                                    <p class="text-muted">View department-wise employee distribution and organizational structure.</p>
                                    <a href="{{ route('admin.reports.departments') }}" class="btn btn-dark">View Report</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection