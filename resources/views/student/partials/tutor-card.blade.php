<!-- Tutor Card Template -->
<div class="col-12 mb-4">
  <div class="card tutor-card shadow-sm border-0" style="border-left: 4px solid var(--primary-color) !important;">
    <div class="card-body">
      <div class="row align-items-center">
        <div class="col-md-8">
          <div class="d-flex align-items-center mb-3">
            <div class="avatar-lg rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
              <i class="bi bi-person-fill fs-5"></i>
            </div>
            <div>
              <h6 class="card-title mb-1 fw-bold tutor-name">Tutor Name</h6>
              <small class="text-muted">Tutor</small>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-8">
              <div class="availability-info">
                <h6 class="mb-2">
                  <i class="bi bi-calendar-event me-2"></i>Available Times
                </h6>
                <div class="time-slot-selector" style="display: none;">
                  <div class="mb-3">
                    <label class="form-label small text-muted">Select Time Slot:</label>
                    <select class="form-select form-select-sm time-select">
                      <!-- Time options will be populated by JavaScript -->
                    </select>
                  </div>
                </div>
                <div class="selected-time-display">
                  <div class="d-flex flex-column gap-2">
                    <div class="d-flex align-items-center">
                      <i class="bi bi-calendar-date me-2"></i>
                      <span class="fw-bold selected-date">Date</span>
                    </div>
                    <div class="d-flex align-items-center">
                      <i class="bi bi-clock me-2"></i>
                      <span class="fw-bold selected-time">Time</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="tutor-status">
                <h6 class="mb-2">
                  <i class="bi bi-info-circle me-2"></i>Status
                </h6>
                <div class="d-flex flex-column gap-2">
                  <div class="status-badge">
                    <i class="bi bi-check-circle me-2"></i>
                    <span class="fw-medium availability-status">Available</span>
                  </div>
                  <div class="contact-info">
                    <small class="text-muted">
                      <i class="bi bi-person-check me-1"></i>
                      Verified Tutor
                    </small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-md-4 text-md-end">
          <div class="d-grid gap-2">
            <button class="btn btn-primary btn-lg book-session-btn">
              <i class="bi bi-calendar-check me-2"></i>Book Session
            </button>
            <button class="btn btn-outline-secondary view-profile-btn">
              <i class="bi bi-person-lines-fill me-1"></i>View Profile
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
