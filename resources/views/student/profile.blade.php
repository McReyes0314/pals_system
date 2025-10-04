<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>My Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/student.css') }}" />
    <style>
      /* Page-specific styles */
      .profile-card{border:1px solid #eee;border-radius:12px}
      .meta{font-size:.8rem;color:#6c757d}
      .calendar td{width:36px;height:36px;text-align:center}
      .calendar .active{background:#111;color:#fff;border-radius:6px}
      .buddy{border:1px solid #eee;border-radius:10px;padding:10px}
      .subjects-modal-grid .form-check{padding:8px 12px;border:1px solid #e9ecef;border-radius:8px;background:#f8f9fa;transition:all 0.2s ease;margin-bottom:8px}
      .subjects-modal-grid .form-check:hover{background:#e9ecef;border-color:#007bff}
      .subjects-modal-grid .form-check-input:checked + .form-check-label{color:#007bff;font-weight:500}
      .subjects-modal-grid .form-check-input:checked ~ .form-check{background:#e3f2fd;border-color:#007bff}
      .badge .btn-close{font-size:0.6rem;padding:0.2rem}
      .main{height:100vh;overflow-y:auto;padding-bottom:80px}
      .container-xxl{max-height:calc(100vh - 120px);overflow-y:auto}
      /* Custom Dropdown Styles */
      .custom-dropdown-container{position:relative;width:100%;overflow:visible}
      .custom-dropdown-trigger{display:flex;align-items:center;justify-content:space-between;padding:12px 16px;background-color:#fff;border:2px solid #e9ecef;border-radius:8px;cursor:pointer;transition:all 0.2s ease;min-height:50px}
      .custom-dropdown-trigger:hover{border-color:#111;box-shadow:0 4px 8px rgba(0,0,0,0.1)}
      .custom-dropdown-trigger.active{border-color:#111;box-shadow:0 0 0 3px rgba(17,17,17,0.1)}
      .dropdown-text{font-size:14px;color:#333;flex:1}
      .dropdown-text.placeholder{color:#6c757d;font-style:italic}
      .dropdown-arrow{font-size:14px;color:#6c757d;transition:transform 0.3s ease}
      .custom-dropdown-trigger.active .dropdown-arrow{transform:rotate(180deg)}
      .custom-dropdown-menu{position:absolute;top:100%;left:0;right:0;background:#fff;border:2px solid #e9ecef;border-top:none;border-radius:0 0 8px 8px;box-shadow:0 4px 12px rgba(0,0,0,0.15);max-height:240px;overflow-y:auto;display:none;z-index:9999}
      .custom-dropdown-menu.show{display:block !important}
      .custom-dropdown-options{padding:8px 0}
      .custom-dropdown-option{padding:12px 16px;cursor:pointer;transition:all 0.2s ease;display:flex;align-items:center;border-left:3px solid transparent}
      .custom-dropdown-option:hover{background-color:#f8f9fa;color:#111;border-left-color:#111}
      .custom-dropdown-option.selected{background-color:#111;color:white;font-weight:500;border-left-color:#111}
      .custom-dropdown-option.selected:hover{background-color:#111;color:white}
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

        @php
          $authUser = auth('user')->user();
          $studentModel = $authUser ? \App\Models\Student::where('user_id', $authUser->id)->first() : null;
        @endphp

        <div class="container-xxl py-3">
          <!-- Page Header -->
          <div class="page-header">
            <h4>Profile</h4>
          </div>
          
          <p class="text-muted small">Manage your personal information and preferences</p>
          <div class="row g-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="fw-semibold mb-3">Profile Information</div>
                  
                  @if ($errors->any())
                    <div class="alert alert-danger">
                      <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                          <li>{{ $error }}</li>
                        @endforeach
                      </ul>
                    </div>
                  @endif
                  
                <div class="profile-section">
                    <form action="{{ url('student/profile/update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                      <!-- Profile Image Section -->
                      <div class="row mb-4">
                        <div class="col-12">
                          <div class="d-flex align-items-center gap-3">
                            <div class="profile-image-container position-relative">
                              <div class="profile-image-preview" id="profileImagePreview" style="width: 80px; height: 80px; border-radius: 50%; background: #e9ecef; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                @if($authUser->photo_file_name)
                                  <img src="{{ asset('storage/profile_images/' . $authUser->photo_file_name) }}" 
                                       alt="Profile" 
                                       style="width: 100%; height: 100%; object-fit: cover;"
                                       onerror="console.log('Image failed to load:', this.src); this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                       onload="console.log('Image loaded successfully:', this.src);">
                                  <i class="bi bi-person" style="font-size: 2rem; color: #6c757d; display: none;"></i>
                                @else
                                  <i class="bi bi-person" style="font-size: 2rem; color: #6c757d;"></i>
                                @endif
                              </div>
                              <label for="profileImage" class="btn btn-sm btn-outline-secondary position-absolute bottom-0 end-0" style="border-radius: 50%; width: 28px; height: 28px; padding: 0; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-camera" style="font-size: 0.8rem;"></i>
                              </label>
                              <input type="file" id="profileImage" name="photo_file_name" accept="image/*" style="display: none;" onchange="previewProfileImage(this)">
                            </div>
                            <div>
                              <h6 class="mb-1">Profile Picture</h6>
                              <p class="text-muted small mb-0">Click the camera icon to upload a new profile picture</p>
                              <small class="text-muted">Recommended: 200x200px, JPG/PNG format</small>
                            </div>
                          </div>
                        </div>
                      </div>
                      <input type="hidden" name="user_id" value="{{ $authUser->id }}" hidden>
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label for="firstName" class="form-label">First Name</label>
                          <input type="text" class="form-control" id="firstName" name="first_name" value="{{ old('first_name', $authUser->first_name) }}">
                        </div>
                        <div class="col-md-6">
                          <label for="lastName" class="form-label">Last Name</label>
                          <input type="text" class="form-control" id="lastName" name="last_name" value="{{ old('last_name', $authUser->last_name) }}">
                        </div>
                        <div class="col-md-6">
                          <label for="email" class="form-label">Email Address</label>
                          <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $authUser->email) }}">
                        </div>
                        <div class="col-md-6">
                          <label for="studentId" class="form-label">Student ID</label>
                          <input type="text" class="form-control" id="studentId" name="student_id" value="{{ old('student_id', $studentModel ? $studentModel->student_id : '') }}">
                        </div>
                        <div class="col-12">
                          <button type="submit" class="btn btn-primary" id="updateProfileBtn">Update Profile</button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>


          </div>
        @include('student.partials.footer')
      </div>
    </main>
  </div>

  @include('student.partials.tutor-verification-modal')


    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0">
            <h5 class="modal-title" id="successModalLabel">
              <i class="bi bi-check-circle-fill text-success me-2"></i>
              Success!
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center py-4">
            <div class="mb-3">
              <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
            </div>
            <h6 class="mb-2" id="successTitle">Profile Updated Successfully!</h6>
            <p class="text-muted mb-0" id="successMessage">Your profile information has been updated successfully.</p>
          </div>
          <div class="modal-footer border-0 justify-content-center">
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Continue</button>
          </div>
        </div>
      </div>
    </div>

    <!-- No Changes Modal -->
    <div class="modal fade" id="noChangesModal" tabindex="-1" aria-labelledby="noChangesModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="noChangesModalLabel">
              <i class="bi bi-info-circle text-info me-2"></i>
              No Changes Detected
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="text-center py-3">
              <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
              <h6 class="mt-3 mb-2">You didn't change anything!</h6>
              <p class="text-muted mb-0">Please make some changes to your profile before clicking the update button.</p>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/profile-validation.js') }}"></script>
    <script src="{{ asset('js/student.js') }}"></script>
    
    <script>
      // Show success modal if there's a success message
      document.addEventListener('DOMContentLoaded', function() {
        @if(session('success'))
          // Wait for DOM to be fully loaded
          setTimeout(function() {
            var modalElement = document.getElementById('successModal');
            var successTitle = document.getElementById('successTitle');
            var successMessage = document.getElementById('successMessage');
            
            if (modalElement && successTitle && successMessage) {
              successTitle.textContent = 'Profile Updated Successfully!';
              successMessage.textContent = '{{ session("success") }}';
              
              // Create and show modal
              var successModal = new bootstrap.Modal(modalElement);
              successModal.show();
            } else {
              // Fallback: show alert if modal elements not found
              alert('{{ session("success") }}');
            }
          }, 100);
        @endif
        
        @if(session('error'))
          // Show error alert if there's an error message
          alert('{{ session('error') }}');
        @endif
        
        // Test function to manually show success modal (for debugging)
        window.testSuccessModal = function() {
          var modalElement = document.getElementById('successModal');
          var successTitle = document.getElementById('successTitle');
          var successMessage = document.getElementById('successMessage');
          
          if (modalElement && successTitle && successMessage) {
            successTitle.textContent = 'Test Success Modal!';
            successMessage.textContent = 'This is a test message to verify the modal works.';
            
            var successModal = new bootstrap.Modal(modalElement);
            successModal.show();
            console.log('Success modal shown successfully');
          } else {
            console.error('Modal elements not found:', {
              modalElement: !!modalElement,
              successTitle: !!successTitle,
              successMessage: !!successMessage
            });
          }
        };

      });

      // Profile image preview function
      function previewProfileImage(input) {
        if (input.files && input.files[0]) {
          const reader = new FileReader();
          
          reader.onload = function(e) {
            const preview = document.getElementById('profileImagePreview');
            preview.innerHTML = `<img src="${e.target.result}" alt="Profile Preview" style="width: 100%; height: 100%; object-fit: cover;">`;
          };
          
          reader.readAsDataURL(input.files[0]);
        }
      }

      // Store original form values for comparison
      let originalValues = {};
      
      // Form submission debugging and validation
      document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form[action*="profile/update"]');
        const submitBtn = document.getElementById('updateProfileBtn');
        const fileInput = document.getElementById('profileImage');
        
        // Store original values when page loads
        if (form) {
          const inputs = form.querySelectorAll('input[type="text"], input[type="email"]');
          inputs.forEach(input => {
            originalValues[input.name] = input.value;
          });
          console.log('Original values stored:', originalValues);
        }
        
        if (form && submitBtn) {
          form.addEventListener('submit', function(e) {
            // Check if any changes were made
            let hasChanges = false;
            const inputs = form.querySelectorAll('input[type="text"], input[type="email"]');
            
            inputs.forEach(input => {
              if (originalValues[input.name] !== input.value) {
                hasChanges = true;
                console.log(`Change detected in ${input.name}: "${originalValues[input.name]}" -> "${input.value}"`);
              }
            });
            
            // Check if file is selected
            const hasFileChange = fileInput && fileInput.files.length > 0;
            if (hasFileChange) {
              hasChanges = true;
              console.log('File change detected:', fileInput.files[0]);
            }
            
            // If no changes, prevent form submission and show modal
            if (!hasChanges) {
              e.preventDefault();
              showNoChangesModal();
              return false;
            }
            
            console.log('Form submission started with changes');
            const formData = new FormData(form);
            console.log('Form data:');
            for (let [key, value] of formData.entries()) {
              if (value instanceof File) {
                console.log(key, 'File:', value.name, value.size, value.type);
              } else {
                console.log(key, value);
              }
            }
          });
        }
        
        // Function to show no changes modal
        function showNoChangesModal() {
          const modal = new bootstrap.Modal(document.getElementById('noChangesModal'));
          modal.show();
        }
      });
      
      // Function to show no changes modal
      function showNoChangesModal(customMessage = null) {
        const modal = new bootstrap.Modal(document.getElementById('noChangesModal'));
        const modalBody = document.querySelector('#noChangesModal .modal-body p');
        
        if (customMessage) {
          modalBody.textContent = customMessage;
        } else {
          modalBody.textContent = 'Please make some changes to your profile before clicking the update button.';
        }
        
        modal.show();
      }


      });
    </script>
  </body>
</html>



