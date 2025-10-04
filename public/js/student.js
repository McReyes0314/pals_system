/* ========================================
   PALS Student Pages - Shared JavaScript
   ======================================== */

// Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
  
  /* ========================================
     BOOK SESSION FUNCTIONALITY
   ======================================== */
  
  // Initialize book session functionality if elements exist
  initializeBookSession();
  
  /* ========================================
     COMMON STUDENT PAGE FUNCTIONALITY
   ======================================== */
  
  // Initialize mobile sidebar functionality
  initializeMobileSidebar();
  
  // Initialize profile dropdown functionality
  initializeProfileDropdown();
  
  // Initialize common form enhancements
  initializeFormEnhancements();
  
  // Initialize responsive behavior
  initializeResponsiveBehavior();
  
});

/* ========================================
   BOOK SESSION FUNCTIONS
   ======================================== */

function initializeBookSession() {
  const subjectSelect = document.getElementById('subjectSelect');
  const findPeersBtn = document.getElementById('findPeersBtn');
  const peerFoundSection = document.getElementById('peerFoundSection');
  const backToSubjectBtn = document.getElementById('backToSubjectBtn');
  const scheduleSessionBtn = document.getElementById('scheduleSessionBtn');
  const selectButtons = document.querySelectorAll('.btn-outline-dark.btn-sm');
  
  // Initialize custom dropdown
  initializeCustomDropdown();
  
  if (subjectSelect && findPeersBtn) {
    // Progress indicator is initialized in the main DOMContentLoaded event
    
    // Add visual feedback for dropdown selection
    subjectSelect.addEventListener('focus', function() {
      this.style.borderColor = '#111';
      this.style.boxShadow = '0 0 0 3px rgba(17, 17, 17, 0.1)';
    });
    
    subjectSelect.addEventListener('blur', function() {
      if (this.value) {
        this.style.borderColor = '#111';
        this.style.boxShadow = 'none';
      } else {
        this.style.borderColor = '#e9ecef';
        this.style.boxShadow = 'none';
      }
    });
    
    // Enable/disable button based on subject selection
    subjectSelect.addEventListener('change', function() {
      if (this.value) {
        findPeersBtn.disabled = false;
        findPeersBtn.textContent = `Find peers for ${this.options[this.selectedIndex].text}`;
        // Add visual feedback for selection
        this.style.borderColor = '#111';
        this.style.backgroundColor = '#f8f9fa';
      } else {
        findPeersBtn.disabled = true;
        findPeersBtn.textContent = 'Find matching peers';
        this.style.borderColor = '#e9ecef';
        this.style.backgroundColor = 'white';
      }
    });

    // Handle form submission - show peer search section
    findPeersBtn.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      
      // Check if button is disabled
      if (this.disabled) {
        return;
      }
      
      const selectedSubject = subjectSelect.value;
      console.log('Selected subject:', selectedSubject);
      
      if (selectedSubject && selectedSubject.trim() !== '') {
        
        // Update progress indicator
        updateProgressIndicator(2);
        
        // Hide subject selection and show peer search section
        const subjectCard = findPeersBtn.closest('.card');
        if (subjectCard) {
          subjectCard.style.display = 'none';
          console.log('Subject card hidden');
        }
        
        // Directly proceed to peer search
        searchForPeers(selectedSubject);
      } else {
        showNotification('Please select a subject first.', 'warning');
        // Focus on the dropdown to help user
        const dropdownTrigger = document.getElementById('dropdownTrigger');
        if (dropdownTrigger) {
          dropdownTrigger.focus();
        }
      }
    });
  }

  // Handle back button - return to subject selection
  if (backToSubjectBtn) {
    backToSubjectBtn.addEventListener('click', function() {
      console.log('Back button clicked - returning to subject selection');
      
      // Add loading state to back button
      const originalText = this.innerHTML;
      this.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Loading...';
      this.disabled = true;
      
      // Update progress indicator
      updateProgressIndicator(1);
      
      // Show subject selection and hide peer found section
      const subjectCard = document.querySelector('.book-session-card');
      if (subjectCard) {
        subjectCard.style.display = 'block';
        console.log('Subject card shown');
      }
      if (peerFoundSection) {
        peerFoundSection.style.display = 'none';
        console.log('Peer found section hidden');
      }
      
      // Reset subject selection
      if (subjectSelect) {
        subjectSelect.value = '';
        subjectSelect.dispatchEvent(new Event('change'));
        console.log('Subject selection reset');
      }
      
      // Clear any selected session data
      sessionStorage.removeItem('selectedSession');
      console.log('Session data cleared');
      
      // Reset all book session buttons
      const bookSessionBtns = document.querySelectorAll('.book-session-btn');
      bookSessionBtns.forEach(btn => {
        btn.classList.remove('btn-success');
        btn.classList.add('btn-primary');
        btn.innerHTML = '<i class="bi bi-calendar-check me-2"></i>Book Session';
        btn.disabled = false;
      });
      console.log('All book session buttons reset');
      
      // Disable schedule session button
      if (scheduleSessionBtn) {
        scheduleSessionBtn.disabled = true;
        scheduleSessionBtn.classList.remove('btn-primary');
        scheduleSessionBtn.classList.add('btn-dark');
        scheduleSessionBtn.innerHTML = 'Schedule Session';
        console.log('Schedule session button disabled');
      }
      
      // Reset back button
      setTimeout(() => {
        this.innerHTML = originalText;
        this.disabled = false;
      }, 500);
      
      // Show success message
      showNotification('Returned to subject selection', 'success');
    });
  }

  // Handle tutor selection
  selectButtons.forEach(button => {
    button.addEventListener('click', function(e) {
      e.preventDefault();
      e.stopPropagation();
      
      // Remove active state from all buttons
      selectButtons.forEach(btn => {
        btn.classList.remove('btn-dark');
        btn.classList.add('btn-outline-dark');
        btn.textContent = 'Select';
      });
      
      // Add active state to clicked button
      this.classList.remove('btn-outline-dark');
      this.classList.add('btn-dark');
      this.textContent = 'Selected';
      
      // Enable schedule session button
      if (scheduleSessionBtn) {
        scheduleSessionBtn.disabled = false;
      }
      
      // Store selected tutor info
      const tutorId = this.getAttribute('data-tutor-id');
      const tutorName = this.getAttribute('data-tutor-name');
      
      if (tutorId) {
        sessionStorage.setItem('selectedTutor', tutorId);
        sessionStorage.setItem('selectedTutorName', tutorName);
      }
    });
  });

  // Handle schedule session form submission
  const scheduleSessionForm = document.getElementById('scheduleSessionForm');
  if (scheduleSessionForm) {
    console.log('Schedule session form found:', scheduleSessionForm);
    
    scheduleSessionForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      console.log('Schedule Session form submitted');
      
      // Check if a tutor is selected
      const selectedBtn = document.querySelector('.book-session-btn.btn-success');
      if (!selectedBtn) {
        console.log('No tutor selected');
        showNotification('Please select a tutor first by clicking "Book Session" on a tutor card.', 'warning');
        return;
      }
      
      // Check if session data is stored (this will be validated on the server side)
      console.log('Proceeding with form submission - server will validate session data');
      
      console.log('Tutor is selected, proceeding with form submission');
      
      // Show loading state
      const submitBtn = this.querySelector('#scheduleSessionBtn');
      submitBtn.disabled = true;
      const originalText = submitBtn.innerHTML;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Scheduling...';
      
      // Submit the form using fetch
      console.log('Submitting form to:', this.action);
      
      // Create form data
      const formData = new FormData();
      formData.append('_token', document.querySelector('input[name="_token"]').value);
      
      // Submit via fetch
      fetch(this.action, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        }
      })
      .then(response => {
        console.log('Form submission response:', response);
        console.log('Response status:', response.status);
        console.log('Response headers:', response.headers);
        
        if (response.ok) {
          return response.text().then(text => {
            console.log('Raw response text:', text);
            console.log('Response length:', text.length);
            
            // Check if response looks like JSON
            const trimmedText = text.trim();
            if (trimmedText.startsWith('{') && trimmedText.endsWith('}')) {
              try {
                const jsonData = JSON.parse(trimmedText);
                console.log('Parsed JSON response:', jsonData);
                return jsonData;
              } catch (e) {
                console.error('JSON parsing error:', e);
                console.log('Failed to parse as JSON, treating as HTML');
              }
            }
            
            // If not JSON, treat as HTML and extract room code
            console.log('Response is not JSON, treating as HTML');
            const roomCodeMatch = text.match(/Room Code:\s*([A-Z0-9]+)/);
            return {
              success: true,
              room_code: roomCodeMatch ? roomCodeMatch[1] : 'Generated',
              message: 'Session booked successfully!'
            };
          });
        } else {
          console.error('Response not OK:', response.status, response.statusText);
          throw new Error(`Form submission failed: ${response.status} ${response.statusText}`);
        }
      })
      .then(responseData => {
        console.log('Booking response data:', responseData);
        console.log('Response data type:', typeof responseData);
        console.log('Response data keys:', Object.keys(responseData || {}));
        
        // Check if the response indicates success
        if (responseData.success === false) {
          throw new Error(responseData.message || 'Booking failed');
        }
        
        // Get the session data from response or stored data
        const sessionData = {
          tutorName: responseData.session_data?.tutor_name || window.lastBookedTutorName || 'Tutor',
          selectedDate: responseData.session_data?.selected_date || window.lastBookedDate || 'Date',
          selectedTime: responseData.session_data?.selected_time || window.lastBookedTime || 'Time',
          roomCode: responseData.room_code || 'Generated'
        };
        
        console.log('Prepared session data for modal:', sessionData);
        
        // Show confirmation modal
        console.log('About to call showBookingConfirmationModal');
        showBookingConfirmationModal(sessionData);
        
        // Reset the form state
        const selectedBtn = document.querySelector('.book-session-btn.btn-success');
        if (selectedBtn) {
          selectedBtn.classList.remove('btn-success');
          selectedBtn.classList.add('btn-primary');
          selectedBtn.innerHTML = '<i class="bi bi-calendar-check me-2"></i>Book Session';
          selectedBtn.disabled = false;
        }
        
        const scheduleBtn = document.getElementById('scheduleSessionBtn');
        if (scheduleBtn) {
          scheduleBtn.disabled = true;
        }
      })
      .catch(error => {
        console.error('Form submission error:', error);
        console.error('Error details:', error.message);
        console.error('Error stack:', error.stack);
        
        // Reset button state without showing toast notification
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
      });
    });
  } else {
    // Schedule session form not found - this is normal if we're not on the book page
    // Only log this as an error if we're actually on the book page
    if (window.location.pathname.includes('/student/book')) {
      console.log('Schedule session form not found on book page!');
    }
  }

  // Handle schedule session button (old method - keeping for fallback)
  if (scheduleSessionBtn) {
    scheduleSessionBtn.addEventListener('click', function() {
      console.log('Schedule Session button clicked');
      console.log('All sessionStorage keys:', Object.keys(sessionStorage));
      console.log('All sessionStorage values:', Object.values(sessionStorage));
      
      const selectedSessionData = sessionStorage.getItem('selectedSession');
      console.log('Raw selectedSessionData from sessionStorage:', selectedSessionData);
      
      if (selectedSessionData) {
        const sessionData = JSON.parse(selectedSessionData);
        console.log('Parsed session data:', sessionData);
        console.log('Individual fields:', {
          tutorId: sessionData.tutorId,
          availabilityId: sessionData.availabilityId,
          selectedDate: sessionData.selectedDate,
          selectedTime: sessionData.selectedTime
        });
        
        // Show loading state
        this.disabled = true;
        const originalText = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Scheduling...';
        
        // Call the booking function to save to database
        handleDirectBooking(
          sessionData.tutorId,
          sessionData.availabilityId,
          sessionData.selectedDate,
          sessionData.selectedTime
        ).then(() => {
          // Update progress indicator
          updateProgressIndicator(3);
          
          // Hide peer found section and show schedule confirmed section
          if (peerFoundSection) {
            peerFoundSection.style.display = 'none';
          }
          
          const scheduleConfirmedSection = document.getElementById('scheduleConfirmedSection');
          if (scheduleConfirmedSection) {
            scheduleConfirmedSection.style.display = 'block';
          }
          
          // Update selected peer name
          const selectedPeerName = document.getElementById('selectedPeerName');
          if (selectedPeerName) {
            selectedPeerName.textContent = sessionData.tutorName;
          }
          
          // Clear the selected session data
          sessionStorage.removeItem('selectedSession');
          
        }).catch((error) => {
          console.error('Scheduling error:', error);
          // Reset button state
          this.disabled = false;
          this.innerHTML = originalText;
        });
        
      } else {
        console.log('No session data found in sessionStorage');
        
        // Try to find the selected tutor from the UI
        const selectedBtn = document.querySelector('.book-session-btn.btn-success');
        if (selectedBtn) {
          console.log('Found selected button, trying to get data from UI');
          const tutorCard = selectedBtn.closest('.tutor-card');
          if (tutorCard) {
            const tutorIndex = tutorCard.getAttribute('data-tutor-index');
            console.log('Found tutor index from UI:', tutorIndex);
            
            if (tutorIndex !== null) {
              const tutorData = window.searchResults?.[parseInt(tutorIndex)];
              const timeSelect = document.getElementById(`timeSelect_${tutorIndex}`);
              let selectedTimeIndex = 0;
              if (timeSelect) {
                selectedTimeIndex = parseInt(timeSelect.value) || 0;
              }
              const timeOptions = tutorTimeOptions[tutorIndex];
              
              if (tutorData && timeOptions && timeOptions[selectedTimeIndex]) {
                const selectedTime = timeOptions[selectedTimeIndex];
                console.log('Reconstructed data from UI:', {
                  tutorId: tutorData.tutor_id,
                  availabilityId: selectedTime.availability_id,
                  selectedDate: selectedTime.date,
                  selectedTime: `${selectedTime.startTime} - ${selectedTime.endTime}`
                });
                
                // Call booking function with reconstructed data
                handleDirectBooking(
                  tutorData.tutor_id,
                  selectedTime.availability_id,
                  selectedTime.date,
                  `${selectedTime.startTime} - ${selectedTime.endTime}`
                ).then(() => {
                  // Update progress indicator
                  updateProgressIndicator(3);
                  
                  // Hide peer found section and show schedule confirmed section
                  if (peerFoundSection) {
                    peerFoundSection.style.display = 'none';
                  }
                  
                  const scheduleConfirmedSection = document.getElementById('scheduleConfirmedSection');
                  if (scheduleConfirmedSection) {
                    scheduleConfirmedSection.style.display = 'block';
                  }
                  
                  // Update selected peer name
                  const selectedPeerName = document.getElementById('selectedPeerName');
                  if (selectedPeerName) {
                    selectedPeerName.textContent = tutorData.name;
                  }
                }).catch((error) => {
                  console.error('Scheduling error:', error);
                });
                
                return;
              }
            }
          }
        }
        
        showNotification('Please select a tutor first.', 'warning');
      }
    });
  }
}


