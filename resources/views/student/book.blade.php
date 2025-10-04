<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Book a Session</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/student.css') }}" />
    <style>
      /* Custom scrollbar for tutor results */
      #peerResultsContainer::-webkit-scrollbar {
        width: 8px;
      }
      
      #peerResultsContainer::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
      }
      
      #peerResultsContainer::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
      }
      
      #peerResultsContainer::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
      }
      
      /* Ensure proper spacing for tutor cards */
      .tutor-card {
        margin-bottom: 1rem;
      }
      
      /* Fixed footer positioning */
      .card-footer {
        position: sticky;
        bottom: 0;
        background: white;
        border-top: 1px solid #dee2e6;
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
          <div class="book-session-container">
            <!-- Page Header -->
            <div class="page-header">
              <h4>Book a Session</h4>
              <div class="progress-container">
              <div class="progress-indicator">
                <div class="step-number active" data-step="1">1</div>
                <div class="step-number" data-step="2">2</div>
                <div class="step-number" data-step="3">3</div>
              </div>
              </div>
            </div>

            <!-- Subject Selection Section -->
            <div class="row g-3">
              <div class="col-12">
                <div class="card book-session-card h-100" style="overflow: visible;">
                  <div class="card-body" style="overflow: visible;">
                    <div class="subject-selection">
                      <div class="mb-3 card-title">What do you want to learn today?</div>
                      <div class="mb-3">
                        <label for="subjectSelect" class="form-label">Select a subject:</label>
                        
                        <!-- Custom Dropdown Container -->
                        <div class="custom-dropdown" id="customDropdown">
                          <div class="custom-dropdown-trigger" id="dropdownTrigger">
                            <span class="dropdown-text">Choose a subject...</span>
                            <i class="bi bi-chevron-down dropdown-arrow"></i>
                          </div>
                          <div class="custom-dropdown-menu" id="dropdownMenu">
                            <div class="dropdown-search">
                              <input type="text" placeholder="Search subjects..." id="dropdownSearch">
                            </div>
                            <div class="dropdown-options" id="dropdownOptions">
                              <!-- Options will be populated by JavaScript -->
                            </div>
                          </div>
                        </div>
                        <!-- Hidden select for form submission -->
                        <select class="form-select" id="subjectSelect" name="subject" style="display: none !important; visibility: hidden !important; position: absolute !important; left: -9999px !important;">
                              <option value="" selected disabled>Choose a subject...</option>
                              <optgroup label="1. Functions and Their Graphs">
                                <option value="" disabled class="unit-header">Unit 1.1: Introduction to Functions</option>
                                <option value="Definition of a Function" class="subtopic-option">Definition of a Function</option>
                                <option value="Domain and range" class="subtopic-option">Domain and range</option>
                                <option value="Function notation" class="subtopic-option">Function notation</option>
                                
                                <option value="" disabled class="unit-header">Unit 1.2: Graphical Representations</option>
                                <option value="Plotting functions" class="subtopic-option">Plotting functions</option>
                                <option value="Intercepts (x- and y-)" class="subtopic-option">Intercepts (x- and y-)</option>
                                <option value="Symmetry (even, odd functions)" class="subtopic-option">Symmetry (even, odd functions)</option>
                                
                                <option value="" disabled class="unit-header">Unit 1.3: Transformations of Functions</option>
                                <option value="Vertical and horizontal shifts" class="subtopic-option">Vertical and horizontal shifts</option>
                                <option value="Stretching and compressing" class="subtopic-option">Stretching and compressing</option>
                                <option value="Reflections" class="subtopic-option">Reflections</option>
                                
                                <option value="" disabled class="unit-header">Unit 1.4: Asymptotes and Behavior</option>
                                <option value="Vertical asymptotes" class="subtopic-option">Vertical asymptotes</option>
                                <option value="Horizontal/oblique asymptotes" class="subtopic-option">Horizontal/oblique asymptotes</option>
                                <option value="End behavior of functions" class="subtopic-option">End behavior of functions</option>
                              </optgroup>
                            
                              <optgroup label="2. Rational, Exponential, and Logarithmic Functions">
                                  <option value="" disabled class="unit-header">Unit 2.1: Rational Functions</option>
                                  <option value="Zeros and asymptotes" class="subtopic-option">Zeros and asymptotes</option>
                                  <option value="Graphing rational functions" class="subtopic-option">Graphing rational functions</option>
                                  <option value="Applications in real-world problems" class="subtopic-option">Applications in real-world problems</option>
                                  
                                  <option value="" disabled class="unit-header">Unit 2.2: Exponential Functions</option>
                                  <option value="Properties and graphs" class="subtopic-option">Properties and graphs</option>
                                  <option value="Exponential growth and decay" class="subtopic-option">Exponential growth and decay</option>
                                  <option value="Compound interest applications" class="subtopic-option">Compound interest applications</option>
                                  
                                  <option value="" disabled class="unit-header">Unit 2.3: Logarithmic Functions</option>
                                  <option value="Properties of logarithms" class="subtopic-option">Properties of logarithms</option>
                                  <option value="Change of base formula" class="subtopic-option">Change of base formula</option>
                                  <option value="Graphs of logarithmic functions" class="subtopic-option">Graphs of logarithmic functions</option>
                                  
                                  <option value="" disabled class="unit-header">Unit 2.4: Solving Equations</option>
                                  <option value="Exponential equations" class="subtopic-option">Exponential equations</option>
                                  <option value="Logarithmic equations" class="subtopic-option">Logarithmic equations</option>
                                  <option value="Applications in finance and science" class="subtopic-option">Applications in finance and science</option>
                              </optgroup>

                              <optgroup label="3. Basic Business Mathematics">
                                  <option value="" disabled class="unit-header">Unit 3.1: Fundamentals</option>
                                  <option value="Ratios, proportions, percentages" class="subtopic-option">Ratios, proportions, percentages</option>
                                  <option value="Profit, loss, and discounts" class="subtopic-option">Profit, loss, and discounts</option>
                                  
                                  <option value="" disabled class="unit-header">Unit 3.2: Simple Interest</option>
                                  <option value="Formula and applications" class="subtopic-option">Formula and applications</option>
                                  <option value="Ordinary vs. exact interest" class="subtopic-option">Ordinary vs. exact interest</option>
                                  
                                  <option value="" disabled class="unit-header">Unit 3.3: Compound Interest</option>
                                  <option value="Compounding frequency" class="subtopic-option">Compounding frequency</option>
                                  <option value="Effective rate of interest" class="subtopic-option">Effective rate of interest</option>
                                  
                                  <option value="" disabled class="unit-header">Unit 3.4: Annuities</option>
                                  <option value="Future value of annuities" class="subtopic-option">Future value of annuities</option>
                                  <option value="Present value of annuities" class="subtopic-option">Present value of annuities</option>
                                  
                                  <option value="" disabled class="unit-header">Unit 3.5: Consumer Loans & Amortization</option>
                                  <option value="Installment buying" class="subtopic-option">Installment buying</option>
                                  <option value="Loan schedules" class="subtopic-option">Loan schedules</option>
                                  <option value="Credit card computations" class="subtopic-option">Credit card computations</option>
                              </optgroup>

                              <optgroup label="4. Logic">
                                <option value="" disabled class="unit-header">Unit 4.1: Statements and Truth Values</option>
                                <option value="Propositions" class="subtopic-option">Propositions</option>
                                <option value="Negation, conjunction, disjunction" class="subtopic-option">Negation, conjunction, disjunction</option>
                                
                                <option value="" disabled class="unit-header">Unit 4.2: Logical Connectives</option>
                                <option value="Conditional (if–then)" class="subtopic-option">Conditional (if–then)</option>
                                <option value="Biconditional (if and only if)" class="subtopic-option">Biconditional (if and only if)</option>
                                
                                <option value="" disabled class="unit-header">Unit 4.3: Truth Tables</option>
                                <option value="Constructing truth tables" class="subtopic-option">Constructing truth tables</option>
                                <option value="Testing logical equivalence" class="subtopic-option">Testing logical equivalence</option>
                                
                                <option value="" disabled class="unit-header">Unit 4.4: Arguments and Inference</option>
                                <option value="Valid vs. invalid arguments" class="subtopic-option">Valid vs. invalid arguments</option>
                                <option value="Rules of inference" class="subtopic-option">Rules of inference</option>
                                
                                <option value="" disabled class="unit-header">Unit 4.5: Applications</option>
                                <option value="Problem-solving with logic" class="subtopic-option">Problem-solving with logic</option>
                                <option value="Real-life examples of deductive reasoning" class="subtopic-option">Real-life examples of deductive reasoning</option>
                              </optgroup>

                              <optgroup label="5. Methods of Proof and Disproof">
                                <option value="" disabled class="unit-header">Unit 5.1: Direct Proofs</option>
                                <option value="Basic structure of proof" class="subtopic-option">Basic structure of proof</option>
                                <option value="Examples with algebra and number theory" class="subtopic-option">Examples with algebra and number theory</option>
                                
                                <option value="" disabled class="unit-header">Unit 5.2: Indirect Proofs</option>
                                <option value="Proof by contrapositive" class="subtopic-option">Proof by contrapositive</option>
                                <option value="Proof by contradiction" class="subtopic-option">Proof by contradiction</option>
                                
                                <option value="" disabled class="unit-header">Unit 5.3: Proof by Induction</option>
                                <option value="Principle of mathematical induction" class="subtopic-option">Principle of mathematical induction</option>
                                <option value="Applications in sequences and inequalities" class="subtopic-option">Applications in sequences and inequalities</option>
                                
                                <option value="" disabled class="unit-header">Unit 5.4: Disproofs</option>
                                <option value="Counterexamples" class="subtopic-option">Counterexamples</option>
                                <option value="Common mistakes in proofs" class="subtopic-option">Common mistakes in proofs</option>
                                
                                <option value="" disabled class="unit-header">Unit 5.5: Constructing Mathematical Arguments</option>
                                <option value="Clarity and rigor in proofs" class="subtopic-option">Clarity and rigor in proofs</option>
                                <option value="Connecting proofs with real-world problems" class="subtopic-option">Connecting proofs with real-world problems</option>
                              </optgroup>
                            </select>
                      </div>
                      <button type="button" class="btn btn-dark find-peers-btn" id="findPeersBtn" disabled>Find matching peers</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>


            <!-- Peer Found Section (Step 2) -->
            <div class="row g-3 mt-4" id="peerFoundSection" style="display: none !important;">
              <div class="col-12">
                <div class="card book-session-card h-100 d-flex flex-column">
                  <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                      <h4 class="card-title mb-0" id="peerFoundTitle">
                        Available Tutors
                      </h4>
                      <small class="text-muted" id="tutorCount">Found 0 matching tutors</small>
                    </div>
                    
                    <!-- Scrollable Results Container -->
                    <div id="peerResultsContainer" class="flex-grow-1" style="max-height: 400px; overflow-y: auto; overflow-x: hidden;">
                      <!-- Results will be populated by JavaScript -->
                      <div class="text-center py-5" id="noResultsMessage" style="display: none;">
                        <i class="bi bi-search text-muted" style="font-size: 48px;"></i>
                        <h5 class="mt-3 text-muted">No matching tutors found</h5>
                        <p class="text-muted">Try a different subject or retake the assessment to find better matches.</p>
                        <button class="btn btn-outline-primary" onclick="location.reload()">
                          <i class="bi bi-arrow-clockwise me-1"></i>Try Again
                        </button>
                      </div>
                    </div>

                    <!-- Hidden template for tutor cards -->
                    <template id="tutorCardTemplate">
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
                                  <button type="button" class="btn btn-primary btn-lg book-session-btn">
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
                    </template>
                  </div>

                  <!-- Navigation Buttons -->
                  <div class="card-footer">
                    <div class="d-flex justify-content-between">
                      <button class="btn btn-outline-secondary" id="backToSubjectBtn">
                        <i class="bi bi-arrow-left me-1"></i>Back
                      </button>
                      <form action="{{ url('student/book/session') }}" method="POST" id="scheduleSessionForm">
                        @csrf
                        <button type="submit" class="btn btn-dark" id="scheduleSessionBtn" disabled>
                          Schedule Session
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Schedule Confirmed Section (Step 3) -->
            <div class="row g-3 mt-4" id="scheduleConfirmedSection" style="display: none !important;">
              <div class="col-12">
                <div class="card book-session-card h-100">
                  <div class="card-body schedule-confirmed">
                    <h4>Schedule Confirmed!</h4>
                    
                    <p>
                      Your schedule has been successfully confirmed. You may now check the Sessions tab to view the details of your upcoming session.
                    </p>
                    
                    <!-- Selected Peer Card -->
                    <div class="card selected-peer-card">
                      <div class="card-body">
                        <div class="d-flex align-items-center">
                          <!-- Avatar -->
                          <div class="avatar-placeholder me-3">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                              <i class="bi bi-person-fill text-muted" style="font-size: 20px;"></i>
                            </div>
                          </div>
                          
                          <!-- Peer Name -->
                          <div class="flex-grow-1">
                            <h6 id="selectedPeerName">John Doe</h6>
                          </div>
                          
                          <!-- Add Friend Button -->
                          <button class="btn btn-dark btn-sm add-friend-btn">
                            <i class="bi bi-person-plus me-1"></i>Add Friend
                          </button>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Go to Sessions Button -->
                    <button class="btn btn-dark go-to-sessions-btn" id="goToSessionsBtn" onclick="window.location.href='{{ url('student/my-session') }}'">
                      Go to Connected Sessions
                    </button>
                  </div>
                </div>
              </div>
            </div>

        @include('student.partials.footer')
      </div>
    </main>
  </div>

  @include('student.partials.tutor-verification-modal')

    <!-- Booking Confirmation Modal -->
    <div class="modal fade" id="bookingConfirmationModal" tabindex="-1" aria-labelledby="bookingConfirmationModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header bg-success text-white">
            <h5 class="modal-title" id="bookingConfirmationModalLabel">
              <i class="bi bi-check-circle me-2"></i>Session Booked Successfully!
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center mb-4">
              <i class="bi bi-calendar-check text-success" style="font-size: 3rem;"></i>
            </div>
            <div class="booking-details">
              <h6 class="fw-bold mb-3">Session Details:</h6>
              <div class="row mb-2">
                <div class="col-4 fw-semibold">Tutor:</div>
                <div class="col-8" id="modalTutorName">-</div>
              </div>
              <div class="row mb-2">
                <div class="col-4 fw-semibold">Date:</div>
                <div class="col-8" id="modalSessionDate">-</div>
              </div>
              <div class="row mb-2">
                <div class="col-4 fw-semibold">Time:</div>
                <div class="col-8" id="modalSessionTime">-</div>
              </div>
              <div class="row mb-2">
                <div class="col-4 fw-semibold">Room Code:</div>
                <div class="col-8">
                  <span class="badge bg-primary fs-6" id="modalRoomCode">-</span>
                </div>
              </div>
            </div>
            <div class="alert alert-info mt-3">
              <i class="bi bi-info-circle me-2"></i>
              <strong>Next Steps:</strong> You can view your scheduled sessions in the "Connected Sessions" section.
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="window.location.href='/student/my-session'">
              <i class="bi bi-calendar3 me-2"></i>View Connected Sessions
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Tutor Profile Modal -->
    <div class="modal fade" id="tutorProfileModal" tabindex="-1" aria-labelledby="tutorProfileModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="tutorProfileModalLabel">
              <i class="bi bi-person-lines-fill me-2"></i>Tutor Profile
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" id="tutorProfileContent">
            <!-- Profile content will be loaded here -->
            <div class="text-center py-4">
              <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
              </div>
              <p class="mt-2 text-muted">Loading tutor profile...</p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
              <i class="bi bi-x-circle me-1"></i>Close
            </button>
            <button type="button" class="btn btn-primary" id="bookFromProfileBtn" style="display: none;">
              <i class="bi bi-calendar-check me-1"></i>Book Session
            </button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/student.js') }}"></script>
  </body>
</html>



