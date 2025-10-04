@php
    // Use the cached user data passed from controller, fallback to auth if not available
    if (!isset($user)) {
        $user = auth('user')->user();
    }
    
    // Fallback if user is not authenticated
    if (!$user) {
        $user = (object) [
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
            'photo_file_name' => null,
            'role_id' => 1,
            'is_active' => true,
            'created_at' => now()
        ];
    }
@endphp
<!-- Sidebar (collapses to offcanvas on small screens) -->
<aside class="sidebar d-none d-lg-flex flex-column border-end bg-white" id="sidebar">
  <div class="p-3 d-flex align-items-center gap-2 border-bottom">
    <img src="{{ asset('assets/pals-logo.png') }}" alt="PALS Icon" class="img-fluid" style="width: 24px; height: 24px;">
    <span class="fw-semibold">PALS</span>
  </div>

  <!-- Admin Profile Section -->
  <div class="admin-profile-section p-3 border-bottom">
    <div class="d-flex align-items-start gap-3">
      <div class="admin-avatar">
        <div class="avatar-circle">
          @if($user && $user->photo_file_name)
            <img src="{{ asset('storage/profile_images/' . $user->photo_file_name) }}" 
                 alt="Profile Photo" 
                 class="profile-photo"
                 style="z-index: 10; position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
            <i class="bi bi-person-fill" style="display: none;"></i>
          @else
            <i class="bi bi-person-fill"></i>
          @endif
        </div>
      </div>
      <div class="admin-info">
        <div class="admin-name">
          @php
            $firstName = $user ? $user->first_name : 'Admin';
            $lastName = $user ? $user->last_name : 'User';
            $fullName = trim($firstName . ' ' . $lastName);
          @endphp
          {{ $fullName ?: 'Admin User' }}
        </div>
        <div class="admin-role">
          @if($user && $user->role_id == 1)
            <span class="badge bg-primary">Super Admin</span>
          @else
            <span class="badge bg-secondary">Admin</span>
          @endif
        </div>
      </div>
    </div>
  </div>

  <nav class="flex-grow-1 p-3">
    <div class="text-uppercase text-muted small mb-2" style="color: #111 !important;">Main Menu</div>
    <ul class="nav nav-pills flex-column gap-1">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/dashboard') ? 'active' : '' }}" 
           href="{{ url('admin/dashboard') }}" 
           style="{{ request()->is('admin/dashboard') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-speedometer2" style="{{ request()->is('admin/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('admin/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/admin_accounts') ? 'active' : '' }}" 
           href="{{ url('admin/admin_accounts') }}" 
           style="{{ request()->is('admin/admin_accounts') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-people" style="{{ request()->is('admin/admin_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('admin/admin_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Admin Accounts</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/student_accounts') ? 'active' : '' }}" 
           href="{{ url('admin/student_accounts') }}" 
           style="{{ request()->is('admin/student_accounts') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-person-check" style="{{ request()->is('admin/student_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('admin/student_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Student Accounts</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/tutor_accounts') ? 'active' : '' }}" 
           href="{{ url('admin/tutor_accounts') }}" 
           style="{{ request()->is('admin/tutor_accounts') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-mortarboard" style="{{ request()->is('admin/tutor_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('admin/tutor_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Tutor Accounts</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/logs') ? 'active' : '' }}" 
           href="{{ url('admin/logs') }}" 
           style="{{ request()->is('admin/logs') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-file-text" style="{{ request()->is('admin/logs') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('admin/logs') ? 'color: #fff !important;' : 'color: #111 !important;' }}">System Logs</span>
        </a>
      </li>
    </ul>

    <div class="text-uppercase text-muted small mt-4 mb-2" style="color: #111 !important;">Account</div>
    <ul class="nav flex-column gap-1">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/profile') ? 'active' : '' }}" 
           href="{{ url('admin/profile') }}" 
           style="{{ request()->is('admin/profile') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-person" style="{{ request()->is('admin/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('admin/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Profile</span>
        </a>
      </li>
    </ul>

    <div class="text-uppercase text-muted small mt-4 mb-2" style="color: #111 !important;">System</div>
    <ul class="nav flex-column gap-1">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/settings') ? 'active' : '' }}" 
           href="{{ url('admin/settings') }}" 
           style="{{ request()->is('admin/settings') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-gear" style="{{ request()->is('admin/settings') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('admin/settings') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Settings</span>
        </a>
      </li>
    </ul>
  </nav>

  <div class="p-3 border-top">
    <a href="javascript:void(0)" class="nav-link d-flex align-items-center gap-2 logout-link" 
       style="color: #dc3545 !important;">
      <i class="bi bi-box-arrow-right"></i>
      <span>Logout</span>
    </a>
  </div>
