document.addEventListener("DOMContentLoaded", () => {
    const step1 = document.querySelector(".step1");
    const step2 = document.querySelector(".step2");
    const step3 = document.querySelector(".step3");
    const modal = document.querySelector(".success-modal");

    // Debug: Check if elements are found
    console.log('DOM Elements found:');
    console.log('Step 1:', step1);
    console.log('Step 2:', step2);
    console.log('Step 3:', step3);
    console.log('Modal:', modal);

    if (!step1 || !step2 || !step3 || !modal) {
        console.error('One or more required elements not found!');
        return;
    }

    // Initialize all steps as hidden first
    step1.style.display = "none";
    step2.style.display = "none";
    step3.style.display = "none";
    modal.style.display = "none";

    function setTimeoutForError(inputId, errorElement) {
        setTimeout(() => {
            document.getElementById(inputId).style.borderColor = "";
            errorElement.textContent = "";
        }, 4000);
    }

    let countdownInterval;

    function startTimer(durationInSeconds) {
        console.log('=== START TIMER DEBUG ===');
        console.log('Starting timer with duration:', durationInSeconds, 'seconds');
        console.log('Timer display element:', document.getElementById('timerDisplay'));
        console.log('Resend button element:', document.querySelector(".btn-resend"));
        
        clearInterval(countdownInterval); 

        let remaining = durationInSeconds;
        const display = document.getElementById('timerDisplay');
        const resendBtn = document.querySelector(".btn-resend");

        // Disable resend button at start
        if (resendBtn) {
            resendBtn.disabled = true;
            console.log('Resend button disabled');
        } else {
            console.log('Resend button not found!');
        }

        countdownInterval = setInterval(() => {
            const minutes = Math.floor(remaining / 60);
            const seconds = remaining % 60;
            display.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

            if (remaining <= 0) {
                clearInterval(countdownInterval);
                display.textContent = "Expired";
                if (resendBtn) {
                    resendBtn.disabled = false;
                }
                sessionStorage.removeItem("otpStartTime");
            }

            remaining--;
        }, 1000);
    }

    // Function to reset all steps and show step 1
    function resetToStep1() {
        console.log('resetToStep1() called - clearing timer');
        step1.style.display = "block";
        step2.style.display = "none";
        step3.style.display = "none";
        modal.style.display = "none";
        
        // Clear any error styling
        const inputs = document.querySelectorAll('input');
        inputs.forEach(input => {
            input.classList.remove('error');
            input.value = '';
        });
        
        // Clear error messages
        const errorElements = document.querySelectorAll('.input-error');
        errorElements.forEach(error => {
            error.textContent = '';
        });
        
        // Clear timer storage and timer
        try {
            localStorage.removeItem("pals_otp_start_time");
        } catch (e) {
            try {
                sessionStorage.removeItem("pals_otp_start_time");
            } catch (e2) {
                console.log('Could not clear timer storage');
            }
        }
        if (countdownInterval) {
            clearInterval(countdownInterval);
            countdownInterval = null;
        }
    }

    // Check for step parameter in URL
    const urlParams = new URLSearchParams(window.location.search);
    const stepParam = urlParams.get('step');
    const resent = urlParams.get('resent') || window.resentCode; // Check URL param or window variable
    
    // Check if user is coming back from another page (not a refresh)
    const isPageRefresh = performance.navigation.type === 1; // 1 = refresh, 0 = navigate
    const isBackForward = performance.navigation.type === 2; // 2 = back/forward
    
    console.log('=== TIMER DEBUG ===');
    console.log('Step parameter:', stepParam);
    console.log('Resent parameter:', resent);
    console.log('URL:', window.location.href);
    console.log('All URL params:', Object.fromEntries(urlParams));
    console.log('window.resentCode:', window.resentCode);
    console.log('Navigation type:', performance.navigation.type, '(0=navigate, 1=refresh, 2=back/forward)');
    console.log('Is page refresh:', isPageRefresh);
    console.log('Is back/forward:', isBackForward);
    
    // Check if there are any verification code errors (from server-side validation)
    const hasVerifyCodeErrors = document.querySelector('.step2 .input-error.server-error') !== null;
    
    // Check if there are any password errors (from server-side validation)
    const hasPasswordErrors = document.querySelector('.step3 .input-error.server-error') !== null;
    
    console.log('Has verify code errors:', hasVerifyCodeErrors);
    console.log('Has password errors:', hasPasswordErrors);
    
    // Show appropriate step based on URL parameter
    if (stepParam === '2') {
        console.log('Showing step 2 - OTP verification');
        step1.style.display = "none";
        step2.style.display = "block";
        step3.style.display = "none";
        modal.style.display = "none";
        
        // Start OTP timer for step 2
        const now = Date.now();
        
        // Try to get stored time with error handling
        let storedStart = null;
        try {
            storedStart = localStorage.getItem("pals_otp_start_time");
            if (storedStart) {
                storedStart = parseInt(storedStart);
            }
        } catch (e) {
            console.log('localStorage not available, using sessionStorage');
            try {
                storedStart = sessionStorage.getItem("pals_otp_start_time");
                if (storedStart) {
                    storedStart = parseInt(storedStart);
                }
            } catch (e2) {
                console.log('Neither localStorage nor sessionStorage available');
            }
        }

        console.log('=== TIMER LOGIC DEBUG ===');
        console.log('resent value:', resent, 'type:', typeof resent);
        console.log('storedStart:', storedStart, 'type:', typeof storedStart);
        console.log('now:', now);

        // Check if this is a resend (URL has resent=1 parameter)
        const isResend = urlParams.get('resent') === '1';
        console.log('isResend:', isResend);
        console.log('URL params resent:', urlParams.get('resent'));
        
        // Helper function to set timer start time
        function setTimerStartTime(timestamp) {
            try {
                localStorage.setItem("pals_otp_start_time", timestamp.toString());
            } catch (e) {
                try {
                    sessionStorage.setItem("pals_otp_start_time", timestamp.toString());
                } catch (e2) {
                    console.log('Could not store timer start time');
                }
            }
        }

        if (isResend) {
            console.log('PATH 1: New code sent, resetting timer');
            setTimerStartTime(now);
            startTimer(300);
            
            // Clear the resent parameter from URL to prevent reset on future refreshes
            const newUrl = new URL(window.location);
            newUrl.searchParams.delete('resent');
            window.history.replaceState({}, '', newUrl);
        } else if (!storedStart) {
            console.log('PATH 2: Starting new timer - no stored time');
            setTimerStartTime(now);
            startTimer(300);
        } else {
            // Continue from remaining time (this includes page refresh)
            const elapsed = Math.floor((now - storedStart) / 1000);
            const remaining = Math.max(300 - elapsed, 0);
            console.log('PATH 3: Continuing timer - elapsed:', elapsed, 'remaining:', remaining);
            console.log('Navigation type:', performance.navigation.type, 'isPageRefresh:', isPageRefresh);
            
            if (remaining > 0) {
                startTimer(remaining);
            } else {
                console.log('Timer expired, enabling resend button');
                // Timer has expired, enable resend button
                const resendBtn = document.querySelector(".btn-resend");
                if (resendBtn) {
                    resendBtn.disabled = false;
                }
                const display = document.getElementById('timerDisplay');
                if (display) {
                    display.textContent = "Expired";
                }
            }
        }
    } else if (stepParam === '3') {
        console.log('Showing step 3 - Password reset');
        step1.style.display = "none";
        step2.style.display = "none";
        step3.style.display = "block";
        modal.style.display = "none";
    } else if (stepParam === 'success') {
        console.log('Showing success modal');
        step1.style.display = "none";
        step2.style.display = "none";
        step3.style.display = "none";
        modal.style.display = "flex";
    } else {
        console.log('Showing step 1 - Default');
        step1.style.display = "block";
        step2.style.display = "none";
        step3.style.display = "none";
        modal.style.display = "none";
    }
    
    // Debug: Log final display states
    console.log('Final display states:');
    console.log('Step 1:', step1.style.display);
    console.log('Step 2:', step2.style.display);
    console.log('Step 3:', step3.style.display);
    console.log('Modal:', modal.style.display);

    // Add error styling to inputs with server-side errors
    if (hasVerifyCodeErrors) {
        const verifyCodeInput = document.getElementById('verifyCode');
        if (verifyCodeInput) {
            verifyCodeInput.classList.add('error');
            
            // Clear error styling when user starts typing
            verifyCodeInput.addEventListener('input', function() {
                this.classList.remove('error');
                // Hide server-side error message
                const serverError = this.parentNode.querySelector('.input-error[style*="display: block"]');
                if (serverError) {
                    serverError.style.display = 'none';
                }
            });
        }
    }

    step1.querySelector("form").addEventListener("submit", e => {
        const email = document.getElementById('email').value.trim();
        const emailError = document.getElementById('emailError');

        if (email === "") {
            emailError.textContent = "Email is required.";
            document.getElementById('email').style.borderColor = "red";
            setTimeoutForError('email', emailError);
            e.preventDefault();
            return;
        }

        if (window.forgotError) {
            e.preventDefault();
            emailError.textContent = window.forgotError;
            document.getElementById('email').style.borderColor = "red";
            setTimeoutForError('email', emailError);
            return;
        }
    });

    // Step2 navigation - reset timer when going back to step 1
    step2.querySelector(".prev").addEventListener("click", () => {
        console.log('Going back to step 1 - resetting timer');
        // Clear the timer and storage when going back
        clearInterval(countdownInterval);
        try {
            localStorage.removeItem("pals_otp_start_time");
        } catch (e) {
            try {
                sessionStorage.removeItem("pals_otp_start_time");
            } catch (e2) {
                console.log('Could not clear timer storage');
            }
        }
        
        step2.style.display = "none";
        step1.style.display = "block";
    });

    // Add verification form handling with visual feedback
    const verifyForm = step2.querySelector('form[action*="verify-code"]');
    if (verifyForm) {
        const verifyCodeInput = verifyForm.querySelector('#verifyCode');
        const errorElement = verifyForm.querySelector('#codeVerifyError');
        
        // Handle form submission
        verifyForm.addEventListener("submit", (e) => {
            console.log('Verification form submitted');
            const verifyCode = verifyCodeInput ? verifyCodeInput.value : 'not found';
            console.log('Verification code entered:', verifyCode);
            
            // Add validating state
            if (verifyCodeInput) {
                verifyCodeInput.classList.remove('error', 'success');
                verifyCodeInput.classList.add('validating');
                
                // Hide any existing error messages
                if (errorElement) {
                    errorElement.style.display = 'none';
                    errorElement.textContent = '';
                }
            }
        });
        
        // Handle input changes
        if (verifyCodeInput) {
            verifyCodeInput.addEventListener('input', function() {
                const value = this.value.trim();
                
                // Remove all states
                this.classList.remove('error', 'success', 'validating');
                
                // Hide error message
                if (errorElement) {
                    errorElement.style.display = 'none';
                    errorElement.textContent = '';
                }
                
                // Add appropriate state based on input
                if (value.length === 0) {
                    // No input - default state (no special styling)
                } else if (value.length === 6 && /^\d{6}$/.test(value)) {
                    // Valid 6-digit code - success state
                    this.classList.add('success');
                } else if (value.length > 0) {
                    // Invalid input - error state
                    this.classList.add('error');
                    if (errorElement) {
                        errorElement.textContent = 'Please enter a valid 6-digit code';
                        errorElement.style.display = 'block';
                    }
                }
            });
            
            // Handle blur event for final validation
            verifyCodeInput.addEventListener('blur', function() {
                const value = this.value.trim();
                
                if (value.length > 0 && value.length !== 6) {
                    this.classList.remove('success', 'validating');
                    this.classList.add('error');
                    if (errorElement) {
                        errorElement.textContent = 'Please enter a complete 6-digit code';
                        errorElement.style.display = 'block';
                    }
                }
            });
        }
    }

    // Add resend button debugging
    const resendForm = step2.querySelector('form[action*="resend-code"]');
    if (resendForm) {
        resendForm.addEventListener("submit", (e) => {
            console.log('Resend form submitted');
            const resendBtn = resendForm.querySelector('.btn-resend');
            console.log('Resend button state:', {
                disabled: resendBtn ? resendBtn.disabled : 'not found',
                text: resendBtn ? resendBtn.textContent : 'not found'
            });
            if (resendBtn && resendBtn.disabled) {
                console.log('Resend button is disabled, preventing submission');
                e.preventDefault();
                return false;
            }
            
            // Note: Timer will be reset by the server response, not here
            // The server will redirect back to step=2 with a new session time
        });
    }

    // Add function to check resend button state
    window.checkResendButton = function() {
        const resendBtn = document.querySelector('.btn-resend');
        console.log('Resend button state:', {
            exists: !!resendBtn,
            disabled: resendBtn ? resendBtn.disabled : 'not found',
            text: resendBtn ? resendBtn.textContent : 'not found',
            style: resendBtn ? window.getComputedStyle(resendBtn).opacity : 'not found'
        });
    };

    // Add function to manually reset timer (for testing)
    window.resetTimer = function() {
        console.log('Manually resetting timer');
        const now = Date.now();
        sessionStorage.setItem("otpStartTime", now);
        startTimer(300);
    };

    // Add function to check current timer state
    window.checkTimerState = function() {
        const now = Date.now();
        let storedStart = null;
        try {
            storedStart = localStorage.getItem("pals_otp_start_time");
            if (storedStart) {
                storedStart = parseInt(storedStart);
            }
        } catch (e) {
            try {
                storedStart = sessionStorage.getItem("pals_otp_start_time");
                if (storedStart) {
                    storedStart = parseInt(storedStart);
                }
            } catch (e2) {
                console.log('Storage not available');
            }
        }
        
        console.log('=== TIMER STATE CHECK ===');
        console.log('Current time:', now);
        console.log('Stored start time:', storedStart);
        if (storedStart) {
            const elapsed = Math.floor((now - storedStart) / 1000);
            const remaining = Math.max(300 - elapsed, 0);
            console.log('Elapsed seconds:', elapsed);
            console.log('Remaining seconds:', remaining);
            console.log('Remaining minutes:', Math.floor(remaining / 60) + ':' + String(remaining % 60).padStart(2, '0'));
        }
    };

    // Add function to simulate timer behavior
    window.simulateTimerBehavior = function() {
        const now = Date.now();
        const storedStart = sessionStorage.getItem("otpStartTime");
        const urlParams = new URLSearchParams(window.location.search);
        const isResend = urlParams.get('resent') === '1';
        
        console.log('=== SIMULATION ===');
        console.log('isResend:', isResend);
        console.log('storedStart:', storedStart);
        console.log('URL:', window.location.href);
        
        if (isResend) {
            console.log('Would reset timer to 5:00');
        } else if (!storedStart) {
            console.log('Would start new timer at 5:00');
        } else {
            const elapsed = Math.floor((now - storedStart) / 1000);
            const remaining = Math.max(300 - elapsed, 0);
            console.log('Would continue timer with', remaining, 'seconds remaining');
        }
    };

    // Add function to test sessionStorage
    window.testSessionStorage = function() {
        console.log('=== SESSION STORAGE TEST ===');
        console.log('Current time:', Date.now());
        console.log('Stored time:', sessionStorage.getItem("otpStartTime"));
        console.log('All sessionStorage:', Object.keys(sessionStorage).map(key => ({key, value: sessionStorage.getItem(key)})));
        
        // Test setting and getting
        const testTime = Date.now();
        sessionStorage.setItem("testTime", testTime);
        const retrieved = sessionStorage.getItem("testTime");
        console.log('Test set/get:', testTime, '==', retrieved, '?', testTime == retrieved);
        
        // Clear test
        sessionStorage.removeItem("testTime");
    };

    // Add function to test timer behavior on refresh
    window.testRefreshBehavior = function() {
        console.log('=== REFRESH BEHAVIOR TEST ===');
        const now = Date.now();
        const storedStart = sessionStorage.getItem("otpStartTime");
        const urlParams = new URLSearchParams(window.location.search);
        const isResend = urlParams.get('resent') === '1';
        const isPageRefresh = performance.navigation.type === 1;
        
        console.log('Current time:', now);
        console.log('Stored start time:', storedStart);
        console.log('Is resend:', isResend);
        console.log('Is page refresh:', isPageRefresh);
        console.log('Navigation type:', performance.navigation.type);
        
        if (isResend) {
            console.log('Would reset timer (resend)');
        } else if (!storedStart) {
            console.log('Would start new timer (no stored time)');
        } else {
            const elapsed = Math.floor((now - storedStart) / 1000);
            const remaining = Math.max(300 - elapsed, 0);
            console.log('Would continue timer with', remaining, 'seconds remaining');
        }
    };

    // Add function to manually set timer for testing
    window.setTestTimer = function() {
        const now = Date.now();
        try {
            localStorage.setItem("pals_otp_start_time", now.toString());
            console.log('Set test timer at:', now);
            console.log('Stored value:', localStorage.getItem("pals_otp_start_time"));
        } catch (e) {
            try {
                sessionStorage.setItem("pals_otp_start_time", now.toString());
                console.log('Set test timer at:', now);
                console.log('Stored value:', sessionStorage.getItem("pals_otp_start_time"));
            } catch (e2) {
                console.log('Could not set test timer');
            }
        }
    };

    // Add function to clear timer for testing
    window.clearTestTimer = function() {
        try {
            localStorage.removeItem("pals_otp_start_time");
            console.log('Cleared test timer from localStorage');
        } catch (e) {
            try {
                sessionStorage.removeItem("pals_otp_start_time");
                console.log('Cleared test timer from sessionStorage');
            } catch (e2) {
                console.log('Could not clear test timer');
            }
        }
    };

    // Step3 password validation - Client-side validation only
    step3.querySelector("form").addEventListener("submit", e => {
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        const passwordError = document.getElementById('passwordError');
        const confirmPasswordError = document.getElementById('confirmPasswordError');

        const password = passwordInput.value.trim();
        const confirmPassword = confirmPasswordInput.value.trim();

        clearErrors();

        let hasErrors = false;

        if (password === "") {
            passwordError.textContent = "Password is required.";
            passwordInput.classList.add('error');
            hasErrors = true;
        } else if (password.length < 8) {
            passwordError.textContent = "Password must be at least 8 characters.";
            passwordInput.classList.add('error');
            hasErrors = true;
        }

        if (confirmPassword === "") {
            confirmPasswordError.textContent = "Confirm password is required.";
            confirmPasswordInput.classList.add('error');
            hasErrors = true;
        } else if (password !== confirmPassword) {
            confirmPasswordError.textContent = "Passwords do not match.";
            confirmPasswordInput.classList.add('error');
            hasErrors = true;
        }

        if (hasErrors) {
            e.preventDefault();
        }
    });

    // Add error styling to password inputs with server-side errors
    if (hasPasswordErrors) {
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        
        if (passwordInput) {
            passwordInput.classList.add('error');
            // Clear error styling when user starts typing
            passwordInput.addEventListener('input', function() {
                this.classList.remove('error');
                // Hide server-side error message
                const serverError = this.parentNode.querySelector('.input-error.server-error');
                if (serverError) {
                    serverError.style.display = 'none';
                }
            });
        }
        
        if (confirmPasswordInput) {
            confirmPasswordInput.classList.add('error');
            // Clear error styling when user starts typing
            confirmPasswordInput.addEventListener('input', function() {
                this.classList.remove('error');
                // Hide server-side error message
                const serverError = this.parentNode.querySelector('.input-error.server-error');
                if (serverError) {
                    serverError.style.display = 'none';
                }
            });
        }
    }

    function clearErrors() {
        const inputs = ['password', 'confirmPassword'];
        inputs.forEach(id => {
            const input = document.getElementById(id);
            if (input) {
                input.classList.remove('error');
            }
        });
        document.getElementById('passwordError').textContent = "";
        document.getElementById('confirmPasswordError').textContent = "";
    }

    // Handle success modal click to reset to step 1
    modal.addEventListener("click", e => {
        if (e.target === modal) {
            resetToStep1();
        }
    });

    // Handle success modal continue button click
    const continueButton = modal.querySelector('.go-dashboard');
    if (continueButton) {
        continueButton.addEventListener('click', (e) => {
            e.preventDefault();
            // Clean up the form state
            resetToStep1();
            // Navigate to login page
            window.location.href = continueButton.href;
        });
    }

    // Reset timer when user navigates away from the page
    window.addEventListener('beforeunload', () => {
        console.log('Page unloading - clearing timer');
        clearInterval(countdownInterval);
        try {
            localStorage.removeItem("pals_otp_start_time");
        } catch (e) {
            try {
                sessionStorage.removeItem("pals_otp_start_time");
            } catch (e2) {
                console.log('Could not clear timer storage');
            }
        }
    });

    // Reset timer when user navigates away from forgot password page
    window.addEventListener('pagehide', () => {
        console.log('Page hiding - clearing timer');
        clearInterval(countdownInterval);
        try {
            localStorage.removeItem("pals_otp_start_time");
        } catch (e) {
            try {
                sessionStorage.removeItem("pals_otp_start_time");
            } catch (e2) {
                console.log('Could not clear timer storage');
            }
        }
    });
});

// Password toggle functionality
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const toggleBtn = input.nextElementSibling;
    const icon = toggleBtn.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bx bx-show';
        icon.setAttribute('title', 'Hide password');
    } else {
        input.type = 'password';
        icon.className = 'bx bx-hide';
        icon.setAttribute('title', 'Show password');
    }
}