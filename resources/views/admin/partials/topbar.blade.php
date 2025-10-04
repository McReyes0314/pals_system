<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between">
  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
      <i class="bi bi-list"></i>
    </button>
    <h4 class="mb-0">Admin Dashboard</h4>
  </div>
  
  <!-- Notification Icon -->
  <div class="notification-container">
    <div class="dropdown">
      <button class="btn btn-link notification-btn" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bi bi-bell fs-5"></i>
        @if($notifications && $notifications->where('is_read', false)->count() > 0)
          <span class="notification-badge">{{ $notifications->where('is_read', false)->count() }}</span>
        @endif
      </button>
      <ul class="dropdown-menu dropdown-menu-end notification-dropdown" aria-labelledby="notificationDropdown">
        <li class="dropdown-header">
          <h6 class="mb-0">Notifications</h6>
          <small class="text-muted">
            @if($notifications && $notifications->where('is_read', false)->count() > 0)
              You have {{ $notifications->where('is_read', false)->count() }} unread {{ $notifications->where('is_read', false)->count() == 1 ? 'notification' : 'notifications' }}
            @else
              No new notifications
            @endif
          </small>
        </li>
        <li><hr class="dropdown-divider"></li>
        
        <!-- Scrollable notification list -->
        <div class="notification-scroll-container">
          @if($notifications && $notifications->count() > 0)
            @foreach($notifications as $notification)
              <div class="notification-item-wrapper">
                <a class="dropdown-item notification-item {{ $notification->is_read ? 'read' : 'unread' }}" href="#">
                  <div class="d-flex">
                    <div class="notification-icon 
                      @if($notification->type == 'New Student Registration') bg-primary
                      @elseif($notification->type == 'Account Activated') bg-success
                      @elseif($notification->type == 'Account Deactivated') bg-danger
                      @elseif($notification->type == 'System Alert') bg-warning
                      @elseif($notification->type == 'Student Edited' || $notification->type == 'Tutor Edited' || $notification->type == 'Admin Edited') bg-info
                      @elseif($notification->type == 'Student Removed' || $notification->type == 'Admin Removed') bg-dark
                      @elseif($notification->type == 'Admin Added') bg-primary
                      @elseif($notification->type == 'Profile Updated' || $notification->type == 'Profile Photo Uploaded' || $notification->type == 'Profile Photo Removed') bg-secondary
                      @elseif($notification->type == 'Password Changed') bg-warning
                      @else bg-info
                      @endif">
                      @if($notification->type == 'New Student Registration')
                        <i class="bi bi-person-plus"></i>
                      @elseif($notification->type == 'Account Activated')
                        <i class="bi bi-check-circle"></i>
                      @elseif($notification->type == 'Account Deactivated')
                        <i class="bi bi-x-circle"></i>
                      @elseif($notification->type == 'System Alert')
                        <i class="bi bi-exclamation-triangle"></i>
                      @elseif($notification->type == 'Student Edited' || $notification->type == 'Tutor Edited' || $notification->type == 'Admin Edited')
                        <i class="bi bi-pencil-square"></i>
                      @elseif($notification->type == 'Student Removed' || $notification->type == 'Admin Removed')
                        <i class="bi bi-trash"></i>
                      @elseif($notification->type == 'Admin Added')
                        <i class="bi bi-person-plus-fill"></i>
                      @elseif($notification->type == 'Profile Updated' || $notification->type == 'Profile Photo Uploaded' || $notification->type == 'Profile Photo Removed')
                        <i class="bi bi-person-gear"></i>
                      @elseif($notification->type == 'Password Changed')
                        <i class="bi bi-key"></i>
                      @else
                        <i class="bi bi-info-circle"></i>
                      @endif
                    </div>
                    <div class="notification-content">
                      <div class="notification-title">{{ $notification->type }}</div>
                      <div class="notification-text">{{ $notification->content }}</div>
                      <div class="notification-time">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                  </div>
                </a>
              </div>
            @endforeach
          @else
            <div class="notification-item-wrapper">
              <a class="dropdown-item notification-item" href="#">
                <div class="d-flex">
                  <div class="notification-icon bg-secondary">
                    <i class="bi bi-bell-slash"></i>
                  </div>
                  <div class="notification-content">
                    <div class="notification-title">No Notifications</div>
                    <div class="notification-text">You're all caught up! No new notifications at this time.</div>
                    <div class="notification-time">Just now</div>
                  </div>
                </div>
              </a>
            </div>
          @endif
        </div>
      </ul>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const notificationDropdown = document.getElementById('notificationDropdown');
    const notificationDropdownMenu = document.querySelector('.notification-dropdown');
    const scrollContainer = document.querySelector('.notification-scroll-container');
    
    // Check if there are more notifications than can fit in the container
    function checkForScrollIndicator() {
        if (scrollContainer) {
            const hasScroll = scrollContainer.scrollHeight > scrollContainer.clientHeight;
            if (hasScroll) {
                scrollContainer.classList.add('has-more');
            } else {
                scrollContainer.classList.remove('has-more');
            }
        }
    }
    
    // Check on load
    checkForScrollIndicator();
    
    // Add scroll listener to update fade effect
    if (scrollContainer) {
        scrollContainer.addEventListener('scroll', function() {
            const isAtBottom = this.scrollTop + this.clientHeight >= this.scrollHeight - 5;
            if (isAtBottom) {
                this.classList.remove('has-more');
            } else {
                this.classList.add('has-more');
            }
        });
    }
    
    // Mark notifications as read when dropdown is opened
    notificationDropdown.addEventListener('click', function() {
        // Check if there are unread notifications
        const unreadCount = {{ $notifications ? $notifications->where('is_read', false)->count() : 0 }};
        
        console.log('Notification dropdown clicked. Unread count:', unreadCount);
        
        if (unreadCount > 0) {
            console.log('Marking notifications as read...');
            
            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]');
            if (!csrfToken) {
                console.error('CSRF token not found!');
                return;
            }
            
            // Mark all notifications as read
            fetch('{{ route("admin.notifications.mark-read") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken.getAttribute('content')
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Update the notification badge
                    const badge = document.querySelector('.notification-badge');
                    if (badge) {
                        badge.style.display = 'none';
                    }
                    
                    // Update the header text
                    const headerText = document.querySelector('.notification-dropdown .dropdown-header small');
                    if (headerText) {
                        headerText.textContent = 'No new notifications';
                    }
                    
                    // Add visual feedback that notifications were marked as read
                    const notificationItems = document.querySelectorAll('.notification-scroll-container .notification-item.unread');
                    notificationItems.forEach(item => {
                        item.classList.remove('unread');
                        item.classList.add('read');
                    });
                    
                    console.log('Notifications marked as read successfully');
                } else {
                    console.error('Failed to mark notifications as read:', data.message);
                }
            })
            .catch(error => {
                console.error('Error marking notifications as read:', error);
            });
        }
    });
});
</script>
