<?php
// File: resources/views/employee/attendance/checkin.blade.php
?>
@extends('employee.layouts.em_layout')

@section('title', 'Check In/Out')
@section('page-title', 'Attendance')

@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('employee.attendance.index') }}">Attendance</a></li>
<li class="breadcrumb-item active">Check In/Out</li>
@endsection

@push('styles')
<style>
    .checkin-card {
        background: linear-gradient(135deg, #059669, #047857);
        color: white;
        border-radius: 1rem;
        box-shadow: 0 10px 30px rgba(5, 150, 105, 0.3);
    }

    .time-display {
        font-size: 3rem;
        font-weight: 700;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .date-display {
        font-size: 1.25rem;
        opacity: 0.9;
    }

    .checkin-btn {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.5);
        color: white;
        font-size: 1.1rem;
        font-weight: 600;
        padding: 1rem 2rem;
        border-radius: 0.75rem;
        transition: all 0.3s ease;
    }

    .checkin-btn:hover {
        background: rgba(255, 255, 255, 0.1);
        border-color: white;
        color: white;
        transform: translateY(-2px);
    }

    .checkin-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .status-card {
        border-radius: 0.75rem;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .status-card.checked-in {
        border-color: #10b981;
        background-color: rgba(16, 185, 129, 0.05);
    }

    .status-card.checked-out {
        border-color: #6b7280;
        background-color: rgba(107, 114, 128, 0.05);
    }

    .history-item {
        padding: 1rem;
        border-radius: 0.5rem;
        border-left: 4px solid;
        margin-bottom: 0.75rem;
        transition: all 0.2s ease;
    }

    .history-item:hover {
        background-color: #f8fafc;
        transform: translateX(5px);
    }

    .history-item.present {
        border-left-color: #10b981;
    }

    .history-item.late {
        border-left-color: #f59e0b;
    }

    .history-item.absent {
        border-left-color: #ef4444;
    }
</style>
@endpush

@section('content')
<div class="row g-4">
    <!-- Main Check-in Card -->
    <div class="col-xl-8">
        <div class="card checkin-card">
            <div class="card-body p-5 text-center">
                <h2 class="mb-4">Employee Attendance</h2>
                
                <!-- Current Time Display -->
                <div class="mb-4">
                    <div class="time-display" id="currentTime">{{ now()->format('H:i:s') }}</div>
                    <div class="date-display">{{ now()->format('l, F j, Y') }}</div>
                </div>

                <!-- Check-in Status -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="status-card card h-100 {{ $todayAttendance && $todayAttendance->check_in ? 'checked-in' : '' }}">
                            <div class="card-body text-center">
                                <i class="fas fa-sign-in-alt fa-2x mb-2 {{ $todayAttendance && $todayAttendance->check_in ? 'text-success' : 'text-muted' }}"></i>
                                <h5 class="text-dark">Check In</h5>
                                <p class="text-muted mb-0">
                                    {{ $todayAttendance && $todayAttendance->check_in ? $todayAttendance->check_in->format('h:i A') : '--:-- --' }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="status-card card h-100 {{ $todayAttendance && $todayAttendance->check_out ? 'checked-out' : '' }}">
                            <div class="card-body text-center">
                                <i class="fas fa-sign-out-alt fa-2x mb-2 {{ $todayAttendance && $todayAttendance->check_out ? 'text-success' : 'text-muted' }}"></i>
                                <h5 class="text-dark">Check Out</h5>
                                <p class="text-muted mb-0">
                                    {{ $todayAttendance && $todayAttendance->check_out ? $todayAttendance->check_out->format('h:i A') : '--:-- --' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <form method="POST" action="{{ route('employee.attendance.process-checkin') }}">
                    @csrf
                    @if (!$todayAttendance)
                        <button type="submit" class="btn checkin-btn">
                            <i class="fas fa-sign-in-alt me-2"></i>Check In
                        </button>
                    @elseif (!$todayAttendance->check_out)
                        <button type="submit" class="btn checkin-btn">
                            <i class="fas fa-sign-out-alt me-2"></i>Check Out
                        </button>
                    @else
                        <button type="button" class="btn checkin-btn" disabled>
                            <i class="fas fa-check me-2"></i>Day Complete
                        </button>
                    @endif
                </form>

                @if ($todayAttendance && $todayAttendance->check_in && $todayAttendance->check_out)
                <div class="mt-3">
                    <small class="opacity-75">
                        <i class="fas fa-clock me-1"></i>
                        Total Hours: {{ $todayAttendance->work_duration ?? 'Calculating...' }}
                    </small>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Today's Summary -->
    <div class="col-xl-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Today's Summary</h5>
            </div>
            <div class="card-body">
                @if ($todayAttendance)
                <div class="d-flex align-items-center mb-3">
                    <div class="me-3">
                        <i class="fas fa-calendar-day fa-2x text-primary"></i>
                    </div>
                    <div>
                        <h6 class="mb-1">Status: 
                            @if ($todayAttendance->check_out)
                                <span class="badge bg-success">Completed</span>
                            @elseif ($todayAttendance->check_in)
                                <span class="badge bg-info">Checked In</span>
                            @else
                                <span class="badge bg-warning">Not Started</span>
                            @endif
                        </h6>
                        <small class="text-muted">{{ now()->format('F j, Y') }}</small>
                    </div>
                </div>

                <hr>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Check In</small>
                        <small>{{ $todayAttendance->check_in ? $todayAttendance->check_in->format('h:i A') : 'Not yet' }}</small>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Check Out</small>
                        <small>{{ $todayAttendance->check_out ? $todayAttendance->check_out->format('h:i A') : 'Not yet' }}</small>
                    </div>
                    @if ($todayAttendance->check_in && $todayAttendance->check_out)
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Work Duration</small>
                        <small>{{ $todayAttendance->work_duration ?? 'Calculating...' }}</small>
                    </div>
                    @endif
                </div>

                @if ($todayAttendance->is_late_arrival)
                <div class="alert alert-warning alert-sm" role="alert">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    <small>Late arrival: {{ $todayAttendance->late_duration }}</small>
                </div>
                @endif

                @else
                <div class="text-center py-4">
                    <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No attendance record for today</p>
                    <small class="text-muted">Click "Check In" to start your day</small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Attendance History -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Attendance</h5>
                <a href="{{ route('employee.attendance.history') }}" class="btn btn-sm btn-outline-primary">
                    View All History
                </a>
            </div>
            <div class="card-body">
                @forelse ($recentAttendance ?? [] as $attendance)
                <div class="history-item {{ $attendance->status }}">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">{{ $attendance->formatted_date }}</h6>
                            <small class="text-muted">
                                {{ $attendance->formatted_check_in }} - {{ $attendance->formatted_check_out }}
                                @if ($attendance->work_duration)
                                    | {{ $attendance->work_duration }}
                                @endif
                            </small>
                        </div>
                        <div class="text-end">
                            {!! $attendance->status_badge !!}
                            @if ($attendance->is_late)
                                <br><small class="text-warning">Late</small>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="fas fa-history fa-2x text-muted mb-2"></i>
                    <p class="text-muted mb-0">No recent attendance history</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Update time every second
    function updateTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('en-US', { 
            hour12: false,
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
        
        const timeElement = document.getElementById('currentTime');
        if (timeElement) {
            timeElement.textContent = timeString;
        }
    }

    // Update time immediately and then every second
    updateTime();
    setInterval(updateTime, 1000);

    // Handle form submission with loading state
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
            }
        });
    }
});
</script>
@endpush