// Initialize custom dropdown functionality
function initializeCustomDropdown() {
  const dropdownTrigger = document.getElementById('dropdownTrigger');
  const dropdownMenu = document.getElementById('dropdownMenu');
  const dropdownOptions = document.getElementById('dropdownOptions');
  const dropdownSearch = document.getElementById('dropdownSearch');
  const dropdownText = document.querySelector('.dropdown-text');
  const subjectSelect = document.getElementById('subjectSelect');
  
  console.log('Initializing custom dropdown:', {
    dropdownTrigger: !!dropdownTrigger,
    dropdownMenu: !!dropdownMenu,
    dropdownOptions: !!dropdownOptions,
    dropdownSearch: !!dropdownSearch,
    dropdownText: !!dropdownText,
    subjectSelect: !!subjectSelect
  });
  
  // Check if we're on a page that has dropdown elements
  if (!dropdownTrigger || !dropdownMenu || !dropdownOptions || !subjectSelect) {
    console.log('Dropdown elements not found - this page may not need dropdown functionality');
    return;
  }
  
  // Populate dropdown options from the hidden select
  function populateDropdownOptions() {
    const options = subjectSelect.querySelectorAll('option[value]:not([disabled])');
    console.log('Found options:', options.length);
    dropdownOptions.innerHTML = '';
    
    options.forEach(option => {
      if (option.value && option.value.trim() !== '') {
        const optionElement = document.createElement('div');
        optionElement.className = 'dropdown-option';
        optionElement.textContent = option.textContent;
        optionElement.dataset.value = option.value;
        
        optionElement.addEventListener('click', function() {
          console.log('Option clicked:', option.value, option.textContent);
          selectOption(option.value, option.textContent);
        });
        
        dropdownOptions.appendChild(optionElement);
      }
    });
    
    console.log('Populated dropdown with', dropdownOptions.children.length, 'options');
  }
  
  // Select an option
  function selectOption(value, text) {
    console.log('Selecting option:', value, text);
    
    // Update hidden select
    subjectSelect.value = value;
    console.log('Updated subjectSelect.value to:', subjectSelect.value);
    
    // Update dropdown text
    if (dropdownText) {
      dropdownText.textContent = text;
      console.log('Updated dropdown text to:', text);
    }
    
    // Close dropdown
    closeDropdown();
    
    // Trigger change event on hidden select
    subjectSelect.dispatchEvent(new Event('change'));
    console.log('Triggered change event on subjectSelect');
  }
  
  // Open dropdown
  function openDropdown() {
    dropdownMenu.style.display = 'block';
    dropdownTrigger.classList.add('active');
    dropdownSearch.focus();
  }
  
  // Close dropdown
  function closeDropdown() {
    dropdownMenu.style.display = 'none';
    dropdownTrigger.classList.remove('active');
  }
  
  // Toggle dropdown
  function toggleDropdown() {
    if (dropdownMenu.style.display === 'block') {
      closeDropdown();
    } else {
      openDropdown();
    }
  }
  
  // Filter options based on search
  function filterOptions(searchTerm) {
    const options = dropdownOptions.querySelectorAll('.dropdown-option');
    const term = searchTerm.toLowerCase();
    
    options.forEach(option => {
      const text = option.textContent.toLowerCase();
      if (text.includes(term)) {
        option.style.display = 'block';
      } else {
        option.style.display = 'none';
      }
    });
  }
  
  // Event listeners
  dropdownTrigger.addEventListener('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    toggleDropdown();
  });
  
  dropdownSearch.addEventListener('input', function() {
    filterOptions(this.value);
  });
  
  dropdownSearch.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
      closeDropdown();
    }
  });
  
  // Close dropdown when clicking outside
  document.addEventListener('click', function(e) {
    if (!dropdownTrigger.contains(e.target) && !dropdownMenu.contains(e.target)) {
      closeDropdown();
    }
  });
  
  // Initialize options
  populateDropdownOptions();
}

