<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Recording</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/student.css') }}" />
  </head>
  <body>
    <div class="dashboard-wrapper d-flex">
      @include('student.partials.sidebar')

      <!-- Main content -->
      <main class="main flex-grow-1">
        <!-- Topbar -->
        <div class="topbar d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
              <i class="bi bi-list"></i>
            </button>
            <h5 class="mb-0 fw-semibold">Recording</h5>
          </div>
          <div class="d-flex align-items-center gap-2">
            @include('student.partials.notification-dropdown')
            @include('student.partials.profile-dropdown')
          </div>
        </div>

        <div class="container-xxl py-3">
          <!-- Page Header -->
          <div class="page-header">
            <h4>Session Recording</h4>
          </div>
          
          <p class="text-muted small">Record and review your learning sessions</p>
          <div class="row g-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="card-title mb-3">Session Recording</div>
                  <div class="recording-controls text-center">
                    <div class="mb-4">
                      <div class="record-button rounded-circle bg-danger d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-mic-fill text-white" style="font-size: 24px;"></i>
                      </div>
                    </div>
                    <div class="d-flex justify-content-center gap-3">
                      <button class="btn btn-outline-secondary">
                        <i class="bi bi-play-circle me-2"></i>Play
                      </button>
                      <button class="btn btn-outline-secondary">
                        <i class="bi bi-pause-circle me-2"></i>Pause
                      </button>
                      <button class="btn btn-outline-secondary">
                        <i class="bi bi-stop-circle me-2"></i>Stop
                      </button>
                    </div>
                    <div class="mt-4">
                      <div class="progress" style="height: 8px;">
                        <div class="progress-bar" style="width: 45%"></div>
                      </div>
                      <div class="text-muted small mt-2">00:02:15 / 00:05:00</div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

        @include('student.partials.footer')
      </div>
    </main>
  </div>

  @include('student.partials.tutor-verification-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/student.js') }}"></script>
  </body>
</html>


