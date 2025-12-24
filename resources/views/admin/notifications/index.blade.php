@extends('admin.layouts.admin')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('styles')
<style>
    .notification-card {
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }
    
    .notification-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .notification-card.unread {
        border-left-color: var(--primary-color);
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.02), rgba(37, 99, 235, 0.01));
    }
    
    .notification-icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }
    
    .type-employee { background: linear-gradient(135deg, #059669, #10b981); }
    .type-attendance { background: linear-gradient(135deg, #0891b2, #06b6d4); }
    .type-leave { background: linear-gradient(135deg, #d97706, #f59e0b); }
    .type-payroll { background: linear-gradient(135deg, #2563eb, #0891b2); }
    .type-payment { background: linear-gradient(135deg, #7c3aed, #8b5cf6); }
    .type-system { background: linear-gradient(135deg, #64748b, #94a3b8); }
    
    .notification-time {
        font-size: 0.8rem;
        color: #94a3b8;
    }
    
    .filter-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: none;
    }
    
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 20px;
        text-align: center;
        border: none;
        transition: transform 0.3s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 5px;
    }
    
    .stat-label {
        color: #64748b;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-gradient-primary text-white">
                <div class="stat-number">{{ $stats['total'] }}</div>
                <div class="stat-label text-white-50">Total Notifications</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-gradient-warning text-white">
                <div class="stat-number">{{ $stats['unread'] }}</div>
                <div class="stat-label text-white-50">Unread</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-gradient-success text-white">
                <div class="stat-number">{{ $stats['today'] }}</div>
                <div class="stat-label text-white-50">Today</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card stat-card bg-gradient-info text-white">
                <div class="stat-number">{{ $stats['this_week'] }}</div>
                <div class="stat-label text-white-50">This Week</div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="filter-card">
                <h5 class="card-title mb-4">
                    <i class="fas fa-filter me-2"></i>Filters
                </h5>
                
                <form method="GET" action="{{ route('admin.notifications.index') }}">
                    <!-- Search -->
                    <div class="mb-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" 
                               value="{{ request('search') }}" 
                               placeholder="Search notifications...">
                    </div>

                    <!-- Status Filter -->
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread</option>
                            <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
                        </select>
                    </div>

                    <!-- Type Filter -->
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="all">All Types</option>
                            @foreach($types as $type => $count)
                                <option value="{{ $type }}" {{ request('type') === $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }} ({{ $count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Apply Filters
                        </button>
                        <a href="{{ route('admin.notifications.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear Filters
                        </a>
                    </div>
                </form>

                <hr class="my-4">

                <!-- Quick Actions -->
                <h6 class="mb-3">Quick Actions</h6>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="markAllAsRead()">
                        <i class="fas fa-check-double me-2"></i>Mark All as Read
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm" onclick="clearReadNotifications()">
                        <i class="fas fa-trash me-2"></i>Clear Read
                    </button>
                </div>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="col-lg-9">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-bell me-2"></i>All Notifications
                            </h5>
                        </div>
                        <div class="col-auto">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="refreshNotifications()">
                                    <i class="fas fa-sync-alt me-1"></i>Refresh
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    @forelse($notifications as $notification)
                        <div class="notification-card card mb-2 {{ $notification->is_read ? '' : 'unread' }}" 
                             data-notification-id="{{ $notification->id }}">
                            <div class="card-body">
                                <div class="row align-items-start">
                                    <div class="col-auto">
                                        <div class="notification-icon-wrapper type-{{ $notification->type }}">
                                            <i class="{{ $notification->icon_class }}"></i>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0 fw-bold">{{ $notification->title }}</h6>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-link text-muted" data-bs-toggle="dropdown">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    @if(!$notification->is_read)
                                                        <li>
                                                            <a class="dropdown-item" href="#" onclick="markAsRead({{ $notification->id }})">
                                                                <i class="fas fa-check me-2"></i>Mark as Read
                                                            </a>
                                                        </li>
                                                    @else
                                                        <li>
                                                            <a class="dropdown-item" href="#" onclick="markAsUnread({{ $notification->id }})">
                                                                <i class="fas fa-undo me-2"></i>Mark as Unread
                                                            </a>
                                                        </li>
                                                    @endif
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#" onclick="deleteNotification({{ $notification->id }})">
                                                            <i class="fas fa-trash me-2"></i>Delete
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <p class="text-muted mb-2">{{ $notification->message }}</p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="notification-time">
                                                <i class="fas fa-clock me-1"></i>{{ $notification->time_ago }}
                                                @if($notification->triggeredBy)
                                                    <span class="text-muted">• by {{ $notification->triggeredBy->name }}</span>
                                                @endif
                                            </div>
                                            @if($notification->action_url)
                                                <a href="{{ $notification->action_url }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-bell-slash text-muted" style="font-size: 4rem;"></i>
                            <h4 class="text-muted mt-3">No Notifications Found</h4>
                            <p class="text-muted">You don't have any notifications matching your criteria.</p>
                        </div>
                    @endforelse
                </div>

                @if($notifications->hasPages())
                    <div class="card-footer">
                        <div class="d-flex justify-content-center">
                            {{ $notifications->appends(request()->query())->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // CSRF token setup
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Mark single notification as read
    function markAsRead(notificationId) {
        $.ajax({
            url: `/admin/notifications/${notificationId}/mark-read`,
            method: 'POST',
            success: function(response) {
                if (response.success) {
                    $(`[data-notification-id="${notificationId}"]`).removeClass('unread');
                    updateBadgeCount(response.unread_count);
                    showToast('Notification marked as read', 'success');
                }
            },
            error: function() {
                showToast('Error marking notification as read', 'error');
            }
        });
    }

    // Mark single notification as unread
    function markAsUnread(notificationId) {
        $.ajax({
            url: `/admin/notifications/${notificationId}/mark-unread`,
            method: 'POST',
            success: function(response) {
                if (response.success) {
                    $(`[data-notification-id="${notificationId}"]`).addClass('unread');
                    updateBadgeCount(response.unread_count);
                    showToast('Notification marked as unread', 'success');
                }
            },
            error: function() {
                showToast('Error marking notification as unread', 'error');
            }
        });
    }

    // Delete notification
    function deleteNotification(notificationId) {
        if (confirm('Are you sure you want to delete this notification?')) {
            $.ajax({
                url: `/admin/notifications/${notificationId}`,
                method: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        $(`[data-notification-id="${notificationId}"]`).fadeOut(300, function() {
                            $(this).remove();
                        });
                        updateBadgeCount(response.unread_count);
                        showToast(response.message, 'success');
                    }