// Search for peers function
async function searchForPeers(subject) {
  const peerFoundSection = document.getElementById('peerFoundSection');
  
  if (peerFoundSection) {
    peerFoundSection.style.display = 'block';
    console.log('Peer search section shown');
    
    // Show loading state
    const peerResultsContainer = document.getElementById('peerResultsContainer');
    if (peerResultsContainer) {
      peerResultsContainer.innerHTML = `
        <div class="text-center py-4">
          <div class="spinner-border text-dark mb-3" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="text-muted">Searching for available tutors...</p>
        </div>
      `;
    }
    
    try {
      console.log('Starting search for peers with subject:', subject);
      
      // First, store the subject in session via a separate endpoint
      const storeResponse = await fetch('/student/book/store-subject', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                         document.querySelector('input[name="_token"]')?.value
        },
        body: JSON.stringify({ subject: subject })
      });
      
      console.log('Store subject response:', storeResponse.status);
      
      if (!storeResponse.ok) {
        const errorData = await storeResponse.json();
        console.error('Failed to store subject:', errorData);
        throw new Error('Failed to store subject: ' + (errorData.message || 'Error occurred'));
      }
      
      // Then make request to search for peers
      console.log('Searching for peers...');
      const response = await fetch('/student/book/search-peer', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                         document.querySelector('input[name="_token"]')?.value
        },
        body: JSON.stringify({ subject: subject })
      });
      
      console.log('Search response status:', response.status);
      
      if (response.ok) {
        const responseData = await response.json();
        console.log('Search response data:', responseData);
        
        if (responseData.success) {
          // Store results globally for access in other functions
          window.searchResults = responseData.matches;
          console.log('Search results stored:', window.searchResults);
          console.log('Search results structure:', {
            success: responseData.success,
            has_matches: !!responseData.matches,
            matches_count: responseData.matches ? responseData.matches.length : 0,
            first_match: responseData.matches ? responseData.matches[0] : null
          });
          // Display the results without reloading
          displayPeerResults(responseData.matches, responseData.total_found);
          showNotification(responseData.message, 'success');
        } else {
          throw new Error(responseData.message || 'Search failed');
        }
      } else {
        const errorData = await response.json();
        throw new Error(errorData.message || 'Failed to search for peers');
      }
    } catch (error) {
      console.error('Error searching for peers:', error);
      
      // Show error state without toast notification
      if (peerResultsContainer) {
        peerResultsContainer.innerHTML = `
          <div class="text-center py-5">
            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 48px;"></i>
            <h5 class="mt-3 text-muted">Search Failed</h5>
            <p class="text-muted">Unable to find tutors at the moment. Please try again.</p>
            <button class="btn btn-outline-primary" onclick="location.reload()">
              <i class="bi bi-arrow-clockwise me-1"></i>Try Again
            </button>
          </div>
        `;
      }
    }
  }
}

