<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Expertise Assessment - PALS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/tutor.css') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
  <body>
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
              <a href="{{ url('tutor/register') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Subject Selection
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
                    <h2 class="h3 fw-bold mb-3">Expertise Assessment</h2>
                    <p class="text-muted mb-4">Before completing your registration, you must take an AI-powered quiz to demonstrate your knowledge in your selected subjects.</p>
                    
                    <!-- Quiz Requirement Notice -->
                    <div class="alert alert-info mb-4">
                      <i class="bi bi-info-circle me-2"></i>
                      <strong>Quiz Required:</strong> You must successfully complete the AI quiz based on your selected subjects to proceed with registration.
                    </div>
                  </div>

                    <!-- Action Buttons -->
                  <div class="text-center">
                    <a href="{{ route('tutor.quiz') }}" class="btn btn-dark px-5 py-2 me-3">
                      <i class="bi bi-question-circle me-2"></i>Take AI Quiz
                    </a>
                  </div>
                  
                  @if(session('error'))
                    <!-- Error Placeholder -->
                    <div id="assessmentError" class="alert alert-danger mt-3" style="display: none;" role="alert">
                      <i class="bi bi-exclamation-triangle me-2"></i>
                      <span id="assessmentErrorMsg">{{ session('error') }}</span>
                    </div>
                  @endif
                  
                  <!-- Quiz Completion Notice -->
                  <div id="quizCompletionNotice" class="alert alert-success mt-3" style="display: none;">
                    <i class="bi bi-check-circle me-2"></i>
                    <strong>Quiz Completed!</strong> You can now complete your registration.
                  </div>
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
              <img src="{{ asset('assets/pals-logo.png') }}" alt="PALS Logo" class="img-fluid" style="width: 16px; height: 28px;">
              <span>© 2025 PALS</span>
            </div>
            <div>Peer-Assisted Learning System</div>
          </div>
        </div>
      </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    <script src="{{ asset('js/tutor.js') }}"></script>
   
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Check if quiz has been completed
        const quizCompleted = sessionStorage.getItem('tutor_quiz_completed');
        
        if (quizCompleted === 'true') {
          // Enable the complete registration button
          const completeBtn = document.getElementById('completeRegistrationBtn');
          const notice = document.getElementById('quizCompletionNotice');
          if (completeBtn) {
            completeBtn.disabled = false;
            completeBtn.classList.remove('btn-outline-secondary');
            completeBtn.classList.add('btn-success');
          }
          if (notice) {
            notice.style.display = 'block';
          }
        }
        
        // Handle complete registration button click
        const completeBtnRef = document.getElementById('completeRegistrationBtn');
        if (!completeBtnRef) return;
        completeBtnRef.addEventListener('click', async function() {
          if (this.disabled) {
            alert('Please complete the AI quiz first before proceeding with registration.');
            return;
          }

          try {
            const response = await fetch("{{ url('/tutor/assessment/submit') }}", {
              method: "POST",
              headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
              },
              body: JSON.stringify({
                quiz_completed: true
              })
            });

            if (!response.ok) {
              const text = await response.text();
              console.error("Server error:", text);
              alert("Something went wrong: " + text);
              return;
            }

            const data = await response.json();
            console.log("Backend response:", data);

            alert("Registration submitted successfully! We will review your application and get back to you soon.");

            // Clear quiz flag client-side
            sessionStorage.removeItem('tutor_quiz_completed');

            // Redirect to dashboard or profile
            window.location.href = '{{ url("student/profile") }}';

          } catch (error) {
            console.error("Fetch error:", error);
            alert("Unexpected error occurred. Please try again.");
          }
        });
      });
    </script>
    
  </body>
</html>
