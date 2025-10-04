<!-- Notification Dropdown -->
<style>
.notification-item.clicked {
    background-color: #e3f2fd !important;
    border-left: 3px solid #1976d2 !important;
    opacity: 0.8;
    transition: all 0.3s ease;
}

.notification-item {
    transition: all 0.2s ease;
    cursor: pointer;
}

.notification-item:hover {
    background-color: #f8f9fa;
}
</style>

<div class="dropdown position-relative">
    <button class="btn btn-outline-secondary position-relative dropdown-toggle" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell"></i>
        @if(isset($notifications) && $notifications->where('is_read', false)->count() > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger notification-badge">
                {{ $notifications->where('is_read', false)->count() }}
                <span class="visually-hidden">unread notifications</span>
            </span>
        @endif
    </button>
    
    <div class="dropdown-menu dropdown-menu-end notification-dropdown" aria-labelledby="notificationDropdown" style="width: 450px; max-height: 400px; overflow-y: auto; overflow-x: hidden;">
        <div class="dropdown-header d-flex align-items-center justify-content-between">
            <span>Notifications</span>
        </div>
        
        <div class="notification-content" style="min-height: 320px;">
            @if(isset($notifications) && $notifications->count() > 0)
                <div class="notification-list">
                    @foreach($notifications->take(10) as $notification)
                        <div class="dropdown-item notification-item {{ !$notification->is_read ? 'unread' : '' }}" data-notification-id="{{ $notification->id }}" style="cursor: pointer; border-left: {{ !$notification->is_read ? '3px solid #0d6efd' : '3px solid transparent' }}; padding: 12px 16px;">
                            <div class="d-flex align-items-start gap-2">
                                <div class="notification-icon">
                                    @switch($notification->type)
                                        @case('session')
                                        @case('session_booked')
                                        @case('session_cancelled')
                                        @case('session_rescheduled')
                                            <i class="bi bi-calendar-check text-primary"></i>
                                            @break
                                        @case('reminder')
                                            <i class="bi bi-clock text-warning"></i>
                                            @break
                                        @case('system')
                                            <i class="bi bi-gear text-info"></i>
                                            @break
                                        @case('success')
                                        @case('assessment_passed')
                                        @case('availability_added')
                                        @case('schedule_added')
                                        @case('availability_updated')
                                        @case('availability_deleted')
                                        @case('profile_updated')
                                            <i class="bi bi-check-circle text-success"></i>
                                            @break
                                        @case('booking')
                                        @case('connection_request_sent')
                                        @case('connection_request_received')
                                        @case('connection_accepted')
                                        @case('connection_declined')
                                        @case('connection_deleted')
                                            <i class="bi bi-people text-info"></i>
                                            @break
                                        @case('cancellation')
                                        @case('assessment_failed')
                                            <i class="bi bi-x-circle text-danger"></i>
                                            @break
                                        @case('reschedule_request')
                                        @case('reschedule_accepted')
                                        @case('reschedule_declined')
                                            <i class="bi bi-arrow-repeat text-primary"></i>
                                            @break
                                        @default
                                            <i class="bi bi-bell text-secondary"></i>
                                    @endswitch
                                </div>
                                <div class="flex-grow-1" style="min-width: 0; overflow: hidden; padding-right: 16px;">
                                    <div class="notification-title" style="font-weight: 600; font-size: 0.875rem; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ ucwords(str_replace('_', ' ', $notification->type)) }}</div>
                                    <div class="notification-message" style="font-size: 0.8rem; line-height: 1.4; word-wrap: break-word; overflow-wrap: break-word; hyphens: auto; white-space: normal; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; max-height: 5.6em; margin-bottom: 4px;">{{ $notification->message }}</div>
                                    <div class="notification-time text-muted" style="font-size: 0.75rem;">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                @if(!$notification->is_read)
                                    <div class="unread-indicator" style="width: 8px; height: 8px; background-color: #0d6efd; border-radius: 50%; flex-shrink: 0; margin-left: 8px; margin-top: 8px;"></div>
                                @endif
                            </div>
                        </div>
                @endforeach
            </div>
            @else
                <div class="dropdown-item text-center text-muted d-flex flex-column align-items-center justify-content-center" style="height: 300px;">
                    <i class="bi bi-bell-slash d-block mb-2" style="font-size: 2rem;"></i>
                    <span>No notifications yet</span>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle notification click to mark as read and show opacity effect
    document.querySelectorAll('.notification-item').forEach(function(item) {
        item.addEventListener('click', function() {
            const notificationId = this.getAttribute('data-notification-id');
            const isUnread = this.classList.contains('unread');
            
            // Remove clicked class from any previously clicked notification
            document.querySelectorAll('.notification-item.clicked').forEach(function(clickedItem) {
                clickedItem.classList.remove('clicked');
            });
            
            // Add clicked class to current notification
            this.classList.add('clicked');
            
            // Remove clicked class after 1.5 seconds
            setTimeout(function() {
                item.classList.remove('clicked');
            }, 1500);
            
            if (isUnread && notificationId) {
                // Mark as read via AJAX
                fetch(`/tutor/notifications/${notificationId}/mark-read`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove unread styling
                        this.classList.remove('unread');
                        this.style.borderLeft = '3px solid transparent';
                        
                        // Remove unread indicator circle
                        const unreadIndicator = this.querySelector('.unread-indicator');
                        if (unreadIndicator) {
                            unreadIndicator.remove();
                        }
                        
                        // Update notification badge count
                        const badge = document.querySelector('.notification-badge');
                        if (badge) {
                            const currentCount = parseInt(badge.textContent.trim());
                            if (currentCount > 1) {
                                badge.textContent = currentCount - 1;
                            } else {
                                badge.remove();
                            }
                        }
                    }
                })
                .catch(error => {
                    console.error('Error marking notification as read:', error);
                });
            }
        });
    });
});
</script>
