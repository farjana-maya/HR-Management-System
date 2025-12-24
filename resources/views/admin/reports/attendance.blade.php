@extends('admin.layouts.admin')

@section('title', 'Attendance Report')

@push('styles')
<style>
    .stat-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 0.35rem;
    }
    .stat-icon {
        font-size: 2rem;
        opacity: 0.8;
    }
    .filter-card {
        background: #f8f9fc;
        border: 1px solid #e3e6f0;
        border-radius: 0.35rem;
    }
    .badge-present { background-color: #28a745; }
    .badge-absent { background-color: #dc3545; }
    .badge-late { background-color: #ffc107; color: #212529; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-check"></i> Attendance Report
        </h1>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reports
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Total Records</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['total_records'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Present</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['present_count'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Absent</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['absent_count'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">Late</div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $stats['late_count'] }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4 filter-card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.attendance') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group mb-2">
                            <label for="month" class="form-label">Month</label>
                            <select name="month" class="form-control form-control-sm">
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group mb-2">
                            <label for="year" class="form-label">Year</label>
                            <select name="year" class="form-control form-control-sm">
                                @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                                    <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group mb-2">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-sm btn-block">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance Report Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Attendance Report - {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}
                ({{ $attendances->total() }} records)
            </h6>
        </div>
        <div class="card-body">
            @if($attendances->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Date</th>
                                <th>Check In</th>
                                <th>Check Out</th>
                                <th>Status</th>
                                <th>Working Hours</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($attendances as $attendance)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $attendance->employee->name ?? 'N/A' }}</td>
                                    <td>{{ $attendance->date ? $attendance->date->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ $attendance->check_in ? $attendance->check_in->format('h:i A') : 'N/A' }}</td>
                                    <td>{{ $attendance->check_out ? $attendance->check_out->format('h:i A') : 'N/A' }}</td>
                                    <td>
                                        @if($attendance->status === 'present')
                                            <span class="badge badge-present">Present</span>
                                        @elseif($attendance->status === 'absent')
                                            <span class="badge badge-absent">Absent</span>
                                        @elseif($attendance->status === 'late')
                                            <span class="badge badge-late">Late</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($attendance->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $attendance->working_hours ?? 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Showing {{ $attendances->firstItem() }} to {{ $attendances->lastItem() }}
                        of {{ $attendances->total() }} results
                    </div>
                    {{ $attendances->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No attendance records found</h5>
                    <p class="text-muted">No attendance data available for {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection