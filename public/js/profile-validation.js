/**
 * Profile Form Validation
 * Prevents form submission when no changes are detected
 */

// Store original form values for comparison
let originalValues = {};

// Initialize profile validation
function initializeProfileValidation() {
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
        });
    }
}

// Function to show no changes modal
function showNoChangesModal(customMessage = null) {
    // Check if modal exists, if not create it
    let modal = document.getElementById('noChangesModal');
    if (!modal) {
        createNoChangesModal();
        modal = document.getElementById('noChangesModal');
    }
    
    const modalBody = modal.querySelector('.modal-body p');
    
    if (customMessage) {
        modalBody.textContent = customMessage;
    } else {
        modalBody.textContent = 'Please make some changes to your profile before clicking the update button.';
    }
    
    const bootstrapModal = new bootstrap.Modal(modal);
    bootstrapModal.show();
}

// Create the modal if it doesn't exist
function createNoChangesModal() {
    const modalHTML = `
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
    </div>`;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeProfileValidation();
});
