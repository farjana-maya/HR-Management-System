<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdminNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'title',
        'message',
        'action_url',
        'data',
        'created_by',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'data' => 'array',
    ];

    protected $dates = [
        'read_at',
        'created_at',
        'updated_at',
    ];

    // Relationships
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    // Accessors
    public function getFormattedDateAttribute()
    {
        return $this->created_at->format('M d, Y \a\t h:i A');
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    public function getIconAttribute()
    {
        $icons = [
            'new_employee' => 'fas fa-user-plus text-success',
            'employee_updated' => 'fas fa-user-edit text-warning',
            'employee_deleted' => 'fas fa-user-times text-danger',
            'system' => 'fas fa-cog text-info',
            'default' => 'fas fa-bell text-primary',
        ];

        return $icons[$this->type] ?? $icons['default'];
    }

    // Helper Methods
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function markAsUnread()
    {
        $this->update([
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    public static function createNotification($type, $title, $message, $actionUrl = null, $data = null, $createdBy = null)
    {
        return static::create([
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'action_url' => $actionUrl,
            'data' => $data,
            'created_by' => $createdBy ?? auth()->id(),
            'is_read' => false,
        ]);
    }

    public static function getUnreadCount()
    {
        return static::unread()->count();
    }

    public static function markAllAsRead()
    {
        return static::unread()->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }
}