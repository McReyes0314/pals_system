document.addEventListener("DOMContentLoaded", () => {
    // Check if Bootstrap is loaded
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap is not loaded. Please check if Bootstrap JavaScript is included.');
        return;
    }

    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize modals only when needed for better performance
    // Don't pre-initialize all modals to avoid performance issues

    // Show success/error modals if there are session messages
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');
    
    if (successMessage && successMessage.textContent.trim()) {
        showSuccessModal(successMessage.textContent);
    }
    
    if (errorMessage && errorMessage.textContent.trim()) {
        showErrorModal(errorMessage.textContent);
    }

    // Test modal functionality
    console.log('Admin JS loaded successfully. Bootstrap available:', typeof bootstrap !== 'undefined');
    
    // Check if customModal exists
    const customModal = document.getElementById('customModal');
    console.log('Custom modal element:', customModal);
    
    // Add event listeners for logout links
    const logoutLinks = document.querySelectorAll('.logout-link');
    console.log('Found logout links:', logoutLinks.length);
    
    logoutLinks.forEach((link, index) => {
        console.log(`Logout link ${index}:`, link);
        link.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Logout link clicked');
            openModal('customModal');
        });
    });
    
    // Check again after a short delay in case of timing issues
    setTimeout(() => {
        const customModalDelayed = document.getElementById('customModal');
        console.log('Custom modal element (delayed check):', customModalDelayed);
    }, 1000);
    
    // Make test functions available globally for debugging
    window.testModal = function(modalId) {
        console.log('Testing modal:', modalId);
        openModal(modalId);
    };
    
    window.testLogoutModal = function() {
        console.log('Testing logout modal');
        openModal('customModal');
    };
    
    window.testEditModal = function() {
        console.log('Testing edit modal');
        const testButton = {
            getAttribute: function(attr) {
                const testData = {
                    'data-edit-admin-id': '1',
                    'data-edit-first-name': 'Test',
                    'data-edit-last-name': 'Admin',
                    'data-edit-email': 'test@example.com'
                };
                return testData[attr];
            }
        };
        openEditModal(testButton);
    };
});

// Modal Functions
function openModal(modalId) {
    console.log('openModal called with ID:', modalId);
    const modalElement = document.getElementById(modalId);
    if (!modalElement) {
        console.error('Modal element not found:', modalId);
        console.log('Available elements with modal class:', document.querySelectorAll('.modal'));
        console.log('All elements with ID containing modal:', document.querySelectorAll('[id*="modal"]'));
        return;
    }
    
    console.log('Modal element found:', modalElement);
    
    // Check if Bootstrap is available
    if (typeof bootstrap === 'undefined') {
        console.error('Bootstrap is not loaded');
        console.log('Available window properties:', Object.keys(window));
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
    
    // Ensure modal content is clickable
    modalElement.addEventListener('shown.bs.modal', function () {
        const modalContent = modalElement.querySelector('.modal-content');
        if (modalContent) {
            modalContent.style.pointerEvents = 'auto';
            modalContent.style.position = 'relative';
            modalContent.style.zIndex = '1055';
        }
        
        // Ensure all form elements are clickable
        const formElements = modalElement.querySelectorAll('input, button, select, textarea');
        formElements.forEach(element => {
            element.style.pointerEvents = 'auto';
        });
    }, { once: true });
    
    console.log('About to show modal');
    modal.show();
    console.log('Modal show called');
}

function closeModal(modalId) {
    const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
    if (modal) {
        modal.hide();
    }
}

// Edit Admin Modal
function openEditModal(button, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    console.log('Edit button clicked', button);
    const adminId = button.getAttribute('data-edit-admin-id');
    const firstName = button.getAttribute('data-edit-first-name');
    const lastName = button.getAttribute('data-edit-last-name');
    const email = button.getAttribute('data-edit-email');

    console.log('Admin data:', { adminId, firstName, lastName, email });

    // Check if form elements exist
    const adminIdField = document.getElementById('edit_admin_id');
    const firstNameField = document.getElementById('edit_first_name');
    const lastNameField = document.getElementById('edit_last_name');
    const emailField = document.getElementById('edit_email');

    if (!adminIdField || !firstNameField || !lastNameField || !emailField) {
        console.error('Form fields not found');
        return;
    }

    adminIdField.value = adminId;
    firstNameField.value = firstName;
    lastNameField.value = lastName;
    emailField.value = email;

    openModal('editAdminModal');
}

// Edit Tutor Modal
function openEditTutorModal(button, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    console.log('Edit tutor button clicked', button);
    const tutorId = button.getAttribute('data-edit-tutor-id');
    const firstName = button.getAttribute('data-edit-first-name');
    const lastName = button.getAttribute('data-edit-last-name');
    const email = button.getAttribute('data-edit-email');

    console.log('Tutor data:', { tutorId, firstName, lastName, email });

    // Check if form elements exist
    const tutorIdField = document.getElementById('edit_tutor_id');
    const firstNameField = document.getElementById('edit_first_name');
    const lastNameField = document.getElementById('edit_last_name');
    const emailField = document.getElementById('edit_email');

    if (!tutorIdField || !firstNameField || !lastNameField || !emailField) {
        console.error('Tutor form fields not found');
        return;
    }

    tutorIdField.value = tutorId;
    firstNameField.value = firstName;
    lastNameField.value = lastName;
    emailField.value = email;

    openModal('editTutorModal');
}

// Remove Admin Modal
function openRemoveModal(button, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    console.log('Remove button clicked', button);
    const adminId = button.getAttribute('data-admin-id');
    const adminName = button.getAttribute('data-admin-name');

    console.log('Admin to remove:', { adminId, adminName });

    // Check if elements exist
    const adminIdField = document.getElementById('removeAdminId');
    const adminNameField = document.getElementById('removeAdminName');

    if (!adminIdField || !adminNameField) {
        console.error('Remove modal elements not found');
        return;
    }

    adminIdField.value = adminId;
    adminNameField.textContent = adminName;

    openModal('removeAdminModal');
}

// Edit Student Modal
function openEditStudentModal(button, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    console.log('Edit student button clicked', button);
    const studentId = button.getAttribute('data-edit-student-id');
    const firstName = button.getAttribute('data-edit-first-name');
    const lastName = button.getAttribute('data-edit-last-name');
    const email = button.getAttribute('data-edit-email');

    console.log('Student data:', { studentId, firstName, lastName, email });

    // Check if form elements exist
    const studentIdField = document.getElementById('edit_student_id');
    const firstNameField = document.getElementById('edit_student_first_name');
    const lastNameField = document.getElementById('edit_student_last_name');
    const emailField = document.getElementById('edit_student_email');

    if (!studentIdField || !firstNameField || !lastNameField || !emailField) {
        console.error('Student form fields not found');
        return;
    }

    studentIdField.value = studentId;
    firstNameField.value = firstName;
    lastNameField.value = lastName;
    emailField.value = email;

    openModal('editStudentModal');
}

// Remove Student Modal
function openRemoveStudentModal(button, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    console.log('Remove student button clicked', button);
    const studentId = button.getAttribute('data-student-id');
    const studentName = button.getAttribute('data-student-name');

    console.log('Student to remove:', { studentId, studentName });

    // Check if elements exist
    const studentIdField = document.getElementById('removeStudentId');
    const studentNameField = document.getElementById('removeStudentName');

    if (!studentIdField || !studentNameField) {
        console.error('Remove student modal elements not found');
        return;
    }

    studentIdField.value = studentId;
    studentNameField.textContent = studentName;

    openModal('removeStudentModal');
}

// Success Modal - Optimized for better performance
function showSuccessModal(message) {
    const successMessage = document.getElementById('successMessage');
    if (successMessage) {
        successMessage.textContent = message;
    }
    
    // Use direct Bootstrap modal show for better performance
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

// Error Modal - Optimized for better performance
function showErrorModal(message) {
    const errorMessage = document.getElementById('errorMessage');
    if (errorMessage) {
        errorMessage.textContent = message;
    }
    
    // Use direct Bootstrap modal show for better performance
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

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });

    return isValid;
}

