<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management - HR Manager</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .main-header {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            border-left: 4px solid #28a745;
        }
        .stats-card:hover { transform: translateY(-2px); }
        .filter-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }
        .status-present { background-color: #d4edda; color: #155724; }
        .status-absent { background-color: #f8d7da; color: #721c24; }
        .status-late { background-color: #fff3cd; color: #856404; }
        .status-half-day { background-color: #d1ecf1; color: #0c5460; }
        .status-leave { background-color: #e2e3e5; color: #383d41; }
        .approval-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .approval-pending { background-color: #fff3cd; color: #856404; }
        .approval-approved { background-color: #d4edda; color: #155724; }
        .approval-rejected { background-color: #f8d7da; color: #721c24; }
        .btn-sm { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
        .department-filter {
            background: linear-gradient(45deg, #28a745, #20c997);
            color: white;
            border: none;
        }
        .quick-actions {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 2rem;
        }
        .alert-warning { border-left: 4px solid #ffc107; }
        .employee-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0"><i class="fas fa-user-clock me-3"></i>Attendance Management</h1>
                    <p class="mb-0 mt-2">Monitor and manage departmental attendance</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('hr.attendance.daily-report') }}" class="btn btn-light me-2">
                        <i class="fas fa-chart-bar me-2"></i>Daily Report
                    </a>
                    <a href="{{ route('hr.attendance.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Mark Attendance
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Quick Actions -->
        <div class="quick-actions text-white">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-2"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    <p class="mb-0">Manage attendance approvals and departmental reports efficiently</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="{{ route('hr.attendance.pending-adjustments') }}" class="btn btn-light btn-sm me-2">
                        <i class="fas fa-clock me-1"></i>Pending Requests ({{ $departmentStats['pending_requests'] ?? 0 }})
                    </a>
                    <a href="{{ route('hr.attendance.daily-report') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-calendar-day me-1"></i>Today's Report
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-success">Dept Present</div>
                            <h4 class="mb-0">{{ $departmentStats['present_today'] ?? 0 }}</h4>
                            <small class="text-muted">Out of {{ $departmentStats['total_employees'] ?? 0 }}</small>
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
                            <h4 class="mb-0">{{ $departmentStats['absent_today'] ?? 0 }}</h4>
                            <small class="text-muted">Including leaves</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-warning">Pending Requests</div>
                            <h4 class="mb-0">{{ $departmentStats['pending_requests'] ?? 0 }}</h4>
                            <small class="text-muted">Need approval</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-percentage"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-info">Dept Attendance</div>
                            <h4 class="mb-0">{{ $departmentStats['monthly_attendance_rate'] ?? 0 }}%</h4>
                            <small class="text-muted">This month</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert for Pending Approvals -->
        @if($departmentStats['pending_requests'] > 0)
            <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
                <i class="fas fa-exclamation-triangle me-3"></i>
                <div class="flex-grow-1">
                    <strong>Attention!</strong> You have {{ $departmentStats['pending_requests'] }} pending attendance adjustment requests that require your approval.
                </div>
                <a href="{{ route('hr.attendance.pending-adjustments') }}" class="btn btn-warning btn-sm">Review Now</a>
            </div>
        @endif

        <!-- Filters -->
        <div class="filter-card p-4">
            <form id="filterForm" method="GET" action="{{ route('hr.attendance.index') }}" class="row g-3">
                <div class="col-md-2">
                    <label class="form-label">Date Range</label>
                    <input type="text" name="date_range" id="dateFilter" class="form-control" 
                           value="{{ request('date_range') }}" placeholder="Select date range">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Employee</label>
                    <select class="form-select" name="employee_id" id="employeeFilter">
                        <option value="">All Employees</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>
                                {{ $employee->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="present" {{ request('status') == 'present' ? 'selected' : '' }}>Present</option>
                        <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                        <option value="late" {{ request('status') == 'late' ? 'selected' : '' }}>Late</option>
                        <option value="half_day" {{ request('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                        <option value="leave" {{ request('status') == 'leave' ? 'selected' : '' }}>On Leave</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Approval Status</label>
                    <select class="form-select" name="approval_status" id="approvalFilter">
                        <option value="">All</option>
                        <option value="pending" {{ request('approval_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('approval_status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('approval_status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                        <a href="{{ route('hr.attendance.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Clear
                        </a>
                        <a href="{{ route('hr.attendance.export', request()->all()) }}" class="btn btn-success">
                            <i class="fas fa-download me-1"></i>Export
                        </a>
                        <a href="{{ route('hr.attendance.monthly-report') }}" class="btn department-filter">
                            <i class="fas fa-building me-1"></i>Monthly Report
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Attendance Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Employee</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                            <th>Adjustment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $attendance)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $attendance->employee->photo ? asset('storage/employees/photos/' . $attendance->employee->photo) : 'https://via.placeholder.com/40x40' }}" 
                                             class="employee-avatar me-3" alt="Employee">
                                        <div>
                                            <div class="fw-semibold">{{ $attendance->employee->name }}</div>
                                            <small class="text-muted">{{ $attendance->employee->employee_id ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $attendance->employee->department->name ?? 'N/A' }}</td>
                                <td>{{ $attendance->date->format('M d, Y') }}</td>
                                <td>{{ $attendance->check_in ? $attendance->check_in->format('h:i A') : '--' }}</td>
                                <td>{{ $attendance->check_out ? $attendance->check_out->format('h:i A') : '--' }}</td>
                                <td>
                                    <span class="status-badge status-{{ str_replace('_', '-', $attendance->status) }}">
                                        {{ ucfirst(str_replace('_', ' ', $attendance->status)) }}
                                    </span>
                                </td>
                                <td>
                                    @if($attendance->hasPendingAdjustment())
                                        <span class="approval-badge approval-pending">
                                            <i class="fas fa-clock me-1"></i>Pending
                                        </span>
                                    @elseif($attendance->hasApprovedAdjustment())
                                        <span class="approval-badge approval-approved">
                                            <i class="fas fa-check me-1"></i>Approved
                                        </span>
                                    @else
                                        <span class="text-muted">--</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('hr.attendance.show', $attendance->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($attendance->hasPendingAdjustment())
                                            <button class="btn btn-outline-success btn-sm" onclick="approveRequest({{ $attendance->pendingAdjustment->id }})">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button class="btn btn-outline-danger btn-sm" onclick="rejectRequest({{ $attendance->pendingAdjustment->id }})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @else
                                            <button class="btn btn-outline-secondary btn-sm" disabled>
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-calendar-times fa-2x text-muted mb-2"></i>
                                    <p class="text-muted">No attendance records found</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($attendances->hasPages())
                <div class="p-3 border-top">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <small class="text-muted">
                                Showing {{ $attendances->firstItem() }} to {{ $attendances->lastItem() }} of {{ $attendances->total() }} records
                            </small>
                        </div>
                        <div class="col-md-6">
                            <nav>
                                <ul class="pagination justify-content-end mb-0">
                                    {{ $attendances->links() }}
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Approval Modal -->
    <div class="modal fade" id="approvalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Attendance Adjustment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="approvalForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="employee-info mb-3">
                            <h6>Employee: <span id="approvalEmployeeName"></span></h6>
                            <p class="text-muted mb-2">Date: <span id="approvalDate"></span></p>
                            <p class="mb-2">Original Status: <span id="originalStatus" class="status-badge"></span></p>
                            <p>Requested Status: <span id="requestedStatus" class="status-badge"></span></p>
                        </div>
                        <div class="form-group">
                            <label for="approvalNotes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control" id="approvalNotes" name="notes" rows="3" placeholder="Add any notes about this approval..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Attendance Adjustment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="rejectionForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <div class="employee-info mb-3">
                            <h6>Employee: <span id="rejectionEmployeeName"></span></h6>
                            <p class="text-muted mb-2">Date: <span id="rejectionDate"></span></p>
                            <p>Requested Status: <span id="rejectionRequestedStatus" class="status-badge"></span></p>
                        </div>
                        <div class="form-group">
                            <label for="rejectionReason" class="form-label">Reason for Rejection</label>
                            <textarea class="form-control" id="rejectionReason" name="reason" rows="3" required placeholder="Please provide a reason for rejecting this request..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
    <script>
        // Initialize date picker
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#dateFilter", {
                mode: "range",
                dateFormat: "Y-m-d",
                defaultDate: "{{ request('date_range') }}"
            });
        });

        function approveRequest(adjustmentId) {
            const form = document.getElementById('approvalForm');
            form.action = `/hr/attendance-adjustments/${adjustmentId}/approve`;
            
            // In a real application, you would fetch the adjustment details via AJAX
            // For now, we'll use placeholder data
            document.getElementById('approvalEmployeeName').textContent = 'Loading...';
            document.getElementById('approvalDate').textContent = 'Loading...';
            
            const modal = new bootstrap.Modal(document.getElementById('approvalModal'));
            modal.show();
        }

        function rejectRequest(adjustmentId) {
            const form = document.getElementById('rejectionForm');
            form.action = `/hr/attendance-adjustments/${adjustmentId}/reject`;
            
            // In a real application, you would fetch the adjustment details via AJAX
            document.getElementById('rejectionEmployeeName').textContent = 'Loading...';
            document.getElementById('rejectionDate').textContent = 'Loading...';
            
            const modal = new bootstrap.Modal(document.getElementById('rejectionModal'));
            modal.show();
        }

        // Auto-submit filter form when select changes
        document.getElementById('employeeFilter').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });

        document.getElementById('statusFilter').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });

        document.getElementById('approvalFilter').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    </script>
</body>
</html>