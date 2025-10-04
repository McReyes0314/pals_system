<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PALS Dashboard</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"/>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="{{ asset('css/student.css') }}" />
    <style>
      /* Step Items Styling - Complete Line Removal */
      .steps-container {
        position: relative;
        list-style: none !important;
        padding: 0 !important;
        margin: 0 !important;
        background: none !important;
      }
      .steps-container .step-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        position: relative;
        margin-bottom: 1.5rem;
        padding: 0 !important;
        border: none !important;
        background: none !important;
        list-style: none !important;
        background-image: none !important;
      }
      .steps-container .step-item:last-child {
        margin-bottom: 0;
      }
      .step-number {
        background-color: #222 !important;
        color: white !important;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 0.9rem;
        flex-shrink: 0;
        position: relative;
        z-index: 10;
        border: 2px solid #222 !important;
        box-shadow: none !important;
        margin: 0 !important;
        padding: 0 !important;
      }
      .step-content {
        flex: 1;
        padding-top: 2px;
        margin: 0 !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
      }
      /* Aggressively remove ALL possible line sources */
      .steps-container .step-item::before,
      .steps-container .step-item::after,
      .steps-container::before,
      .steps-container::after,
      .step-number::before,
      .step-number::after,
      .step-content::before,
      .step-content::after {
        display: none !important;
        content: none !important;
        background: none !important;
        border: none !important;
        height: 0 !important;
        width: 0 !important;
        position: absolute !important;
        left: -9999px !important;
        top: -9999px !important;
      }
      /* Override any Bootstrap or framework styles */
      .steps-container * {
        border-left: none !important;
        border-right: none !important;
        border-top: none !important;
        border-bottom: none !important;
        background-image: none !important;
        box-shadow: none !important;
      }
      /* Ensure no timeline or connector styles */
      .steps-container .step-item {
        position: relative;
        isolation: isolate;
      }
      .step-number {
        isolation: isolate;
        position: relative;
        z-index: 10;
      }
    </style>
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
          </div>
          <div class="d-flex align-items-center gap-2">
            @include('student.partials.notification-dropdown')
            @include('student.partials.profile-dropdown')
          </div>
        </div>
        
        <div class="container-xxl py-3">
          <!-- Page Header -->
          <div class="page-header">
            <h4>Dashboard</h4>
          </div>
          
          <!-- Stats cards -->
          <div class="row g-3 mt-1">
            <div class="col-6 col-md-3">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="text-muted small">Sessions This Week</div>
                  <div class="fs-4 fw-semibold">5</div>
                  <div class="text-success small">+2 from last week</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="text-muted small">Hours Learned</div>
                  <div class="fs-4 fw-semibold">12.5</div>
                  <div class="text-success small">+2.5 from last week</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="text-muted small">Peers Helped</div>
                  <div class="fs-4 fw-semibold">8</div>
                  <div class="text-muted small">+1 from last week</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="text-muted small">Learning Score</div>
                  <div class="fs-4 fw-semibold">85%</div>
                  <div class="text-success small">+1% from last week</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Content rows -->
          <div class="row g-3 mt-1">
            <div class="col-lg-8">
              <div class="card h-100">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 card-title">Upcoming Sessions</h6>
                  </div>

                  <div class="vstack gap-2">
                    <div class="session-row d-flex align-items-center p-2 rounded">
                      <div class="me-2 text-primary">
                        <i class="bi bi-mortarboard"></i>
                      </div>
                      <div class="flex-grow-1">
                        <div class="fw-semibold">Algebra - Quadratic Equations</div>
                        <div class="card-subtitle">with Sarah M.</div>
                      </div>
                      <div class="text-end">
                        <div class="small">Today, 3:00 PM</div>
                        <span class="badge rounded-pill text-bg-secondary">Learning</span>
                      </div>
                    </div>
                    <div class="session-row d-flex align-items-center p-2 rounded">
                      <div class="me-2 text-warning">
                        <i class="bi bi-bar-chart"></i>
                      </div>
                      <div class="flex-grow-1">
                        <div class="fw-semibold">Statistics - Probability</div>
                        <div class="card-subtitle">with Emma L.</div>
                      </div>
                      <div class="text-end">
                        <div class="small">Friday, 4:30 PM</div>
                        <span class="badge rounded-pill text-bg-secondary">Learning</span>
                      </div>
                    </div>
                  </div>

                  <div class="mt-3">
                    <button class="btn btn-dark w-100">Book New Session</button>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card h-100">
                <div class="card-body">
                  <h6 class="mb-3 card-title">Learning Progress</h6>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between small"><span>Algebra</span><span>85%</span></div>
                    <div class="progress progress-thin">
                      <div class="progress-bar" role="progressbar" style="width: 85%"></div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between small"><span>Geometry</span><span>72%</span></div>
                    <div class="progress progress-thin">
                      <div class="progress-bar bg-dark-subtle" role="progressbar" style="width: 72%"></div>
                    </div>
                  </div>
                  <div class="mb-3">
                    <div class="d-flex justify-content-between small"><span>Statistics</span><span>68%</span></div>
                    <div class="progress progress-thin">
                      <div class="progress-bar bg-secondary" role="progressbar" style="width: 68%"></div>
                    </div>
                  </div>
                  <div>
                    <div class="d-flex justify-content-between small"><span>Trigonometry</span><span>45%</span></div>
                    <div class="progress progress-thin">
                      <div class="progress-bar bg-dark" role="progressbar" style="width: 45%"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-lg-8">
              <div class="card">
                <div class="card-body">
                  <h6 class="mb-3 card-title">Recent Achievements</h6>
                  <div class="row g-3">
                    <div class="col-12 col-md-6 col-xl-4">
                      <div class="achievement small text-center p-3 border rounded-3">
                        <div class="text-warning mb-2">
                          <i class="bi bi-lightning-charge-fill"></i>
                        </div>
                        <div class="fw-semibold">Quick Learner</div>
                        <div class="text-muted xsmall">Completed 5 sessions in one week</div>
                      </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-4">
                      <div class="achievement small text-center p-3 border rounded-3">
                        <div class="text-warning mb-2">
                          <i class="bi bi-award-fill"></i>
                        </div>
                        <div class="fw-semibold">Consistent Learner</div>
                        <div class="text-muted xsmall">30-day learning streak</div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card h-100">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="mb-0">Quick Help?</div>
                  </div>
                  <div class="text-center text-muted small mb-3">Have some questions?</div>
                  <a href="{{ url('student/chatbot') }}" class="btn w-100 d-flex align-items-center justify-content-center gap-2 chatbot-btn">
                    <i class="bi bi-robot"></i>
                    <span class="fw-semibold">AI Chatbot Support</span>
                  </a>
                </div>
              </div>
            </div>
          </div>

          @include('student.partials.footer')
        </div>
      </main>
    </div>

    @include('student.partials.tutor-verification-modal')

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/student.js') }}"></script>

  </body>
  </html>



