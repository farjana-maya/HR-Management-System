@extends('admin.layouts.admin')

@section('title', 'Department Reports')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Department Reports</h3>
                    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Reports
                    </a>
                </div>

                <div class="card-body">
                    <!-- Stats Cards -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['total_departments'] }}</h4>
                                    <p class="mb-0">Total Departments</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['total_employees'] }}</h4>
                                    <p class="mb-0">Total Employees</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h4>{{ $stats['avg_employees_per_dept'] }}</h4>
                                    <p class="mb-0">Avg Employees/Dept</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Departments Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th>Description</th>
                                    <th>Employee Count</th>
                                    <th>Percentage</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($departments as $department)
                                    <tr>
                                        <td>
                                            <strong>{{ $department->name }}</strong>
                                        </td>
                                        <td>{{ $department->description ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $department->employees_count }}</span>
                                        </td>
                                        <td>
                                            <div class="progress" style="width: 100px;">
                                                <div class="progress-bar" 
                                                     style="width: {{ $stats['total_employees'] > 0 ? ($department->employees_count / $stats['total_employees']) * 100 : 0 }}%">
                                                    {{ $stats['total_employees'] > 0 ? round(($department->employees_count / $stats['total_employees']) * 100, 1) : 0 }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $department->status == 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($department->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.departments.show', $department) }}" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No departments found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Department Distribution Chart -->
                    <div class="row mt-4">
                        <div class="col-md-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Employee Distribution by Department</h5>
                                </div>
                                <div class="card-body">
                                    @foreach($departments as $department)
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>{{ $department->name }}</span>
                                                <span>{{ $department->employees_count }} employees</span>
                                            </div>
                                            <div class="progress">
                                                <div class="progress-bar" 
                                                     style="width: {{ $stats['total_employees'] > 0 ? ($department->employees_count / $stats['total_employees']) * 100 : 0 }}%">
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Quick Actions</h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus"></i> Add Department
                                        </a>
                                        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-list"></i> Manage Departments
                                        </a>
                                        <a href="{{ route('admin.reports.employee') }}" class="btn btn-outline-info">
                                            <i class="fas fa-users"></i> Employee Reports
                                        </a>
                                    </div>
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