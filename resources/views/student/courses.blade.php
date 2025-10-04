<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Courses & Self Study</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/student.css') }}" />
    <style>
      .course-card{border:1px solid #eee;border-radius:12px;overflow:hidden;cursor:pointer;transition:all 0.3s ease}
      .course-card:hover{box-shadow:0 4px 12px rgba(0,0,0,0.1);transform:translateY(-2px)}
      .course-media{background:#f1f3f5;height:170px;display:flex;align-items:center;justify-content:center;position:relative}
      .badge-enrolled{position:absolute;top:8px;right:8px}
      .progress-thin{height:6px}
      .quiz-row{border:1px solid #eee;border-radius:12px}
      
      /* Modal styling */
      .modal-content{border-radius:12px;border:none;box-shadow:0 10px 30px rgba(0,0,0,0.2)}
      .modal-header{border-bottom:1px solid #e9ecef;background:#f8f9fa;border-radius:12px 12px 0 0}
      .modal-footer{border-top:1px solid #e9ecef;background:#f8f9fa;border-radius:0 0 12px 12px}
      .modal-body{padding:2rem}
      .alert-info{background:#e3f2fd;border:1px solid #bbdefb;color:#1565c0}
      .bg-warning.bg-opacity-10{background-color:rgba(255,193,7,0.1)!important}
      .card.border-0.bg-light{background:#f8f9fa!important;border:1px solid #e9ecef!important}
    </style>
  </head>
  <body>
    
    
    <div class="dashboard-wrapper d-flex">
      @include('student.partials.sidebar')

      <!-- Main content -->
      <main class="main flex-grow-1">
        <div class="topbar d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar"><i class="bi bi-list"></i></button>
          </div>
          <div class="d-flex align-items-center gap-2">
            @include('student.partials.notification-dropdown')
            @include('student.partials.profile-dropdown')
          </div>
        </div>

        <div class="container-xxl py-3">
          <!-- Page Header -->
          <div class="page-header">
            <h4>Courses</h4>
          </div>
          
          <ul class="nav nav-pills small mb-3" id="courseTabs" role="tablist">
            <li class="nav-item" role="presentation"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#all" type="button">All Courses</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#mine" type="button">My Courses</button></li>
            <li class="nav-item" role="presentation"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#quizzes" type="button">Practice Quizzes</button></li>
          </ul>

          <div class="tab-content">
            <!-- All Courses -->
            <div class="tab-pane fade show active" id="all">
              <div class="row g-3">
                <div class="col-12 col-sm-6 col-xl-4">
                  <div class="course-card">
                    <div class="course-media">
                      <i class="bi bi-image"></i>
                    </div>
                    <div class="p-3">
                      <div class="fw-semibold">Statistics & Probability</div>
                      <div class="card-text">Learn data analysis, probability theory, and statistical reasoning for real-world applications.</div>
                      <div class="d-flex gap-3 xsmall text-muted mt-2">
                        <span><i class="bi bi-clock me-1"></i>8 hours</span>
                        <span><i class="bi bi-collection-play me-1"></i>18 lessons</span>
                        <span><i class="bi bi-people me-1"></i>186</span>
                      </div>
                      <div class="d-flex justify-content-between align-items-center mt-2">
                        <div class="xsmall"><span class="tag me-1">Intermediate</span></div>
                        <div class="text-warning xsmall">★ 4.7</div>
                      </div>
                      <div class="xsmall mt-2"><span class="tag me-1">Data Analysis</span><span class="tag me-1">Probability</span><span class="tag">Normal Distribution</span></div>
                      <button class="btn btn-dark w-100 mt-3">Enroll Now</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- My Courses -->
            <div class="tab-pane fade" id="mine">
              <div class="row g-3">
                <div class="col-12 col-sm-6 col-xl-4">
                  <div class="course-card">
                    <div class="course-media">
                      <span class="badge text-bg-dark badge-enrolled">Enrolled</span>
                      <i class="bi bi-image"></i>
                    </div>
                    <div class="p-3">
                      <div class="fw-semibold">Functions & Graphs</div>
                      <div class="d-flex gap-3 xsmall text-muted mt-1">
                        <span><i class="bi bi-clock me-1"></i>4.5 hours</span>
                        <span><i class="bi bi-collection-play me-1"></i>14 lessons</span>
                      </div>
                      <div class="xsmall text-muted mt-2">Progress</div>
                      <div class="progress progress-thin">
                        <div class="progress-bar" style="width:60%"></div>
                      </div>
                      <button class="btn btn-dark w-100 mt-3">Continue Learning</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Practice Quizzes -->
            <div class="tab-pane fade" id="quizzes">
              <div class="quiz-row p-3 d-flex align-items-center justify-content-between">
                <div>
                  <div class="fw-semibold">Statistics Quick Assessment</div>
                  <div class="card-text">Apply statistical concepts to real-world scenarios</div>
                  <div class="d-flex gap-3 xsmall text-muted mt-1">
                    <span><i class="bi bi-ui-checks-grid me-1"></i>15 questions</span>
                    <span><i class="bi bi-hourglass-split me-1"></i>25 minutes</span>
                  </div>
                </div>
                <button class="btn btn-dark">Start Quiz</button>
              </div>
            </div>
            
          </div>

        @include('student.partials.footer')
      </div>
    </main>
  </div>

  @include('student.partials.tutor-verification-modal')

    <!-- Module Source Information Modal -->
    <div class="modal fade" id="moduleSourceModal" tabindex="-1" aria-labelledby="moduleSourceModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="moduleSourceModalLabel">
              <i class="bi bi-info-circle me-2"></i>Module Source Information
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="alert alert-info">
              <i class="bi bi-lightbulb me-2"></i>
              <strong>Important:</strong> The learning modules in this system are sourced from external educational resources. Please read the information below to understand the origin and proper attribution of these materials.
            </div>
            
            <h6 class="fw-bold mb-3">About the Developer</h6>
            <div class="mb-4">
              <p class="mb-3">
                <strong>Robbie D. Pineda</strong> is a Senior High School Teacher III under the Science, Technology, Engineering and Mathematics (STEM) of Benigno S. Aquino National High School, Concepcion, Tarlac. Prior to his appointment as Teacher III, he served as classroom teacher at Lawy High School, Capas, Tarlac. He obtained his Master of Arts in Education major in Educational Management in 2017 at Pampanga State Agriculture University. Presently taking up his Master of Arts in Education major in Mathematics aligned with his Bachelor of Secondary Education in Mathematics at Tarlac State University.
              </p>
              <p class="mb-3">
                He is a former youth leader in the Diocese of Tarlac. He has an excellent background in leading various religious, government, and youth-led initiatives and organizations.
              </p>
              <p class="mb-3">
                In the year 2022, he is awarded as Outstanding Teacher in the Municipality of Concepcion for his remarkable contribution in the field of Education. He is a content writer and layout artist of Compendium of Notes and Worksheets in General Mathematics and Research. He has served as a resource person, speaker and coordinator of various trainings, seminars and workshops sponsored by DepEd.
              </p>
            </div>

            <h6 class="fw-bold mb-3">Reference Information</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="card border-0 bg-light">
                  <div class="card-body">
                    <h6 class="card-title">
                      <i class="bi bi-globe me-2"></i>Website Information
                    </h6>
                    <p class="card-text mb-2">
                      <strong>Website Name:</strong> Math is Fun<br>
                      <strong>Email:</strong> robbie.pineda@deped.gov.ph<br>
                      <strong>Contact Number:</strong> 0968-464-4667
                    </p>
                    <a href="https://sites.google.com/deped.gov.ph/math-is-fun/learning-materials/general-mathematics/gm-self-learning-module-slm?authuser=0" 
                       target="_blank" 
                       class="btn btn-outline-primary btn-sm">
                      <i class="bi bi-box-arrow-up-right me-1"></i>Visit Source
                    </a>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="card border-0 bg-light">
                  <div class="card-body">
                    <h6 class="card-title">
                      <i class="bi bi-book me-2"></i>Module Content
                    </h6>
                    <p class="card-text mb-2">
                      The modules cover comprehensive General Mathematics topics including:
                    </p>
                    <ul class="small mb-0">
                      <li>Functions and Operations</li>
                      <li>Rational Functions</li>
                      <li>Exponential and Logarithmic Functions</li>
                      <li>Simple and Compound Interests</li>
                      <li>Annuities and Business Mathematics</li>
                      <li>Logic and Propositions</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>

            <div class="mt-4 p-3 bg-warning bg-opacity-10 rounded">
              <h6 class="fw-bold mb-2">
                <i class="bi bi-exclamation-triangle me-2"></i>Attribution Notice
              </h6>
              <p class="mb-0 small">
                All learning modules used in this system are properly attributed to their original source. The content is used for educational purposes under appropriate licensing terms. For any questions regarding the modules or their usage, please contact the original developer using the information provided above.
              </p>
            </div>

            <div class="mt-3">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="dontShowAgain">
                <label class="form-check-label small" for="dontShowAgain">
                  Don't show this information again
                </label>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" id="acknowledgeBtn" data-bs-dismiss="modal">
              <i class="bi bi-check-circle me-1"></i>I Understand
            </button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/student.js') }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Check if user has already seen the modal
        const hasSeenModal = localStorage.getItem('hasSeenModuleSourceModal');
        
        // Show modal if not seen before
        if (!hasSeenModal) {
          const modal = new bootstrap.Modal(document.getElementById('moduleSourceModal'));
          modal.show();
        }

        // Add click listeners to course cards to show modal
        const courseCards = document.querySelectorAll('.course-card');
        courseCards.forEach(card => {
          card.addEventListener('click', function(e) {
            // Don't trigger if clicking on buttons
            if (e.target.tagName === 'BUTTON') return;
            
            const modal = new bootstrap.Modal(document.getElementById('moduleSourceModal'));
            modal.show();
          });
        });

        // Mark as seen when user acknowledges
        document.getElementById('acknowledgeBtn').addEventListener('click', function() {
          const dontShowAgain = document.getElementById('dontShowAgain').checked;
          if (dontShowAgain) {
            localStorage.setItem('hasSeenModuleSourceModal', 'true');
          }
        });

        // Also mark as seen when modal is closed (only if checkbox is checked)
        document.getElementById('moduleSourceModal').addEventListener('hidden.bs.modal', function() {
          const dontShowAgain = document.getElementById('dontShowAgain').checked;
          if (dontShowAgain) {
            localStorage.setItem('hasSeenModuleSourceModal', 'true');
          }
        });
      });
    </script>
  </body>
</html>
  

