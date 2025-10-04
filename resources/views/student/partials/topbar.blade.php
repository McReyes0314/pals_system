<!-- Topbar -->
<div class="topbar d-flex align-items-center justify-content-between">
  <div class="d-flex align-items-center gap-3">
    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
      <i class="bi bi-list"></i>
    </button>
  </div>
  <div class="d-flex align-items-center gap-2">
    @include('student.partials.notification-dropdown')
    @include('student.partials.profile-dropdown')
  </div>
</div>