// Global variable to store tutor time options
let tutorTimeOptions = {};

// Display peer results function
function displayPeerResults(matches, totalFound) {
  const peerResultsContainer = document.getElementById('peerResultsContainer');
  const noResultsMessage = document.getElementById('noResultsMessage');
  
  if (!peerResultsContainer) {
    console.error('Peer results container not found');
    return;
  }
  
  // Clear previous time options
  tutorTimeOptions = {};
  
  if (!matches || matches.length === 0) {
    if (noResultsMessage) {
      noResultsMessage.style.display = 'block';
    }
    peerResultsContainer.innerHTML = `
      <div class="text-center py-5">
        <i class="bi bi-calendar-x text-muted" style="font-size: 48px;"></i>
        <h5 class="mt-3 text-muted">No Available Scheduled Sessions</h5>
        <p class="text-muted">There are no tutors currently scheduled for this subject. Please try again later or select a different subject.</p>
        <button class="btn btn-outline-primary" onclick="location.reload()">
          <i class="bi bi-arrow-clockwise me-1"></i>Try Again
        </button>
      </div>
    `;
    return;
  }
  
  // Hide no results message if it exists
  if (noResultsMessage) {
    noResultsMessage.style.display = 'none';
  }
  
  // Update the tutor count in the header
  const tutorCountElement = document.getElementById('tutorCount');
  if (tutorCountElement) {
    if (totalFound === 0) {
      tutorCountElement.textContent = 'No available scheduled sessions';
    } else {
      tutorCountElement.textContent = `Found ${totalFound} matching tutor${totalFound > 1 ? 's' : ''}`;
    }
  }
  
  // Create scrollable content container
  const contentHtml = `
    <div class="row" id="tutorCardsContainer">
    </div>
  `;
  
  peerResultsContainer.innerHTML = contentHtml;
  const tutorCardsContainer = document.getElementById('tutorCardsContainer');
  
  matches.forEach((tutor, index) => {
    // Get available times array
    const availableTimes = tutor.available_times || [];
    
    // Format time for display
    const formatTime = (time) => {
      if (!time) return 'Not specified';
      const [hours, minutes] = time.split(':');
      const hour = parseInt(hours);
      const ampm = hour >= 12 ? 'PM' : 'AM';
      const displayHour = hour % 12 || 12;
      return `${displayHour}:${minutes} ${ampm}`;
    };
    
    // Format date for display
    const formatDate = (date) => {
      if (!date) return 'Not specified';
      return new Date(date).toLocaleDateString('en-US', {
        weekday: 'short',
        year: 'numeric',
        month: 'short',
        day: 'numeric'
      });
    };
    
    // Create time options for dropdown
    const timeOptions = availableTimes.map((timeSlot, timeIndex) => {
      const formattedDate = formatDate(timeSlot.date);
      const formattedStartTime = formatTime(timeSlot.start_time);
      const formattedEndTime = formatTime(timeSlot.end_time);
      const isBooked = timeSlot.status === 1;
      return {
        value: timeIndex,
        label: `${formattedDate} - ${formattedStartTime} to ${formattedEndTime}${isBooked ? ' (Booked)' : ''}`,
        date: timeSlot.date,
        startTime: timeSlot.start_time,
        endTime: timeSlot.end_time,
        availability_id: timeSlot.availability_id,
        status: timeSlot.status,
        isBooked: isBooked
      };
    });
    
    // Store time options globally for this tutor
    tutorTimeOptions[index] = timeOptions;
    console.log(`Time options stored for tutor ${index}:`, timeOptions);
    
    // Get first available time for display
    const firstTime = availableTimes[0] || {};
    const displayDate = formatDate(firstTime.date);
    const displayStartTime = formatTime(firstTime.start_time);
    const displayEndTime = formatTime(firstTime.end_time);
    
    // Clone the template and populate it
    const template = document.getElementById('tutorCardTemplate');
    if (!template) {
      console.error('Tutor card template not found');
      return;
    }
    const tutorCard = template.content.cloneNode(true);
    
    // Add data attribute to store tutor index
    const tutorCardElement = tutorCard.querySelector('.tutor-card');
    if (tutorCardElement) {
      tutorCardElement.setAttribute('data-tutor-index', index);
    }
    
    // Update tutor name
    const tutorNameElement = tutorCard.querySelector('.tutor-name');
    if (tutorNameElement) {
      tutorNameElement.textContent = tutor.name || 'Tutor Name';
    }
    
    // Update availability status
    const availabilityStatusElement = tutorCard.querySelector('.availability-status');
    if (availabilityStatusElement) {
      availabilityStatusElement.textContent = tutor.has_availability ? 'Available' : 'Limited';
    }
    
    // Update selected time display
    const selectedDateElement = tutorCard.querySelector('.selected-date');
    const selectedTimeElement = tutorCard.querySelector('.selected-time');
    
    if (selectedDateElement) {
      selectedDateElement.textContent = displayDate;
    }
    if (selectedTimeElement) {
      selectedTimeElement.textContent = `${displayStartTime} - ${displayEndTime}`;
    }
    
    // Handle time slot selector if multiple times available
    const timeSlotSelector = tutorCard.querySelector('.time-slot-selector');
    const timeSelect = tutorCard.querySelector('.time-select');
    
    if (availableTimes.length > 1) {
      timeSlotSelector.style.display = 'block';
      timeSelect.id = `timeSelect_${index}`;
      
      // Populate time options
      timeOptions.forEach((option, optionIndex) => {
        const optionElement = document.createElement('option');
        optionElement.value = optionIndex;
        optionElement.textContent = option.label;
        optionElement.selected = optionIndex === 0;
        
        // Disable booked time slots
        if (option.isBooked) {
          optionElement.disabled = true;
          optionElement.style.color = '#6c757d';
          optionElement.style.fontStyle = 'italic';
        }
        
        timeSelect.appendChild(optionElement);
      });
      
      // Add change event listener
      timeSelect.addEventListener('change', function() {
        updateSelectedTime(index, this.value);
      });
    }
    
    // Add event listeners to buttons
    const bookSessionBtn = tutorCard.querySelector('.book-session-btn');
    const viewProfileBtn = tutorCard.querySelector('.view-profile-btn');
    
    // Set up the form with tutor data
    setupTutorForm(tutorCard, index);
    
    bookSessionBtn.addEventListener('click', function(e) {
      e.preventDefault();
      console.log('Book Session button clicked for tutor index:', index);
      console.log('Current search results:', window.searchResults);
      console.log('Trying to access tutor at index:', index);
      
      
      // Store session data temporarily
      const tutorData = window.searchResults?.[index];
      console.log('Tutor data retrieved:', tutorData);
      
      if (!tutorData) {
        console.error('Tutor data not found at index:', index);
        console.log('Available search results:', window.searchResults);
        // Tutor data not found - handled silently
        return;
      }
      
      // Get the selected time slot
      const timeSelect = document.getElementById(`timeSelect_${index}`);
      let selectedTimeIndex = 0;
      if (timeSelect) {
        selectedTimeIndex = parseInt(timeSelect.value) || 0;
      }
      
      const timeOptions = tutorTimeOptions[index];
      if (!timeOptions || !timeOptions[selectedTimeIndex]) {
        // Time slot not found - handled silently
        return;
      }
      
      const selectedTime = timeOptions[selectedTimeIndex];
      
      // Check if the selected time slot is already booked
      if (selectedTime.isBooked || selectedTime.status === 1) {
        showNotification('This time slot is already booked. Please select another time.', 'warning');
        return;
      }
      
      // Store session data in PHP session via AJAX
      const sessionData = {
        tutorId: String(tutorData.tutor_id),
        tutorName: tutorData.name || `${tutorData.first_name || ''} ${tutorData.last_name || ''}`.trim(),
        availabilityId: String(selectedTime.availability_id),
        selectedDate: selectedTime.date,
        selectedTime: `${selectedTime.startTime} - ${selectedTime.endTime}`,
        tutorIndex: index
      };
      
      console.log('About to store session data:', sessionData);
      console.log('Raw tutor data:', tutorData);
      console.log('Raw selected time:', selectedTime);
      console.log('Tutor data structure check:', {
        has_tutor_id: 'tutor_id' in tutorData,
        has_name: 'name' in tutorData,
        tutor_id_value: tutorData.tutor_id,
        name_value: tutorData.name,
        all_tutor_keys: Object.keys(tutorData)
      });
      console.log('Selected time structure check:', {
        has_availability_id: 'availability_id' in selectedTime,
        availability_id_value: selectedTime.availability_id,
        all_time_keys: Object.keys(selectedTime)
      });
      
      // Store session data globally for modal display
      window.lastBookedTutorName = sessionData.tutorName;
      window.lastBookedDate = sessionData.selectedDate;
      window.lastBookedTime = sessionData.selectedTime;
      
      // Store in PHP session
      console.log('About to call storeSessionData with:', sessionData);
      storeSessionData(sessionData).then(() => {
        console.log('storeSessionData completed successfully');
        // Visual feedback - mark this tutor as selected
        this.classList.remove('btn-primary');
        this.classList.add('btn-success');
        this.innerHTML = '<i class="bi bi-check-circle me-2"></i>Selected';
        this.disabled = true;
        
        // Enable the Schedule Session button
        const scheduleBtn = document.getElementById('scheduleSessionBtn');
        if (scheduleBtn) {
          scheduleBtn.disabled = false;
          console.log('Schedule Session button enabled');
        }
      }).catch(error => {
        console.error('Failed to store session data:', error);
        console.error('Error details:', error.message);
        // Failed to select tutor - handled silently
      });
    });
    
    viewProfileBtn.addEventListener('click', function() {
      viewTutorProfile(index);
    });
    
    tutorCardsContainer.appendChild(tutorCard);
  });
}

