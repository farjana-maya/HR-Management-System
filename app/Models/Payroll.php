<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'pay_period_start',
        'pay_period_end',
        'basic_salary',
        'overtime_hours',
        'overtime_rate',
        'overtime_pay',
        'bonus',
        'allowances',
        'deductions',
        'tax',
        'gross_pay',
        'net_pay',
        'status',
        'pay_date',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
        'overtime_rate' => 'decimal:2',
        'overtime_pay' => 'decimal:2',
        'bonus' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'tax' => 'decimal:2',
        'gross_pay' => 'decimal:2',
        'net_pay' => 'decimal:2',
        'pay_period_start' => 'date',
        'pay_period_end' => 'date',
        'pay_date' => 'date',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    // Accessors
    public function getFormattedPayPeriodAttribute()
    {
        return $this->pay_period_start->format('M d') . ' - ' . $this->pay_period_end->format('M d, Y');
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'draft' => 'warning',
            'processed' => 'info', 
            'paid' => 'success',
            default => 'secondary'
        };
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeProcessed($query)
    {
        return $query->where('status', 'processed');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    public function scopeForMonth($query, $month, $year)
    {
        return $query->whereMonth('pay_period_start', $month)
                    ->whereYear('pay_period_start', $year);
    }

    // Methods
    public function canBeEdited()
    {
        return in_array($this->status, ['draft']);
    }

    public function canBeDeleted()
    {
        return $this->status !== 'paid';
    }

    public function markAsPaid()
    {
        $this->update([
            'status' => 'paid',
            'pay_date' => now()
        ]);
    }
}
