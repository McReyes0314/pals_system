<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Sessions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/tutor.css') }}" />
    <style>
      /* Ensure toggle button is hidden on large screens */
      @media (min-width: 992px) {
        .topbar .btn.d-lg-none {
          display: none !important;
        }
      }
      
      /* Keep original theme - just fix spacing and scrollables */
      .session-item {
        border: 1px solid #eee;
        border-radius: 12px;
        margin-bottom: 1rem;
      }
      
      .tag {
        background: #f1f3f5;
        border-radius: 999px;
        padding: 2px 8px;
        font-size: .75rem;
      }
      
      .tag.bg-success {
        background: #28a745 !important;
        color: white;
      }
      
      /* Scrollable sessions container */
      .sessions-container {
        max-height: 60vh;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 0.5rem;
      }
      
      /* Ensure proper spacing for footer */
      .main-content-wrapper {
        min-height: calc(100vh - 120px);
        padding-bottom: 2rem;
      }
      
      /* Custom scrollbar to match theme */
      .sessions-container::-webkit-scrollbar {
        width: 6px;
      }
      
      .sessions-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
      }
      
      .sessions-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
      }
      
      .sessions-container::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
      }
    </style>
  </head>
  <body>
    <div class="dashboard-wrapper d-flex">
      @include('tutor.partials.sidebar')

      <!-- Main content -->
      <main class="main flex-grow-1">
        <!-- Topbar -->
        <div class="topbar d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
              <i class="bi bi-list"></i>
            </button>
          </div>
          <div class="d-flex align-items-center gap-2">
            @include('tutor.partials.notification-dropdown')
            @include('tutor.partials.profileTutor-dropdown')
          </div>
        </div>

        <div class="main-content-wrapper">
          <div class="container-xxl py-3">
            <!-- Page Header -->
            <div class="page-header">
              <h4>My Sessions</h4>
            </div>
            
            <p class="text-muted small">View students who have booked sessions with you</p>
            <div class="row g-3">
              <div class="col-12">
                <div class="card">
                  <div class="card-body">
                    <div class="fw-semibold mb-3">Recent Sessions</div>
                    
                    <!-- Scrollable Sessions Container -->
                    <div class="sessions-container">
                      @if($sessions->count() > 0)
                        @foreach ($sessions as $session)
                        <div class="session-item p-3">
                          <div class="d-flex align-items-start gap-3">
                            <div class="avatar rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                              <i class="bi bi-calendar-check text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                              <div class="fw-semibold">
                                <i class="bi bi-person me-2"></i>
                                {{ $session->student->user->first_name ?? 'Unknown' }} {{ $session->student->user->last_name ?? 'Student' }}
                              </div>
                              <div class="card-subtitle text-muted">
                                <i class="bi bi-book me-1"></i>
                                {{ $session->tutorAvailability->subject->name ?? 'No Subject' }}
                              </div>
                              
                              <!-- Date and Time Information -->
                              <div class="mt-2">
                                <div class="d-flex align-items-center gap-3 mb-1">
                                  <span class="text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ \Carbon\Carbon::parse($session->tutorAvailability->date)->format('M d, Y') }}
                                  </span>
                                  <span class="text-muted small">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($session->tutorAvailability->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($session->tutorAvailability->end_time)->format('g:i A') }}
                                  </span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                  <span class="tag bg-success text-white">Scheduled</span>
                                  <span class="text-muted small">
                                    <i class="bi bi-key me-1"></i>
                                    Room: {{ $session->room_code }}
                                  </span>
                                </div>
                              </div>
                            </div>
                            <div class="d-flex flex-column gap-2">
                              <a href="{{ url('tutor/video-conference') }}?room={{ $session->room_code }}&session_id={{ $session->id }}" class="btn btn-dark btn-sm" target="_blank">
                                <i class="bi bi-camera-video me-1"></i>
                                Join Session
                              </a>
                            </div>
                          </div>
                        </div>
                        @endforeach
                      @else
                        <div class="text-center py-5">
                          <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                          <h5 class="text-muted mt-3">No Sessions Found</h5>
                          <p class="text-muted">No students have booked sessions with you yet.</p>
                          <a href="{{ url('tutor/scheduler') }}" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Set Your Availability
                          </a>
                        </div>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        @include('student.partials.footer')
      </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/tutor.js') }}"></script>
  </body>
</html>



