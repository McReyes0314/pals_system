<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scheduled Sessions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/student.css') }}" />
    <style>
      /* Scheduled sessions container styling */
      .scheduled-sessions-container {
        height: calc(100vh - 120px); /* Adjust based on header height */
        overflow: hidden;
        display: flex;
        flex-direction: column;
      }

      .sessions-scrollable-container {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 10px;
        margin-right: -10px;
      }

      /* Custom scrollbar styling */
      .sessions-scrollable-container::-webkit-scrollbar {
        width: 8px;
      }

      .sessions-scrollable-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
      }

      .sessions-scrollable-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
      }

      .sessions-scrollable-container::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
      }

      /* Enhanced Grid Layout for Session Cards */
      .sessions-grid {
        display: grid !important;
        grid-template-columns: repeat(3, 1fr) !important;
        grid-auto-rows: minmax(200px, auto);
        gap: 1.5rem;
        padding: 0;
        align-items: start;
        width: 100%;
        grid-auto-flow: row;
        justify-items: stretch;
      }

      /* Responsive grid adjustments */
      @media (max-width: 1199px) and (min-width: 768px) {
        .sessions-grid {
          grid-template-columns: repeat(2, 1fr) !important;
          gap: 1.25rem;
        }
      }

      @media (max-width: 767px) {
        .sessions-grid {
          grid-template-columns: 1fr !important;
          gap: 1rem;
        }
      }

      /* Enhanced Card styling for grid layout */
      .session-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        width: 100%;
        min-height: 200px;
      }

      .session-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        border-color: rgba(0, 123, 255, 0.2);
      }

      /* Grid item alignment */
      .session-card .card-body {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.5rem;
      }

      /* Ensure consistent card heights in grid */
      .session-card .card-body > * {
        flex-shrink: 0;
      }

      .session-card .mt-auto {
        margin-top: auto;
        padding-top: 1rem;
      }

      /* Force grid layout to override any Bootstrap classes */
      #sessionsList.sessions-grid .session-card {
        display: block !important;
        width: 100% !important;
        max-width: none !important;
      }

      /* Status badges */
      .status-badge {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 999px;
      }

      .status-booked {
        background-color: #d4edda;
        color: #155724;
      }

      .status-missed {
        background-color: #f8d7da;
        color: #721c24;
      }

      .status-canceled {
        background-color: #e2e3e5;
        color: #383d41;
      }

      .status-rescheduled {
        background-color: #fff3cd;
        color: #856404;
      }

      .status-completed {
        background-color: #d1ecf1;
        color: #0c5460;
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
            <h4>Scheduled Sessions</h4>
          </div>
          
          <p class="text-muted small">View and manage your scheduled tutoring sessions</p>

          <!-- Filter and Action Bar -->
          <div class="row align-items-center mb-4">
            <div class="col-md-6">
              <div class="row g-2">
                <div class="col-6">
                  <select id="statusFilter" class="form-select">
                    <option value="all">All Status</option>
                    <option value="missed">Missed</option>
                    <option value="canceled">Canceled</option>
                    <option value="rescheduled">Rescheduled</option>
                    <option value="completed">Completed</option>
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex gap-2 justify-content-end">
                <button id="refreshBtn" class="btn btn-outline-secondary">
                  <i class="bi bi-arrow-clockwise"></i>
                  Refresh
                </button>
                <a href="{{ url('student/book') }}" class="btn btn-dark">
                  <i class="bi bi-plus-circle me-1"></i>
                  Book New Session
                </a>
              </div>
            </div>
          </div>

          <!-- Statistics Cards -->
          <div class="row g-3 mb-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
              <div class="card border-0 bg-primary bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-calendar-check text-primary fs-3 mb-2"></i>
                  <h5 class="mb-1" id="totalSessions">0</h5>
                  <small class="text-muted">Total Sessions</small>
                </div>
              </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <div class="card border-0 bg-warning bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-person-check text-warning fs-3 mb-2"></i>
                  <h5 class="mb-1" id="bookedCount">0</h5>
                  <small class="text-muted">Booked</small>
                </div>
              </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <div class="card border-0 bg-danger bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-exclamation-triangle text-danger fs-3 mb-2"></i>
                  <h5 class="mb-1" id="missedCount">0</h5>
                  <small class="text-muted">Missed</small>
                </div>
              </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <div class="card border-0 bg-secondary bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-x-circle text-secondary fs-3 mb-2"></i>
                  <h5 class="mb-1" id="canceledCount">0</h5>
                  <small class="text-muted">Canceled</small>
                </div>
              </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <div class="card border-0 bg-secondary bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-arrow-clockwise text-secondary fs-3 mb-2"></i>
                  <h5 class="mb-1" id="rescheduledCount">0</h5>
                  <small class="text-muted">Rescheduled</small>
                </div>
              </div>
            </div>
            <div class="col-lg-2 col-md-4 col-sm-6">
              <div class="card border-0 bg-info bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-check2-square text-info fs-3 mb-2"></i>
                  <h5 class="mb-1" id="completedCount">0</h5>
                  <small class="text-muted">Completed</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Scrollable Sessions Container -->
          <div class="scheduled-sessions-container">
            <!-- Loading State -->
            <div id="loadingState" class="text-center py-5">
              <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              <p class="text-muted mt-3">Loading scheduled sessions...</p>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="text-center py-5" style="display: none;">
              <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
              <h5 class="text-muted mt-3">No Sessions Found</h5>
              <p class="text-muted">You haven't scheduled any tutoring sessions yet.</p>
              <a href="{{ url('student/book') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Book Your First Session
              </a>
            </div>

            <div class="sessions-scrollable-container">
              <!-- Sessions List -->
              <div id="sessionsList" class="sessions-grid" style="display: none;">
                <!-- Dynamic content will be loaded here -->
              </div>

            </div>
          </div>
        </div>

        @include('student.partials.footer')
      </main>
    </div>

    @include('student.partials.tutor-verification-modal')

    <!-- Cancel Session Confirmation Modal -->
    <div class="modal fade" id="cancelSessionModal" tabindex="-1" aria-labelledby="cancelSessionModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="cancelSessionModalLabel">
              <i class="bi bi-exclamation-triangle text-warning me-2"></i>
              Cancel Session
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p class="mb-3">Are you sure you want to cancel this tutoring session?</p>
            <div class="alert alert-warning d-flex align-items-center">
              <i class="bi bi-info-circle me-2"></i>
              <small>This action cannot be undone. The session will be removed from your schedule and the tutor's availability will be freed.</small>
            </div>
          </div>
          <div class="modal-footer border-0">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Session</button>
            <button type="button" class="btn btn-danger" id="confirmCancelBtn">
              <i class="bi bi-x-circle me-1"></i>
              Yes, Cancel Session
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Reschedule Session Modal -->
    <div class="modal fade" id="rescheduleSessionModal" tabindex="-1" aria-labelledby="rescheduleSessionModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title" id="rescheduleSessionModalLabel">
              <i class="bi bi-arrow-clockwise me-2"></i>
              Reschedule Session
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <form id="rescheduleForm">
              @csrf
              <input type="hidden" id="rescheduleSessionId" name="session_id">
              
              <!-- Session Information (Non-editable) -->
              <div class="row mb-4">
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Tutor Name</label>
                  <input type="text" class="form-control" id="rescheduleTutorName" readonly style="background-color: #f8f9fa;">
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-semibold">Subject</label>
                  <input type="text" class="form-control" id="rescheduleSubject" readonly style="background-color: #f8f9fa;">
                </div>
              </div>

              <!-- New Schedule Selection -->
              <div class="row mb-4">
                <div class="col-12">
                  <label for="rescheduleDate" class="form-label fw-semibold">Select New Date</label>
                  <input type="date" class="form-control" id="rescheduleDate" name="date" required>
                </div>
              </div>

              <div class="row mb-4">
                <div class="col-md-6">
                  <label for="rescheduleStartTime" class="form-label fw-semibold">Start Time</label>
                  <input type="time" class="form-control" id="rescheduleStartTime" name="start_time" required>
                </div>
                <div class="col-md-6">
                  <label for="rescheduleEndTime" class="form-label fw-semibold">End Time</label>
                  <input type="time" class="form-control" id="rescheduleEndTime" name="end_time" required>
                </div>
              </div>

              <!-- Selected Time Display -->
              <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                <strong>Selected Time:</strong> <span id="rescheduleSelectedTime">Please select a date and time</span>
              </div>

              <!-- Reason for Reschedule -->
              <div class="row mb-4">
                <div class="col-12">
                  <label for="rescheduleReason" class="form-label fw-semibold">Reason for Reschedule (Optional)</label>
                  <textarea class="form-control" id="rescheduleReason" name="reason" rows="3" placeholder="Please provide a reason for rescheduling this session..."></textarea>
                </div>
              </div>

              <!-- Important Notice -->
              <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Important:</strong> The tutor will be notified of your reschedule request. Please ensure the new time works for both parties.
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-warning" id="submitRescheduleBtn">
              <i class="bi bi-arrow-clockwise me-1"></i>
              Submit Reschedule Request
            </button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/student.js') }}"></script>
    
    <script>
      let currentSessionId = null;
      let currentFilters = {
        status: 'all'
      };

      // Load sessions on page load
      document.addEventListener('DOMContentLoaded', function() {
        loadSessions();
        setupEventListeners();
      });

      function setupEventListeners() {
        // Filter change events
        document.getElementById('statusFilter').addEventListener('change', function() {
          currentFilters.status = this.value;
          loadSessions();
        });


        // Refresh button
        document.getElementById('refreshBtn').addEventListener('click', function() {
          loadSessions();
        });

        // Cancel session confirmation
        const confirmCancelBtn = document.getElementById('confirmCancelBtn');
        if (confirmCancelBtn) {
          confirmCancelBtn.addEventListener('click', function() {
            if (currentSessionId) {
              cancelSession(currentSessionId);
            }
          });
        }
      }

      function loadSessions() {
        const loadingState = document.getElementById('loadingState');
        const emptyState = document.getElementById('emptyState');
        const sessionsList = document.getElementById('sessionsList');

        loadingState.style.display = 'block';
        emptyState.style.display = 'none';
        sessionsList.style.display = 'none';

        const params = new URLSearchParams({
          status: currentFilters.status
        });

        fetch(`/student/scheduled-sessions/data?${params}`)
          .then(response => response.json())
          .then(data => {
            console.log('API Response:', data);
            loadingState.style.display = 'none';

            if (data.success && data.data && data.data.length > 0) {
              console.log('Success: Displaying sessions:', data.data);
              // Store sessions data globally for reschedule function
              window.currentSessions = data;
              displaySessions(data.data);
              updateStatistics(data.statistics);
              sessionsList.style.display = 'block';
              emptyState.style.display = 'none';
            } else {
              console.log('No data found. Response details:', {
                success: data.success,
                hasData: !!data.data,
                dataLength: data.data ? data.data.length : 0,
                error: data.error,
                fullResponse: data
              });
              sessionsList.style.display = 'none';
              emptyState.style.display = 'block';
            }
          })
          .catch(error => {
            console.error('Error loading sessions:', error);
            loadingState.style.display = 'none';
            sessionsList.style.display = 'none';
            emptyState.style.display = 'block';
          });
      }

      function displaySessions(sessions) {
        const container = document.getElementById('sessionsList');
        
        const html = sessions.map(session => {
          const startTime = new Date(`2000-01-01T${session.start_time}`).toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
          });
          
          const endTime = new Date(`2000-01-01T${session.end_time}`).toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
          });
          
          const sessionDate = new Date(session.date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            weekday: 'long'
          });

          const statusClass = getStatusClass(session.status);
          const statusIcon = getStatusIcon(session.status);

          return `
            <div class="session-card">
              <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-start gap-3 mb-3">
                  <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                    <i class="bi bi-calendar-check text-primary fs-5"></i>
                  </div>
                  <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1">${session.subject_name}</h6>
                    <p class="text-muted small mb-2">${sessionDate}</p>
                    <div class="d-flex align-items-center gap-2">
                      <span class="status-badge ${statusClass}">
                        <i class="bi ${statusIcon} me-1"></i>${session.status}
                      </span>
                    </div>
                  </div>
                </div>
                
                <div class="mb-3">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-clock text-muted"></i>
                    <span class="fw-semibold">${startTime} - ${endTime}</span>
                  </div>
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="bi bi-person text-muted"></i>
                    <span class="text-muted">Tutor: ${session.tutor_name}</span>
                  </div>
                  <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-key text-muted"></i>
                    <span class="text-muted">Room: ${session.room_code}</span>
                  </div>
                </div>

                <div class="mt-auto">
                  ${session.status === 'booked' ? `
                  <div class="d-flex gap-2">
                    <a href="/student/my-session" class="btn btn-dark btn-sm flex-grow-1">
                      <i class="bi bi-person-video2 me-1"></i>View Connected Session
                    </a>
                  </div>
                  ` : `
                  <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm flex-grow-1" disabled>
                      <i class="bi bi-calendar-check me-1"></i>View Session Scheduled
                    </button>
                  </div>
                  `}
                </div>
              </div>
            </div>
          `;
        }).join('');

        container.innerHTML = html;
      }

      function getStatusClass(status) {
        switch (status.toLowerCase()) {
          case 'booked': return 'status-booked';
          case 'missed': return 'status-missed';
          case 'canceled': return 'status-canceled';
          case 'rescheduled': return 'status-rescheduled';
          case 'completed': return 'status-completed';
          default: return 'status-booked';
        }
      }

      function getStatusIcon(status) {
        switch (status.toLowerCase()) {
          case 'booked': return 'bi-person-check';
          case 'missed': return 'bi-exclamation-triangle';
          case 'canceled': return 'bi-x-circle';
          case 'rescheduled': return 'bi-arrow-clockwise';
          case 'completed': return 'bi-check2-square';
          default: return 'bi-person-check';
        }
      }

      function updateStatistics(stats) {
        document.getElementById('totalSessions').textContent = stats.total || 0;
        document.getElementById('bookedCount').textContent = stats.booked || 0;
        document.getElementById('missedCount').textContent = stats.missed || 0;
        document.getElementById('canceledCount').textContent = stats.canceled || 0;
        document.getElementById('rescheduledCount').textContent = stats.rescheduled || 0;
        document.getElementById('completedCount').textContent = stats.completed || 0;
      }



      // Reschedule Session Function
      function rescheduleSession(sessionId) {
        // Get session data from the current sessions data
        const session = window.currentSessions?.data?.find(s => s.id === sessionId);
        if (!session) {
          console.error('Session not found:', sessionId);
          alert('Session not found. Please refresh the page and try again.');
          return;
        }
        
        // Populate modal with session data
        document.getElementById('rescheduleSessionId').value = sessionId;
        document.getElementById('rescheduleTutorName').value = session.tutor_name || 'Tutor';
        document.getElementById('rescheduleSubject').value = session.subject || 'Subject';
        
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('rescheduleDate').min = today;
        
        // Clear previous selections
        document.getElementById('rescheduleDate').value = '';
        document.getElementById('rescheduleStartTime').value = '';
        document.getElementById('rescheduleEndTime').value = '';
        document.getElementById('rescheduleSelectedTime').textContent = 'Please select a date and time';
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('rescheduleSessionModal'));
        modal.show();
      }

      // Show Cancel Session Modal
      function showCancelModal(sessionId) {
        currentSessionId = sessionId;
        const modal = new bootstrap.Modal(document.getElementById('cancelSessionModal'));
        modal.show();
      }

      // Cancel Session Function
      function cancelSession(sessionId) {
        // Send cancel request to backend
        fetch(`/student/sessions/${sessionId}/cancel`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            // Hide modal and show success message
            const modal = bootstrap.Modal.getInstance(document.getElementById('cancelSessionModal'));
            modal.hide();
            
            // Show success alert
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
            alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
            alertDiv.innerHTML = `
              <i class="bi bi-check-circle me-2"></i>
              Session canceled successfully!
              <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.appendChild(alertDiv);
            
            // Auto remove alert after 3 seconds
            setTimeout(() => {
              if (alertDiv.parentNode) {
                alertDiv.remove();
              }
            }, 3000);
            
            // Refresh the sessions list
            setTimeout(() => {
              loadSessions();
            }, 1500);
          } else {
            alert('Error canceling session: ' + (data.message || 'Error occurred'));
          }
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error canceling session. Please try again.');
        });
      }

      // Reschedule form event listeners
      document.addEventListener('DOMContentLoaded', function() {
        // Update selected time display when date or time changes
        const rescheduleDate = document.getElementById('rescheduleDate');
        const rescheduleStartTime = document.getElementById('rescheduleStartTime');
        const rescheduleEndTime = document.getElementById('rescheduleEndTime');
        const rescheduleSelectedTime = document.getElementById('rescheduleSelectedTime');

        function updateSelectedTime() {
          const date = rescheduleDate.value;
          const startTime = rescheduleStartTime.value;
          const endTime = rescheduleEndTime.value;

          if (date && startTime && endTime) {
            const dateObj = new Date(date);
            const formattedDate = dateObj.toLocaleDateString('en-US', {
              weekday: 'long',
              year: 'numeric',
              month: 'long',
              day: 'numeric'
            });
            rescheduleSelectedTime.textContent = `${formattedDate} at ${startTime} - ${endTime}`;
          } else {
            rescheduleSelectedTime.textContent = 'Please select a date and time';
          }
        }

        if (rescheduleDate) rescheduleDate.addEventListener('change', updateSelectedTime);
        if (rescheduleStartTime) rescheduleStartTime.addEventListener('change', updateSelectedTime);
        if (rescheduleEndTime) rescheduleEndTime.addEventListener('change', updateSelectedTime);

        // Submit reschedule form
        const submitRescheduleBtn = document.getElementById('submitRescheduleBtn');
        if (submitRescheduleBtn) {
          submitRescheduleBtn.addEventListener('click', function() {
            const form = document.getElementById('rescheduleForm');
            const formData = new FormData(form);

            // Validate form
            if (!formData.get('date') || !formData.get('start_time') || !formData.get('end_time')) {
              alert('Please fill in all required fields.');
              return;
            }

            // Validate time
            const startTime = formData.get('start_time');
            const endTime = formData.get('end_time');
            if (startTime >= endTime) {
              alert('End time must be after start time.');
              return;
            }

            // Disable submit button to prevent double submission
            submitRescheduleBtn.disabled = true;
            submitRescheduleBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Submitting...';

            // Submit reschedule request
            fetch('/student/sessions/reschedule', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              },
              body: JSON.stringify({
                session_id: formData.get('session_id'),
                date: formData.get('date'),
                start_time: formData.get('start_time'),
                end_time: formData.get('end_time'),
                reason: formData.get('reason')
              })
            })
            .then(response => response.json())
            .then(data => {
              if (data.success) {
                // Hide modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('rescheduleSessionModal'));
                modal.hide();
                
                // Show success message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
                alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                alertDiv.innerHTML = `
                  <i class="bi bi-check-circle me-2"></i>
                  Session rescheduled successfully!
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alertDiv);
                
                // Auto remove alert after 3 seconds
                setTimeout(() => {
                  if (alertDiv.parentNode) {
                    alertDiv.remove();
                  }
                }, 3000);
                
                // Refresh the page to show updated sessions
                setTimeout(() => {
                  location.reload();
                }, 1500);
              } else {
                // Show error message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed';
                alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                alertDiv.innerHTML = `
                  <i class="bi bi-exclamation-triangle me-2"></i>
                  ${data.message || 'Failed to reschedule session'}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alertDiv);
                
                // Auto remove alert after 5 seconds
                setTimeout(() => {
                  if (alertDiv.parentNode) {
                    alertDiv.remove();
                  }
                }, 5000);
              }
            })
            .catch(error => {
              console.error('Error rescheduling session:', error);
              // Show error message
              const alertDiv = document.createElement('div');
              alertDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed';
              alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
              alertDiv.innerHTML = `
                <i class="bi bi-exclamation-triangle me-2"></i>
                An error occurred while rescheduling the session. Please try again.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              `;
              document.body.appendChild(alertDiv);
              
              // Auto remove alert after 5 seconds
              setTimeout(() => {
                if (alertDiv.parentNode) {
                  alertDiv.remove();
                }
              }, 5000);
            })
            .finally(() => {
              // Re-enable submit button
              submitRescheduleBtn.disabled = false;
              submitRescheduleBtn.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i>Submit Reschedule Request';
            });
          });
        }
      });
    </script>
  </body>
</html>
