<div class="dropdown">
  <button class="avatar rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center dropdown-toggle border-0"
          data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px; overflow: hidden;">
    @if(auth('user')->user()->photo_file_name)
      <img src="{{ asset('storage/profile_images/' . auth('user')->user()->photo_file_name) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
    @else
      <i class="bi bi-person"></i>
    @endif
  </button>
  <ul class="dropdown-menu dropdown-menu-end" data-bs-popper="static">
    <li><h6 class="dropdown-header">Tutor</h6></li>
    <li>
      <a class="dropdown-item user-profile" href="{{ url('tutor/profile') }}">
        <div class="avatar rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center small" style="width: 32px; height: 32px; overflow: hidden;">
          @if(auth('user')->user()->photo_file_name)
            <img src="{{ asset('storage/profile_images/' . auth('user')->user()->photo_file_name) }}" alt="Profile" style="width: 100%; height: 100%; object-fit: cover;">
          @else
            <i class="bi bi-person"></i>
          @endif
        </div>
        <span>{{ auth('user')->user()->first_name ?? 'Tutor' }} {{ auth('user')->user()->last_name ?? 'User' }}</span>
      </a>
    </li>
    <li><hr class="dropdown-divider"></li>
    <li>
      <a class="dropdown-item" href="{{ url('tutor/profile') }}">
        <i class="bi bi-person-circle"></i>
        <span>View Tutor Profile</span>
      </a>
    </li>
    <li>
      <a class="dropdown-item" href="{{ url('student/dashboard') }}">
        <i class="bi bi-people"></i>
        <span>Switch to Student Profile</span>
      </a>
    </li>
    <li><hr class="dropdown-divider"></li>
    <li>
      <form method="POST" action="{{ url('auth/logout') }}">
        @csrf
        <button type="submit" class="dropdown-item">
          <i class="bi bi-box-arrow-right"></i>
          <span>Log Out</span>
        </button>
      </form>
    </li>
  </ul>
</div>


