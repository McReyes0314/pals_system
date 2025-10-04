<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register as Tutor - PALS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/tutor.css') }}" />
    <style>
      /* Make only the subject list scrollable */
      #subjectDropdownMenu {
        max-height: 320px;
        overflow-y: auto;
      }
      /* Keep dropdown within card; no sticky behavior */
      
      /* Override Bootstrap btn-primary for system theme */
      .btn-primary {
        background-color: #222 !important;
        border-color: #222 !important;
        color: white !important;
      }
      
      .btn-primary:hover {
        background-color: #333 !important;
        border-color: #333 !important;
        color: white !important;
      }
      
      .btn-primary:focus {
        background-color: #222 !important;
        border-color: #222 !important;
        color: white !important;
        box-shadow: 0 0 0 0.2rem rgba(34, 34, 34, 0.25) !important;
      }
      
      .btn-primary:active {
        background-color: #111 !important;
        border-color: #111 !important;
        color: white !important;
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
    <script>
      // Ensure quiz step flags don't bleed into a fresh registration
      try { sessionStorage.removeItem('tutor_quiz_completed'); } catch (e) {}
    </script>
    <!-- Simple Tutor Registration Page -->
    <div class="tutor-standalone-wrapper">
      <!-- Simple Header -->
      <header class="tutor-simple-header">
        <div class="container">
          <div class="d-flex align-items-center justify-content-between py-3">
            <div class="d-flex align-items-center gap-2">
              <img src="{{ asset('assets/pals-logo.png') }}" alt="PALS Logo" class="img-fluid" style="width: 28px; height: 28px;">
              <span class="fw-bold fs-6">PALS</span>
            </div>
              <div>
               <a href="{{ route('tutor.reset-subject') }}" class="btn btn-outline-secondary btn-sm">
                 <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
               </a>
             </div>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="tutor-main">
        <div class="container py-4">
          <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
              <div class="card tutor-registration-simple">
                <div class="card-body p-5">
                  <!-- Simple Header -->
                  <div class="text-center mb-5">
                    <h2 class="h3 fw-bold mb-3">Register</h2>
                    <h3 class="h5 mb-3">Subject Expertise</h3>
                    <p class="text-muted mb-4">Tell us what subjects you're knowledgeable in</p>
                    
                    <!-- Verification Info Button -->
                    <button type="button" class="btn btn-primary btn-sm mb-3" data-bs-toggle="modal" data-bs-target="#verificationModal">
                      <i class="bi bi-info-circle me-1"></i>How to Become a Verified Tutor
                    </button>
                  </div>

                  <form id="tutorSubjectForm" method="POST" action="{{ url('tutor/register/store-subject') }}">
                    @csrf
                    <!-- Subject Expertise Section -->
                    <div class="mb-4">
                      <label class="form-label fw-semibold mb-3">Subject Expertise (choose one):</label>
                      <div class="dropdown mb-4" id="subjectDropdown">
                        <button class="btn btn-light w-100 text-start dropdown-toggle" type="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false" id="subjectDropdownBtn">
                          Select a subject...
                        </button>
                        <div class="dropdown-menu w-100" aria-labelledby="subjectDropdownBtn" id="subjectDropdownMenu">
                          @php $first = true; @endphp
                          @foreach(($subjectsByCategory ?? collect())->keys() as $category)
                            @if(!$first)
                              <div class="dropdown-divider"></div>
                            @endif
                            @php $first = false; @endphp
                            <h6 class="dropdown-header">{{ $category }}</h6>
                            @foreach(($subjectsByCategory[$category] ?? collect()) as $subject)
                              @php
                                $isDisabled = in_array($subject->id, ($disabledSubjectIds ?? []));
                                $hasPassed = \Illuminate\Support\Facades\DB::table('tutor_subject_score')
                                  ->join('tutors','tutors.id','=','tutor_subject_score.tutor_id')
                                  ->join('students','students.id','=','tutors.student_id')
                                  ->where('students.user_id', auth('user')->id())
                                  ->where('tutor_subject_score.subject_id', $subject->id)
                                  ->where('tutor_subject_score.is_passed', true)
                                  ->exists();
                                $disabled = $isDisabled || $hasPassed;
                              @endphp
                              <button type="button" class="dropdown-item subject-option {{ $disabled ? 'disabled' : '' }}" data-value="{{ $subject->id }}" data-label="{{ $subject->name }}" {{ $disabled ? 'disabled' : '' }}>{{ $subject->name }}{{ $disabled ? ' (Unavailable)' : '' }}</button>
                            @endforeach
                          @endforeach
                        </div>
                      </div>
                      <select class="form-select mb-4" id="subjectSelect" aria-label="Select a subject" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" name="subject" data-selected="{{ session('subject_id') }}">
                        <option value="" disabled {{ session('subject_id') ? '' : 'selected' }}>Select a subject...</option>
                        @foreach(($subjectsByCategory ?? collect()) as $category => $categorySubjects)
                          <optgroup label="{{ $category }}">
                            @foreach($categorySubjects as $subject)
                              @php
                                $isDisabled = in_array($subject->id, ($disabledSubjectIds ?? []));
                                $hasPassed = \Illuminate\Support\Facades\DB::table('tutor_subject_score')
                                  ->join('tutors','tutors.id','=','tutor_subject_score.tutor_id')
                                  ->join('students','students.id','=','tutors.student_id')
                                  ->where('students.user_id', auth('user')->id())
                                  ->where('tutor_subject_score.subject_id', $subject->id)
                                  ->where('tutor_subject_score.is_passed', true)
                                  ->exists();
                                $disabled = $isDisabled || $hasPassed;
                              @endphp
                              <option value="{{ $subject->id }}" {{ $disabled ? 'disabled' : '' }}>{{ $subject->name }}{{ $disabled ? ' (Unavailable)' : '' }}</option>
                            @endforeach
                          </optgroup>
                        @endforeach
                      </select>
                          </div>
                     <!-- Action Button -->
                      <div class="text-center">
                        <div id="subjectErrorMsg" class="text-danger small mb-2 d-none">Please select a subject to continue.</div>
                        <button type="submit" class="btn btn-dark px-5 py-2" id="nextBtn" disabled>
                          Next
                        </button>
                      </div>
                    </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
      
      <!-- Simple Footer -->
      <footer class="tutor-footer">
        <div class="container">
          <div class="text-center py-3 small text-muted">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-2">
              <img src="{{ asset('assets/pals-logo.png') }}" alt="PALS Logo" class="img-fluid" style="width: 16px; height: 16px;">
              <span>© 2025 PALS</span>
            </div>
            <div>Peer-Assisted Learning System</div>
          </div>
        </div>
      </footer>
    </div>

    <!-- Verification Mechanics Modal -->
    <div class="modal fade" id="verificationModal" tabindex="-1" aria-labelledby="verificationModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);">
          <div class="modal-header" style="background-color: #222; color: white; border-radius: 12px 12px 0 0; border-bottom: none;">
            <h5 class="modal-title" id="verificationModalLabel" style="font-weight: 600;">
              <i class="bi bi-shield-check me-2"></i>How to Become a Verified Tutor
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body" style="background-color: #f6f7f9; padding: 2rem;">
            <div class="row">
              <div class="col-12">
                <div class="alert" style="background-color: #e3f2fd; border: 1px solid #bbdefb; color: #1565c0; border-radius: 8px;">
                  <h6 class="alert-heading mb-2" style="color: #1565c0; font-weight: 600;">
                    <i class="bi bi-lightbulb me-1"></i>Verification Process Overview
                  </h6>
                  <p class="mb-0" style="color: #1565c0;">To become a verified tutor in PALS, you need to demonstrate your expertise in mathematics through our comprehensive assessment system.</p>
                </div>
                
                <h6 class="fw-bold mb-3" style="color: #222; font-size: 1.1rem;">
                  <i class="bi bi-list-ol me-2" style="color: #222;"></i>Step-by-Step Process:
                </h6>
                
                <div class="row g-3">
                  <div class="col-md-6">
                    <div class="card h-100 border-0" style="background-color: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                      <div class="card-body text-center" style="padding: 1.5rem;">
                        <div class="text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background-color: #222;">
                          <span class="fw-bold">1</span>
                        </div>
                        <h6 class="card-title" style="color: #222; font-weight: 600;">Choose Mathematics Subject</h6>
                        <p class="card-text small" style="color: #666;">Select one mathematics subject from the available options. You can only choose one subject at a time.</p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="card h-100 border-0" style="background-color: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                      <div class="card-body text-center" style="padding: 1.5rem;">
                        <div class="text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background-color: #222;">
                          <span class="fw-bold">2</span>
                        </div>
                        <h6 class="card-title" style="color: #222; font-weight: 600;">Take Math Assessment</h6>
                        <p class="card-text small" style="color: #666;">Complete a comprehensive mathematics assessment test to demonstrate your knowledge and problem-solving skills.</p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="card h-100 border-0" style="background-color: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                      <div class="card-body text-center" style="padding: 1.5rem;">
                        <div class="text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background-color: #222;">
                          <span class="fw-bold">3</span>
                        </div>
                        <h6 class="card-title" style="color: #222; font-weight: 600;">Meet Passing Rate</h6>
                        <p class="card-text small" style="color: #666;">Achieve 70% or higher on the mathematics assessment to qualify as a verified math tutor.</p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="col-md-6">
                    <div class="card h-100 border-0" style="background-color: white; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                      <div class="card-body text-center" style="padding: 1.5rem;">
                        <div class="text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 50px; height: 50px; background-color: #222;">
                          <span class="fw-bold">4</span>
                        </div>
                        <h6 class="card-title" style="color: #222; font-weight: 600;">Start Tutoring</h6>
                        <p class="card-text small" style="color: #666;">Once verified, you can start accepting tutoring sessions for your qualified mathematics subject.</p>
                      </div>
                    </div>
                  </div>
                </div>
                
                <hr class="my-4" style="border-color: #ddd;">
                
                <div class="row">
                  <div class="col-md-6">
                    <h6 class="fw-bold mb-3" style="color: #222;">
                      <i class="bi bi-check-circle me-2" style="color: #28a745;"></i>Mathematics Assessment Details:
                    </h6>
                    <ul class="list-unstyled">
                      <li class="mb-2" style="color: #333;">
                        <i class="bi bi-arrow-right me-2" style="color: #222;"></i>
                        <strong>Duration:</strong> 45-60 minutes
                      </li>
                      <li class="mb-2" style="color: #333;">
                        <i class="bi bi-arrow-right me-2" style="color: #222;"></i>
                        <strong>Question Types:</strong> 20 multiple-choice questions
                      </li>
                      <li class="mb-2" style="color: #333;">
                        <i class="bi bi-arrow-right me-2" style="color: #222;"></i>
                        <strong>Topics Covered:</strong> Functions, Rational/Exponential/Logarithmic Functions, Logic
                      </li>
                      <li class="mb-2" style="color: #333;">
                        <i class="bi bi-arrow-right me-2" style="color: #222;"></i>
                        <strong>Retake Policy:</strong> Up to 3 attempts per subject
                      </li>
                    </ul>
                  </div>
                  
                  <div class="col-md-6">
                    <h6 class="fw-bold mb-3" style="color: #222;">
                      <i class="bi bi-star me-2" style="color: #ffc107;"></i>Mathematics Passing Requirements:
                    </h6>
                    <ul class="list-unstyled">
                      <li class="mb-2" style="color: #333;">
                        <i class="bi bi-arrow-right me-2" style="color: #222;"></i>
                        <strong>Functions and Their Graphs:</strong> 70% or higher
                      </li>
                      <li class="mb-2" style="color: #333;">
                        <i class="bi bi-arrow-right me-2" style="color: #222;"></i>
                        <strong>Rational, Exponential, and Logarithmic Functions:</strong> 70% or higher
                      </li>
                      <li class="mb-2" style="color: #333;">
                        <i class="bi bi-arrow-right me-2" style="color: #222;"></i>
                        <strong>Logic:</strong> 70% or higher
                      </li>
                      <li class="mb-2" style="color: #333;">
                        <i class="bi bi-arrow-right me-2" style="color: #222;"></i>
                        <strong>Overall Passing Rate:</strong> 70% or higher
                      </li>
                    </ul>
                  </div>
                </div>
                
                <div class="alert mt-4" style="background-color: #fff3cd; border: 1px solid #ffeaa7; color: #856404; border-radius: 8px;">
                  <h6 class="alert-heading mb-2" style="color: #856404; font-weight: 600;">
                    <i class="bi bi-exclamation-triangle me-1"></i>Important Notes:
                  </h6>
                  <ul class="mb-0 small" style="color: #856404;">
                    <li>You can only tutor mathematics subjects you have passed the assessment for</li>
                    <li>Assessment results are valid for 1 year from the date of completion</li>
                    <li>You can take assessments for multiple math subjects, but only one at a time</li>
                    <li>Failed assessments can be retaken after 24 hours</li>
                    <li>Strong mathematical foundation is required for all assessments</li>
                    <li>Each assessment contains 20 multiple-choice questions</li>
                    <li>You have a maximum of 3 attempts per subject category</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer" style="background-color: #f6f7f9; border-top: 1px solid #ddd; border-radius: 0 0 12px 12px; padding: 1.5rem 2rem;">
            <button type="button" class="btn" data-bs-dismiss="modal" style="background-color: #6c757d; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 8px; font-weight: 500;">
              <i class="bi bi-x-circle me-1"></i>Close
            </button>
            <button type="button" class="btn" data-bs-dismiss="modal" onclick="document.getElementById('subjectDropdownBtn').click()" style="background-color: #222; color: white; border: none; padding: 0.6rem 1.5rem; border-radius: 8px; font-weight: 500;">
              <i class="bi bi-arrow-right me-1"></i>Start Mathematics Subject Selection
            </button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
      <script src="{{ asset('js/tutor.js') }}"></script>
  </body>
</html>