</aside>

<!-- Offcanvas for mobile sidebar -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
  <div class="offcanvas-header">
    <div class="d-flex align-items-center gap-2">
      <img src="{{ asset('assets/pals-logo.png') }}" alt="PALS Icon" class="img-fluid" style="width: 20px; height: 20px;">
      <h5 class="offcanvas-title mb-0" id="mobileSidebarLabel">PALS</h5>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body p-0">
    <!-- Admin Profile Section for Mobile -->
    <div class="admin-profile-section p-3 border-bottom">
      <div class="d-flex align-items-start gap-3">
        <div class="admin-avatar">
          <div class="avatar-circle">
            @if($user && $user->photo_file_name)
              <img src="{{ asset('storage/profile_images/' . $user->photo_file_name) }}" 
                   alt="Profile Photo" 
                   class="profile-photo"
                   style="z-index: 10; position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                   onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
              <i class="bi bi-person-fill" style="display: none;"></i>
            @else
              <i class="bi bi-person-fill"></i>
            @endif
          </div>
        </div>
        <div class="admin-info">
          <div class="admin-name">
            @php
              $firstName = $user ? $user->first_name : 'Admin';
              $lastName = $user ? $user->last_name : 'User';
              $fullName = trim($firstName . ' ' . $lastName);
            @endphp
            {{ $fullName ?: 'Admin User' }}
          </div>
          <div class="admin-role">
            @if($user && $user->role_id == 1)
              <span class="badge bg-primary">Super Admin</span>
            @else
              <span class="badge bg-secondary">Admin</span>
            @endif
          </div>
        </div>
      </div>
    </div>

    <nav class="p-3">
      <div class="text-uppercase text-muted small mb-2" style="color: #111 !important;">Main Menu</div>
      <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/dashboard') ? 'active' : '' }}" 
             href="{{ url('admin/dashboard') }}" 
             style="{{ request()->is('admin/dashboard') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-speedometer2" style="{{ request()->is('admin/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('admin/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/admin_accounts') ? 'active' : '' }}" 
             href="{{ url('admin/admin_accounts') }}" 
             style="{{ request()->is('admin/admin_accounts') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-people" style="{{ request()->is('admin/admin_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('admin/admin_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Admin Accounts</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/student_accounts') ? 'active' : '' }}" 
             href="{{ url('admin/student_accounts') }}" 
             style="{{ request()->is('admin/student_accounts') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-person-check" style="{{ request()->is('admin/student_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('admin/student_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Student Accounts</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/tutor_accounts') ? 'active' : '' }}" 
             href="{{ url('admin/tutor_accounts') }}" 
             style="{{ request()->is('admin/tutor_accounts') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-mortarboard" style="{{ request()->is('admin/tutor_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('admin/tutor_accounts') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Tutor Accounts</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/logs') ? 'active' : '' }}" 
             href="{{ url('admin/logs') }}" 
             style="{{ request()->is('admin/logs') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-file-text" style="{{ request()->is('admin/logs') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('admin/logs') ? 'color: #fff !important;' : 'color: #111 !important;' }}">System Logs</span>
          </a>
        </li>
      </ul>

      <div class="text-uppercase text-muted small mt-4 mb-2" style="color: #111 !important;">Account</div>
      <ul class="nav flex-column gap-1">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/profile') ? 'active' : '' }}" 
             href="{{ url('admin/profile') }}" 
             style="{{ request()->is('admin/profile') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-person" style="{{ request()->is('admin/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('admin/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Profile</span>
          </a>
        </li>
      </ul>

      <div class="text-uppercase text-muted small mt-4 mb-2" style="color: #111 !important;">System</div>
      <ul class="nav flex-column gap-1">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('admin/settings') ? 'active' : '' }}" 
             href="{{ url('admin/settings') }}" 
             style="{{ request()->is('admin/settings') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-gear" style="{{ request()->is('admin/settings') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('admin/settings') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Settings</span>
          </a>
        </li>
      </ul>
    </nav>
    
    <!-- Mobile Logout Section -->
    <div class="p-3 border-top">
      <a href="javascript:void(0)" class="nav-link d-flex align-items-center gap-2 logout-link" 
         style="color: #dc3545 !important;">
        <i class="bi bi-box-arrow-right"></i>
        <span>Logout</span>
      </a>
    </div>
  </div>
</div>
