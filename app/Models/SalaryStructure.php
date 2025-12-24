<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SalaryStructure extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'salary_structures';

    protected $fillable = [
        'employee_id',
        'designation_id',
        'basic_salary',
        'hra',
        'transport_allowance',
        'medical_allowance',
        'special_allowance',
        'provident_fund',
        'professional_tax',
        'income_tax',
        'other_deductions',
        'gross_salary',
        'net_salary',
        'effective_from',
        'status'
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'hra' => 'decimal:2',
        'transport_allowance' => 'decimal:2',
        'medical_allowance' => 'decimal:2',
        'special_allowance' => 'decimal:2',
        'provident_fund' => 'decimal:2',
        'professional_tax' => 'decimal:2',
        'income_tax' => 'decimal:2',
        'other_deductions' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'effective_from' => 'date',
    ];

    protected $dates = [
        'effective_from',
        'deleted_at'
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function salaryPayments()
    {
        return $this->hasMany(SalaryPayment::class);
    }

    // Accessors
    public function getTotalAllowancesAttribute()
    {
        return $this->hra + $this->transport_allowance + $this->medical_allowance + $this->special_allowance;
    }

    public function getTotalDeductionsAttribute()
    {
        return $this->provident_fund + $this->professional_tax + $this->income_tax + $this->other_deductions;
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeEffectiveFrom($query, $date)
    {
        return $query->where('effective_from', '<=', $date);
    }

    // Methods
    public function calculateGrossSalary()
    {
        return $this->basic_salary + $this->total_allowances;
    }

    public function calculateNetSalary()
    {
        return $this->calculateGrossSalary() - $this->total_deductions;
    }

    public function updateCalculatedFields()
    {
        $this->gross_salary = $this->calculateGrossSalary();
        $this->net_salary = $this->calculateNetSalary();
        $this->save();
    }

    // Boot method to automatically calculate fields
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($salaryStructure) {
            $salaryStructure->gross_salary = $salaryStructure->calculateGrossSalary();
            $salaryStructure->net_salary = $salaryStructure->calculateNetSalary();
        });

        static::updating(function ($salaryStructure) {
            $salaryStructure->gross_salary = $salaryStructure->calculateGrossSalary();
            $salaryStructure->net_salary = $salaryStructure->calculateNetSalary();
        });
    }
}