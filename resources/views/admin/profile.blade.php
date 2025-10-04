<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Profile - PALS Admin</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"/>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    />
    <link rel="icon" href="{{ asset('assets/pals-logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="dashboard-wrapper d-flex">
        @include('admin.partials.sidebar')

        <!-- Main content -->
        <main class="main flex-grow-1">
            @include('admin.partials.topbar')
            
            <div class="container-xxl py-3 profile-page">
                <div class="row">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h3 mb-0" style="color: #111;">Profile</h1>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Profile Summary Card -->
                    <div class="col-lg-4 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="card-title mb-0" style="color: #111;">Profile Summary</h5>
                            </div>
                            <div class="card-body text-center">
                                <div class="admin-avatar mb-3">
                                    <div class="avatar-circle mx-auto" style="width: 100px; height: 100px; font-size: 2.5rem;">
                                        @if($user->photo_file_name)
                                            <img src="{{ asset('storage/profile_images/' . $user->photo_file_name) }}" 
                                                 alt="Profile Photo" 
                                                 class="profile-photo"
                                                 style="z-index: 10; position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                                                 onerror="console.log('Image failed to load:', this.src); this.style.display='none'; this.nextElementSibling.style.display='block';"
                                                 onload="console.log('Image loaded successfully:', this.src);">
                                            <i class="bi bi-person-fill" style="display: none;"></i>
                                        @else
                                            <i class="bi bi-person-fill"></i>
                                        @endif
                                    </div>
                                </div>
                                <h4 class="mb-1" style="color: #111;">{{ $user->first_name }} {{ $user->last_name }}</h4>
                                <p class="text-muted mb-3">{{ $user->email }}</p>
                                <div class="d-flex justify-content-center mb-3">
                                    @if($user->role_id == 1)
                                        <span class="badge bg-primary">Super Admin</span>
                                    @else
                                        <span class="badge bg-secondary">Admin</span>
                                    @endif
                                </div>
                                <div class="text-muted small">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    Member since {{ $user->created_at->format('M Y') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Information Card -->
                    <div class="col-lg-8 mb-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="card-title mb-0" style="color: #111;">Profile Information</h5>
                            </div>
                            <div class="card-body">
                                <form id="profileForm" method="POST" action="{{ url('admin/profile/update') }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="first_name" class="form-label" style="color: #111;">First Name</label>
                                            <input type="text" class="form-control" id="first_name" name="first_name" 
                                                   value="{{ $user->first_name }}" required>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="last_name" class="form-label" style="color: #111;">Last Name</label>
                                            <input type="text" class="form-control" id="last_name" name="last_name" 
                                                   value="{{ $user->last_name }}" required>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label" style="color: #111;">Email Address</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="{{ $user->email }}" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="role" class="form-label" style="color: #111;">Role</label>
                                            <input type="text" class="form-control" id="role" 
                                                   value="{{ $user->role_id == 1 ? 'Super Admin' : 'Admin' }}" 
                                                   readonly 
                                                   style="background-color: #f8f9fa; cursor: not-allowed;">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="status" class="form-label" style="color: #111;">Status</label>
                                            <div class="d-flex align-items-center">
                                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }} me-2">
                                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="created_at" class="form-label" style="color: #111;">Member Since</label>
                                        <input type="text" class="form-control" id="created_at" 
                                               value="{{ $user->created_at->format('F j, Y') }}" 
                                               readonly 
                                               style="background-color: #f8f9fa; cursor: not-allowed;">
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-lg me-1"></i>Update Profile
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                                            <i class="bi bi-arrow-clockwise me-1"></i>Reset
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="row">
                    <!-- Photo Upload Section -->
                    <div class="col-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="card-title mb-0" style="color: #111;">Profile Photo</h5>
                            </div>
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-lg-4 text-center mb-4 mb-lg-0">
                                        <div class="admin-avatar mx-auto" style="width: 150px; height: 150px;">
                                            <div class="avatar-circle" style="width: 150px; height: 150px; font-size: 4rem;">
                                                @if($user->photo_file_name)
                                                    <img src="{{ asset('storage/profile_images/' . $user->photo_file_name) }}" 
                                                         alt="Profile Photo" 
                                                         class="profile-photo"
                                                         style="z-index: 10; position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
                                                         onerror="console.log('Photo upload image failed to load:', this.src); this.style.display='none'; this.nextElementSibling.style.display='block';"
                                                         onload="console.log('Photo upload image loaded successfully:', this.src);">
                                                    <i class="bi bi-person-fill" style="display: none;"></i>
                                                @else
                                                    <i class="bi bi-person-fill"></i>
                                                @endif
                                            </div>
                                        </div>
                                        @if($user->photo_file_name)
                                            <p class="text-muted small mt-2">Current Photo</p>
                                        @else
                                            <p class="text-muted small mt-2">No photo uploaded</p>
                                        @endif
                                    </div>
                                    <div class="col-lg-8">
                                        <form id="photoForm" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="photo" class="form-label" style="color: #111;">Upload New Photo</label>
                                                <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                                                <div class="form-text">Supported formats: JPG, PNG, GIF. Max size: 2MB</div>
                                            </div>
                                            <div class="d-flex gap-2 flex-wrap">
                                                <button type="submit" class="btn btn-primary" id="uploadBtn">
                                                    <i class="bi bi-upload me-1"></i>Upload Photo
                                                </button>
                                                @if($user->photo_file_name)
                                                    <button type="button" class="btn btn-outline-danger" id="removePhotoBtn">
                                                        <i class="bi bi-trash me-1"></i>Remove Photo
                                                    </button>
                                                @endif
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Change Password Card -->
                    <div class="col-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-white border-0 py-3">
                                <h5 class="card-title mb-0" style="color: #111;">Change Password</h5>
                            </div>
                            <div class="card-body">
                                <form id="passwordForm" method="POST" action="{{ url('admin/profile/change-password') }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label" style="color: #111;">Current Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                                <i class="bi bi-eye" id="current_password_icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="new_password" class="form-label" style="color: #111;">New Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password')">
                                                <i class="bi bi-eye" id="new_password_icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirm_password" class="form-label" style="color: #111;">Confirm New Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                            <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password')">
                                                <i class="bi bi-eye" id="confirm_password_icon"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn-warning w-100">
                                        <i class="bi bi-key me-1"></i>Change Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                </div>
                <h5 class="mb-3" style="color: #111;">Success!</h5>
                <p id="successMessage" class="mb-3" style="color: #666;"></p>
                <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <div class="mb-3">
                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                </div>
                <h5 class="mb-3" style="color: #111;">Error!</h5>
                <p id="errorMessage" class="mb-3" style="color: #666;"></p>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden elements for session messages -->
