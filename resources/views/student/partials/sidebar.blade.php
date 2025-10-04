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
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/dashboard') ? 'active' : '' }}" 
           href="{{ url('student/dashboard') }}" 
           style="{{ request()->is('student/dashboard') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-speedometer2" style="{{ request()->is('student/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Dashboard</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/book') ? 'active' : '' }}" 
           href="{{ url('student/book') }}" 
           style="{{ request()->is('student/book') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-calendar-plus" style="{{ request()->is('student/book') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/book') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Book Session</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/my-session') ? 'active' : '' }}" 
           href="{{ url('student/my-session') }}" 
           style="{{ request()->is('student/my-session') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-person-video2" style="{{ request()->is('student/my-session') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/my-session') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Connected Sessions</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/scheduled-sessions') ? 'active' : '' }}" 
           href="{{ url('student/scheduled-sessions') }}" 
           style="{{ request()->is('student/scheduled-sessions') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-calendar-check" style="{{ request()->is('student/scheduled-sessions') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/scheduled-sessions') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Scheduled Sessions</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/courses') ? 'active' : '' }}" 
           href="{{ url('student/courses') }}" 
           style="{{ request()->is('student/courses') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-journal-text" style="{{ request()->is('student/courses') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/courses') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Courses</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/community') ? 'active' : '' }}" 
           href="{{ url('student/community') }}" 
           style="{{ request()->is('student/community') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-people" style="{{ request()->is('student/community') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/community') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Community</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/profile') ? 'active' : '' }}" 
           href="{{ url('student/profile') }}" 
           style="{{ request()->is('student/profile') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-person" style="{{ request()->is('student/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Profile</span>
        </a>
      </li>
    </ul>

    <div class="text-uppercase text-muted small mt-4 mb-2" style="color: #111 !important;">Support</div>
    <ul class="nav flex-column gap-1">
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/chatbot') ? 'active' : '' }}" 
           href="{{ url('student/chatbot') }}" 
           style="{{ request()->is('student/chatbot') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-robot" style="{{ request()->is('student/chatbot') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/chatbot') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Chatbot</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/contact') ? 'active' : '' }}" 
           href="{{ url('student/contact') }}" 
           style="{{ request()->is('student/contact') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
          <i class="bi bi-envelope" style="{{ request()->is('student/contact') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
          <span style="{{ request()->is('student/contact') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Contact Us</span>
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
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/dashboard') ? 'active' : '' }}" 
             href="{{ url('student/dashboard') }}" 
             style="{{ request()->is('student/dashboard') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-speedometer2" style="{{ request()->is('student/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/dashboard') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/book') ? 'active' : '' }}" 
             href="{{ url('student/book') }}" 
             style="{{ request()->is('student/book') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-calendar-plus" style="{{ request()->is('student/book') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/book') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Book Session</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/my-session') ? 'active' : '' }}" 
             href="{{ url('student/my-session') }}" 
             style="{{ request()->is('student/my-session') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-person-video2" style="{{ request()->is('student/my-session') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/my-session') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Connected Sessions</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/scheduled-sessions') ? 'active' : '' }}" 
             href="{{ url('student/scheduled-sessions') }}" 
             style="{{ request()->is('student/scheduled-sessions') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-calendar-check" style="{{ request()->is('student/scheduled-sessions') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/scheduled-sessions') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Scheduled Sessions</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/courses') ? 'active' : '' }}" 
             href="{{ url('student/courses') }}" 
             style="{{ request()->is('student/courses') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-journal-text" style="{{ request()->is('student/courses') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/courses') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Courses</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/community') ? 'active' : '' }}" 
             href="{{ url('student/community') }}" 
             style="{{ request()->is('student/community') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-people" style="{{ request()->is('student/community') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/community') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Community</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/profile') ? 'active' : '' }}" 
             href="{{ url('student/profile') }}" 
             style="{{ request()->is('student/profile') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-person" style="{{ request()->is('student/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/profile') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Profile</span>
          </a>
        </li>
      </ul>

      <div class="text-uppercase text-muted small mt-4 mb-2" style="color: #111 !important;">Support</div>
      <ul class="nav flex-column gap-1">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/chatbot') ? 'active' : '' }}" 
             href="{{ url('student/chatbot') }}" 
             style="{{ request()->is('student/chatbot') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-robot" style="{{ request()->is('student/chatbot') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/chatbot') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Chatbot</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->is('student/contact') ? 'active' : '' }}" 
             href="{{ url('student/contact') }}" 
             style="{{ request()->is('student/contact') ? 'background: #111 !important; color: #fff !important;' : 'color: #111 !important;' }}">
            <i class="bi bi-envelope" style="{{ request()->is('student/contact') ? 'color: #fff !important;' : 'color: #111 !important;' }}"></i>
            <span style="{{ request()->is('student/contact') ? 'color: #fff !important;' : 'color: #111 !important;' }}">Contact Us</span>
          </a>
        </li>
      </ul>
    </nav>
  </div>
</div>
