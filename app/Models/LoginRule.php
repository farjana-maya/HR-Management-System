<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'login_time',
        'grace_period_minutes',
        'fine_per_day',
    ];

    protected $casts = [
        'login_time' => 'datetime',
        'fine_per_day' => 'decimal:2',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}