<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    /**
     * Display notifications
     */
    public function index(Request $request)
    {
        $query = AdminNotification::with('createdBy')->latest();

        // Filter by type if specified
        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        // Filter by read status
        if ($request->filled('status')) {
            if ($request->status === 'unread') {
                $query->unread();
            } elseif ($request->status === 'read') {
                $query->read();
            }
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $notifications = $query->paginate(20)->appends($request->all());
        
        // Get statistics
        $stats = [
            'total' => AdminNotification::count(),
            'unread' => AdminNotification::unread()->count(),
            'today' => AdminNotification::whereDate('created_at', today())->count(),
            'this_week' => AdminNotification::where('created_at', '>=', now()->startOfWeek())->count(),
        ];

        // Get notification types with counts
        $types = AdminNotification::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();

        return view('admin.notifications.index', compact('notifications', 'stats', 'types'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(AdminNotification $notification)
    {
        try {
            $notification->markAsRead();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Notification marked as read',
                    'unread_count' => AdminNotification::unread()->count()
                ]);
            }

            return redirect()->back()->with('success', 'Notification marked as read');
        } catch (\Exception $e) {
            Log::error('Failed to mark notification as read:', ['error' => $e->getMessage()]);
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to mark notification as read'
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to mark notification as read');
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        try {
            AdminNotification::markAllAsRead();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'All notifications marked as read',
                    'unread_count' => 0
                ]);
            }

            return redirect()->back()->with('success', 'All notifications marked as read');
        } catch (\Exception $e) {
            Log::error('Failed to mark all notifications as read:', ['error' => $e->getMessage()]);
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to mark notifications as read'
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to mark notifications as read');
        }
    }

    /**
     * Delete notification
     */
    public function destroy(AdminNotification $notification)
    {
        try {
            $notification->delete();

            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Notification deleted',
                    'unread_count' => AdminNotification::unread()->count()
                ]);
            }

            return redirect()->back()->with('success', 'Notification deleted');
        } catch (\Exception $e) {
            Log::error('Failed to delete notification:', ['error' => $e->getMessage()]);
            
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete notification'
                ], 500);
            }

            return redirect()->back()->with('error', 'Failed to delete notification');
        }
    }

    /**
     * Get unread notifications count (for AJAX)
     */
    public function getUnreadCount()
    {
        return response()->json([
            'count' => AdminNotification::unread()->count()
        ]);
    }

    /**
     * Get recent notifications (for dropdown)
     */
    public function getRecent()
    {
        try {
            $notifications = AdminNotification::with('createdBy')
                ->latest()
                ->take(10)
                ->get();

            return response()->json([
                'notifications' => $notifications->map(function ($notification) {
                    return [
                        'id' => $notification->id,
                        'title' => $notification->title,
                        'message' => $notification->message,
                        'icon' => $notification->icon,
                        'icon_class' => $this->getIconClass($notification->type),
                        'time_ago' => $notification->time_ago,
                        'is_read' => $notification->is_read,
                        'action_url' => $notification->action_url,
                        'created_by' => $notification->createdBy ? $notification->createdBy->name : 'System',
                        'type' => $notification->type,
                    ];
                }),
                'unread_count' => AdminNotification::unread()->count()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get recent notifications:', ['error' => $e->getMessage()]);
            
            return response()->json([
                'notifications' => [],
                'unread_count' => 0,
                'error' => 'Failed to load notifications'
            ], 500);
        }
    }

    /**
     * Get icon class for notification type
     */
    private function getIconClass($type)
    {
        $icons = [
            'new_employee' => 'fas fa-user-plus',
            'employee_updated' => 'fas fa-user-edit',
            'employee_deleted' => 'fas fa-user-times',
            'system' => 'fas fa-cog',
            'default' => 'fas fa-bell',
        ];

        return $icons[$type] ?? $icons['default'];
    }
}