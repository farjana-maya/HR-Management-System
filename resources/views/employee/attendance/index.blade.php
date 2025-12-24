<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Attendance - Employee Portal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .main-header {
            background: linear-gradient(135deg, #6f42c1 0%, #e83e8c 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .attendance-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            overflow: hidden;
            transition: transform 0.2s;
        }
        .attendance-card:hover {
            transform: translateY(-2px);
        }
        .check-in-section {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .check-out-section {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
            padding: 2rem;
            text-align: center;
        }
        .stats-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .stats-card:hover {
            transform: translateY(-2px);
        }
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .status-present { background-color: #d4edda; color: #155724; }
        .status-absent { background-color: #f8d7da; color: #721c24; }
        .status-late { background-color: #fff3cd; color: #856404; }
        .status-half-day { background-color: #d1ecf1; color: #0c5460; }
        .status-leave { background-color: #e2e3e5; color: #383d41; }
        .time-display {
            font-size: 2rem;
            font-weight: bold;
            margin: 1rem 0;
        }
        .current-time {
            font-size: 1.2rem;
            color: #6c757d;
        }
        .attendance-history {
            max-height: 400px;
            overflow-y: auto;
        }
        .check-in-btn {
            background: linear-gradient(45deg, #28a745, #20c997);
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
            transition: all 0.3s;
        }
        .check-in-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
        }
        .check-in-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .check-out-btn {
            background: linear-gradient(45deg, #dc3545, #fd7e14);
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
            transition: all 0.3s;
        }
        .check-out-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
        }
        .check-out-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .adjustment-request {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
        }
        .calendar-view {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 1rem;
        }
        .day-cell {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            margin: 2px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .day-present { background-color: #d4edda; color: #155724; }
        .day-absent { background-color: #f8d7da; color: #721c24; }
        .day-late { background-color: #fff3cd; color: #856404; }
        .day-leave { background-color: #e2e3e5; color: #383d41; }
        .day-today { border: 2px solid #007bff; font-weight: bold; }
        .filter-buttons {
            background: white;
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        .filter-btn {
            border-radius: 25px;
            padding: 0.5rem 1rem;
            margin: 0 0.25rem;
            border: 1px solid #dee2e6;
            background: white;
            transition: all 0.2s;
        }
        .filter-btn:hover, .filter-btn.active {
            background: #007bff;
            color: white;
            border-color: #007bff;
        }
        .time-warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0"><i class="fas fa-user-clock me-3"></i>My Attendance</h1>
                    <p class="mb-0 mt-2">Track your daily attendance and work hours</p>
                </div>
                <div class="col-md-6 text-end">
                    <div class="current-time" id="currentTime">Loading...</div>
                    <div class="small text-light" id="currentDate">Loading...</div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Time Warning Alert -->
        <div class="time-warning" id="timeWarning" style="display: none;">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <span id="timeWarningText">Check-in is only available between 8:00 AM and 10:00 AM (Dhaka Time)</span>
        </div>

        <!-- Check In/Out Section -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="attendance-card">
                    <div class="check-in-section" id="checkInSection">
                        <h3><i class="fas fa-sign-in-alt me-2"></i>Check In</h3>
                        <div class="time-display" id="checkInTime">--:--</div>
                        <p class="mb-3" id="checkInStatus">Start your workday</p>
                        <button class="btn btn-light check-in-btn" id="checkInBtn" onclick="checkIn()">
                            <i class="fas fa-play me-2"></i>Check In Now
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="attendance-card">
                    <div class="check-out-section" id="checkOutSection">
                        <h3><i class="fas fa-sign-out-alt me-2"></i>Check Out</h3>
                        <div class="time-display" id="checkOutTime">--:--</div>
                        <p class="mb-3" id="checkOutStatus">End your workday</p>
                        <button class="btn btn-light check-out-btn" id="checkOutBtn" onclick="checkOut()" disabled>
                            <i class="fas fa-stop me-2"></i>Check Out
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Status -->
        <div class="attendance-card p-4 mb-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-3"><i class="fas fa-calendar-day me-2"></i>Today's Status</h5>
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Date:</strong><br>
                            <span class="text-muted" id="todayDate">Loading...</span>
                        </div>
                        <div class="col-md-3">
                            <strong>Status:</strong><br>
                            <span class="status-badge" id="todayStatus">Not Checked In</span>
                        </div>
                        <div class="col-md-3">
                            <strong>Work Hours:</strong><br>
                            <span class="text-success fw-bold" id="workHours">--</span>
                        </div>
                        <div class="col-md-3">
                            <strong>Late Fine:</strong><br>
                            <span class="text-danger" id="lateFine">৳0</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-end">
                    <button class="btn btn-outline-warning" onclick="requestAdjustment()">
                        <i class="fas fa-edit me-2"></i>Request Adjustment
                    </button>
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
                                <i class="fas fa-calendar-check"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-success">This Month</div>
                            <h4 class="mb-0" id="presentDays">0 Days</h4>
                            <small class="text-muted">Present</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="stats-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                <i class="fas fa-calendar-times"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold text-danger">Absent Days</div>
                            <h4 class="mb-0" id="absentDays">0 Days</h4>
                            <small class="text-muted">This month</small>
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
                            <h4 class="mb-0" id="lateArrivals">0 Times</h4>
                            <small class="text-muted">This month</small>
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
                            <h4 class="mb-0" id="attendanceRate">0%</h4>
                            <small class="text-muted">This month</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance History and Calendar -->
        <div class="row">
            <div class="col-md-8">
                <div class="attendance-card">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Attendance History</h5>
                        <div class="filter-buttons">
                            <button class="btn filter-btn active" data-filter="this_month" onclick="filterAttendance('this_month', this)">This Month</button>
                            <button class="btn filter-btn" data-filter="this_week" onclick="filterAttendance('this_week', this)">This Week</button>
                            <button class="btn filter-btn" data-filter="today" onclick="filterAttendance('today', this)">Today</button>
                            <button class="btn filter-btn" data-filter="all" onclick="filterAttendance('all', this)">All</button>
                        </div>
                    </div>
                    <div class="attendance-history p-3" id="attendanceHistoryContainer">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Work Hours</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="attendanceHistoryBody">
                                <tr>
                                    <td colspan="5" class="text-center">Loading attendance data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Monthly Calendar -->
                <div class="calendar-view mb-4">
                    <h6 class="mb-3"><i class="fas fa-calendar-alt me-2"></i><span id="calendarMonth">Loading...</span></h6>
                    <div class="row text-center mb-2">
                        <div class="col">Sun</div>
                        <div class="col">Mon</div>
                        <div class="col">Tue</div>
                        <div class="col">Wed</div>
                        <div class="col">Thu</div>
                        <div class="col">Fri</div>
                        <div class="col">Sat</div>
                    </div>
                    <div id="calendarDays">
                        <!-- Calendar will be generated dynamically -->
                    </div>
                    <div class="mt-3">
                        <small class="d-flex align-items-center mb-1">
                            <span class="day-cell day-present me-2" style="width: 15px; height: 15px;"></span>
                            Present
                        </small>
                        <small class="d-flex align-items-center mb-1">
                            <span class="day-cell day-absent me-2" style="width: 15px; height: 15px;"></span>
                            Absent
                        </small>
                        <small class="d-flex align-items-center mb-1">
                            <span class="day-cell day-late me-2" style="width: 15px; height: 15px;"></span>
                            Late
                        </small>
                        <small class="d-flex align-items-center">
                            <span class="day-cell day-leave me-2" style="width: 15px; height: 15px;"></span>
                            Leave/Holiday
                        </small>
                    </div>
                </div>

                <!-- Pending Requests -->
                <div class="stats-card p-3">
                    <h6 class="mb-3"><i class="fas fa-clock me-2"></i>Recent Activity</h6>
                    <div id="recentActivity">
                        <p class="text-muted small">No recent activity</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Check In Confirmation Modal -->
    <div class="modal fade" id="checkInModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Check In</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-clock fa-3x text-success mb-3"></i>
                        <h4 id="checkInConfirmTime">Loading...</h4>
                        <p>Are you sure you want to check in now?</p>
                    </div>
                    <div class="alert alert-info" id="lateWarning" style="display: none;">
                        <i class="fas fa-info-circle me-2"></i>
                        <span id="lateWarningText">You are checking in late.</span>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Add a note (optional)</label>
                        <textarea class="form-control" id="checkInNote" rows="3" placeholder="Reason for late arrival or any comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="confirmCheckIn()">
                        <i class="fas fa-check me-2"></i>Confirm Check In
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
    <script>
        let isCheckedIn = false;
        let checkInTime = null;
        let currentAttendance = null;
        const DHAKA_TIMEZONE = 'Asia/Dhaka';

        // Initialize the application
        document.addEventListener('DOMContentLoaded', function() {
            initializeApp();
            setInterval(updateCurrentTime, 1000);
            setInterval(checkTimeRestrictions, 60000); // Check every minute
        });

        function initializeApp() {
            updateCurrentTime();
            loadTodayAttendance();
            loadMonthlyStats();
            loadAttendanceHistory('this_month');
            generateCalendar();
            checkTimeRestrictions();
        }

        function updateCurrentTime() {
            const now = new Date();
            // Convert to Dhaka timezone
            const dhakaTime = new Date(now.toLocaleString("en-US", {timeZone: DHAKA_TIMEZONE}));
            
            const timeString = dhakaTime.toLocaleTimeString('en-US', { 
                hour12: true,
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
            
            const dateString = dhakaTime.toLocaleDateString('en-US', { 
                weekday: 'long',
                year: 'numeric', 
                month: 'long', 
                day: 'numeric'
            });
            
            document.getElementById('currentTime').textContent = timeString;
            document.getElementById('currentDate').textContent = dateString;
            document.getElementById('todayDate').textContent = dhakaTime.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            });

            // Update work hours if checked in
            if (isCheckedIn && checkInTime) {
                updateWorkHours();
            }
        }

        function checkTimeRestrictions() {
            fetch('/employee/attendance/can-check-in')
                .then(response => response.json())
                .then(data => {
                    const checkInBtn = document.getElementById('checkInBtn');
                    const timeWarning = document.getElementById('timeWarning');
                    
                    if (data.can_check_in && !isCheckedIn) {
                        checkInBtn.disabled = false;
                        checkInBtn.innerHTML = '<i class="fas fa-play me-2"></i>Check In Now';
                        timeWarning.style.display = 'none';
                    } else if (!data.can_check_in && !isCheckedIn) {
                        checkInBtn.disabled = true;
                        checkInBtn.innerHTML = '<i class="fas fa-clock me-2"></i>Check-in Time: 8:00 AM - 10:00 AM';
                        timeWarning.style.display = 'block';
                        document.getElementById('timeWarningText').textContent = 
                            `Check-in is only available between ${data.allowed_start} and ${data.allowed_end} (Dhaka Time)`;
                    }
                })
                .catch(error => console.error('Error checking time restrictions:', error));
        }

        function loadTodayAttendance() {
            fetch('/employee/attendance/today')
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.attendance) {
                        currentAttendance = data.attendance;
                        updateUIWithAttendance(data.attendance);
                    }
                })
                .catch(error => console.error('Error loading today attendance:', error));
        }

        function loadMonthlyStats() {
            fetch('/employee/attendance/monthly-stats')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('presentDays').textContent = data.stats.present_days + ' Days';
                        document.getElementById('absentDays').textContent = data.stats.absent_days + ' Days';
                        document.getElementById('lateArrivals').textContent = data.stats.late_arrivals + ' Times';
                        document.getElementById('attendanceRate').textContent = data.stats.attendance_rate + '%';
                    }
                })
                .catch(error => console.error('Error loading monthly stats:', error));
        }

        function filterAttendance(filter, buttonElement) {
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
            buttonElement.classList.add('active');
            
            loadAttendanceHistory(filter);
        }

        function loadAttendanceHistory(filter) {
            document.getElementById('attendanceHistoryBody').innerHTML = 
                '<tr><td colspan="5" class="text-center">Loading...</td></tr>';
            
            fetch(`/employee/attendance/history?filter=${filter}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayAttendanceHistory(data.data);
                    } else {
                        document.getElementById('attendanceHistoryBody').innerHTML = 
                            '<tr><td colspan="5" class="text-center text-danger">Error loading data</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error loading attendance history:', error);
                    document.getElementById('attendanceHistoryBody').innerHTML = 
                        '<tr><td colspan="5" class="text-center text-danger">Error loading data</td></tr>';
                });
        }

        function displayAttendanceHistory(attendanceData) {
            const tbody = document.getElementById('attendanceHistoryBody');
            
            if (attendanceData.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">No attendance data found</td></tr>';
                return;
            }
            
            tbody.innerHTML = attendanceData.map(attendance => `
                <tr>
                    <td>${attendance.date}</td>
                    <td>${attendance.check_in}</td>
                    <td>${attendance.check_out}</td>
                    <td>${attendance.work_hours}</td>
                    <td>${attendance.status_badge}</td>
                </tr>
            `).join('');
        }

        function updateUIWithAttendance(attendance) {
            isCheckedIn = attendance.check_in && !attendance.check_out;
            
            if (attendance.check_in) {
                document.getElementById('checkInTime').textContent = attendance.check_in;
                document.getElementById('checkInBtn').innerHTML = '<i class="fas fa-check me-2"></i>Checked In';
                document.getElementById('checkInBtn').disabled = true;
            }
            
            if (attendance.check_out) {
                document.getElementById('checkOutTime').textContent = attendance.check_out;
                document.getElementById('checkOutBtn').innerHTML = '<i class="fas fa-check me-2"></i>Checked Out';
                document.getElementById('checkOutBtn').disabled = true;
            } else if (attendance.check_in) {
                document.getElementById('checkOutBtn').disabled = false;
            }
            
            document.getElementById('todayStatus').className = `status-badge status-${attendance.status}`;
            document.getElementById('todayStatus').textContent = attendance.status.charAt(0).toUpperCase() + attendance.status.slice(1);
            
            if (attendance.work_hours) {
                document.getElementById('workHours').textContent = attendance.work_hours;
            }
            
            if (attendance.late_fine > 0) {
                document.getElementById('lateFine').textContent = '৳' + attendance.late_fine;
            }
        }

        function checkIn() {
            const now = new Date();
            const dhakaTime = new Date(now.toLocaleString("en-US", {timeZone: DHAKA_TIMEZONE}));
            const modal = new bootstrap.Modal(document.getElementById('checkInModal'));
            
            document.getElementById('checkInConfirmTime').textContent = dhakaTime.toLocaleTimeString('en-US', {
                hour12: true,
                hour: '2-digit',
                minute: '2-digit'
            });
            
            // Check if late (after 9:00 AM)
            const standardTime = new Date(dhakaTime);
            standardTime.setHours(9, 0, 0, 0);
            
            if (dhakaTime > standardTime) {
                const lateMinutes = Math.floor((dhakaTime - standardTime) / (1000 * 60));
                document.getElementById('lateWarning').style.display = 'block';
                document.getElementById('lateWarningText').textContent = 
                    `You are ${lateMinutes} minutes late. This may result in a late fine.`;
            } else {
                document.getElementById('lateWarning').style.display = 'none';
            }
            
            modal.show();
        }

        function confirmCheckIn() {
            const note = document.getElementById('checkInNote').value;
            
            fetch('/employee/attendance/check-in', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify({ note: note })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update UI
                    isCheckedIn = true;
                    checkInTime = new Date();
                    document.getElementById('checkInTime').textContent = data.data.check_in_time;
                    document.getElementById('checkInBtn').innerHTML = '<i class="fas fa-check me-2"></i>Checked In';
                    document.getElementById('checkInBtn').disabled = true;
                    document.getElementById('checkOutBtn').disabled = false;
                    
                    // Update status
                    document.getElementById('todayStatus').className = `status-badge status-${data.data.status}`;
                    document.getElementById('todayStatus').textContent = data.data.status.charAt(0).toUpperCase() + data.data.status.slice(1);
                    
                    if (data.data.late_fine > 0) {
                        document.getElementById('lateFine').textContent = '৳' + data.data.late_fine;
                    }
                    
                    alert(data.message);
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error during check-in:', error);
                alert('An error occurred during check-in. Please try again.');
            });
            
            // Close modal
            const modal = bootstrap.Modal.getInstance(document.getElementById('checkInModal'));
            modal.hide();
            document.getElementById('checkInNote').value = '';
        }

        function checkOut() {
            if (!isCheckedIn) {
                alert('You need to check in first!');
                return;
            }
            
            if (confirm('Are you sure you want to check out now?')) {
                fetch('/employee/attendance/check-out', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update UI
                        isCheckedIn = false;
                        document.getElementById('checkOutTime').textContent = data.data.check_out_time;
                        document.getElementById('checkOutBtn').innerHTML = '<i class="fas fa-check me-2"></i>Checked Out';
                        document.getElementById('checkOutBtn').disabled = true;
                        document.getElementById('workHours').textContent = data.data.work_hours;
                        
                        alert(data.message);
                        
                        // Refresh data
                        loadMonthlyStats();
                        loadAttendanceHistory('this_month');
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error during check-out:', error);
                    alert('An error occurred during check-out. Please try again.');
                });
            }
        }

        function updateWorkHours() {
            if (!checkInTime) return;
            
            const now = new Date();
            const diff = now - checkInTime;
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            
            document.getElementById('workHours').textContent = `${hours}h ${minutes}m`;
        }

        function generateCalendar() {
            const now = new Date();
            const dhakaTime = new Date(now.toLocaleString("en-US", {timeZone: DHAKA_TIMEZONE}));
            const year = dhakaTime.getFullYear();
            const month = dhakaTime.getMonth();
            
            document.getElementById('calendarMonth').textContent = 
                dhakaTime.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
            
            const firstDay = new Date(year, month, 1);
            const lastDay = new Date(year, month + 1, 0);
            const startDate = new Date(firstDay);
            startDate.setDate(startDate.getDate() - firstDay.getDay());
            
            const calendarDays = document.getElementById('calendarDays');
            calendarDays.innerHTML = '';
            
            let currentDate = new Date(startDate);
            
            for (let week = 0; week < 6; week++) {
                const weekRow = document.createElement('div');
                weekRow.className = 'row';
                
                for (let day = 0; day < 7; day++) {
                    const dayCol = document.createElement('div');
                    dayCol.className = 'col p-1';
                    
                    const dayCell = document.createElement('div');
                    dayCell.className = 'day-cell';
                    dayCell.textContent = currentDate.getDate();
                    
                    if (currentDate.getMonth() === month) {
                        if (currentDate.getDate() === dhakaTime.getDate()) {
                            dayCell.classList.add('day-today');
                        }
                        
                        // Add sample attendance status (in real app, this would come from server)
                        const dayStatus = getSampleDayStatus(currentDate.getDate());
                        if (dayStatus) {
                            dayCell.classList.add(`day-${dayStatus}`);
                        }
                    } else {
                        dayCell.style.opacity = '0.3';
                    }
                    
                    dayCol.appendChild(dayCell);
                    weekRow.appendChild(dayCol);
                    
                    currentDate.setDate(currentDate.getDate() + 1);
                }
                
                calendarDays.appendChild(weekRow);
            }
        }

        function getSampleDayStatus(day) {
            // Sample data for demonstration - in real app, this would come from server
            const sampleData = {
                2: 'present', 3: 'present', 4: 'present', 5: 'late', 6: 'present',
                9: 'present', 10: 'present', 11: 'absent', 12: 'present', 13: 'present',
                16: 'present', 17: 'present', 18: 'present', 19: 'late', 20: 'present',
                22: 'half_day', 23: 'leave', 24: 'present', 25: 'late', 26: 'present'
            };
            return sampleData[day] || null;
        }

        function requestAdjustment() {
            // This would open an adjustment request modal
            alert('Adjustment request feature would be implemented here');
        }

        // Sample data loading functions (replace with actual API calls)
        function loadSampleData() {
            // This is sample data - replace with actual API calls
            setTimeout(() => {
                document.getElementById('presentDays').textContent = '22 Days';
                document.getElementById('absentDays').textContent = '2 Days';
                document.getElementById('lateArrivals').textContent = '3 Times';
                document.getElementById('attendanceRate').textContent = '91.7%';
            }, 1000);
        }

        // Initialize sample data if API endpoints are not available
        if (typeof API_AVAILABLE === 'undefined') {
            loadSampleData();
            
            // Sample attendance history
            setTimeout(() => {
                const sampleHistory = [
                    {date: 'Sep 26, 2025', check_in: '09:00 AM', check_out: '06:15 PM', work_hours: '8h 15m', status_badge: '<span class="status-badge status-present">Present</span>'},
                    {date: 'Sep 25, 2025', check_in: '09:15 AM', check_out: '06:00 PM', work_hours: '7h 45m', status_badge: '<span class="status-badge status-late">Late</span>'},
                    {date: 'Sep 24, 2025', check_in: '08:55 AM', check_out: '05:45 PM', work_hours: '8h 50m', status_badge: '<span class="status-badge status-present">Present</span>'},
                    {date: 'Sep 23, 2025', check_in: '--', check_out: '--', work_hours: '--', status_badge: '<span class="status-badge status-leave">On Leave</span>'},
                    {date: 'Sep 22, 2025', check_in: '09:00 AM', check_out: '01:00 PM', work_hours: '4h 00m', status_badge: '<span class="status-badge status-half-day">Half Day</span>'}
                ];
                displayAttendanceHistory(sampleHistory);
            }, 1500);
        }
    </script>
</body>
</html>