<div id="success-message" style="display: none;">{{ session('success') }}</div>
<div id="error-message" style="display: none;">{{ session('error') }}</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle profile form submission
    document.getElementById('profileForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update the sidebar admin name
                updateSidebarAdminName(data.user.first_name, data.user.last_name);
                showSuccessModal(data.message || 'Profile updated successfully!');
            } else {
                showErrorModal(data.message || 'Failed to update profile.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorModal('An error occurred while updating profile.');
        });
    });

    // Handle password form submission
    document.getElementById('passwordForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const currentPassword = document.getElementById('current_password').value;
        const newPassword = document.getElementById('new_password').value;
        const confirmPassword = document.getElementById('confirm_password').value;
        
        console.log('Password change attempt:', {
            hasCurrentPassword: !!currentPassword,
            hasNewPassword: !!newPassword,
            hasConfirmPassword: !!confirmPassword,
            passwordsMatch: newPassword === confirmPassword
        });
        
        if (newPassword !== confirmPassword) {
            showErrorModal('New passwords do not match.');
            return;
        }
        
        if (newPassword.length < 8) {
            showErrorModal('New password must be at least 8 characters long.');
            return;
        }
        
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => {
            console.log('Password change response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Password change response data:', data);
            if (data.success) {
                showSuccessModal(data.message || 'Password changed successfully!');
                this.reset();
            } else {
                showErrorModal(data.message || 'Failed to change password.');
            }
        })
        .catch(error => {
            console.error('Password change error:', error);
            showErrorModal('An error occurred while changing password.');
        });
    });

    // Photo file input change event for preview
    document.getElementById('photo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // Validate file type
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                showErrorModal('Please select a valid image file (JPG, PNG, or GIF).');
                this.value = '';
                return;
            }
            
            // Validate file size (2MB = 2 * 1024 * 1024 bytes)
            const maxSize = 2 * 1024 * 1024;
            if (file.size > maxSize) {
                showErrorModal('File size must be less than 2MB.');
                this.value = '';
                return;
            }
            
            // Show loading state
            updatePhotoStatus('Loading preview...');
            
            // Create preview URL
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewUrl = e.target.result;
                console.log('Preview URL created:', previewUrl);
                
                // Update all profile photos with preview
                updateProfilePhotos(previewUrl);
                
                // Show preview status
                updatePhotoStatus('Preview: ' + file.name);
            };
            reader.onerror = function() {
                updatePhotoStatus('Error loading preview');
                showErrorModal('Error loading image preview. Please try again.');
            };
            reader.readAsDataURL(file);
        } else {
            // Reset to original photo if no file selected
            const originalPhotoUrl = '{{ $user->photo_file_name ? asset("storage/profile_images/" . $user->photo_file_name) : null }}';
            updateProfilePhotos(originalPhotoUrl);
            updatePhotoStatus('{{ $user->photo_file_name ? "Current Photo" : "No photo uploaded" }}');
        }
    });

    // Photo upload form
    document.getElementById('photoForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const fileInput = document.getElementById('photo');
        if (!fileInput.files[0]) {
            showErrorModal('Please select a photo to upload.');
            return;
        }
        
        const formData = new FormData(this);
        const uploadBtn = document.getElementById('uploadBtn');
        const originalText = uploadBtn.innerHTML;
        
        // Show loading state
        uploadBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Uploading...';
        uploadBtn.disabled = true;
        
        fetch('{{ url("admin/profile/upload-photo") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Photo upload response:', data);
            if (data.success) {
                showSuccessModal(data.message || 'Photo uploaded successfully!');
                // Update all profile photos on the page with the actual uploaded URL
                console.log('Updating profile photos with uploaded URL:', data.photo_url);
                updateProfilePhotos(data.photo_url);
                updatePhotoStatus('Current Photo');
                
                // Don't refresh the page, just update the photos
                // setTimeout(() => {
                //     window.location.reload();
                // }, 1500);
            } else {
                showErrorModal(data.message || 'Failed to upload photo.');
                // Reset to original photo on error
                const originalPhotoUrl = '{{ $user->photo_file_name ? asset("storage/profile_images/" . $user->photo_file_name) : null }}';
                updateProfilePhotos(originalPhotoUrl);
                updatePhotoStatus('{{ $user->photo_file_name ? "Current Photo" : "No photo uploaded" }}');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showErrorModal('An error occurred while uploading photo.');
            // Reset to original photo on error
            const originalPhotoUrl = '{{ $user->photo_file_name ? asset("storage/profile_images/" . $user->photo_file_name) : null }}';
            updateProfilePhotos(originalPhotoUrl);
            updatePhotoStatus('{{ $user->photo_file_name ? "Current Photo" : "No photo uploaded" }}');
        })
        .finally(() => {
            // Reset button state
            uploadBtn.innerHTML = originalText;
            uploadBtn.disabled = false;
            // Don't reset the form to keep the preview
            // this.reset();
        });
    });

    // Remove photo functionality
    document.getElementById('removePhotoBtn')?.addEventListener('click', function() {
        if (confirm('Are you sure you want to remove your profile photo?')) {
            const removeBtn = this;
            const originalText = removeBtn.innerHTML;
            
            // Show loading state
            removeBtn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Removing...';
            removeBtn.disabled = true;
            
            fetch('{{ url("admin/profile/remove-photo") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showSuccessModal(data.message || 'Photo removed successfully!');
                    // Update all profile photos on the page
                    updateProfilePhotos(null);
                    // Hide remove button
                    removeBtn.style.display = 'none';
                    
                    // Refresh the page after a short delay to ensure photo is removed
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showErrorModal(data.message || 'Failed to remove photo.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showErrorModal('An error occurred while removing photo.');
            })
            .finally(() => {
                // Reset button state
                removeBtn.innerHTML = originalText;
                removeBtn.disabled = false;
            });
        }
    });

    // Check for session messages
    const successMessage = document.getElementById('success-message').textContent;
    const errorMessage = document.getElementById('error-message').textContent;
    
    if (successMessage) {
        showSuccessModal(successMessage);
    }
    if (errorMessage) {
        showErrorModal(errorMessage);
    }

    // Add logout functionality
    const logoutLinks = document.querySelectorAll('.logout-link');
    console.log('Found logout links in profile page:', logoutLinks.length);
    
    logoutLinks.forEach((link, index) => {
        console.log(`Profile page logout link ${index}:`, link);
        link.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Profile page logout link clicked');
            openModal('customModal');
        });
    });
});

