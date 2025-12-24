<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'work_hours',
        'overtime_hours',
        'status',
        'is_late',
        'is_weekend',
        'is_holiday',
        'late_fine',
        'check_in_note',
        'check_out_note',
        'check_in_location',
        'check_out_location'
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'is_late' => 'boolean',
        'is_weekend' => 'boolean',
        'is_holiday' => 'boolean',
        'late_fine' => 'decimal:2',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Relationship with adjustment requests
     */
    public function adjustmentRequests()
    {
        return $this->hasMany(AttendanceAdjustment::class);
    }

    /**
     * Get pending adjustment request
     */
    public function pendingAdjustment()
    {
        return $this->hasOne(AttendanceAdjustment::class)->where('status', 'pending');
    }

    /**
     * Get approved adjustment requests
     */
    public function approvedAdjustments()
    {
        return $this->hasMany(AttendanceAdjustment::class)->where('status', 'approved');
    }

    // Scopes
    public function scopePresent($query)
    {
        return $query->where('status', 'present');
    }

    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    public function scopeLate($query)
    {
        return $query->where('status', 'late');
    }

    public function scopeHalfDay($query)
    {
        return $query->where('status', 'half_day');
    }

    public function scopeOnLeave($query)
    {
        return $query->where('status', 'leave');
    }

    public function scopeToday($query)
    {
        return $query->whereDate('date', now()->toDateString());
    }

    public function scopeCurrentMonth($query)
    {
        return $query->whereMonth('date', now()->month)
                     ->whereYear('date', now()->year);
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->whereHas('employee', function($q) use ($departmentId) {
            $q->where('department_id', $departmentId);
        });
    }

    public function scopeWithPendingAdjustments($query)
    {
        return $query->whereHas('adjustmentRequests', function($q) {
            $q->where('status', 'pending');
        });
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'present' => '<span class="status-badge status-present">Present</span>',
            'absent' => '<span class="status-badge status-absent">Absent</span>',
            'late' => '<span class="status-badge status-late">Late</span>',
            'half_day' => '<span class="status-badge status-half-day">Half Day</span>',
            'leave' => '<span class="status-badge status-leave">On Leave</span>'
        ];
        return $badges[$this->status] ?? '<span class="status-badge bg-secondary">Unknown</span>';
    }

    public function getFormattedDateAttribute()
    {
        return $this->date ? $this->date->format('M d, Y') : 'N/A';
    }

    public function getFormattedCheckInAttribute()
    {
        return $this->check_in ? $this->check_in->format('h:i A') : '--';
    }

    public function getFormattedCheckOutAttribute()
    {
        return $this->check_out ? $this->check_out->format('h:i A') : '--';
    }

    public function getWorkDurationAttribute()
    {
        if (!$this->check_in || !$this->check_out) {
            return null;
        }

        $minutes = $this->check_out->diffInMinutes($this->check_in);
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        return $hours . 'h ' . $remainingMinutes . 'm';
    }

    public function getIsLateArrivalAttribute()
    {
        if (!$this->check_in) {
            return false;
        }

        // Assuming standard work time is 9:00 AM
        $standardTime = $this->date->copy()->setTime(9, 0, 0);
        return $this->check_in->gt($standardTime);
    }

    public function getLateDurationAttribute()
    {
        if (!$this->is_late_arrival) {
            return null;
        }

        $standardTime = $this->date->copy()->setTime(9, 0, 0);
        $lateMinutes = $this->check_in->diffInMinutes($standardTime);
        
        return $lateMinutes . ' minutes';
    }

    public function getAdjustmentStatusAttribute()
    {
        $pending = $this->pendingAdjustment;
        if ($pending) {
            return 'pending';
        }

        if ($this->approvedAdjustments->isNotEmpty()) {
            return 'approved';
        }

        return null;
    }

    public function getAdjustmentBadgeAttribute()
    {
        switch ($this->adjustment_status) {
            case 'pending':
                return '<span class="approval-badge approval-pending"><i class="fas fa-clock me-1"></i>Pending</span>';
            case 'approved':
                return '<span class="approval-badge approval-approved"><i class="fas fa-check me-1"></i>Approved</span>';
            default:
                return '<span class="approval-badge approval-approved"><i class="fas fa-check me-1"></i>Approved</span>';
        }
    }

    // Helper methods
    public function isPresent()
    {
        return in_array($this->status, ['present', 'late', 'half_day']);
    }

    public function isAbsent()
    {
        return in_array($this->status, ['absent', 'leave']);
    }

    public function isLate()
    {
        return $this->status === 'late';
    }

    public function isHalfDay()
    {
        return $this->status === 'half_day';
    }

    public function isOnLeave()
    {
        return $this->status === 'leave';
    }

    public function hasPendingAdjustment()
    {
        return $this->pendingAdjustment()->exists();
    }

    public function hasApprovedAdjustment()
    {
        return $this->approvedAdjustments()->exists();
    }

    /**
     * Calculate late fine based on company policy
     */
    public function calculateLateFine()
    {
        if (!$this->is_late_arrival) {
            return 0;
        }

        $standardTime = $this->date->copy()->setTime(9, 0, 0);
        $lateMinutes = $this->check_in->diffInMinutes($standardTime);
        
        // Fine policy: 50 BDT per 30 minutes late
        return ceil($lateMinutes / 30) * 50;
    }

    /**
     * Get timeline events for this attendance
     */
    public function getTimelineEvents()
    {
        $events = [];

        if ($this->check_out) {
            $events[] = [
                'time' => $this->check_out->format('h:i A'),
                'title' => 'Checked Out',
                'description' => 'Employee checked out from work',
                'type' => 'success',
                'icon' => 'fas fa-sign-out-alt'
            ];
        }

        if ($this->check_in) {
            $events[] = [
                'time' => $this->check_in->format('h:i A'),
                'title' => $this->is_late_arrival ? 'Late Check In' : 'Checked In',
                'description' => $this->is_late_arrival 
                    ? 'Checked in ' . $this->late_duration . ' late'
                    : 'Employee checked in on time',
                'type' => $this->is_late_arrival ? 'danger' : 'success',
                'icon' => $this->is_late_arrival ? 'fas fa-exclamation-triangle' : 'fas fa-sign-in-alt'
            ];
        }

        return collect($events)->sortByDesc('time');
    }
}