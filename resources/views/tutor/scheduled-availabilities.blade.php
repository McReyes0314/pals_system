<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PALS - Scheduled Availabilities</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/tutor.css') }}" />
    <style>
      /* Ensure toggle button is hidden on large screens */
      @media (min-width: 992px) {
        .topbar .btn.d-lg-none {
          display: none !important;
        }
      }

      /* Scheduled availabilities container styling */
      .scheduled-availabilities-container {
        height: calc(100vh - 120px); /* Adjust based on header height */
        overflow: hidden;
        display: flex;
        flex-direction: column;
      }

      .availabilities-scrollable-container {
        flex: 1;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 10px;
        margin-right: -10px;
      }

      /* Custom scrollbar styling */
      .availabilities-scrollable-container::-webkit-scrollbar {
        width: 8px;
      }

      .availabilities-scrollable-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
      }

      .availabilities-scrollable-container::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
      }

      .availabilities-scrollable-container::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
      }

      /* Enhanced Grid Layout for Availability Cards */
      .availabilities-grid {
        display: grid !important;
        grid-template-columns: repeat(3, 1fr) !important;
        grid-auto-rows: minmax(200px, auto);
        gap: 1.5rem;
        padding: 0;
        align-items: start;
        width: 100%;
      }

      /* Responsive grid adjustments */
      @media (max-width: 1199px) and (min-width: 768px) {
        .availabilities-grid {
          grid-template-columns: repeat(2, 1fr) !important;
          gap: 1.25rem;
        }
      }

      @media (max-width: 767px) {
        .availabilities-grid {
          grid-template-columns: 1fr !important;
          gap: 1rem;
        }
      }

      /* Enhanced Card styling for grid layout */
      .availability-card {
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

      .availability-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        border-color: rgba(0, 123, 255, 0.2);
      }

      /* Grid item alignment */
      .availability-card .card-body {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 1.5rem;
      }

      /* Ensure consistent card heights in grid */
      .availability-card .card-body > * {
        flex-shrink: 0;
      }

      .availability-card .mt-auto {
        margin-top: auto;
        padding-top: 1rem;
      }

      /* Force grid layout to override any Bootstrap classes */
      #availabilitiesList.availabilities-grid {
        display: grid !important;
        grid-template-columns: repeat(3, 1fr) !important;
        grid-auto-flow: row;
        justify-items: stretch;
        align-items: start;
      }

      #availabilitiesList.availabilities-grid .availability-card {
        display: block !important;
        width: 100% !important;
        max-width: none !important;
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
            @include('partials.profileTutor-dropdown')
          </div>
        </div>

        <div class="scheduled-availabilities-container">
          <div class="page-header">
            <h4>Scheduled Availabilities</h4>
            <p class="text-muted">View and manage your scheduled tutoring availability</p>
          </div>

          <!-- Filter and Actions Bar -->
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="d-flex gap-2">
                <select id="statusFilter" class="form-select form-select-sm">
                  <option value="">All Status</option>
                  <option value="available">Available</option>
                  <option value="booked">Booked</option>
                  <option value="missed">Missed</option>
                  <option value="cancelled">Cancelled</option>
                  <option value="rescheduled">Rescheduled</option>
                  <option value="completed">Completed</option>
                </select>
                <select id="subjectFilter" class="form-select form-select-sm">
                  <option value="">All Subjects</option>
                  @foreach($subjectsByCategory ?? [] as $category => $subjects)
                    @foreach($subjects as $subject)
                      <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                    @endforeach
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="d-flex gap-2 justify-content-md-end">
                <button id="refreshBtn" class="btn btn-outline-secondary btn-sm">
                  <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                </button>
                <a href="{{ route('tutor.scheduler') }}" class="btn btn-primary btn-sm">
                  <i class="bi bi-plus-circle me-1"></i>Add Availability
                </a>
              </div>
            </div>
          </div>

          <!-- Statistics Cards -->
          <div class="row g-3 mb-4">
            <div class="col-lg-2 col-md-4 col-sm-6">
              <div class="card border-0 bg-success bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-check-circle text-success fs-3 mb-2"></i>
                  <h5 class="mb-1" id="availableCount">0</h5>
                  <small class="text-muted">Available</small>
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
              <div class="card border-0 bg-info bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-check2-square text-info fs-3 mb-2"></i>
                  <h5 class="mb-1" id="completedCount">0</h5>
                  <small class="text-muted">Completed</small>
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
              <div class="card border-0 bg-danger bg-opacity-10">
                <div class="card-body text-center">
                  <i class="bi bi-x-circle text-danger fs-3 mb-2"></i>
                  <h5 class="mb-1" id="canceledCount">0</h5>
                  <small class="text-muted">Canceled</small>
                </div>
              </div>
            </div>
          </div>

          <!-- Loading State -->
          <div id="loadingState" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
              <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted mt-3">Loading scheduled availabilities...</p>
          </div>

          <!-- Empty State -->
          <div id="emptyState" class="text-center py-5" style="display: none;">
            <i class="bi bi-calendar-x text-muted" style="font-size: 4rem;"></i>
            <h5 class="text-muted mt-3">No Scheduled Availabilities</h5>
            <p class="text-muted">You haven't scheduled any availability yet.</p>
            <a href="{{ route('tutor.scheduler') }}" class="btn btn-primary">
              <i class="bi bi-plus-circle me-1"></i>Schedule Availability
            </a>
          </div>

          <!-- Scrollable Availabilities Container -->
          <div class="availabilities-scrollable-container">
            <!-- Availabilities List -->
            <div id="availabilitiesList" class="availabilities-grid" style="display: none;">
              <!-- Dynamic content will be loaded here -->
            </div>

            <!-- Pagination -->
            <div id="paginationContainer" class="d-flex justify-content-center mt-4" style="display: none;">
              <nav aria-label="Availabilities pagination">
                <ul class="pagination pagination-sm" id="paginationList">
                  <!-- Pagination links will be generated here -->
                </ul>
              </nav>
            </div>
          </div>
        </div>

        @include('student.partials.footer')
      </main>
    </div>

    <!-- Edit Availability Modal -->
    <div class="modal fade" id="editAvailabilityModal" tabindex="-1" aria-labelledby="editAvailabilityModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="editAvailabilityModalLabel">Edit Availability</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form id="editAvailabilityForm">
            @csrf
            <div class="modal-body">
              <input type="hidden" id="editAvailabilityId">
              
              <!-- Error Alert (initially hidden) -->
              <div class="alert alert-danger d-none" id="editErrorAlert" role="alert">
                <div class="d-flex align-items-center">
                  <i class="bi bi-exclamation-triangle-fill me-2"></i>
                  <span id="editErrorText">An error occurred while updating your availability.</span>
                </div>
              </div>
              
              <div class="mb-3">
                <label for="editDate" class="form-label">Date</label>
                <input type="date" class="form-control" id="editDate" required>
              </div>
              
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="editStartTime" class="form-label">Start Time</label>
                    <select class="form-select" id="editStartTime" required>
                      <option value="">Select start time</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="mb-3">
                    <label for="editEndTime" class="form-label">End Time</label>
                    <select class="form-select" id="editEndTime" required>
                      <option value="">Select end time</option>
                    </select>
                  </div>
                </div>
              </div>
              
              <div class="mb-3">
                <label for="editSubject" class="form-label">Subject</label>
                <input type="text" class="form-control" id="editSubject" readonly style="background-color: #f8f9fa;">
                <small class="text-muted">Subject cannot be changed</small>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Update Availability</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="deleteModalLabel">Delete Availability</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p>Are you sure you want to delete this availability? This action cannot be undone.</p>
            <div class="alert alert-warning">
              <i class="bi bi-exclamation-triangle me-2"></i>
              If this availability is already booked, the student will be notified of the cancellation.
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Delete Availability</button>
          </div>
        </div>
      </div>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
    <script src="{{ asset('js/tutor.js') }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        let currentPage = 1;
        let deleteAvailabilityId = null;

        // Load availabilities on page load
        loadAvailabilities();

        // Filter event listeners
        document.getElementById('statusFilter').addEventListener('change', function() {
          currentPage = 1;
          loadAvailabilities();
        });

        document.getElementById('subjectFilter').addEventListener('change', function() {
          currentPage = 1;
          loadAvailabilities();
        });

        document.getElementById('refreshBtn').addEventListener('click', function() {
          loadAvailabilities();
        });

        // Edit form submission
        document.getElementById('editAvailabilityForm').addEventListener('submit', function(e) {
          e.preventDefault();
          updateAvailability();
        });

        // Add event listener to clean up edit modal when closed
        const editModal = document.getElementById('editAvailabilityModal');
        if (editModal) {
          editModal.addEventListener('hidden.bs.modal', function() {
            // Hide any error alerts when modal is closed
            hideEditError();
            // Reset form
            document.getElementById('editAvailabilityForm').reset();
            // Clean up modal backdrops
            cleanupModalBackdrops();
          });
        }

        // Delete confirmation
        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
          if (deleteAvailabilityId) {
            deleteAvailability(deleteAvailabilityId);
          }
        });

        function loadAvailabilities() {
          const loadingState = document.getElementById('loadingState');
          const emptyState = document.getElementById('emptyState');
          const availabilitiesList = document.getElementById('availabilitiesList');
          const paginationContainer = document.getElementById('paginationContainer');

          // Show loading state
          loadingState.style.display = 'block';
          emptyState.style.display = 'none';
          availabilitiesList.style.display = 'none';
          paginationContainer.style.display = 'none';

          const statusFilter = document.getElementById('statusFilter').value;
          const subjectFilter = document.getElementById('subjectFilter').value;

          // Build query parameters
          const params = new URLSearchParams({
            page: currentPage,
            ...(statusFilter && { status: statusFilter }),
            ...(subjectFilter && { subject: subjectFilter })
          });

          fetch(`/tutor/scheduled-availabilities/data?${params}`, {
            method: 'GET',
            headers: {
              'Accept': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            credentials: 'same-origin'
          })
          .then(response => response.json())
          .then(data => {
            console.log('API Response:', data);
            loadingState.style.display = 'none';

            if (data.success && data.data && data.data.length > 0) {
              console.log('Success: Displaying availabilities:', data.data);
              displayAvailabilities(data.data);
              updateStatistics(data.statistics);
              updatePagination(data.pagination);
              availabilitiesList.style.display = 'block';
              if (data.pagination && data.pagination.last_page > 1) {
                paginationContainer.style.display = 'flex';
              }
            } else {
              console.log('No data found. Response details:', {
                success: data.success,
                hasData: !!data.data,
                dataLength: data.data ? data.data.length : 0,
                error: data.error,
                fullResponse: data
              });
              emptyState.style.display = 'block';
            }
          })
          .catch(error => {
            console.error('Error loading availabilities:', error);
            loadingState.style.display = 'none';
            emptyState.style.display = 'block';
          });
        }

        function displayAvailabilities(availabilities) {
          const container = document.getElementById('availabilitiesList');
          
          const html = availabilities.map(availability => {
            const startTime = new Date(`2000-01-01T${availability.start_time}`).toLocaleTimeString('en-US', {
              hour: 'numeric',
              minute: '2-digit',
              hour12: true
            });
            
            const endTime = new Date(`2000-01-01T${availability.end_time}`).toLocaleTimeString('en-US', {
              hour: 'numeric',
              minute: '2-digit',
              hour12: true
            });
            
            const sessionDate = new Date(availability.date).toLocaleDateString('en-US', {
              year: 'numeric',
              month: 'long',
              day: 'numeric',
              weekday: 'long'
            });

            const statusClass = getStatusClass(availability.status);
            const statusIcon = getStatusIcon(availability.status);

            // Handle reschedule requests specially
            if (availability.status.toLowerCase() === 'rescheduled') {
              const rescheduleData = availability.reschedule_data;
              
              // Use new date/time from database for display
              const displayDate = rescheduleData && rescheduleData.new_date ? rescheduleData.new_date : availability.date;
              const displayStartTime = rescheduleData && rescheduleData.new_start_time ? rescheduleData.new_start_time : availability.start_time;
              const displayEndTime = rescheduleData && rescheduleData.new_end_time ? rescheduleData.new_end_time : availability.end_time;
              
              // Debug logging
              console.log('Reschedule data:', rescheduleData);
              console.log('Display date:', displayDate);
              console.log('Display start time:', displayStartTime);
              console.log('Display end time:', displayEndTime);
              
              let newDate = 'Invalid Date';
              let newStartTime = 'Invalid Time';
              let newEndTime = 'Invalid Time';
              
              if (displayDate && displayDate !== 'null' && displayDate !== '') {
                const dateObj = new Date(displayDate);
                if (!isNaN(dateObj.getTime())) {
                  newDate = dateObj.toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    weekday: 'long'
                  });
                }
              }
              
              if (displayStartTime && displayStartTime !== 'null' && displayStartTime !== '') {
                const timeObj = new Date(`2000-01-01T${displayStartTime}`);
                if (!isNaN(timeObj.getTime())) {
                  newStartTime = timeObj.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                  });
                }
              }
              
              if (displayEndTime && displayEndTime !== 'null' && displayEndTime !== '') {
                const timeObj = new Date(`2000-01-01T${displayEndTime}`);
                if (!isNaN(timeObj.getTime())) {
                  newEndTime = timeObj.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                    hour12: true
                  });
                }
              }

              return `
                <div class="availability-card border-warning">
                  <div class="card-body d-flex flex-column">
                    <div class="d-flex align-items-start gap-3 mb-3">
                      <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="bi bi-arrow-clockwise text-warning fs-5"></i>
                      </div>
                      <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">${availability.subject_name} - Reschedule Request</h6>
                        <p class="text-muted small mb-2">Student: ${availability.student_name}</p>
                        <div class="d-flex align-items-center gap-2">
                          <span class="badge bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-arrow-clockwise me-1"></i>Reschedule Request
                          </span>
                        </div>
                      </div>
                    </div>
                    
                    <div class="mb-3">
                      <div class="row">
                        <div class="col-6">
                          <div class="text-muted small">Original Time:</div>
                          <div class="fw-semibold">${sessionDate}</div>
                          <div class="fw-semibold">${startTime} - ${endTime}</div>
                        </div>
                        <div class="col-6">
                          <div class="text-muted small">Requested Time:</div>
                          <div class="fw-semibold text-warning">${newDate}</div>
                          <div class="fw-semibold text-warning">${newStartTime} - ${newEndTime}</div>
                        </div>
                      </div>
                      ${availability.reschedule_reason ? `
                      <div class="mt-2">
                        <div class="text-muted small">Reason:</div>
                        <div class="small">${availability.reschedule_reason}</div>
                      </div>
                      ` : ''}
                    </div>

                    <div class="mt-auto">
                      <div class="d-flex gap-2">
                        <button class="btn btn-success btn-sm flex-grow-1" 
                                data-session-id="${availability.session_id}"
                                data-new-date="${rescheduleData && rescheduleData.new_date ? rescheduleData.new_date : ''}"
                                data-new-start-time="${rescheduleData && rescheduleData.new_start_time ? rescheduleData.new_start_time : ''}"
                                data-new-end-time="${rescheduleData && rescheduleData.new_end_time ? rescheduleData.new_end_time : ''}"
                                onclick="acceptReschedule(${availability.session_id}, '${rescheduleData && rescheduleData.new_date ? rescheduleData.new_date : ''}', '${rescheduleData && rescheduleData.new_start_time ? rescheduleData.new_start_time : ''}', '${rescheduleData && rescheduleData.new_end_time ? rescheduleData.new_end_time : ''}')">
                          <i class="bi bi-check-circle me-1"></i>Accept
                        </button>
                        <button class="btn btn-danger btn-sm" 
                                data-session-id="${availability.session_id}"
                                onclick="declineReschedule(${availability.session_id})">
                          <i class="bi bi-x-circle me-1"></i>Decline
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              `;
            }

            return `
              <div class="availability-card">
                <div class="card-body d-flex flex-column">
                  <div class="d-flex align-items-start gap-3 mb-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                      <i class="bi bi-calendar-check text-primary fs-5"></i>
                    </div>
                    <div class="flex-grow-1">
                      <h6 class="fw-bold mb-1">${availability.subject_name}</h6>
                      <p class="text-muted small mb-2">${sessionDate}</p>
                      <div class="d-flex align-items-center gap-2">
                        <span class="badge ${statusClass}">
                          <i class="bi ${statusIcon} me-1"></i>${availability.status}
                        </span>
                      </div>
                    </div>
                  </div>
                  
                  <div class="mb-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                      <i class="bi bi-clock text-muted"></i>
                      <span class="fw-semibold">${startTime} - ${endTime}</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-person text-muted"></i>
                      <span class="text-muted">${availability.student_name || 'Available for booking'}</span>
                    </div>
                  </div>

                  <div class="mt-auto">
                    ${availability.status.toLowerCase() === 'available' ? `
                    <div class="d-flex gap-2">
                      <button class="btn btn-outline-primary btn-sm flex-grow-1" onclick="editAvailability(${availability.id})">
                        <i class="bi bi-pencil me-1"></i>Edit
                      </button>
                      <button class="btn btn-outline-danger btn-sm" onclick="confirmDelete(${availability.id})">
                        <i class="bi bi-trash"></i>
                      </button>
                    </div>
                    ` : `
                    <div class="d-flex gap-2">
                      <button class="btn btn-outline-secondary btn-sm flex-grow-1" disabled>
                        <i class="bi bi-lock me-1"></i>Cannot Edit
                      </button>
                      <button class="btn btn-outline-secondary btn-sm" disabled>
                        <i class="bi bi-lock"></i>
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
            case 'available': return 'bg-success bg-opacity-10 text-success';
            case 'booked': return 'bg-warning bg-opacity-10 text-warning';
            case 'missed': return 'bg-danger bg-opacity-10 text-danger';
            case 'cancelled': return 'bg-danger bg-opacity-10 text-danger';
            case 'rescheduled': return 'bg-warning bg-opacity-10 text-warning';
            case 'completed': return 'bg-info bg-opacity-10 text-info';
            default: return 'bg-secondary bg-opacity-10 text-secondary';
          }
        }

        function getStatusIcon(status) {
          switch (status.toLowerCase()) {
            case 'available': return 'bi-check-circle';
            case 'booked': return 'bi-person-check';
            case 'missed': return 'bi-exclamation-triangle';
            case 'cancelled': return 'bi-x-circle';
            case 'rescheduled': return 'bi-arrow-clockwise';
            case 'completed': return 'bi-check2-square';
            default: return 'bi-question-circle';
          }
        }

        function updateStatistics(stats) {
          document.getElementById('availableCount').textContent = stats.available || 0;
          document.getElementById('bookedCount').textContent = stats.booked || 0;
          document.getElementById('missedCount').textContent = stats.missed || 0;
          document.getElementById('completedCount').textContent = stats.completed || 0;
          document.getElementById('rescheduledCount').textContent = stats.rescheduled || 0;
          document.getElementById('canceledCount').textContent = stats.canceled || 0;
        }

        function updatePagination(pagination) {
          const container = document.getElementById('paginationList');
          if (!pagination || pagination.last_page <= 1) {
            container.innerHTML = '';
            return;
          }

          let html = '';

          // Previous button
          html += `
            <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
              <a class="page-link" href="#" onclick="changePage(${pagination.current_page - 1}); return false;">
                <i class="bi bi-chevron-left"></i>
              </a>
            </li>
          `;

          // Page numbers
          for (let i = 1; i <= pagination.last_page; i++) {
            if (i === 1 || i === pagination.last_page || (i >= pagination.current_page - 2 && i <= pagination.current_page + 2)) {
              html += `
                <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                  <a class="page-link" href="#" onclick="changePage(${i}); return false;">${i}</a>
                </li>
              `;
            } else if (i === pagination.current_page - 3 || i === pagination.current_page + 3) {
              html += '<li class="page-item disabled"><span class="page-link">...</span></li>';
            }
          }

          // Next button
          html += `
            <li class="page-item ${pagination.current_page === pagination.last_page ? 'disabled' : ''}">
              <a class="page-link" href="#" onclick="changePage(${pagination.current_page + 1}); return false;">
                <i class="bi bi-chevron-right"></i>
              </a>
            </li>
          `;

          container.innerHTML = html;
        }

        window.changePage = function(page) {
          currentPage = page;
          loadAvailabilities();
        };

        window.editAvailability = function(id) {
          console.log('editAvailability called with ID:', id);
          // Hide any previous error alerts
          hideEditError();
          // Load availability data and show edit modal
          fetch(`/tutor/scheduled-availabilities/${id}`, {
            method: 'GET',
            headers: {
              'Accept': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              const availability = data.data;
              document.getElementById('editAvailabilityId').value = availability.id;
              document.getElementById('editDate').value = availability.date;
              
              // Set subject name (readonly) and store subject_id
              document.getElementById('editSubject').value = availability.subject_name || 'Unknown Subject';
              document.getElementById('editSubject').setAttribute('data-subject-id', availability.subject_id);
              
              // Initialize time validation first
              initializeEditTimeValidation();
              
              // Set the selected values after options are generated
              setTimeout(() => {
                document.getElementById('editStartTime').value = availability.start_time;
                document.getElementById('editEndTime').value = availability.end_time;
              }, 100);
              
              new bootstrap.Modal(document.getElementById('editAvailabilityModal')).show();
            }
          })
          .catch(error => {
            console.error('Error loading availability:', error);
            console.error('Error details:', {
              message: error.message,
              stack: error.stack,
              response: error.response
            });
            showEditError('Error loading availability data: ' + error.message);
          });
        };

        window.confirmDelete = function(id) {
          deleteAvailabilityId = id;
          new bootstrap.Modal(document.getElementById('deleteModal')).show();
        };

        // Time validation functions for edit modal
        function initializeEditTimeValidation() {
          const startTimeSelect = document.getElementById('editStartTime');
          const endTimeSelect = document.getElementById('editEndTime');
          
          // Clear existing event listeners
          startTimeSelect.removeEventListener('change', handleEditStartTimeChange);
          endTimeSelect.removeEventListener('change', handleEditEndTimeChange);
          
          // Add event listeners
          startTimeSelect.addEventListener('change', handleEditStartTimeChange);
          endTimeSelect.addEventListener('change', handleEditEndTimeChange);
          
          // Initialize start time options
          generateEditStartTimeOptions();
          
          // Initialize end time options
          updateEditEndTimeOptions();
        }
        
        function handleEditStartTimeChange() {
          updateEditEndTimeOptions();
          validateEditTimeRange();
        }
        
        function handleEditEndTimeChange() {
          validateEditTimeRange();
        }
        
        function generateEditStartTimeOptions() {
          const startTimeSelect = document.getElementById('editStartTime');
          
          // Generate start time options (8:00 AM to 5:30 PM)
          const startTimes = [];
          for (let h = 8; h <= 17; h++) {
            if (h === 17) {
              startTimes.push('17:30');
            } else {
              startTimes.push(`${h.toString().padStart(2, '0')}:00`);
              startTimes.push(`${h.toString().padStart(2, '0')}:30`);
            }
          }
          
          // Update start time select
          startTimeSelect.innerHTML = '<option value="">Select start time</option>';
          startTimes.forEach(time => {
            const option = document.createElement('option');
            option.value = time;
            
            // Format time for display
            const timeObj = new Date(`2000-01-01T${time}:00`);
            const displayTime = timeObj.toLocaleTimeString('en-US', {
              hour: 'numeric',
              minute: '2-digit',
              hour12: true
            });
            
            option.textContent = `${time} (${displayTime})`;
            startTimeSelect.appendChild(option);
          });
        }
        
        function updateEditEndTimeOptions() {
          const startTime = document.getElementById('editStartTime').value;
          const endTimeSelect = document.getElementById('editEndTime');
          
          if (!startTime) {
            endTimeSelect.innerHTML = '<option value="">Select end time first</option>';
            return;
          }
          
          // Generate end time options (8:30 AM to 6:00 PM)
          const endTimes = [];
          for (let h = 8; h <= 18; h++) {
            if (h === 8) {
              endTimes.push('08:30');
            } else if (h === 18) {
              endTimes.push('18:00');
            } else {
              endTimes.push(`${h.toString().padStart(2, '0')}:00`);
              endTimes.push(`${h.toString().padStart(2, '0')}:30`);
            }
          }
          
          // Filter out times that are before or equal to start time
          const validEndTimes = endTimes.filter(time => {
            const [startH, startM] = startTime.split(':').map(Number);
            const [endH, endM] = time.split(':').map(Number);
            const startMinutes = startH * 60 + startM;
            const endMinutes = endH * 60 + endM;
            return endMinutes > startMinutes;
          });
          
          // Update end time select
          endTimeSelect.innerHTML = '<option value="">Select end time</option>';
          validEndTimes.forEach(time => {
            const option = document.createElement('option');
            option.value = time;
            
            // Format time for display
            const timeObj = new Date(`2000-01-01T${time}:00`);
            const displayTime = timeObj.toLocaleTimeString('en-US', {
              hour: 'numeric',
              minute: '2-digit',
              hour12: true
            });
            
            option.textContent = `${time} (${displayTime})`;
            endTimeSelect.appendChild(option);
          });
        }
        
        function validateEditTimeRange() {
          const startTime = document.getElementById('editStartTime').value;
          const endTime = document.getElementById('editEndTime').value;
          const date = document.getElementById('editDate').value;
          
          if (!startTime || !endTime || !date) return;
          
          // Check time range (8:00 AM to 6:00 PM)
          const startHour = parseInt(startTime.split(':')[0]);
          const endHour = parseInt(endTime.split(':')[0]);
          const startMinute = parseInt(startTime.split(':')[1]);
          const endMinute = parseInt(endTime.split(':')[1]);
          
          // Validate start time (8:00 AM to 5:30 PM)
          if (startHour < 8 || (startHour === 17 && startMinute > 30) || startHour > 17) {
            showEditTimeError('Start time must be between 8:00 AM and 5:30 PM');
            return false;
          }
          
          // Validate end time (8:30 AM to 6:00 PM)
          if (endHour < 8 || (endHour === 8 && endMinute < 30) || endHour > 18) {
            showEditTimeError('End time must be between 8:30 AM and 6:00 PM');
            return false;
          }
          
          // Validate duration (minimum 30 minutes)
          const startMinutes = startHour * 60 + startMinute;
          const endMinutes = endHour * 60 + endMinute;
          const duration = endMinutes - startMinutes;
          
          if (duration < 30) {
            showEditTimeError('Session duration must be at least 30 minutes');
            return false;
          }
          
          // Check if it's a past time for today
          const today = new Date().toISOString().split('T')[0];
          if (date === today) {
            const now = new Date();
            const currentTime = `${now.getHours().toString().padStart(2, '0')}:${now.getMinutes().toString().padStart(2, '0')}`;
            
            if (startTime <= currentTime) {
              showEditTimeError('Cannot select a time slot that has already passed');
              return false;
            }
          }
          
          clearEditTimeError();
          return true;
        }
        
        function showEditTimeError(message) {
          clearEditTimeError();
          
          const errorDiv = document.createElement('div');
          errorDiv.id = 'editTimeError';
          errorDiv.className = 'alert alert-warning alert-dismissible fade show mt-2';
          errorDiv.innerHTML = `
            <i class="bi bi-exclamation-triangle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          `;
          
          // Insert after the time inputs
          const timeRow = document.querySelector('#editAvailabilityModal .row');
          timeRow.appendChild(errorDiv);
        }
        
        function clearEditTimeError() {
          const existingError = document.getElementById('editTimeError');
          if (existingError) {
            existingError.remove();
          }
        }
        
        function updateAvailability() {
          // Hide any previous error alerts
          hideEditError();
          
          // Validate time range before submitting
          if (!validateEditTimeRange()) {
            return;
          }
          
          const id = document.getElementById('editAvailabilityId').value;
          const date = document.getElementById('editDate').value;
          const startTime = document.getElementById('editStartTime').value;
          const endTime = document.getElementById('editEndTime').value;
          const subjectId = document.getElementById('editSubject').getAttribute('data-subject-id') || document.getElementById('editAvailabilityId').getAttribute('data-subject-id');
          
          // Convert to JSON for better handling
          const data = {
            date: date,
            start_time: startTime,
            end_time: endTime,
            subject_id: subjectId
          };
          
          console.log('Sending data:', data);

          fetch(`/tutor/scheduled-availabilities/${id}`, {
            method: 'PUT',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Accept': 'application/json',
              'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              // Close the edit modal first
              const editModal = bootstrap.Modal.getInstance(document.getElementById('editAvailabilityModal'));
              if (editModal) {
                editModal.hide();
              }
              
              // Reload availabilities
              loadAvailabilities();
              
              // Show success modal after a short delay to ensure edit modal is fully closed
              setTimeout(() => {
                showSuccessModal('Availability updated successfully!');
              }, 300);
            } else {
              showEditError(data.message || 'Unknown error occurred while updating availability');
            }
          })
          .catch(error => {
            console.error('Error updating availability:', error);
            showEditError('Network error occurred while updating availability');
          });
        }

        function showSuccessModal(message) {
          // Clean up any existing modal backdrops first
          cleanupModalBackdrops();
          
          // Set the success message
          document.getElementById('editSuccessMessage').textContent = message;
          // Show success modal
          const successModal = new bootstrap.Modal(document.getElementById('editSuccessModal'));
          successModal.show();
          
          // Add event listener to ensure proper cleanup when success modal is closed
          const successModalElement = document.getElementById('editSuccessModal');
          if (successModalElement) {
            successModalElement.addEventListener('hidden.bs.modal', function() {
              // Clean up modal backdrops and ensure interface is clickable
              cleanupModalBackdrops();
            });
          }
        }

        function showErrorModal(message) {
          // Set the error message
          document.getElementById('editErrorMessage').textContent = message;
          // Show error modal
          const errorModal = new bootstrap.Modal(document.getElementById('editErrorModal'));
          errorModal.show();
        }

        function showEditError(message) {
          // Set the error message
          document.getElementById('editErrorText').textContent = message;
          // Show the error alert
          document.getElementById('editErrorAlert').classList.remove('d-none');
          // Scroll to the top of the modal to show the error
          document.getElementById('editErrorAlert').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function hideEditError() {
          // Hide the error alert
          document.getElementById('editErrorAlert').classList.add('d-none');
        }

        function cleanupModalBackdrops() {
          // Remove any lingering modal backdrops
          const backdrops = document.querySelectorAll('.modal-backdrop');
          backdrops.forEach(backdrop => backdrop.remove());
          
          // Ensure body classes are reset
          document.body.classList.remove('modal-open');
          document.body.style.paddingRight = '';
          document.body.style.overflow = '';
          document.body.style.pointerEvents = 'auto';
        }

        function deleteAvailability(id) {
          fetch(`/tutor/scheduled-availabilities/${id}`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
              loadAvailabilities();
              showSuccessModal('Availability deleted successfully!');
            } else {
              showErrorModal(data.message || data.error || 'Unknown error occurred while deleting availability');
            }
          })
          .catch(error => {
            console.error('Error deleting availability:', error);
            showErrorModal('Network error occurred while deleting availability');
          });
        }

        // Store reschedule data for modal
        let currentRescheduleData = null;

        // Accept reschedule request
        window.acceptReschedule = function(sessionId, newDate, newStartTime, newEndTime) {
          // Store the reschedule data
          currentRescheduleData = {
            sessionId: sessionId,
            newDate: newDate,
            newStartTime: newStartTime,
            newEndTime: newEndTime
          };
          
          // For now, let's use default values and show the modal
          // We can improve the data extraction later
          const studentName = 'Student Name'; // We'll get this from the backend later
          const subjectName = 'Subject Name'; // We'll get this from the backend later
          const originalDate = 'Original Date'; // We'll get this from the backend later
          const originalTime = 'Original Time'; // We'll get this from the backend later
          const reason = 'Reschedule Reason'; // We'll get this from the backend later
          
          // Populate modal with data
          document.getElementById('originalDate').textContent = originalDate;
          document.getElementById('originalTime').textContent = originalTime;
          document.getElementById('newDate').textContent = new Date(newDate).toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
          });
          document.getElementById('newTime').textContent = `${newStartTime} - ${newEndTime}`;
          document.getElementById('studentName').textContent = studentName;
          document.getElementById('subjectName').textContent = subjectName;
          document.getElementById('rescheduleReason').textContent = reason;
          
          // Show the modal
          const modal = new bootstrap.Modal(document.getElementById('rescheduleConfirmModal'));
          modal.show();
        };

        // Handle confirm button click
        document.getElementById('confirmAcceptBtn').addEventListener('click', function() {
          if (currentRescheduleData) {
            // Close the modal first
            const modal = bootstrap.Modal.getInstance(document.getElementById('rescheduleConfirmModal'));
            modal.hide();
            
            fetch('/tutor/reschedule/accept', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              },
              body: JSON.stringify({
                session_id: currentRescheduleData.sessionId,
                new_date: currentRescheduleData.newDate,
                new_start_time: currentRescheduleData.newStartTime,
                new_end_time: currentRescheduleData.newEndTime
              })
            })
            .then(response => response.json())
            .then(data => {
              if (data.success) {
                // Show success message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
                alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                alertDiv.innerHTML = `
                  <i class="bi bi-check-circle me-2"></i>
                  ${data.message}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alertDiv);
                
                // Auto remove alert after 3 seconds
                setTimeout(() => {
                  if (alertDiv.parentNode) {
                    alertDiv.remove();
                  }
                }, 3000);
                
                // Reload availabilities
                loadAvailabilities();
              } else {
                // Show error message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed';
                alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                alertDiv.innerHTML = `
                  <i class="bi bi-exclamation-triangle me-2"></i>
                  ${data.message || 'Unknown error'}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alertDiv);
                
                // Auto remove alert after 5 seconds
                setTimeout(() => {
                  if (alertDiv.parentNode) {
                    alertDiv.remove();
                  }
                }, 5000);
                
                // Reload availabilities if auto-declined
                if (data.auto_declined) {
                  loadAvailabilities();
                }
              }
            })
            .catch(error => {
              console.error('Error accepting reschedule:', error);
              alert('Error accepting reschedule request');
            });
            
            // Clear the stored data
            currentRescheduleData = null;
          }
        });

        // Store decline data for modal
        let currentDeclineData = null;

        // Decline reschedule request
        window.declineReschedule = function(sessionId) {
          // Store the decline data
          currentDeclineData = {
            sessionId: sessionId
          };
          
          // For now, let's use default values and show the modal
          // We can improve the data extraction later
          const studentName = 'Student Name'; // We'll get this from the backend later
          const subjectName = 'Subject Name'; // We'll get this from the backend later
          const originalDate = 'Original Date'; // We'll get this from the backend later
          const originalTime = 'Original Time'; // We'll get this from the backend later
          const requestedDate = 'Requested Date'; // We'll get this from the backend later
          const requestedTime = 'Requested Time'; // We'll get this from the backend later
          const reason = 'Reschedule Reason'; // We'll get this from the backend later
          
          // Populate modal with data
          document.getElementById('declineStudentName').textContent = studentName;
          document.getElementById('declineSubjectName').textContent = subjectName;
          document.getElementById('declineOriginalDate').textContent = originalDate;
          document.getElementById('declineOriginalTime').textContent = originalTime;
          document.getElementById('declineNewDate').textContent = requestedDate;
          document.getElementById('declineNewTime').textContent = requestedTime;
          document.getElementById('declineReason').textContent = reason;
          
          // Show the modal
          const modal = new bootstrap.Modal(document.getElementById('rescheduleDeclineModal'));
          modal.show();
        };

        // Handle decline confirm button click
        document.getElementById('confirmDeclineBtn').addEventListener('click', function() {
          if (currentDeclineData) {
            // Close the modal first
            const modal = bootstrap.Modal.getInstance(document.getElementById('rescheduleDeclineModal'));
            modal.hide();
            
            fetch('/tutor/reschedule/decline', {
              method: 'POST',
              headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
              },
              body: JSON.stringify({
                session_id: currentDeclineData.sessionId
              })
            })
            .then(response => response.json())
            .then(data => {
              if (data.success) {
                // Show success message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
                alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                alertDiv.innerHTML = `
                  <i class="bi bi-check-circle me-2"></i>
                  ${data.message}
                  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                document.body.appendChild(alertDiv);
                
                // Auto remove alert after 3 seconds
                setTimeout(() => {
                  if (alertDiv.parentNode) {
                    alertDiv.remove();
                  }
                }, 3000);
                
                // Reload availabilities
                loadAvailabilities();
              } else {
                // Show error message
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed';
                alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                alertDiv.innerHTML = `
                  <i class="bi bi-exclamation-triangle me-2"></i>
                  ${data.message || 'Unknown error'}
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
              console.error('Error declining reschedule:', error);
              alert('Error declining reschedule request');
            });
            
            // Clear the stored data
            currentDeclineData = null;
          }
        });
      });
    </script>

    <!-- Reschedule Confirmation Modal -->
    <div class="modal fade" id="rescheduleConfirmModal" tabindex="-1" aria-labelledby="rescheduleConfirmModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="rescheduleConfirmModalLabel">
              <i class="bi bi-question-circle text-warning me-2"></i>
              Confirm Reschedule Acceptance
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-info">
              <i class="bi bi-info-circle me-2"></i>
              You are about to accept a reschedule request. This will update the session to the new date and time.
            </div>
            <div class="row">
              <div class="col-md-6">
                <h6 class="text-muted">Original Schedule:</h6>
                <p class="mb-1" id="originalDate"></p>
                <p class="mb-1" id="originalTime"></p>
              </div>
              <div class="col-md-6">
                <h6 class="text-success">New Schedule:</h6>
                <p class="mb-1" id="newDate"></p>
                <p class="mb-1" id="newTime"></p>
              </div>
            </div>
            <div class="mt-3">
              <h6 class="text-muted">Student:</h6>
              <p class="mb-1" id="studentName"></p>
            </div>
            <div class="mt-3">
              <h6 class="text-muted">Subject:</h6>
              <p class="mb-1" id="subjectName"></p>
            </div>
            <div class="mt-3">
              <h6 class="text-muted">Reason:</h6>
              <p class="mb-1" id="rescheduleReason"></p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              <i class="bi bi-x-circle me-1"></i>Cancel
            </button>
            <button type="button" class="btn btn-success" id="confirmAcceptBtn">
              <i class="bi bi-check-circle me-1"></i>Accept Reschedule
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Reschedule Decline Modal -->
    <div class="modal fade" id="rescheduleDeclineModal" tabindex="-1" aria-labelledby="rescheduleDeclineModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="rescheduleDeclineModalLabel">
              <i class="bi bi-exclamation-triangle text-danger me-2"></i>
              Confirm Reschedule Decline
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-warning">
              <i class="bi bi-exclamation-triangle me-2"></i>
              You are about to decline a reschedule request. This will cancel the session and notify the student.
            </div>
            <div class="mt-3">
              <h6 class="text-muted">Student:</h6>
              <p class="mb-1" id="declineStudentName"></p>
            </div>
            <div class="mt-3">
              <h6 class="text-muted">Subject:</h6>
              <p class="mb-1" id="declineSubjectName"></p>
            </div>
            <div class="mt-3">
              <h6 class="text-muted">Original Schedule:</h6>
              <p class="mb-1" id="declineOriginalDate"></p>
              <p class="mb-1" id="declineOriginalTime"></p>
            </div>
            <div class="mt-3">
              <h6 class="text-muted">Requested Schedule:</h6>
              <p class="mb-1" id="declineNewDate"></p>
              <p class="mb-1" id="declineNewTime"></p>
            </div>
            <div class="mt-3">
              <h6 class="text-muted">Reason:</h6>
              <p class="mb-1" id="declineReason"></p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              <i class="bi bi-x-circle me-1"></i>Cancel
            </button>
            <button type="button" class="btn btn-danger" id="confirmDeclineBtn">
              <i class="bi bi-x-circle me-1"></i>Decline Reschedule
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Success Modal -->
    <div class="modal fade" id="editSuccessModal" tabindex="-1" aria-labelledby="editSuccessModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-body text-center py-4">
            <div class="mb-3">
              <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            </div>
            <h5 class="modal-title mb-3" id="editSuccessModalLabel">Success!</h5>
            <p class="text-muted mb-4" id="editSuccessMessage">Your availability has been updated and is now visible to students.</p>
            <button type="button" class="btn btn-success" data-bs-dismiss="modal">Continue</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Edit Error Modal -->
    <div class="modal fade" id="editErrorModal" tabindex="-1" aria-labelledby="editErrorModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-body text-center py-4">
            <div class="mb-3">
              <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 4rem;"></i>
            </div>
            <h5 class="modal-title mb-3" id="editErrorModalLabel">Error Updating Availability</h5>
            <p class="text-muted mb-4" id="editErrorMessage">An error occurred while updating your availability.</p>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
