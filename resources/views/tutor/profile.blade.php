<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Profile</title>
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
      
      /* Page-specific styles */
      .profile-card{border:1px solid #eee;border-radius:12px}
      .meta{font-size:.8rem;color:#6c757d}
      .calendar td{width:36px;height:36px;text-align:center}
      .calendar .active{background:#111;color:#fff;border-radius:6px}
      .buddy{border:1px solid #eee;border-radius:10px;padding:10px}
      
      /* Expertise Subjects Card Styles */
      .expertise-subjects .badge {
        border-radius: 20px;
        font-weight: 500;
        transition: all 0.3s ease;
      }
      .expertise-subjects .badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
      }
      .btn-primary {
        background-color: #222 !important;
        border-color: #222 !important;
        color: white !important;
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.3s ease;
      }
      .btn-primary:hover {
        background-color: #333 !important;
        border-color: #333 !important;
        color: white !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
      }
      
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

        @php
          $authUser = auth('user')->user();
          $studentModel = $authUser ? \App\Models\Student::where('user_id', $authUser->id)->first() : null;
        @endphp

        <div class="container-xxl py-3">
          <!-- Page Header -->
          <div class="page-header">
            <h4>Profile</h4>
          </div>
          
          <p class="text-muted small">Manage your personal information and tutoring preferences</p>
          <div class="row g-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="fw-semibold mb-3">Profile Information</div>
                  <div class="profile-section">
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label for="firstName" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="firstName" value="{{ $authUser->first_name }}" readonly style="background-color: #f8f9fa;">
                      </div>
                      <div class="col-md-6">
                        <label for="lastName" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lastName" value="{{ $authUser->last_name }}" readonly style="background-color: #f8f9fa;">
                      </div>
                      <div class="col-md-6">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" value="{{ $authUser->email }}" readonly style="background-color: #f8f9fa;">
                      </div>
                      <div class="col-md-6">
                        <label for="studentId" class="form-label">Student ID</label>
                        <input type="text" class="form-control" id="studentId" value="{{ $studentModel ? $studentModel->student_id : 'N/A' }}" readonly style="background-color: #f8f9fa;">
                      </div>
                      <div class="col-md-6">
                        <label for="verificationStatus" class="form-label">Verification Status</label>
                        <input type="text" class="form-control" id="verificationStatus" value="{{ $studentModel && $studentModel->is_verified ? 'Verified' : 'Pending' }}" readonly style="background-color: #f8f9fa;">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Expertise Subjects Card -->
          <div class="row g-3 mt-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="fw-semibold">Subject Expertise</div>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#expertiseMechanicsModal">
                      <i class="bi bi-plus-circle me-1"></i>Add Subject Expertise
                    </button>
                  </div>
                  <div class="expertise-subjects">
                    @if($expertiseSubjects && $expertiseSubjects->count() > 0)
                      <div class="d-flex flex-wrap gap-2">
                        @foreach($expertiseSubjects as $subject)
                          <span class="badge bg-primary fs-6 px-3 py-2">
                            <i class="bi bi-check-circle me-1"></i>{{ $subject->subject_name }}
                          </span>
                        @endforeach
                      </div>
                    @else
                      <div class="text-center py-4">
                        <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-2 mb-3">No expertise subjects yet</p>
                        <p class="small text-muted">Take assessments to add subjects to your expertise</p>
                      </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>

          @include('student.partials.footer')
        </div>
      </main>
    </div>

    <!-- Expertise Mechanics Modal -->
    <div class="modal fade" id="expertiseMechanicsModal" tabindex="-1" aria-labelledby="expertiseMechanicsModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);">
          <div class="modal-header" style="background-color: #222; color: white; border-radius: 12px 12px 0 0; border-bottom: none;">
            <h5 class="modal-title" id="expertiseMechanicsModalLabel" style="font-weight: 600;">
              <i class="bi bi-shield-check me-2"></i>How to Add Subject Expertise
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" style="background-color: #f6f7f9; padding: 2rem;">
            <div class="row">
              <div class="col-12">
                <div class="alert alert-info" style="background-color: #e3f2fd; border: 1px solid #2196f3; color: #0d47a1; border-radius: 8px;">
                  <i class="bi bi-info-circle me-2"></i>
                  <strong>Assessment Process:</strong> Complete a subject-specific assessment to add it to your expertise areas.
                </div>
                
                <h6 class="fw-bold mb-3" style="color: #333;">
                  <i class="bi bi-list-ol me-2"></i>Assessment Steps:
                </h6>
                <div class="steps-container">
                  <div class="step-item mb-3">
                    <div class="step-number">1</div>
                    <div class="step-content">
                      <strong>Select Subject</strong>
                      <p class="mb-0 text-muted small">Choose from available mathematics subjects</p>
                    </div>
                  </div>
                  <div class="step-item mb-3">
                    <div class="step-number">2</div>
                    <div class="step-content">
                      <strong>Take Assessment</strong>
                      <p class="mb-0 text-muted small">Complete 20 multiple-choice questions</p>
                    </div>
                  </div>
                  <div class="step-item mb-3">
                    <div class="step-number">3</div>
                    <div class="step-content">
                      <strong>Pass Rate</strong>
                      <p class="mb-0 text-muted small">Achieve 70% or higher to pass</p>
                    </div>
                  </div>
                  <div class="step-item mb-3">
                    <div class="step-number">4</div>
                    <div class="step-content">
                      <strong>Add to Expertise</strong>
                      <p class="mb-0 text-muted small">Subject automatically added to your expertise</p>
                    </div>
                  </div>
                </div>

                   <h6 class="fw-bold mb-3 mt-4" style="color: #333;">
                     <i class="bi bi-book me-2"></i>Available Mathematics Subjects:
                   </h6>
                   <div class="row">
                     <div class="col-md-6">
                       <h6 class="fw-semibold text-primary mb-2">Functions and Their Graphs</h6>
                       <ul class="list-unstyled small">
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Definition of a Function</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Domain and Range</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Function Notation</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Plotting Functions</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Intercepts (x- and y-)</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Symmetry (even, odd functions)</li>
                       </ul>
                       
                       <h6 class="fw-semibold text-primary mb-2 mt-3">Rational, Exponential, and Logarithmic Functions</h6>
                       <ul class="list-unstyled small">
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Zeros and Asymptotes</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Graphing Rational Functions</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Exponential Growth and Decay</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Properties of Logarithms</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Exponential Equations</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Logarithmic Equations</li>
                       </ul>
                     </div>
                     <div class="col-md-6">
                       <h6 class="fw-semibold text-primary mb-2">Logic</h6>
                       <ul class="list-unstyled small">
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Propositions</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Negation, Conjunction, Disjunction</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Implication and Equivalence</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Predicate Logic</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Quantifiers</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Propositional Equivalence</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Arguments and their Validities</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Logical Equivalence</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Proof and Indirect Reasoning</li>
                         <li class="mb-1"><i class="bi bi-check-circle text-success me-2"></i>Universal and Existential Quantifiers</li>
                       </ul>
                     </div>
                   </div>

                <div class="alert alert-warning mt-4" style="background-color: #fff3cd; border: 1px solid #ffc107; color: #856404; border-radius: 8px;">
                  <i class="bi bi-exclamation-triangle me-2"></i>
                  <strong>Important Notes:</strong>
                  <ul class="mb-0 mt-2">
                    <li>You have <strong>3 attempts</strong> per subject</li>
                    <li>Assessment must be completed in <strong>one session</strong></li>
                    <li>Questions are <strong>moderate difficulty</strong></li>
                    <li>Results are <strong>immediately available</strong></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer" style="background-color: #f6f7f9; border-top: 1px solid #ddd; border-radius: 0 0 12px 12px; padding: 1.5rem 2rem;">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="background-color: #6c757d; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 8px; font-weight: 500;">
              <i class="bi bi-x-circle me-1"></i>Cancel
            </button>
               <a href="{{ url('tutor/register') }}" class="btn btn-primary" style="background-color: #222; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 8px; font-weight: 500; text-decoration: none;">
                 <i class="bi bi-arrow-right me-1"></i>Start Subject Selection
               </a>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/profile-validation.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/tutor.js') }}"></script>
  </body>
</html>