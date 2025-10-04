<!-- Sidebar (collapses to offcanvas on small screens) -->
<aside class="sidebar d-none d-lg-flex flex-column border-end bg-white" id="sidebar">
  <div class="p-3 d-flex align-items-center gap-2 border-bottom">
    <img src="{{ asset('assets/pals-logo.png') }}" alt="PALS Icon" class="img-fluid" style="width: 24px; height: 24px;">
    <span class="fw-semibold">PALS</span>
  </div>

  <nav class="flex-grow-1 p-3">
    <div class="text-uppercase text-muted small mb-2" style="color: #111 !important;">Main Menu</div>
    <ul class="nav nav-pills flex-column gap-1">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/dashboard') ? 'active' : '' }}" 
           href="{{ url('tutor/dashboard') }}" 
           style="{{ request()->is('tutor/dashboard') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-speedometer2" style="{{ request()->is('tutor/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('tutor/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/my-session') ? 'active' : '' }}" 
           href="{{ url('tutor/my-session') }}" 
           style="{{ request()->is('tutor/my-session') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-person-video2" style="{{ request()->is('tutor/my-session') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('tutor/my-session') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Connected Sessions</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/scheduler') ? 'active' : '' }}" 
           href="{{ url('tutor/scheduler') }}" 
           style="{{ request()->is('tutor/scheduler') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-calendar-event" style="{{ request()->is('tutor/scheduler') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('tutor/scheduler') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Scheduler</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/scheduled-availabilities') ? 'active' : '' }}" 
           href="{{ url('tutor/scheduled-availabilities') }}" 
           style="{{ request()->is('tutor/scheduled-availabilities') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-calendar-check" style="{{ request()->is('tutor/scheduled-availabilities') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('tutor/scheduled-availabilities') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Scheduled Availabilities</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/community') ? 'active' : '' }}" 
           href="{{ url('tutor/community') }}" 
           style="{{ request()->is('tutor/community') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-people" style="{{ request()->is('tutor/community') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('tutor/community') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Community</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/profile') ? 'active' : '' }}" 
           href="{{ url('tutor/profile') }}" 
           style="{{ request()->is('tutor/profile') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-person" style="{{ request()->is('tutor/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('tutor/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Profile</span>
        </a>
      </li>
    </ul>

    <div class="text-uppercase text-muted small mt-4 mb-2" style="color: #111 !important;">Support</div>
    <ul class="nav flex-column gap-1">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/chatbot') ? 'active' : '' }}" 
           href="{{ url('tutor/chatbot') }}" 
           style="{{ request()->is('tutor/chatbot') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-robot" style="{{ request()->is('tutor/chatbot') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('tutor/chatbot') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Chatbot</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/contact') ? 'active' : '' }}" 
           href="{{ url('tutor/contact') }}" 
           style="{{ request()->is('tutor/contact') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-envelope" style="{{ request()->is('tutor/contact') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('tutor/contact') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Contact Us</span>
        </a>
      </li>
    </ul>
  </nav>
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
    <nav class="p-3">
      <div class="text-uppercase text-muted small mb-2" style="color: #111 !important;">Main Menu</div>
      <ul class="nav nav-pills flex-column gap-1">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/dashboard') ? 'active' : '' }}" 
             href="{{ url('tutor/dashboard') }}" 
             style="{{ request()->is('tutor/dashboard') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-speedometer2" style="{{ request()->is('tutor/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('tutor/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/my-session') ? 'active' : '' }}" 
             href="{{ url('tutor/my-session') }}" 
             style="{{ request()->is('tutor/my-session') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-person-video2" style="{{ request()->is('tutor/my-session') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('tutor/my-session') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Connected Sessions</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/scheduler') ? 'active' : '' }}" 
             href="{{ url('tutor/scheduler') }}" 
             style="{{ request()->is('tutor/scheduler') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-calendar-event" style="{{ request()->is('tutor/scheduler') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('tutor/scheduler') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Scheduler</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/scheduled-availabilities') ? 'active' : '' }}" 
             href="{{ url('tutor/scheduled-availabilities') }}" 
             style="{{ request()->is('tutor/scheduled-availabilities') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-calendar-check" style="{{ request()->is('tutor/scheduled-availabilities') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('tutor/scheduled-availabilities') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Scheduled Availabilities</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/community') ? 'active' : '' }}" 
             href="{{ url('tutor/community') }}" 
             style="{{ request()->is('tutor/community') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-people" style="{{ request()->is('tutor/community') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('tutor/community') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Community</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/profile') ? 'active' : '' }}" 
             href="{{ url('tutor/profile') }}" 
             style="{{ request()->is('tutor/profile') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-person" style="{{ request()->is('tutor/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('tutor/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Profile</span>
          </a>
        </li>
      </ul>

      <div class="text-uppercase text-muted small mt-4 mb-2" style="color: #111 !important;">Support</div>
      <ul class="nav flex-column gap-1">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/chatbot') ? 'active' : '' }}" 
             href="{{ url('tutor/chatbot') }}" 
             style="{{ request()->is('tutor/chatbot') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-robot" style="{{ request()->is('tutor/chatbot') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('tutor/chatbot') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Chatbot</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('tutor/contact') ? 'active' : '' }}" 
             href="{{ url('tutor/contact') }}" 
             style="{{ request()->is('tutor/contact') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-envelope" style="{{ request()->is('tutor/contact') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('tutor/contact') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Contact Us</span>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</div>


