<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'group_id',
        'employee_id',
        'title',
        'note',
        'description',
        'deadline',
        'assigned_by',
        'assigned_at',
        'status',
        'progress',
        'priority',
    ];

    protected $casts = [
        'deadline' => 'date',
        'assigned_at' => 'datetime',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'task_assignments');
    }

    public function files()
    {
        return $this->hasMany(TaskFile::class);
    }

    public function progress()
    {
        return $this->hasMany(TaskProgress::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Accessors
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'secondary',
            'in_progress' => 'primary', 
            'completed' => 'success',
            default => 'secondary'
        };
    }
}