// Setup tutor form with data
function setupTutorForm(tutorCard, tutorIndex) {
  const bookForm = tutorCard.querySelector('.book-session-form');
  if (!bookForm) {
    console.error('Booking form not found for tutor:', tutorIndex);
    return;
  }
  
  // Store tutor index in the form for later use
  bookForm.setAttribute('data-tutor-index', tutorIndex);
  
  // Add form submission handler
  bookForm.addEventListener('submit', function(e) {
    e.preventDefault();
    const storedTutorIndex = parseInt(bookForm.getAttribute('data-tutor-index'));
    handleBookingSubmission(e, storedTutorIndex);
  });
}

// Select tutor function
function selectTutor(tutorIndex) {
  console.log('Selected tutor index:', tutorIndex);
  
  // Get the tutor data from the search results
  const tutorData = window.searchResults?.[tutorIndex];
  console.log('Tutor data for index', tutorIndex, ':', tutorData);
  if (!tutorData) {
    showNotification('Tutor data not found. Please try again.', 'error');
    return;
  }
  
  // Get the selected time slot
  const timeSelect = document.getElementById(`timeSelect_${tutorIndex}`);
  let selectedTimeIndex = 0;
  if (timeSelect) {
    selectedTimeIndex = parseInt(timeSelect.value) || 0;
  }
  
  const timeOptions = tutorTimeOptions[tutorIndex];
  console.log('Time options for index', tutorIndex, ':', timeOptions);
  console.log('Selected time index:', selectedTimeIndex);
  if (!timeOptions || !timeOptions[selectedTimeIndex]) {
    showNotification('Time slot not found. Please try again.', 'error');
    return;
  }
  
  const selectedTime = timeOptions[selectedTimeIndex];
  console.log('Selected time:', selectedTime);
  
  // Find the tutor card
  const tutorCard = timeSelect ? timeSelect.closest('.tutor-card') : document.querySelector(`[data-tutor-index="${tutorIndex}"]`);
  console.log('Looking for tutor card with index:', tutorIndex);
  console.log('Found tutor card:', tutorCard);
  if (!tutorCard) {
    showNotification('Tutor card not found. Please try again.', 'error');
    return;
  }
  
  const bookForm = tutorCard.querySelector('.book-session-form');
  if (!bookForm) {
    showNotification('Booking form not found. Please try again.', 'error');
    return;
  }
  
  // Update form data attributes
  bookForm.setAttribute('data-tutor-id', tutorData.tutor_id);
  bookForm.setAttribute('data-tutor-availability-id', selectedTime.availability_id || '');
  bookForm.setAttribute('data-selected-date', selectedTime.date);
  bookForm.setAttribute('data-selected-time', `${selectedTime.startTime} - ${selectedTime.endTime}`);
  
  console.log('Form data set:', {
    tutorId: tutorData.tutor_id,
    availabilityId: selectedTime.availability_id,
    date: selectedTime.date,
    time: `${selectedTime.startTime} - ${selectedTime.endTime}`
  });
  
  // Now submit the form
  console.log('Dispatching submit event on form:', bookForm);
  bookForm.dispatchEvent(new Event('submit'));
}

// View tutor profile function
function viewTutorProfile(tutorIndex) {
  console.log('Viewing tutor profile for index:', tutorIndex);
  console.log('Search results:', window.searchResults);
  
  // Get tutor data from search results
  const tutorData = window.searchResults?.[tutorIndex];
  if (!tutorData) {
    console.error('Tutor data not found for index:', tutorIndex);
    showNotification('Tutor data not found. Please try again.', 'error');
    return;
  }
  
  console.log('Tutor data:', tutorData);
  
  // Check if user_id is available
  if (!tutorData.user_id) {
    console.error('User ID not found in tutor data:', tutorData);
    showNotification('Tutor profile information not available.', 'error');
    return;
  }
  
  // Show the modal and load profile data
  showTutorProfileModal(tutorData.user_id, tutorIndex);
}