function resetForm() {
    document.getElementById('profileForm').reset();
    // Reset to original values
    document.getElementById('first_name').value = '{{ $user->first_name }}';
    document.getElementById('last_name').value = '{{ $user->last_name }}';
    document.getElementById('email').value = '{{ $user->email }}';
}

function showSuccessModal(message) {
    const successMessage = document.getElementById('successMessage');
    if (successMessage) {
        successMessage.textContent = message;
    }

    const modalElement = document.getElementById('successModal');
    if (modalElement && typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(modalElement, {
            backdrop: true,
            keyboard: true,
            focus: true
        });
        modal.show();
    }
}

function showErrorModal(message) {
    const errorMessage = document.getElementById('errorMessage');
    if (errorMessage) {
        errorMessage.textContent = message;
    }

    const modalElement = document.getElementById('errorModal');
    if (modalElement && typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(modalElement, {
            backdrop: true,
            keyboard: true,
            focus: true
        });
        modal.show();
    }
}

function updateSidebarAdminName(firstName, lastName) {
    // Update desktop sidebar admin name
    const desktopAdminNames = document.querySelectorAll('.admin-name');
    desktopAdminNames.forEach(element => {
        element.textContent = `${firstName} ${lastName}`;
    });
    
    // Update profile summary in the same page
    const profileSummaryName = document.querySelector('.admin-info h4');
    if (profileSummaryName) {
        profileSummaryName.textContent = `${firstName} ${lastName}`;
    }
    
    // Update form field values to reflect changes
    document.getElementById('first_name').value = firstName;
    document.getElementById('last_name').value = lastName;
}

