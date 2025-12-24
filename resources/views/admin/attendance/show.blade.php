<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Details - Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .main-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 2rem 0;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .detail-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        .employee-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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
        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f0f0f0;
        }
        .info-item:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 500;
            color: #6c757d;
        }
        .info-value {
            font-weight: 600;
            color: #495057;
        }
        .timeline-item {
            position: relative;
            padding-left: 2rem;
            margin-bottom: 1.5rem;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0.5rem;
            width: 12px;
            height: 12px;
            background-color: #007bff;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 0 0 3px #007bff;
        }
        .timeline-item.success::before {
            background-color: #28a745;
            box-shadow: 0 0 0 3px #28a745;
        }
        .timeline-item.danger::before {
            background-color: #dc3545;
            box-shadow: 0 0 0 3px #dc3545;
        }
        .adjustment-request {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 1rem;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0"><i class="fas fa-calendar-check me-3"></i>Attendance Details</h1>
                    <p class="mb-0 mt-2">View detailed attendance information</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="/admin/attendance" class="btn btn-light me-2">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                    <button class="btn btn-warning me-2" onclick="editAttendance()">
                        <i class="fas fa-edit me-2"></i>Edit
                    </button>
                    <button class="btn btn-danger" onclick="deleteAttendance()">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Employee Information -->
        <div class="detail-card p-4">
            <div class="row">
                <div class="col-md-3 text-center">
                    <img src="https://via.placeholder.com/120x120" alt="Employee" class="employee-avatar mb-3">
                    <h4 class="mb-1">John Doe</h4>
                    <p class="text-muted mb-3">Employee ID: EMP001</p>
                    <span class="status-badge status-late">Late Arrival</span>
                </div>
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Total Hours:</span>
                                <span class="info-value">8 hours 45 minutes</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Break Time:</span>
                                <span class="info-value">1 hour</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Overtime:</span>
                                <span class="info-value">45 minutes</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Late Fine:</span>
                                <span class="info-value text-danger">$5.00</span>
                            </div>
                        </div>
                    </div>

                    <!-- Adjustment Request -->
                    <div class="adjustment-request">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i>Adjustment Request</h6>
                            <span class="badge bg-warning">Pending</span>
                        </div>
                        <p class="mb-2"><strong>Reason:</strong> Traffic jam due to road construction on Main Street</p>
                        <p class="mb-2"><strong>Requested by:</strong> John Doe</p>
                        <p class="mb-3"><strong>Request Time:</strong> Sep 27, 2025 at 9:30 AM</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-success btn-sm" onclick="approveAdjustment()">
                                <i class="fas fa-check me-1"></i>Approve
                            </button>
                            <button class="btn btn-danger btn-sm" onclick="rejectAdjustment()">
                                <i class="fas fa-times me-1"></i>Reject
                            </button>
                        </div>
                    </div>

                    <!-- Timeline -->
                    <h6 class="mt-4 mb-3"><i class="fas fa-history me-2"></i>Timeline</h6>
                    <div class="timeline">
                        <div class="timeline-item success">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Checked Out</strong>
                                    <p class="mb-0 text-muted">Employee checked out from work</p>
                                </div>
                                <small class="text-muted">6:00 PM</small>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Break End</strong>
                                    <p class="mb-0 text-muted">Returned from lunch break</p>
                                </div>
                                <small class="text-muted">2:00 PM</small>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Break Start</strong>
                                    <p class="mb-0 text-muted">Started lunch break</p>
                                </div>
                                <small class="text-muted">1:00 PM</small>
                            </div>
                        </div>
                        <div class="timeline-item danger">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>Late Check In</strong>
                                    <p class="mb-0 text-muted">Checked in 15 minutes late</p>
                                </div>
                                <small class="text-muted">9:15 AM</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Quick Stats -->
                <div class="detail-card p-4 mb-3">
                    <h6 class="mb-3"><i class="fas fa-chart-bar me-2"></i>This Month Stats</h6>
                    <div class="info-item">
                        <span class="info-label">Present Days:</span>
                        <span class="info-value text-success">22</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Absent Days:</span>
                        <span class="info-value text-danger">2</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Late Arrivals:</span>
                        <span class="info-value text-warning">5</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Overtime Hours:</span>
                        <span class="info-value">15.5</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Attendance Rate:</span>
                        <span class="info-value text-success">91.7%</span>
                    </div>
                </div>

                <!-- Recent History -->
                <div class="detail-card p-4">
                    <h6 class="mb-3"><i class="fas fa-history me-2"></i>Recent Attendance</h6>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">Sep 26, 2025</div>
                                <small class="text-muted">Friday</small>
                            </div>
                            <span class="badge bg-success">Present</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">Sep 25, 2025</div>
                                <small class="text-muted">Thursday</small>
                            </div>
                            <span class="badge bg-warning">Late</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">Sep 24, 2025</div>
                                <small class="text-muted">Wednesday</small>
                            </div>
                            <span class="badge bg-success">Present</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">Sep 23, 2025</div>
                                <small class="text-muted">Tuesday</small>
                            </div>
                            <span class="badge bg-danger">Absent</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">Sep 22, 2025</div>
                                <small class="text-muted">Monday</small>
                            </div>
                            <span class="badge bg-info">Half Day</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approval Modal -->
    <div class="modal fade" id="approvalModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Adjustment Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to approve this attendance adjustment request?</p>
                    <div class="form-group mb-3">
                        <label class="form-label">Admin Comments (Optional)</label>
                        <textarea class="form-control" rows="3" placeholder="Add any comments..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-success" onclick="confirmApproval()">Approve</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Modal -->
    <div class="modal fade" id="rejectionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Adjustment Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Please provide a reason for rejecting this adjustment request:</p>
                    <div class="form-group mb-3">
                        <label class="form-label">Reason for Rejection <span class="text-danger">*</span></label>
                        <textarea class="form-control" rows="3" placeholder="Please provide a detailed reason..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="confirmRejection()">Reject</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Attendance Record</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Warning!</strong> This action cannot be undone.
                    </div>
                    <p>Are you sure you want to delete this attendance record? This will permanently remove all associated data.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">Delete Record</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function editAttendance() {
            window.location.href = '/admin/attendance/1/edit';
        }

        function deleteAttendance() {
            const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        function confirmDelete() {
            console.log('Deleting attendance record...');
            // Here you would make an AJAX call to delete
            alert('Attendance record deleted successfully!');
            window.location.href = '/admin/attendance';
        }

        function approveAdjustment() {
            const modal = new bootstrap.Modal(document.getElementById('approvalModal'));
            modal.show();
        }

        function rejectAdjustment() {
            const modal = new bootstrap.Modal(document.getElementById('rejectionModal'));
            modal.show();
        }

        function confirmApproval() {
            console.log('Approving adjustment request...');
            // Here you would make an AJAX call to approve
            alert('Adjustment request approved successfully!');
            
            const modal = bootstrap.Modal.getInstance(document.getElementById('approvalModal'));
            modal.hide();
            
            // Update the UI to show approved status
            location.reload();
        }

        function confirmRejection() {
            const reason = document.querySelector('#rejectionModal textarea').value;
            if (!reason.trim()) {
                alert('Please provide a reason for rejection.');
                return;
            }
            
            console.log('Rejecting adjustment request with reason:', reason);
            // Here you would make an AJAX call to reject
            alert('Adjustment request rejected successfully!');
            
            const modal = bootstrap.Modal.getInstance(document.getElementById('rejectionModal'));
            modal.hide();
            
            // Update the UI to show rejected status
            location.reload();
        }

        // Print functionality
        function printAttendance() {
            window.print();
        }
    </script>
</body>
</html>item">
                                <span class="info-label">Department:</span>
                                <span class="info-value">IT Department</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Designation:</span>
                                <span class="info-value">Software Developer</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Manager:</span>
                                <span class="info-value">Jane Smith</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Shift:</span>
                                <span class="info-value">9:00 AM - 6:00 PM</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Phone:</span>
                                <span class="info-value">+1 (555) 123-4567</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Email:</span>
                                <span class="info-value">john.doe@company.com</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Joining Date:</span>
                                <span class="info-value">Jan 15, 2023</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Work Location:</span>
                                <span class="info-value">Head Office</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Details -->
        <div class="row">
            <div class="col-md-8">
                <div class="detail-card p-4">
                    <h5 class="mb-4"><i class="fas fa-clock me-2"></i>Attendance Information</h5>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-item">
                                <span class="info-label">Date:</span>
                                <span class="info-value">September 27, 2025</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Day:</span>
                                <span class="info-value">Saturday</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Check In:</span>
                                <span class="info-value text-warning">09:15 AM (15 minutes late)</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Check Out:</span>
                                <span class="info-value">06:00 PM</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-