// Show tutor profile modal
function showTutorProfileModal(userId, tutorIndex) {
  const modal = new bootstrap.Modal(document.getElementById('tutorProfileModal'));
  const modalContent = document.getElementById('tutorProfileContent');
  const bookFromProfileBtn = document.getElementById('bookFromProfileBtn');
  
  // Show loading state
  modalContent.innerHTML = `
    <div class="tutor-profile-loading">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
      </div>
      <p class="mt-2 text-muted">Loading tutor profile...</p>
    </div>
  `;
  
  // Show the modal
  modal.show();
  
  // Fetch profile data
  fetch(`/student/profile/data/${userId}`)
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Render profile content
        modalContent.innerHTML = renderTutorProfile(data);
        
        // Show book button if this is a tutor
        if (data.user.is_tutor) {
          bookFromProfileBtn.style.display = 'inline-block';
          bookFromProfileBtn.onclick = () => {
            modal.hide();
            // Trigger booking for this tutor
            selectTutorFromProfile(tutorIndex);
          };
        } else {
          bookFromProfileBtn.style.display = 'none';
        }
      } else {
        // Show error
        modalContent.innerHTML = `
          <div class="tutor-profile-error">
            <i class="bi bi-exclamation-triangle"></i>
            <h5>Error Loading Profile</h5>
            <p>${data.message || 'Unable to load tutor profile.'}</p>
          </div>
        `;
        bookFromProfileBtn.style.display = 'none';
      }
    })
    .catch(error => {
      console.error('Error fetching profile data:', error);
      modalContent.innerHTML = `
        <div class="tutor-profile-error">
          <i class="bi bi-exclamation-triangle"></i>
          <h5>Error Loading Profile</h5>
          <p>Unable to load tutor profile. Please try again.</p>
        </div>
      `;
      bookFromProfileBtn.style.display = 'none';
    });
}

// Render tutor profile HTML
function renderTutorProfile(data) {
  const user = data.user;
  const tutor = data.tutor;
  const learningPreferences = data.learning_preferences;
  
  const memberSince = new Date(user.created_at).toLocaleDateString('en-US', {
    year: 'numeric',
    month: 'long'
  });
  
  let subjectsHtml = '';
  if (tutor && tutor.subjects && tutor.subjects.length > 0) {
    subjectsHtml = `
      <div class="tutor-profile-section">
        <h6 class="tutor-profile-section-title">
          <i class="bi bi-book"></i>
          Teaching Subjects
        </h6>
        <div class="tutor-subjects-list">
          ${tutor.subjects.map(subject => 
            `<span class="tutor-subject-badge">${subject.name}</span>`
          ).join('')}
        </div>
      </div>
    `;
  } else if (learningPreferences && learningPreferences.length > 0) {
    subjectsHtml = `
      <div class="tutor-profile-section">
        <h6 class="tutor-profile-section-title">
          <i class="bi bi-heart"></i>
          Learning Preferences
        </h6>
        <div class="tutor-subjects-list">
          ${learningPreferences.map(pref => 
            `<span class="tutor-subject-badge">${pref.name}</span>`
          ).join('')}
        </div>
      </div>
    `;
  }
  
  return `
    <div class="tutor-profile-header">
      <div class="tutor-profile-avatar">
        <i class="bi bi-person"></i>
      </div>
      <h4 class="tutor-profile-name">${user.first_name} ${user.last_name}</h4>
      <p class="tutor-profile-email">
        <i class="bi bi-envelope me-1"></i>${user.email}
      </p>
      <div class="tutor-profile-badges">
        <span class="tutor-profile-badge">
          <i class="bi bi-${user.is_tutor ? 'mortarboard' : 'person'} me-1"></i>
          ${user.is_tutor ? 'Tutor' : 'Student'}
        </span>
        <span class="tutor-profile-badge">
          <i class="bi bi-calendar me-1"></i>
          Member since ${memberSince}
        </span>
      </div>
    </div>
    
    ${subjectsHtml}
    
    <div class="tutor-profile-section">
      <h6 class="tutor-profile-section-title">
        <i class="bi bi-info-circle"></i>
        Contact Information
      </h6>
      <div class="tutor-contact-info">
        <div class="tutor-contact-item">
          <i class="bi bi-envelope"></i>
          <span class="tutor-contact-label">Email:</span>
          <span class="tutor-contact-value">${user.email}</span>
        </div>
        <div class="tutor-contact-item">
          <i class="bi bi-person"></i>
          <span class="tutor-contact-label">Full Name:</span>
          <span class="tutor-contact-value">${user.first_name} ${user.last_name}</span>
        </div>
        <div class="tutor-contact-item">
          <i class="bi bi-shield-check"></i>
          <span class="tutor-contact-label">Account Type:</span>
          <span class="tutor-contact-value">${user.is_tutor ? 'Tutor' : 'Student'}</span>
        </div>
        <div class="tutor-contact-item">
          <i class="bi bi-calendar-event"></i>
          <span class="tutor-contact-label">Member Since:</span>
          <span class="tutor-contact-value">${new Date(user.created_at).toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
          })}</span>
        </div>
      </div>
    </div>
  `;
}

// Select tutor from profile modal
function selectTutorFromProfile(tutorIndex) {
  // Get the tutor data and trigger the booking process
  const tutorData = window.searchResults?.[tutorIndex];
  if (tutorData) {
    // Find the tutor card and click the book session button
    const tutorCards = document.querySelectorAll('.tutor-card');
    if (tutorCards[tutorIndex]) {
      const bookBtn = tutorCards[tutorIndex].querySelector('.book-session-btn');
      if (bookBtn) {
        bookBtn.click();
      }
    }
  }
}

// Show booking confirmation modal
function showBookingConfirmationModal(sessionData) {
  console.log('showBookingConfirmationModal called with data:', sessionData);
  
  // Check if modal element exists
  const modalElement = document.getElementById('bookingConfirmationModal');
  if (!modalElement) {
    console.error('Modal element not found!');
    return;
  }
  
  console.log('Modal element found:', modalElement);
  
  // Update modal content
  const tutorNameEl = document.getElementById('modalTutorName');
  const sessionDateEl = document.getElementById('modalSessionDate');
  const sessionTimeEl = document.getElementById('modalSessionTime');
  const roomCodeEl = document.getElementById('modalRoomCode');
  
  if (tutorNameEl) tutorNameEl.textContent = sessionData.tutorName || 'Tutor';
  if (sessionDateEl) sessionDateEl.textContent = sessionData.selectedDate || 'Date';
  if (sessionTimeEl) sessionTimeEl.textContent = sessionData.selectedTime || 'Time';
  if (roomCodeEl) roomCodeEl.textContent = sessionData.roomCode || 'Generating...';
  
  console.log('Modal content updated');
  
  // Show the modal
  try {
    const modal = new bootstrap.Modal(modalElement);
    console.log('Bootstrap modal created:', modal);
    modal.show();
    console.log('Modal show() called');
  } catch (error) {
    console.error('Error showing modal:', error);
  }
}