// Function to refresh page data after changes
function refreshPageData() {
    // Reload the current page to show updated data
    window.location.reload();
}

// Function to update admin/student row data without full page reload
function updateRowData(rowId, newData) {
    const row = document.querySelector(`[data-admin-id="${rowId}"]`) || 
                document.querySelector(`[data-student-id="${rowId}"]`);
    
    if (row) {
        const rowElement = row.closest('.admin-acc-row');
        if (rowElement) {
            // Update name
            const nameCol = rowElement.querySelector('.col-name');
            if (nameCol && newData.name) {
                nameCol.innerHTML = `<div class="d-flex align-items-center">
                    <i class="bi bi-person me-2 text-muted"></i>
                    ${newData.name}
                </div>`;
            }
            
            // Update email
            const emailCol = rowElement.querySelector('.col-username');
            if (emailCol && newData.email) {
                emailCol.innerHTML = `<div class="d-flex align-items-center">
                    <i class="bi bi-envelope me-2 text-muted"></i>
                    ${newData.email}
                </div>`;
            }
            
            // Update status
            const statusCol = rowElement.querySelector('.col-status');
            if (statusCol && newData.status !== undefined) {
                const badgeClass = newData.status ? 'bg-success' : 'bg-secondary';
                const statusText = newData.status ? 'Active' : 'Inactive';
                statusCol.innerHTML = `<span class="badge ${badgeClass}">${statusText}</span>`;
            }
        }
    }
}

// Add form validation to admin forms
document.addEventListener('DOMContentLoaded', function() {
    const addAdminForm = document.getElementById('addAdminForm');
    if (addAdminForm) {
        addAdminForm.addEventListener('submit', function(e) {
            if (!validateForm('addAdminForm')) {
                e.preventDefault();
            }
        });
    }

    const editAdminForm = document.getElementById('editAdminForm');
    if (editAdminForm) {
        editAdminForm.addEventListener('submit', function(e) {
            if (!validateForm('editAdminForm')) {
                e.preventDefault();
            }
        });
    }

    const editStudentForm = document.getElementById('editStudentForm');
    if (editStudentForm) {
        editStudentForm.addEventListener('submit', function(e) {
            if (!validateForm('editStudentForm')) {
                e.preventDefault();
            }
        });
    }
});