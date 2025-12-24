<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Attendance - Admin</title>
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
        .form-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="mb-0"><i class="fas fa-plus-circle me-3"></i>Add Attendance Record</h1>
                    <p class="mb-0 mt-2">Create new attendance entry</p>
                </div>
                <div class="col-md-6 text-end">
                    <a href="{{ route('admin.attendance.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="form-card p-4">
                    <form action="{{ route('admin.attendance.store') }}" method="POST">
                        @csrf
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Employee <span class="text-danger">*</span></label>
                                <select class="form-select @error('employee_id') is-invalid @enderror" 
                                        name="employee_id" required>
                                    <option value="">Select Employee</option>
                                    @foreach($employees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>
                                            {{ $employee->name }} ({{ $employee->employee_id ?? 'N/A' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('employee_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('date') is-invalid @enderror" 
                                       name="date" id="dateInput" 
                                       value="{{ old('date', date('Y-m-d')) }}" required>
                                @error('date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        name="status" id="statusSelect" required>
                                    <option value="">Select Status</option>
                                    <option value="present" {{ old('status') == 'present' ? 'selected' : '' }}>Present</option>
                                    <option value="absent" {{ old('status') == 'absent' ? 'selected' : '' }}>Absent</option>
                                    <option value="late" {{ old('status') == 'late' ? 'selected' : '' }}>Late</option>
                                    <option value="half_day" {{ old('status') == 'half_day' ? 'selected' : '' }}>Half Day</option>
                                    <option value="leave" {{ old('status') == 'leave' ? 'selected' : '' }}>On Leave</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4" id="checkInGroup">
                                <label class="form-label">Check In Time</label>
                                <input type="time" class="form-control @error('check_in') is-invalid @enderror" 
                                       name="check_in" value="{{ old('check_in') }}">
                                @error('check_in')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-4" id="checkOutGroup">
                                <label class="form-label">Check Out Time</label>
                                <input type="time" class="form-control @error('check_out') is-invalid @enderror" 
                                       name="check_out" value="{{ old('check_out') }}">
                                @error('check_out')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Check In Note</label>
                                <textarea class="form-control" name="check_in_note" rows="3" 
                                          placeholder="Optional note for check-in">{{ old('check_in_note') }}</textarea>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">Check Out Note</label>
                                <textarea class="form-control" name="check_out_note" rows="3" 
                                          placeholder="Optional note for check-out">{{ old('check_out_note') }}</textarea>
                            </div>
                        </div>

                        <hr>

                        <div class="text-end">
                            <button type="button" class="btn btn-secondary me-2" onclick="window.history.back()">
                                <i class="fas fa-times me-2"></i>Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Attendance
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.13/flatpickr.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize date picker
            flatpickr("#dateInput", {
                dateFormat: "Y-m-d",
                maxDate: "today"
            });

            // Handle status change
            const statusSelect = document.getElementById('statusSelect');
            const checkInGroup = document.getElementById('checkInGroup');
            const checkOutGroup = document.getElementById('checkOutGroup');

            statusSelect.addEventListener('change', function() {
                const status = this.value;
                
                if (status === 'absent' || status === 'leave') {
                    // Hide time fields for absent/leave
                    checkInGroup.style.display = 'none';
                    checkOutGroup.style.display = 'none';
                } else {
                    // Show time fields for present/late/half_day
                    checkInGroup.style.display = 'block';
                    checkOutGroup.style.display = 'block';
                }
            });

            // Trigger on page load
            statusSelect.dispatchEvent(new Event('change'));
        });
    </script>
</body>
</html>