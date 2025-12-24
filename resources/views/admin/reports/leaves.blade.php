@extends('admin.layouts.admin')

@section('title', 'Leaves Report')

@push('styles')
<style>
    .report-card {
        transition: transform 0.2s;
        border: 1px solid #e3e6f0;
    }
    .report-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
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
    .table td, .table th {
        color: #212529;
    }
    .badge-approved {
        background-color: #28a745 !important;
        color: black !important;
    }
    .badge-pending {
        background-color: #ffc107 !important;
        color: black !important;
    }
    .badge-rejected {
        background-color: #dc3545 !important;
        color: black !important;
    }
    .badge-secondary {
        background-color: #6c757d !important;
        color: black !important;
    }
    .print-btn {
        background-color: #17a2b8;
        border-color: #17a2b8;
    }
    .print-btn:hover {
        background-color: #138496;
        border-color: #117a8b;
    }
    @media (max-width: 768px) {
        .stat-card .h5 {
            font-size: 1.5rem;
        }
        .filter-card .row > div {
            margin-bottom: 1rem;
        }
        .table-responsive {
            font-size: 0.875rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-calendar-times"></i> Leaves Report
        </h1>
        <div>
            <button onclick="window.print()" class="btn print-btn btn-sm shadow-sm">
                <i class="fas fa-print fa-sm text-white-50"></i> Print Report
            </button>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Total Leaves
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $totalLeaves }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt stat-icon"></i>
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
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Approved
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $approvedCount }}</div>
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
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Pending
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $pendingCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock stat-icon"></i>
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
                            <div class="text-xs font-weight-bold text-uppercase mb-1">
                                Rejected
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-white">{{ $rejectedCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle stat-icon"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow mb-4 filter-card">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.leaves') }}">
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="form-group mb-2">
                            <input type="text" name="search" class="form-control form-control-sm"
                                   placeholder="Search employee..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group mb-2">
                            <select name="employee_id" class="form-control form-control-sm">
                                <option value="">All Employees</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}"
                                        {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                        {{ $employee->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group mb-2">
                            <select name="status" class="form-control form-control-sm">
                                <option value="">All Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group mb-2">
                            <select name="leave_type" class="form-control form-control-sm">
                                <option value="">All Types</option>
                                <option value="annual" {{ request('leave_type') == 'annual' ? 'selected' : '' }}>Annual Leave</option>
                                <option value="sick" {{ request('leave_type') == 'sick' ? 'selected' : '' }}>Sick Leave</option>
                                <option value="casual" {{ request('leave_type') == 'casual' ? 'selected' : '' }}>Casual Leave</option>
                                <option value="maternity" {{ request('leave_type') == 'maternity' ? 'selected' : '' }}>Maternity Leave</option>
                                <option value="paternity" {{ request('leave_type') == 'paternity' ? 'selected' : '' }}>Paternity Leave</option>
                                <option value="emergency" {{ request('leave_type') == 'emergency' ? 'selected' : '' }}>Emergency Leave</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group mb-2">
                            <input type="date" name="from_date" class="form-control form-control-sm"
                                   value="{{ request('from_date') }}" placeholder="From Date">
                        </div>
                    </div>
                    <div class="col-md-1 col-sm-6">
                        <div class="form-group mb-2">
                            <input type="date" name="to_date" class="form-control form-control-sm"
                                   value="{{ request('to_date') }}" placeholder="To Date">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-1 col-sm-6">
                        <div class="form-group mb-2">
                            <button type="submit" class="btn btn-primary btn-sm btn-block">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <div class="form-group mb-2">
                            <a href="{{ route('admin.reports.leaves') }}" class="btn btn-secondary btn-sm btn-block">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Leaves Report Card -->
    <div class="card shadow mb-4 report-card">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Leaves Report ({{ $leaves->total() }} leaves)
            </h6>
        </div>
        <div class="card-body">
            @if($leaves->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                        <thead class="bg-light">
                            <tr>
                                <th>#</th>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Days</th>
                                <th>Reason</th>
                                <th>Status</th>
                                <th>Applied On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($leaves as $leave)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $leave->employee->name ?? 'N/A' }}</strong><br>
                                        <small class="text-muted">{{ $leave->employee->email ?? '' }}</small>
                                    </td>
                                    <td>{{ $leave->employee->department->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-secondary">
                                            {{ ucfirst($leave->leave_type ?? 'N/A') }}
                                        </span>
                                    </td>
                                    <td>{{ $leave->start_date ? $leave->start_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ $leave->end_date ? $leave->end_date->format('M d, Y') : 'N/A' }}</td>
                                    <td>{{ $leave->days_requested ?? 'N/A' }}</td>
                                    <td>
                                        <span title="{{ $leave->reason }}">
                                            {{ Str::limit($leave->reason ?? 'N/A', 30) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($leave->status === 'approved')
                                            <span class="badge badge-approved">Approved</span>
                                        @elseif($leave->status === 'pending')
                                            <span class="badge badge-pending">Pending</span>
                                        @elseif($leave->status === 'rejected')
                                            <span class="badge badge-rejected">Rejected</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($leave->status ?? 'Unknown') }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $leave->created_at ? $leave->created_at->format('M d, Y') : 'N/A' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap">
                    <div class="text-muted mb-2 mb-md-0">
                        Showing {{ $leaves->firstItem() }} to {{ $leaves->lastItem() }}
                        of {{ $leaves->total() }} results
                    </div>
                    {{ $leaves->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No leaves found</h5>
                    <p class="text-muted">Try adjusting your filters.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Auto-submit form on filter change
    $('select[name="employee_id"], select[name="status"], select[name="leave_type"]').change(function() {
        $(this).closest('form').submit();
    });

    // Date validation
    $('input[name="from_date"], input[name="to_date"]').change(function() {
        var fromDate = $('input[name="from_date"]').val();
        var toDate = $('input[name="to_date"]').val();

        if (fromDate && toDate && fromDate > toDate) {
            alert('From date cannot be greater than to date');
            $(this).val('');
        }
    });
});
</script>
@endpush
