<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'basic_salary',
        'overtime_rate',
        'bonus_allowed',
        'effective_from',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'overtime_rate' => 'decimal:2',
        'bonus_allowed' => 'boolean',
        'effective_from' => 'date',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