// Test function to manually show modal (for debugging)
function testModal() {
  console.log('Testing modal display...');
  showBookingConfirmationModal({
    tutorName: 'Test Tutor',
    selectedDate: '2025-09-20',
    selectedTime: '10:00 AM - 11:00 AM',
    roomCode: 'TEST1234'
  });
}

// Store session data in PHP session
async function storeSessionData(sessionData) {
  try {
    console.log('storeSessionData called with:', sessionData);
    
    // Validate required fields
    console.log('Validating session data:', {
      tutorId: sessionData.tutorId,
      tutorName: sessionData.tutorName,
      availabilityId: sessionData.availabilityId,
      selectedDate: sessionData.selectedDate,
      selectedTime: sessionData.selectedTime
    });
    
    if (!sessionData.tutorId || !sessionData.tutorName || !sessionData.availabilityId) {
      console.error('Missing required fields - DETAILED:', {
        hasTutorId: !!sessionData.tutorId,
        hasTutorName: !!sessionData.tutorName,
        hasAvailabilityId: !!sessionData.availabilityId,
        tutorIdValue: sessionData.tutorId,
        tutorIdType: typeof sessionData.tutorId,
        tutorNameValue: sessionData.tutorName,
        tutorNameType: typeof sessionData.tutorName,
        availabilityIdValue: sessionData.availabilityId,
        availabilityIdType: typeof sessionData.availabilityId,
        fullSessionData: sessionData
      });
      
      let missingFields = [];
      if (!sessionData.tutorId) missingFields.push('tutorId');
      if (!sessionData.tutorName) missingFields.push('tutorName');
      if (!sessionData.availabilityId) missingFields.push('availabilityId');
      
      throw new Error(`Missing required session data: ${missingFields.join(', ')}`);
    }
    
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                     document.querySelector('input[name="_token"]')?.value;
    
    console.log('CSRF Token:', csrfToken);
    
    if (!csrfToken) {
      throw new Error('CSRF token not found');
    }
    
    const response = await fetch('/student/book/store-session-data', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: JSON.stringify(sessionData)
    });
    
    console.log('Response status:', response.status);
    console.log('Response headers:', response.headers);
    
    if (!response.ok) {
      const errorText = await response.text();
      console.error('Response error:', errorText);
      throw new Error(`HTTP ${response.status}: ${errorText}`);
    }
    
    const responseData = await response.json();
    console.log('Session data storage response:', responseData);
    
    if (responseData.success) {
      console.log('Session data stored successfully in PHP session');
      // Removed success notification to avoid toast spam
      return Promise.resolve();
    } else {
      throw new Error(responseData.message || 'Failed to store session data');
    }
    
  } catch (error) {
    console.error('Error storing session data:', error);
    // Failed to store session data - handled silently
    return Promise.reject(error);
  }
}

// Direct booking function
async function handleDirectBooking(tutorId, tutorAvailabilityId, selectedDate, selectedTime) {
  console.log('handleDirectBooking called with:', {
    tutorId,
    tutorAvailabilityId,
    selectedDate,
    selectedTime
  });
  
  console.log('Data validation:', {
    tutorId: !!tutorId,
    tutorAvailabilityId: !!tutorAvailabilityId,
    selectedDate: !!selectedDate,
    selectedTime: !!selectedTime,
    tutorIdType: typeof tutorId,
    availabilityIdType: typeof tutorAvailabilityId,
    dateType: typeof selectedDate,
    timeType: typeof selectedTime
  });
  
  if (!tutorId || !tutorAvailabilityId || !selectedDate || !selectedTime) {
    console.error('Missing booking data:', {
      tutorId,
      tutorAvailabilityId,
      selectedDate,
      selectedTime
    });
    // Missing booking information - handled silently
    throw new Error('Missing booking information');
  }
  
  try {
    const response = await fetch('/student/book/session', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                       document.querySelector('input[name="_token"]')?.value
      },
      body: JSON.stringify({
        tutor_id: parseInt(tutorId),
        tutor_availability_id: parseInt(tutorAvailabilityId),
        selected_date: selectedDate,
        selected_time: selectedTime
      })
    });
    
    const responseData = await response.json();
    console.log('Booking response:', responseData);
    
    if (response.ok && responseData.success) {
      // Removed success notification to avoid toast spam
      
      // Store session info for later use
      sessionStorage.setItem('bookedSession', JSON.stringify(responseData.session));
      
      return responseData; // Return the response data for further processing
      
    } else {
      throw new Error(responseData.message || 'Booking failed');
    }
    
  } catch (error) {
    console.error('Booking error:', error);
    // Booking error - handled silently
    throw error; // Re-throw the error so it can be caught by the calling function
  }
}

// Handle booking form submission
async function handleBookingSubmission(event, tutorIndex) {
  event.preventDefault();
  
  console.log('handleBookingSubmission called with tutorIndex:', tutorIndex);
  console.log('window.searchResults:', window.searchResults);
  console.log('tutorTimeOptions:', tutorTimeOptions);
  
  const form = event.target;
  let tutorId = form.getAttribute('data-tutor-id');
  let tutorAvailabilityId = form.getAttribute('data-tutor-availability-id');
  let selectedDate = form.getAttribute('data-selected-date');
  let selectedTime = form.getAttribute('data-selected-time');
  
  console.log('Form attributes:', {
    tutorId,
    tutorAvailabilityId,
    selectedDate,
    selectedTime
  });
  
  // If form data is not set, get it from the tutor data
  if (!tutorId || !tutorAvailabilityId || !selectedDate || !selectedTime) {
    const tutorData = window.searchResults?.[tutorIndex];
    if (!tutorData) {
      showNotification('Tutor data not found. Please try again.', 'error');
      return;
    }
    
    // Get the selected time slot
    const timeSelect = document.getElementById(`timeSelect_${tutorIndex}`);
    let selectedTimeIndex = 0;
    if (timeSelect) {
      selectedTimeIndex = parseInt(timeSelect.value) || 0;
    }
    
    const timeOptions = tutorTimeOptions[tutorIndex];
    if (!timeOptions || !timeOptions[selectedTimeIndex]) {
      showNotification('Time slot not found. Please try again.', 'error');
      return;
    }
    
    const selectedTimeSlot = timeOptions[selectedTimeIndex];
    
    tutorId = tutorData.tutor_id;
    tutorAvailabilityId = selectedTimeSlot.availability_id;
    selectedDate = selectedTimeSlot.date;
    selectedTime = `${selectedTimeSlot.startTime} - ${selectedTimeSlot.endTime}`;
  }
  
  if (!tutorId || !tutorAvailabilityId || !selectedDate || !selectedTime) {
    console.error('Missing booking data:', {
      tutorId,
      tutorAvailabilityId,
      selectedDate,
      selectedTime,
      tutorIndex
    });
    // Missing booking information - handled silently
    return;
  }
  
  console.log('Booking data:', {
    tutorId,
    tutorAvailabilityId,
    selectedDate,
    selectedTime
  });
  
  const submitBtn = form.querySelector('.book-session-btn');
  const originalText = submitBtn.innerHTML;
  
  try {
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Booking...';
    
    const response = await fetch('/student/book/session', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 
                       document.querySelector('input[name="_token"]')?.value
      },
      body: JSON.stringify({
        tutor_id: parseInt(tutorId),
        tutor_availability_id: parseInt(tutorAvailabilityId),
        selected_date: selectedDate,
        selected_time: selectedTime
      })
    });
    
    const responseData = await response.json();
    
    if (response.ok && responseData.success) {
      // Removed success notification to avoid toast spam
      
      // Update progress indicator to step 3
      updateProgressIndicator(3);
      
      // Hide peer found section and show schedule confirmed section
      const peerFoundSection = document.getElementById('peerFoundSection');
      const scheduleConfirmedSection = document.getElementById('scheduleConfirmedSection');
      
      if (peerFoundSection) {
        peerFoundSection.style.display = 'none';
      }
      
      if (scheduleConfirmedSection) {
        scheduleConfirmedSection.style.display = 'block';
        
        // Update selected peer name
        const selectedPeerName = document.getElementById('selectedPeerName');
        if (selectedPeerName && responseData.session) {
          selectedPeerName.textContent = responseData.session.tutor_name;
        }
      }
      
      // Store session info for later use
      sessionStorage.setItem('bookedSession', JSON.stringify(responseData.session));
      
    } else {
      throw new Error(responseData.message || 'Booking failed');
    }
    
  } catch (error) {
    console.error('Booking error:', error);
    // Booking error - handled silently
  } finally {
    // Reset button state
    submitBtn.disabled = false;
    submitBtn.innerHTML = originalText;
  }
}

