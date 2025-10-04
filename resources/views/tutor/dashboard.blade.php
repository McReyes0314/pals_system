<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>PALS Tutor Dashboard</title>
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
          <div class="d-flex align-items-center gap-3">
            @include('tutor.partials.notification-dropdown')
            @include('tutor.partials.profileTutor-dropdown')
          </div>
        </div>

        <div class="container-xxl py-3">
          <div class="page-header">
            <h4>Tutor Dashboard</h4>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-6 col-md-3">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="text-muted small">Upcoming Sessions</div>
                  <div class="fs-4 fw-semibold">2</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="text-muted small">Students Mentored</div>
                  <div class="fs-4 fw-semibold">4</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="text-muted small">Subjects</div>
                  <div class="fs-4 fw-semibold">3</div>
                </div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card stat-card h-100">
                <div class="card-body">
                  <div class="text-muted small">Avg. Rating</div>
                  <div class="fs-4 fw-semibold">4.8</div>
                </div>
              </div>
            </div>
          </div>

          <div class="row g-3 mt-1">
            <div class="col-lg-8">
              <div class="card h-100">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">My Upcoming Sessions</h6>
                  </div>
                  <div class="vstack gap-2">
                    <div class="session-row d-flex align-items-center p-2 rounded">
                      <div class="me-2 text-primary"><i class="bi bi-mortarboard"></i></div>
                      <div class="flex-grow-1">
                        <div class="fw-semibold small">Discrete Math - Logic</div>
                        <div class="text-muted xsmall">with John D.</div>
                      </div>
                      <div class="text-end">
                        <div class="small">Tomorrow, 10:00 AM</div>
                        <span class="badge rounded-pill text-bg-secondary">Tutoring</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="card h-100">
                <div class="card-body">
                  <h6 class="mb-3">Quick Actions</h6>
                  <div class="d-grid gap-2">
                    <a href="{{ url('tutor/my-session') }}" class="btn btn-dark">View Connected Sessions</a>
                    <a href="{{ url('tutor/profile') }}" class="btn btn-outline-secondary">Edit Profile</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
          @include('student.partials.footer')
        </div>
      </main>
    </div>

    <!-- Congratulatory Modal -->
    <div class="modal fade" id="congratulatoryModal" tabindex="-1" aria-labelledby="congratulatoryModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);">
          <div class="modal-header" style="background-color: #fff; border-bottom: 1px solid #e9ecef; border-radius: 12px 12px 0 0; padding: 1.5rem 2rem 1rem;">
            <h5 class="modal-title fw-bold" id="congratulatoryModalLabel" style="color: #333; font-size: 1.25rem;">
              <i class="bi bi-trophy-fill me-2" style="color: #ffd700; background-color: #fff3cd; padding: 8px; border-radius: 50%;"></i>
              Congratulations! Assessment Passed
            </h5>
            <button type="button" class="btn-close" aria-label="Close"></button>
          </div>
          
          <div class="modal-body" style="padding: 2rem; background-color: #fff;">
            <!-- Important Notice Section -->
            <div class="alert alert-info border-0 mb-4" style="background-color: #e3f2fd; border: 1px solid #bbdefb; border-radius: 8px;">
              <h6 class="alert-heading mb-2" style="color: #1565c0; font-weight: 600;">
                <i class="bi bi-lightbulb me-2"></i>Important:
              </h6>
              <p class="mb-0" style="color: #1565c0; font-size: 0.95rem;">
                You have successfully passed the <strong id="modalSubjectName">{{ $passedSubject }}</strong> assessment and are now a verified tutor. You can start scheduling sessions and helping students with the subjects you've mastered.
              </p>
            </div>

            <!-- About Your Achievement Section -->
            <div class="mb-4">
              <h6 class="fw-bold mb-3" style="color: #333; font-size: 1.1rem;">About Your Achievement</h6>
              <p class="mb-2" style="color: #666; font-size: 0.95rem;">
                <strong>Congratulations!</strong> You have demonstrated your expertise in <strong>{{ $passedSubject }}</strong> and are now qualified to tutor students in this subject area.
              </p>
              <p class="mb-2" style="color: #666; font-size: 0.95rem;">
                As a verified tutor, you can now set your availability, accept session bookings, and help students achieve their learning goals. Your dedication to mastering the subject matter has paid off!
              </p>
            </div>

            <!-- Reference Information Section -->
            <div class="mb-4">
              <h6 class="fw-bold mb-3" style="color: #333; font-size: 1.1rem;">Reference Information</h6>
              <div class="row g-3">
                <!-- Left Column: Available Subjects -->
                <div class="col-md-6">
                  <div class="card border-0 h-100" style="background-color: #f8f9fa; border-radius: 8px;">
                    <div class="card-body p-3">
                      <h6 class="fw-bold mb-3" style="color: #333; font-size: 1rem;">
                        <i class="bi bi-book me-2" style="color: #007bff;"></i>Available Subjects
                      </h6>
                      @if($availableSubjects->count() > 0)
                        <p class="mb-2 small" style="color: #666;">You can now schedule sessions for these subjects:</p>
                        <ul class="mb-0 small" style="color: #666; padding-left: 1.2rem;">
                          @foreach($availableSubjects as $subject)
                          <li class="mb-1">{{ $subject->subject_name }}</li>
                          @endforeach
                        </ul>
                      @else
                        <p class="mb-0 small" style="color: #666;">No subjects available for scheduling.</p>
                      @endif
                    </div>
                  </div>
                </div>
                
                <!-- Right Column: Next Steps -->
                <div class="col-md-6">
                  <div class="card border-0 h-100" style="background-color: #f8f9fa; border-radius: 8px;">
                    <div class="card-body p-3">
                      <h6 class="fw-bold mb-3" style="color: #333; font-size: 1rem;">
                        <i class="bi bi-calendar-check me-2" style="color: #007bff;"></i>Next Steps
                      </h6>
                      <p class="mb-2 small" style="color: #666;">To start tutoring, follow these steps:</p>
                      <ul class="mb-0 small" style="color: #666; padding-left: 1.2rem;">
                        <li class="mb-1">Set your availability in the Scheduler</li>
                        <li class="mb-1">Update your profile to attract students</li>
                        <li class="mb-1">Check My Sessions for bookings</li>
                        <li class="mb-1">Start helping students learn!</li>
                      </ul>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Attribution Notice Section -->
            <div class="alert alert-warning border-0" style="background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px;">
              <h6 class="alert-heading mb-2" style="color: #856404; font-weight: 600;">
                <i class="bi bi-exclamation-triangle me-2"></i>Important Notice
              </h6>
              <p class="mb-0 small" style="color: #856404;">
                As a verified tutor, you are responsible for providing accurate and helpful instruction to students. Please ensure you maintain your subject knowledge and provide quality tutoring sessions. For any questions about tutoring guidelines, please refer to the system documentation.
              </p>
            </div>
          </div>
          
                <div class="modal-footer" style="background-color: #f8f9fa; border-top: 1px solid #dee2e6; border-radius: 0 0 12px 12px; padding: 1rem 2rem;">
                  <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="dontShowAgain" style="margin-top: 0.1rem;">
                      <label class="form-check-label small" for="dontShowAgain" style="color: #666;">
                        Don't show this again
                      </label>
                    </div>
                    <div class="d-flex gap-2">
                      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 6px; padding: 0.5rem 1rem;">
                        Close
                      </button>
                      <button type="button" class="btn btn-primary" data-bs-dismiss="modal" style="background-color: #007bff; border: none; border-radius: 6px; padding: 0.5rem 1rem;">
                        I Understand
                      </button>
                    </div>
                  </div>
                </div>
        </div>
      </div>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"
    ></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/tutor.js') }}"></script>
    
    <script>
      // Show the congratulatory modal automatically when the page loads
      document.addEventListener('DOMContentLoaded', function() {
        console.log('Dashboard loaded, checking for modal...');
        
        // Check if modal should be shown based on user preference and new subject
        const urlParams = new URLSearchParams(window.location.search);
        const congratsParam = urlParams.get('congrats');
        const subjectParam = urlParams.get('subject');
        const newSubject = urlParams.get('new_subject'); // For when passing another subject
        
        const passedSubject = subjectParam || '{{ $passedSubject }}' || 'Mathematics';
        
        // Check if user has previously checked "Don't show this again" for this specific subject
        const dontShowAgain = localStorage.getItem('tutor_modal_dont_show_again') === 'true';
        const shownSubjects = JSON.parse(localStorage.getItem('tutor_modal_shown_subjects') || '[]');
        
        // Show modal if:
        // 1. User hasn't checked "Don't show this again" globally, AND
        // 2. This subject hasn't been shown before, AND
        // 3. There's a congrats parameter or new subject parameter
        const isNewSubject = congratsParam === '1' || newSubject === '1';
        const subjectNotShownBefore = !shownSubjects.includes(passedSubject);
        const shouldShowModal = !dontShowAgain && isNewSubject && subjectNotShownBefore;
        const availableSubjects = @json($availableSubjects);
        
        console.log('Modal check values:', {
          shouldShowModal: shouldShowModal,
          passedSubject: passedSubject,
          availableSubjects: availableSubjects,
          congratsParam: congratsParam,
          subjectParam: subjectParam,
          newSubject: newSubject,
          dontShowAgain: dontShowAgain,
          shownSubjects: shownSubjects,
          isNewSubject: isNewSubject,
          subjectNotShownBefore: subjectNotShownBefore
        });
        
        if (shouldShowModal) {
          console.log('Attempting to show modal...');
          const modalElement = document.getElementById('congratulatoryModal');
          
          if (modalElement) {
            console.log('Modal element found, creating Bootstrap modal...');
            
            // Update subject name in modal
            const subjectNameElement = document.getElementById('modalSubjectName');
            if (subjectNameElement) {
              subjectNameElement.textContent = passedSubject;
            }
            
            const congratulatoryModal = new bootstrap.Modal(modalElement, {
              backdrop: true,
              keyboard: true
            });
            
            // Show the modal with a small delay to ensure DOM is ready
            setTimeout(function() {
              console.log('Showing modal...');
              congratulatoryModal.show();
              
              // Track that this subject has been shown
              if (!shownSubjects.includes(passedSubject)) {
                shownSubjects.push(passedSubject);
                localStorage.setItem('tutor_modal_shown_subjects', JSON.stringify(shownSubjects));
                console.log('Added subject to shown list:', passedSubject);
              }
            }, 100);
            
            // Handle modal buttons and checkbox
            const closeButton = modalElement.querySelector('.btn-close');
            const dontShowAgainCheckbox = document.getElementById('dontShowAgain');
            const iUnderstandButton = modalElement.querySelector('.btn-primary');
            
            // Handle "Don't show this again" checkbox
            if (dontShowAgainCheckbox) {
              dontShowAgainCheckbox.addEventListener('change', function(e) {
                if (e.target.checked) {
                  localStorage.setItem('tutor_modal_dont_show_again', 'true');
                  console.log('User chose not to show modal again');
                } else {
                  localStorage.removeItem('tutor_modal_dont_show_again');
                  localStorage.removeItem('tutor_modal_shown_subjects');
                  console.log('User wants to see modal again - cleared shown subjects list');
                }
              });
            }
            
            // Handle close button
            if (closeButton) {
              closeButton.addEventListener('click', function(e) {
                congratulatoryModal.hide();
              });
            }
            
            // Handle "I Understand" button
            if (iUnderstandButton) {
              iUnderstandButton.addEventListener('click', function(e) {
                congratulatoryModal.hide();
              });
            }
          } else {
            console.error('Modal element not found!');
          }
        } else {
          console.log('Modal should not be shown');
        }
      });
      
      
    </script>
  </body>
  </html>


