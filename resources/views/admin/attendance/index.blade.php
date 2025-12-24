<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Management - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.css" rel="stylesheet">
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
        .btn-sm { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
        .employee-avatar { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0"><i class="fas fa-calendar-check me-3"></i>Attendance Management</h1>
                    <p class="mb-0 mt-2">Manage and monitor employee attendance</p>
                </div>
                <div class="col-md-6 text-end">
                    <button class="btn btn-light me-2" onclick="markAllPresent()">
                        <i class="fas fa-check-circle me-2"></i>Mark All Present
                    </button>
                    <a href="{{ route('admin.attendance.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Add Attendance
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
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
                            <div class="fw-bold text-success">Present Today</div>
                            <h4 class="mb-0">{{ $todayStats['present_today'] ?? 0 }}</h4>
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
                            <h4 class="mb-0">{{ $todayStats['absent_today'] ?? 0 }}</h4>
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
                            <div class="fw-bold text-warning">Late Arrivals</div>
                            <h4 class="mb-0">{{ $todayStats['late_arrivals'] ?? 0 }}</h4>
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
                            <div class="fw-bold text-info">Attendance Rate</div>
                            <h4 class="mb-0">{{ $todayStats['attendance_rate'] ?? 0 }}%</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="filter-card p-4">
            <form id="filterForm" method="GET" action="{{ route('admin.attendance.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="text" name="date" id="dateFilter" class="form-control" 
                           value="{{ request('date') }}" placeholder="Select date">
                </div>
                <div class="col-md-3">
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
                <div class="col-md-3">
                    <label class="form-label">Department</label>
                    <select class="form-select" name="department_id" id="departmentFilter">
                        <option value="">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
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
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter me-2"></i>Apply Filters
                    </button>
                    <a href="{{ route('admin.attendance.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times me-2"></i>Clear
                    </a>
                    <a href="{{ route('admin.attendance.export', request()->all()) }}" class="btn btn-success">
                        <i class="fas fa-download me-2"></i>Export
                    </a>
                    <a href="{{ route('admin.attendance.report') }}" class="btn btn-info">
                        <i class="fas fa-chart-bar me-2"></i>Reports
                    </a>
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
                            <th>Work Hours</th>
                            <th>Late Fine</th>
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
                                <td>{{ $attendance->work_hours ?? '--' }}</td>
                                <td>${{ number_format($attendance->late_fine, 2) }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.attendance.show', $attendance->id) }}" class="btn btn-outline-primary btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.attendance.edit', $attendance->id) }}" class="btn btn-outline-success btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.attendance.destroy', $attendance->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                    onclick="return confirm('Are you sure you want to delete this attendance record?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4">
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

    <!-- Mark All Present Modal -->
    <div class="modal fade" id="markAllPresentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Mark All Present</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="markAllForm" action="{{ route('admin.attendance.mark-all-present') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to mark all active employees as present for the selected date?</p>
                        <div class="form-group mb-3">
                            <label class="form-label">Date</label>
                            <input type="text" name="date" id="markAllDate" class="form-control" required>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            This will only create attendance records for employees who don't already have one for the selected date.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Mark All Present</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
    <script>
        // Initialize date pickers
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#dateFilter", {
                dateFormat: "Y-m-d",
                defaultDate: "{{ request('date', date('Y-m-d')) }}"
            });

            flatpickr("#markAllDate", {
                dateFormat: "Y-m-d",
                defaultDate: "today"
            });
        });

        function markAllPresent() {
            const modal = new bootstrap.Modal(document.getElementById('markAllPresentModal'));
            modal.show();
        }

        // Auto-submit filter form when select changes
        document.getElementById('employeeFilter').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });

        document.getElementById('departmentFilter').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });

        document.getElementById('statusFilter').addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    </script>
</body>
</html>