// Update selected time function
function updateSelectedTime(tutorIndex, selectedOptionIndex) {
  const timeOptions = tutorTimeOptions[tutorIndex];
  if (!timeOptions || !timeOptions[selectedOptionIndex]) {
    console.error('Time options not found for tutor:', tutorIndex);
    return;
  }
  
  const selectedTime = timeOptions[selectedOptionIndex];
  
  // Find the tutor card by looking for the time select element
  const timeSelect = document.getElementById(`timeSelect_${tutorIndex}`);
  if (!timeSelect) {
    console.error('Time select element not found for tutor:', tutorIndex);
    return;
  }
  
  const tutorCard = timeSelect.closest('.tutor-card');
  if (!tutorCard) {
    console.error('Tutor card not found');
    return;
  }
  
  // Format date and time for display
  const formatDate = (date) => {
    if (!date) return 'Not specified';
    return new Date(date).toLocaleDateString('en-US', {
      weekday: 'short',
      year: 'numeric',
      month: 'short',
      day: 'numeric'
    });
  };
  
  const formatTime = (time) => {
    if (!time) return 'Not specified';
    const [hours, minutes] = time.split(':');
    const hour = parseInt(hours);
    const ampm = hour >= 12 ? 'PM' : 'AM';
    const displayHour = hour % 12 || 12;
    return `${displayHour}:${minutes} ${ampm}`;
  };
  
  const formattedDate = formatDate(selectedTime.date);
  const formattedStartTime = formatTime(selectedTime.startTime);
  const formattedEndTime = formatTime(selectedTime.endTime);
  
  // Update the selected time display
  const selectedDateElement = tutorCard.querySelector('.selected-date');
  const selectedTimeElement = tutorCard.querySelector('.selected-time');
  
  if (selectedDateElement) {
    selectedDateElement.textContent = formattedDate;
  }
  
  if (selectedTimeElement) {
    selectedTimeElement.textContent = `${formattedStartTime} - ${formattedEndTime}`;
  }
}

/* ========================================
   COMMON STUDENT PAGE FUNCTIONS
   ======================================== */

function initializeMobileSidebar() {
  const mobileSidebar = document.getElementById('mobileSidebar');
  const menuToggle = document.querySelector('[data-bs-toggle="offcanvas"]');
  
  if (mobileSidebar && menuToggle) {
    // Close mobile sidebar when clicking outside
    mobileSidebar.addEventListener('click', function(e) {
      if (e.target === mobileSidebar) {
        const offcanvas = bootstrap.Offcanvas.getInstance(mobileSidebar);
        if (offcanvas) {
          offcanvas.hide();
        }
      }
    });
  }
}

function initializeProfileDropdown() {
  const profileDropdown = document.getElementById('profileDropdown');
  const profileToggle = document.querySelector('[data-bs-toggle="dropdown"]');
  
  if (profileDropdown && profileToggle) {
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
      if (!profileDropdown.contains(e.target) && !profileToggle.contains(e.target)) {
        const dropdown = bootstrap.Dropdown.getInstance(profileToggle);
        if (dropdown) {
          dropdown.hide();
        }
      }
    });
  }
}

function initializeFormEnhancements() {
  // Add loading states to forms
  const forms = document.querySelectorAll('form');
  forms.forEach(form => {
    form.addEventListener('submit', function() {
      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn) {
        submitBtn.disabled = true;
        const originalText = submitBtn.textContent;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
        
        // Re-enable button after 5 seconds as fallback
        setTimeout(() => {
          submitBtn.disabled = false;
          submitBtn.textContent = originalText;
        }, 5000);
      }
    });
  });
}

function initializeResponsiveBehavior() {
  // Handle window resize events
  let resizeTimeout;
  window.addEventListener('resize', function() {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(function() {
      // Close mobile sidebar on desktop
      if (window.innerWidth >= 992) {
        const mobileSidebar = document.getElementById('mobileSidebar');
        if (mobileSidebar) {
          const offcanvas = bootstrap.Offcanvas.getInstance(mobileSidebar);
          if (offcanvas) {
            offcanvas.hide();
          }
        }
      }
    }, 250);
  });
}

/* ========================================
   UTILITY FUNCTIONS
   ======================================== */

// Progress indicator management
function updateProgressIndicator(step) {
  const stepNumbers = document.querySelectorAll('.step-number');
  
  stepNumbers.forEach((stepNumber, index) => {
    if (index < step) {
      stepNumber.classList.add('active');
    } else {
      stepNumber.classList.remove('active');
    }
  });
}

// Notification system
function showNotification(message, type = 'info') {
  // Create notification element
  const notification = document.createElement('div');
  notification.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
  notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
  notification.innerHTML = `
    ${message}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  `;
  
  // Add to page
  document.body.appendChild(notification);
  
  // Auto-remove after 5 seconds
  setTimeout(() => {
    if (notification.parentNode) {
      notification.remove();
    }
  }, 5000);
}

// Throttle function for performance
function throttle(func, limit) {
  let inThrottle;
  return function() {
    const args = arguments;
    const context = this;
    if (!inThrottle) {
      func.apply(context, args);
      inThrottle = true;
      setTimeout(() => inThrottle = false, limit);
    }
  };
}
