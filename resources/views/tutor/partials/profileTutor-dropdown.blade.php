@php
  $user = auth('user')->user();
@endphp

@if($user)
<div class="dropdown">
    <button class="avatar rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center dropdown-toggle border-0" 
         data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px; overflow: hidden; flex-shrink: 0; position: relative;">
      @if($user->photo_file_name)
        <img src="{{ asset('storage/profile_images/' . $user->photo_file_name) }}" alt="Profile" class="profile-photo">
      @else
        <i class="bi bi-person"></i>
      @endif
    </button>
    <ul class="dropdown-menu dropdown-menu-end" data-bs-popper="static">
      <li><h6 class="dropdown-header">Select Profile</h6></li>
      <li>
        <a class="dropdown-item user-profile" href="{{ url('tutor/profile') }}">
          <div class="avatar rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center small" style="width: 32px; height: 32px; overflow: hidden; position: relative;">
            @if($user->photo_file_name)
              <img src="{{ asset('storage/profile_images/' . $user->photo_file_name) }}" alt="Profile" class="profile-photo">
            @else
              <i class="bi bi-person"></i>
            @endif
          </div>
          <span>{{ $user->first_name ?? 'Tutor' }} {{ $user->last_name ?? 'User' }}</span>
        </a>
      </li>
      <li><hr class="dropdown-divider"></li>
      <li>
        <a class="dropdown-item" href="{{ url('tutor/profile') }}">
          <i class="bi bi-person-circle"></i>
          <span>View Profile</span>
        </a>
      </li>
          @php
            $studentModel = \App\Models\Student::where('user_id', $user->id)->first();
          @endphp
          <li>
            @if($studentModel && $studentModel->is_verified)
              <a class="dropdown-item" href="{{ url('student/dashboard') }}">
                <i class="bi bi-person-plus"></i>
                <span>Switch to Student Profile</span>
              </a>
            @else
              <a class="dropdown-item" href="{{ url('tutor/register') }}">
                <i class="bi bi-person-plus"></i>
                <span>Create Student Profile</span>
              </a>
            @endif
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
@else
  <!-- Fallback for when user is not authenticated -->
  <div class="dropdown">
    <button class="avatar rounded-circle bg-secondary-subtle d-flex align-items-center justify-content-center dropdown-toggle border-0" 
         data-bs-toggle="dropdown" aria-expanded="false" style="width: 40px; height: 40px; overflow: hidden; flex-shrink: 0; position: relative;">
      <i class="bi bi-person"></i>
    </button>
    <ul class="dropdown-menu dropdown-menu-end" data-bs-popper="static">
      <li><h6 class="dropdown-header">Not Logged In</h6></li>
      <li>
        <a class="dropdown-item" href="{{ url('auth/login') }}">
          <i class="bi bi-box-arrow-in-right"></i>
          <span>Log In</span>
        </a>
      </li>
    </ul>
  </div>
@endif
  