function updateProfilePhotos(photoUrl) {
    console.log('updateProfilePhotos called with URL:', photoUrl);
    const profilePhotos = document.querySelectorAll('.profile-photo');
    const fallbackIcons = document.querySelectorAll('.avatar-circle i');
    
    console.log('Found profile photos:', profilePhotos.length);
    console.log('Found fallback icons:', fallbackIcons.length);
    
    if (photoUrl) {
        // Show photos, hide icons
        profilePhotos.forEach((photo, index) => {
            console.log(`Updating photo ${index} with src:`, photoUrl);
            photo.src = photoUrl;
            photo.style.display = 'block';
        });
        fallbackIcons.forEach((icon, index) => {
            console.log(`Hiding icon ${index}`);
            icon.style.display = 'none';
        });
        
        // Show remove button
        const removeBtn = document.getElementById('removePhotoBtn');
        if (removeBtn) {
            removeBtn.style.display = 'inline-block';
        }
        
        // Update status text
        updatePhotoStatus('Current Photo');
    } else {
        // Hide photos, show icons
        profilePhotos.forEach(photo => {
            photo.style.display = 'none';
        });
        fallbackIcons.forEach(icon => {
            icon.style.display = 'block';
        });
        
        // Hide remove button
        const removeBtn = document.getElementById('removePhotoBtn');
        if (removeBtn) {
            removeBtn.style.display = 'none';
        }
        
        // Update status text
        updatePhotoStatus('No photo uploaded');
    }
}

function updatePhotoStatus(statusText) {
    const statusTexts = document.querySelectorAll('.text-muted.small');
    statusTexts.forEach(text => {
        if (text.textContent.includes('Current Photo') || 
            text.textContent.includes('No photo') || 
            text.textContent.includes('Preview:') ||
            text.textContent.includes('Loading preview')) {
            text.textContent = statusText;
            
            // Add visual styling for preview state
            if (statusText.includes('Preview:')) {
                text.style.color = '#0d6efd'; // Bootstrap primary color
                text.style.fontWeight = '500';
            } else if (statusText.includes('Loading preview')) {
                text.style.color = '#6c757d'; // Bootstrap muted color
                text.style.fontStyle = 'italic';
            } else {
                text.style.color = '#6c757d'; // Reset to default
                text.style.fontWeight = 'normal';
                text.style.fontStyle = 'normal';
            }
        }
    });
}

function refreshPageData() {
    // This function can be called to refresh any data on the page
    // For now, we'll just show a message that data has been updated
    console.log('Page data refreshed');
}

function togglePassword(fieldId) {
    const passwordField = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '_icon');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        passwordField.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// Modal Functions for logout
function openModal(modalId) {
    console.log('openModal called with ID:', modalId);
    const modalElement = document.getElementById(modalId);
    if (!modalElement) {
        console.error('Modal element not found:', modalId);
        return;
    }
    
    console.log('Modal element found:', modalElement);
    
    // Check if Bootstrap is available
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap is not loaded');
        return;
    }
    
    console.log('Bootstrap is available');
    
    // Get existing modal instance or create new one
    let modal = bootstrap.Modal.getInstance(modalElement);
    if (!modal) {
        console.log('Creating new modal instance');
        modal = new bootstrap.Modal(modalElement, {
            backdrop: true,
            keyboard: true,
            focus: true
        });
    } else {
        console.log('Using existing modal instance');
    }
    
    console.log('About to show modal');
    modal.show();
    console.log('Modal show called');
}
</script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous">
    </script>
    <script src="{{asset('js/admin.js')}}"></script>

    @include('admin.partials.modals')
</body>
</html>
