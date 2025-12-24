<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Holiday extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'holiday_date',
    ];

    protected $casts = [
        'holiday_date' => 'date',
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('holiday_date', '>=', now());
    }

    public function scopeThisYear($query)
    {
        return $query->whereYear('holiday_date', now()->year);
    }
}