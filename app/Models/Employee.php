<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'emergency_phone',
        'gender',
        'date_of_birth',
        'national_id',
        'address',
        'join_date',
        'salary',
        'status',
        'photo',
        'certificate',
        'experience_letter',
        'password',
        'department_id',
        'designation_id',
        'user_id'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'join_date' => 'date',
        'salary' => 'decimal:2'
    ];

    protected $dates = [
        'date_of_birth',
        'join_date',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

   // Relationships
public function department(): BelongsTo
{
    return $this->belongsTo(Department::class, 'department_id', 'id');
}

public function designation()
{
    return $this->belongsTo(Designation::class);
}

public function user(): BelongsTo
{
    return $this->belongsTo(User::class);
}

public function hasUser()
{
    return $this->user()->exists();
}

public function getDepartmentName()
{
    return $this->department ? $this->department->name : 'N/A';
}

public function getDesignationName()
    {
        return $this->designation ? $this->designation->title : 'N/A';
    }

public function salaryStructures(): HasMany
{
    return $this->hasMany(SalaryStructure::class)->orderBy('effective_from', 'desc');
}

public function activeSalaryStructure(): HasOne
{
    return $this->hasOne(SalaryStructure::class)->where('status', 'active');
}

    public function currentSalaryStructure(): HasOne
    {
        return $this->hasOne(SalaryStructure::class)
            ->where('status', 'active')
            ->where('effective_from', '<=', now())
            ->latest('effective_from');
    }

    // Accessors
    public function getYearsOfServiceAttribute(): int
    {
        if (!$this->join_date) {
            return 0;
        }

        return Carbon::parse($this->join_date)->diffInYears(Carbon::now());
    }

    public function getMonthsOfServiceAttribute(): int
    {
        if (!$this->join_date) {
            return 0;
        }

        return Carbon::parse($this->join_date)->diffInMonths(Carbon::now());
    }

    public function getIsBonusEligibleAttribute(): bool
    {
        return $this->years_of_service >= 1;
    }

    public function getBonusAmountAttribute(): float
    {
        if (!$this->is_bonus_eligible || !$this->activeSalaryStructure) {
            return 0;
        }

        // 1 month basic salary as bonus
        return $this->activeSalaryStructure->basic_salary;
    }

    public function getFullNameAttribute(): string
    {
        return $this->name;
    }

    public function getEmployeeIdAttribute(): string
    {
        return 'EMP-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getAgeAttribute(): int
    {
        if (!$this->date_of_birth) {
            return 0;
        }

        return Carbon::parse($this->date_of_birth)->age;
    }

    public function getCurrentSalaryAttribute(): float
    {
        if ($this->activeSalaryStructure) {
            return $this->activeSalaryStructure->net_salary;
        }

        return $this->salary ?? 0;
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'active' => 'success',
            'inactive' => 'secondary',
            'terminated' => 'danger',
            'suspended' => 'warning',
            default => 'secondary'
        };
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

    public function scopeWithSalary($query)
    {
        return $query->with('activeSalaryStructure');
    }

    public function scopeBonusEligible($query)
    {
        return $query->where('join_date', '<=', Carbon::now()->subYear());
    }

    public function scopeInDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeWithDesignation($query, $designationId)
    {
        return $query->where('designation_id', $designationId);
    }

    public function scopeByServiceYears($query, $minYears = null, $maxYears = null)
    {
        if ($minYears !== null) {
            $query->where('join_date', '<=', Carbon::now()->subYears($minYears));
        }

        if ($maxYears !== null) {
            $query->where('join_date', '>', Carbon::now()->subYears($maxYears));
        }

        return $query;
    }

    // Methods
    public function calculateTotalBenefit(): array
    {
        $salary = $this->activeSalaryStructure;
        
        if (!$salary) {
            return [
                'basic_salary' => 0,
                'total_allowances' => 0,
                'total_deductions' => 0,
                'gross_salary' => 0,
                'net_salary' => 0,
                'bonus_amount' => 0,
                'annual_cost' => 0
            ];
        }

        $basicSalary = $salary->basic_salary;
        $totalAllowances = $salary->hra + $salary->transport_allowance + $salary->medical_allowance + $salary->special_allowance;
        $totalDeductions = $salary->provident_fund + $salary->professional_tax + $salary->income_tax + $salary->other_deductions;
        $grossSalary = $basicSalary + $totalAllowances;
        $netSalary = $grossSalary - $totalDeductions;
        $bonusAmount = $this->is_bonus_eligible ? $basicSalary : 0;
        $annualCost = ($netSalary * 12) + $bonusAmount;

        return [
            'basic_salary' => $basicSalary,
            'total_allowances' => $totalAllowances,
            'total_deductions' => $totalDeductions,
            'gross_salary' => $grossSalary,
            'net_salary' => $netSalary,
            'bonus_amount' => $bonusAmount,
            'annual_cost' => $annualCost
        ];
    }

    public function getAllowanceBreakdown(): array
    {
        $salary = $this->activeSalaryStructure;
        
        if (!$salary) {
            return [
                'hra' => 0,
                'transport_allowance' => 0,
                'medical_allowance' => 0,
                'special_allowance' => 0
            ];
        }

        return [
            'hra' => $salary->hra,
            'transport_allowance' => $salary->transport_allowance,
            'medical_allowance' => $salary->medical_allowance,
            'special_allowance' => $salary->special_allowance
        ];
    }

    public function getDeductionBreakdown(): array
    {
        $salary = $this->activeSalaryStructure;
        
        if (!$salary) {
            return [
                'provident_fund' => 0,
                'professional_tax' => 0,
                'income_tax' => 0,
                'other_deductions' => 0
            ];
        }

        return [
            'provident_fund' => $salary->provident_fund,
            'professional_tax' => $salary->professional_tax,
            'income_tax' => $salary->income_tax,
            'other_deductions' => $salary->other_deductions
        ];
    }

    public function getSalaryHistory(): array
{
    return $this->salaryStructures()
        ->with('designation')
        ->get()
        ->map(function($salary) {
            return [
                'id' => $salary->id,
                'effective_from' => $salary->effective_from,
                'designation' => $salary->designation->title ?? $salary->designation->name ?? 'N/A',
                'basic_salary' => $salary->basic_salary,
                'gross_salary' => $salary->gross_salary,
                'net_salary' => $salary->net_salary,
                'status' => $salary->status, // value assign kora holo
            ];
       })->toArray();
    }
}
