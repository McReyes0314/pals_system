<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Sessions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/student.css') }}" />
    <style>
      .session-item{border:1px solid #eee;border-radius:12px}
      .tag{background:#f1f3f5;border-radius:999px;padding:2px 8px;font-size:.75rem}
      .note{background:#f8f9fa;border-radius:10px;padding:10px}
      .transcript-area{min-height:420px;white-space:pre-wrap}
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
            <h4>My Sessions</h4>
          </div>
          
          <p class="text-muted small">View and manage your tutoring sessions</p>
          <div class="row g-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="card-title mb-3">Recent Sessions</div>
                 
                  @if($sessions->count() > 0)
                    @foreach ($sessions as $session)
                    <div class="session-item p-3 mb-3">
                      <div class="d-flex align-items-start gap-3">
                        <div class="avatar rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                          <i class="bi bi-calendar-check text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                          <div class="fw-semibold">{{ $session->tutor->student->user->first_name ?? '' }} {{ $session->tutor->student->user->last_name ?? '' }}</div>
                          <div class="card-subtitle text-muted">{{ $session->tutorAvailability->subject->name ?? 'No Subject' }}</div>
                          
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
                              @if($session->status == 3)
                                <span class="tag bg-warning text-dark">
                                  <i class="bi bi-arrow-clockwise me-1"></i>
                                  Reschedule Pending
                                </span>
                                @if($session->new_date)
                                  <span class="text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    New: {{ \Carbon\Carbon::parse($session->new_date)->format('M d, Y') }} {{ \Carbon\Carbon::parse($session->new_start_time)->format('g:i A') }}-{{ \Carbon\Carbon::parse($session->new_end_time)->format('g:i A') }}
                                  </span>
                                @endif
                              @else
                                <span class="tag bg-success text-white">Scheduled</span>
                                <span class="text-muted small">
                                  <i class="bi bi-key me-1"></i>
                                  Room: {{ $session->room_code }}
                                </span>
                              @endif
                            </div>
                          </div>
                        </div>
                        <div class="d-flex flex-column gap-2">
                          @if($session->status == 3)
                            <div class="text-center">
                              <span class="text-muted small">
                                <i class="bi bi-hourglass-split me-1"></i>
                                Waiting for tutor response
                              </span>
                            </div>
                            <div class="d-flex gap-1">
                              <button class="btn btn-outline-info btn-sm flex-grow-1" onclick="viewRescheduleDetails({{ $session->id }})" title="View Reschedule Details">
                                <i class="bi bi-eye"></i>
                              </button>
                              <button class="btn btn-outline-danger btn-sm" onclick="showCancelModal({{ $session->id }})" title="Cancel Session">
                                <i class="bi bi-x-circle"></i>
                              </button>
                            </div>
                          @else
                            <a href="{{ url('student/video-conference') }}?room={{ $session->room_code }}&session_id={{ $session->id }}" class="btn btn-dark btn-sm" target="_blank">
                              <i class="bi bi-camera-video me-1"></i>
                              Join Session
                            </a>
                            <div class="d-flex gap-1">
                              <button class="btn btn-outline-warning btn-sm flex-grow-1" onclick="rescheduleSession({{ $session->id }})" title="Reschedule Session">
                                <i class="bi bi-arrow-clockwise"></i>
                              </button>
                              <button class="btn btn-outline-danger btn-sm" onclick="showCancelModal({{ $session->id }})" title="Cancel Session">
                                <i class="bi bi-x-circle"></i>
                              </button>
                            </div>
                          @endif
                        </div>
                      </div>
                    </div>
                    @endforeach
                  @else
                    <div class="text-center py-5">
                      <i class="bi bi-calendar-x text-muted" style="font-size: 3rem;"></i>
                      <h5 class="text-muted mt-3">No Sessions Found</h5>
                      <p class="text-muted">You haven't booked any tutoring sessions yet.</p>
                      <a href="{{ url('student/book') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Book a Session
                      </a>
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>

        @include('student.partials.footer')
      </div>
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
                  <select class="form-select" id="rescheduleStartTime" name="start_time" required>
                    <option value="">Select start time</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="rescheduleEndTime" class="form-label fw-semibold">End Time</label>
                  <select class="form-select" id="rescheduleEndTime" name="end_time" required>
                    <option value="">Select end time</option>
                  </select>
                </div>
              </div>

              <!-- Selected Time Display -->
              <div class="alert alert-info">
                <div class="d-flex align-items-center">
                  <i class="bi bi-info-circle me-2"></i>
                  <div>
                    <strong>Selected Time:</strong>
                    <span id="rescheduleSelectedTime">Please select a date and time</span>
                  </div>
                </div>
              </div>

              <!-- Reason for Reschedule (Optional) -->
              <div class="mb-3">
                <label for="rescheduleReason" class="form-label fw-semibold">Reason for Reschedule (Optional)</label>
                <textarea class="form-control" id="rescheduleReason" name="reason" rows="3" placeholder="Please provide a reason for rescheduling this session..."></textarea>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-warning" id="confirmRescheduleBtn">
              <i class="bi bi-arrow-clockwise me-1"></i>
              Reschedule Session
            </button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/student.js') }}"></script>
    
    <script>
      // View Reschedule Details Function
      function viewRescheduleDetails(sessionId) {
        // Get session data from the DOM
        const sessionElement = document.querySelector(`[onclick="viewRescheduleDetails(${sessionId})"]`).closest('.session-item');
        const tutorName = sessionElement.querySelector('.fw-semibold').textContent;
        const subject = sessionElement.querySelector('.card-subtitle').textContent;
        
        // Show reschedule details in an alert for now
        alert(`Reschedule Request Details:\n\nTutor: ${tutorName}\nSubject: ${subject}\n\nStatus: Waiting for tutor response\n\nYou will be notified when the tutor accepts or declines your reschedule request.`);
      }

      // Reschedule Session Function
      function rescheduleSession(sessionId) {
        // Get session data from the DOM
        const sessionElement = document.querySelector(`[onclick="rescheduleSession(${sessionId})"]`).closest('.session-item');
        const tutorName = sessionElement.querySelector('.fw-semibold').textContent;
        const subject = sessionElement.querySelector('.card-subtitle').textContent;
        
        // Populate modal with session data
        document.getElementById('rescheduleSessionId').value = sessionId;
        document.getElementById('rescheduleTutorName').value = tutorName;
        document.getElementById('rescheduleSubject').value = subject;
        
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

      let currentSessionId = null;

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
            
            // Refresh the page to show updated sessions
            setTimeout(() => {
              location.reload();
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

      // Generate time options (same as tutor scheduler: 8 AM - 6 PM)
      function generateTimeOptions() {
        const startTimeSelect = document.getElementById('rescheduleStartTime');
        const endTimeSelect = document.getElementById('rescheduleEndTime');
        
        // Clear existing options
        startTimeSelect.innerHTML = '<option value="">Select start time</option>';
        endTimeSelect.innerHTML = '<option value="">Select end time</option>';
        
        // Generate time slots from 8:00 AM to 6:00 PM (30-minute intervals)
        // Start time range: 08:00 to 17:30
        for (let hour = 8; hour <= 17; hour++) {
          for (let minute = 0; minute < 60; minute += 30) {
            // Skip 17:30 for start time (only 17:00 is allowed)
            if (hour === 17 && minute === 30) break;
            
            const timeString = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
            const displayTime = new Date(`2000-01-01T${timeString}`).toLocaleTimeString('en-US', {
              hour: 'numeric',
              minute: '2-digit',
              hour12: true
            });
            
            // Add to start time options
            const startOption = document.createElement('option');
            startOption.value = timeString;
            startOption.textContent = `${timeString} (${displayTime})`;
            startTimeSelect.appendChild(startOption);
          }
        }
        
        // End time range: 08:30 to 18:00
        for (let hour = 8; hour <= 18; hour++) {
          for (let minute = 0; minute < 60; minute += 30) {
            // Only 8:30 for hour 8, both :00 and :30 for hours 9-17, only 18:00 for hour 18
            if (hour === 8 && minute === 0) continue; // Skip 8:00 for end time
            if (hour === 18 && minute === 30) break; // Skip 18:30 for end time
            
            const timeString = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
            const displayTime = new Date(`2000-01-01T${timeString}`).toLocaleTimeString('en-US', {
              hour: 'numeric',
              minute: '2-digit',
              hour12: true
            });
            
            // Add to end time options
            const endOption = document.createElement('option');
            endOption.value = timeString;
            endOption.textContent = `${timeString} (${displayTime})`;
            endTimeSelect.appendChild(endOption);
          }
        }
      }

      // Update end time options based on start time selection (same as tutor scheduler)
      function updateEndTimeOptions() {
        const startTime = document.getElementById('rescheduleStartTime').value;
        const endTimeSelect = document.getElementById('rescheduleEndTime');
        
        if (!startTime) {
          // Reset end time options
          generateTimeOptions();
          return;
        }
        
        // Clear end time options
        endTimeSelect.innerHTML = '<option value="">Select end time</option>';
        
        // Parse start time
        const [startHour, startMinute] = startTime.split(':').map(Number);
        const startMinutes = startHour * 60 + startMinute;
        const MIN_DURATION = 30; // 30 minutes minimum duration
        
        // Calculate minimum end time: start time + 30 minutes
        const minEndMinutes = startMinutes + MIN_DURATION;
        const minEndHour = Math.floor(minEndMinutes / 60);
        const minEndMin = minEndMinutes % 60;
        const minEnd = `${minEndHour.toString().padStart(2, '0')}:${minEndMin.toString().padStart(2, '0')}`;
        
        // Generate end time options (08:30 to 18:00) that are after the minimum end time
        for (let hour = 8; hour <= 18; hour++) {
          for (let minute = 0; minute < 60; minute += 30) {
            // Only 8:30 for hour 8, both :00 and :30 for hours 9-17, only 18:00 for hour 18
            if (hour === 8 && minute === 0) continue; // Skip 8:00 for end time
            if (hour === 18 && minute === 30) break; // Skip 18:30 for end time
            
            const timeString = `${hour.toString().padStart(2, '0')}:${minute.toString().padStart(2, '0')}`;
            const currentMinutes = hour * 60 + minute;
            
            // Only show times that are at least 30 minutes after start time
            if (currentMinutes >= minEndMinutes) {
              const displayTime = new Date(`2000-01-01T${timeString}`).toLocaleTimeString('en-US', {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
              });
              
              const option = document.createElement('option');
              option.value = timeString;
              option.textContent = `${timeString} (${displayTime})`;
              endTimeSelect.appendChild(option);
            }
          }
        }
      }

      // Update selected time display
      function updateSelectedTimeDisplay() {
        const date = document.getElementById('rescheduleDate').value;
        const startTime = document.getElementById('rescheduleStartTime').value;
        const endTime = document.getElementById('rescheduleEndTime').value;
        
        if (date && startTime && endTime) {
          const startDisplay = new Date(`2000-01-01T${startTime}`).toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
          });
          const endDisplay = new Date(`2000-01-01T${endTime}`).toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit',
            hour12: true
          });
          const dateDisplay = new Date(date).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            weekday: 'long'
          });
          
          document.getElementById('rescheduleSelectedTime').textContent = 
            `${dateDisplay} from ${startDisplay} to ${endDisplay}`;
        } else {
          document.getElementById('rescheduleSelectedTime').textContent = 'Please select a date and time';
        }
      }

      // Handle confirm cancel button click
      document.addEventListener('DOMContentLoaded', function() {
        // Initialize time options
        generateTimeOptions();
        
        // Add event listeners for reschedule modal
        document.getElementById('rescheduleStartTime').addEventListener('change', function() {
          updateEndTimeOptions();
          updateSelectedTimeDisplay();
        });
        
        document.getElementById('rescheduleEndTime').addEventListener('change', updateSelectedTimeDisplay);
        document.getElementById('rescheduleDate').addEventListener('change', updateSelectedTimeDisplay);
        
        // Handle reschedule form submission
        document.getElementById('confirmRescheduleBtn').addEventListener('click', function() {
          const form = document.getElementById('rescheduleForm');
          const formData = new FormData(form);
          
          // Validate form
          if (!formData.get('date') || !formData.get('start_time') || !formData.get('end_time')) {
            alert('Please fill in all required fields.');
            return;
          }
          
          // Validate time range (same as tutor scheduler validation)
          const startTime = formData.get('start_time');
          const endTime = formData.get('end_time');
          const [startHour, startMinute] = startTime.split(':').map(Number);
          const [endHour, endMinute] = endTime.split(':').map(Number);
          const startMinutes = startHour * 60 + startMinute;
          const endMinutes = endHour * 60 + endMinute;
          
          // Validate time ranges: start 08:00-17:30, end 08:30-18:00
          const MIN_START_ALLOWED = '08:00';
          const MAX_START_ALLOWED = '17:30';
          const MIN_END_ALLOWED = '08:30';
          const MAX_END_ALLOWED = '18:00';
          const MIN_DURATION = 30; // 30 minutes minimum
          
          // Helper function to compare times
          const compareTimes = (time1, time2) => {
            const [h1, m1] = time1.split(':').map(Number);
            const [h2, m2] = time2.split(':').map(Number);
            const minutes1 = h1 * 60 + m1;
            const minutes2 = h2 * 60 + m2;
            if (minutes1 < minutes2) return -1;
            if (minutes1 > minutes2) return 1;
            return 0;
          };
          
          // Validate start time range
          if (compareTimes(startTime, MIN_START_ALLOWED) < 0 || compareTimes(startTime, MAX_START_ALLOWED) > 0) {
            alert('Start time must be between 8:00 AM and 5:30 PM.');
            return;
          }
          
          // Validate end time range
          if (compareTimes(endTime, MIN_END_ALLOWED) < 0 || compareTimes(endTime, MAX_END_ALLOWED) > 0) {
            alert('End time must be between 8:30 AM and 6:00 PM.');
            return;
          }
          
          // Validate duration (minimum 30 minutes)
          const duration = endMinutes - startMinutes;
          if (duration < MIN_DURATION) {
            alert('Session duration must be at least 30 minutes.');
            return;
          }
          
          // Validate end time is after start time
          if (endMinutes <= startMinutes) {
            alert('End time must be after start time.');
            return;
          }
          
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
              alert('Error rescheduling session: ' + (data.message || 'Error occurred'));
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Error rescheduling session. Please try again.');
          });
        });
        
        const confirmCancelBtn = document.getElementById('confirmCancelBtn');
        if (confirmCancelBtn) {
          confirmCancelBtn.addEventListener('click', function() {
            if (currentSessionId) {
              cancelSession(currentSessionId);
            }
          });
        }
      });
    </script>
  </body>
</html>



