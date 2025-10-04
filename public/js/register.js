function setTimeoutForError(inputId, errorElement) {
    setTimeout(() => {
        document.getElementById(inputId).style.borderColor = "";
        errorElement.textContent = "";
    }, 4000);
}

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

document.getElementById("stud-form")?.addEventListener("submit", function (e) {
    const studentID = document.getElementById('studentID').value.trim();
    const fname = document.getElementById('fname').value.trim();
    const lname = document.getElementById('lname').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    const confirmPassword = document.getElementById('confirmPassword').value.trim();
    const id_photo = document.getElementById('id-photo').value.trim();
    const agree = document.querySelector('input[name="agree"]');

    const studentIDError = document.getElementById('studentIDError');
    const fnameError = document.getElementById('fnameError');
    const lnameError = document.getElementById('lnameError');
    const emailError = document.getElementById('emailError');
    const passwordError = document.getElementById('passwordError');
    const confirmPasswordError = document.getElementById('confirmPasswordError');
    const id_photoError = document.getElementById('id_photoValError');
    const agreeValError = document.getElementById('agreeValError');

    let errors = [];

    // Clear old errors
    [studentIDError, fnameError, lnameError, emailError, passwordError, confirmPasswordError, id_photoError, agreeValError].forEach(el => {
        if (el) el.textContent = "";
    });

    // Validate each field
    if (studentID === "") {
        errors.push("studentID");
        studentIDError.textContent = "Student ID is required.";
        document.getElementById('studentID').style.borderColor = "red";
        setTimeoutForError('studentID', studentIDError);
    }

    if (fname === "") {
        errors.push("fname");
        fnameError.textContent = "First name is required.";
        document.getElementById('fname').style.borderColor = "red";
        setTimeoutForError('fname', fnameError);
    }

    if (lname === "") {
        errors.push("lname");
        lnameError.textContent = "Last name is required.";
        document.getElementById('lname').style.borderColor = "red";
        setTimeoutForError('lname', lnameError);
    }

    if (email === "") {
        errors.push("email");
        emailError.textContent = "Email is required.";
        document.getElementById('email').style.borderColor = "red";
        setTimeoutForError('email', emailError);
    } else {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            errors.push("email");
            emailError.textContent = "Please enter a valid email address.";
            document.getElementById('email').style.borderColor = "red";
            setTimeoutForError('email', emailError);
        }
    }

    if (password === "") {
        errors.push("password");
        passwordError.textContent = "Password is required.";
        document.getElementById('password').style.borderColor = "red";
        setTimeoutForError('password', passwordError);
    } else if (password.length < 8) {
        errors.push("password");
        passwordError.textContent = "Password must be at least 8 characters.";
        document.getElementById('password').style.borderColor = "red";
        setTimeoutForError('password', passwordError);
    }

    if (confirmPassword === "") {
        errors.push("confirmPassword");
        confirmPasswordError.textContent = "Please confirm your password.";
        document.getElementById('confirmPassword').style.borderColor = "red";
        setTimeoutForError('confirmPassword', confirmPasswordError);
    } else if (password !== confirmPassword) {
        errors.push("confirmPassword");
        confirmPasswordError.textContent = "Passwords do not match.";
        document.getElementById('confirmPassword').style.borderColor = "red";
        setTimeoutForError('confirmPassword', confirmPasswordError);
    }

    if (id_photo === "") {
        errors.push("id_photo");
        id_photoError.textContent = "Student ID verification file is required.";
        setTimeoutForError('id-photo', id_photoError);
    }

    if (!agree.checked) {
        errors.push("agree");
        agreeValError.textContent = "You must agree to the Terms and Privacy Policy.";
        setTimeout(() => { agreeValError.textContent = ""; }, 4000);
    }

    // Stop submission if errors
    if (errors.length > 0) {
        e.preventDefault();
    }
});


document.querySelector(".prev")?.addEventListener("click", function () {
    document.getElementById("step1").style.display = "block";
    document.getElementById("step2").style.display = "none";
    const url = new URL(window.location.href);
    url.searchParams.delete('step');
    window.history.replaceState({}, '', url.pathname + (url.searchParams.toString() ? '?' + url.searchParams.toString() : ''));
});


function closeSuccessModal() {
    document.getElementById('successModal').style.display = 'none';
}

function showSuccessModal() {
    document.getElementById('successModal').style.display = 'flex';

    // Optional: auto redirect after 5s
    setTimeout(() => {
        window.location.href = "/auth/login-form";
    }, 5000);
}

// Function to manually switch to OTP step
function showOtpStep() {
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    if (step1 && step2) {
        document.documentElement.classList.add('show-step-2');
        step1.style.display = 'none';
        step1.classList.add('hidden');
        step1.classList.remove('visible');
        step2.style.display = 'block';
        step2.classList.remove('hidden');
        step2.classList.add('visible');
        const newUrl = window.location.pathname + '?step=otp';
        window.history.pushState({}, '', newUrl);
    }
}

// Function to handle step navigation
function navigateToStep(stepNumber) {
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');
    
    if (stepNumber === 1) {
        document.documentElement.classList.remove('show-step-2', 'show-step-3');
        if (step1) step1.style.display = 'block';
        if (step2) step2.style.display = 'none';
        if (step3) step3.style.display = 'none';
    } else if (stepNumber === 2) {
        document.documentElement.classList.add('show-step-2');
        document.documentElement.classList.remove('show-step-3');
        if (step1) step1.style.display = 'none';
        if (step2) step2.style.display = 'block';
        if (step3) step3.style.display = 'none';
    } else if (stepNumber === 3) {
        document.documentElement.classList.add('show-step-3');
        if (step1) step1.style.display = 'none';
        if (step2) step2.style.display = 'none';
        if (step3) step3.style.display = 'block';
    }
}

// Function to show step 3 (registration complete)
function showStep3() {
    navigateToStep(3);
}


function handleFileSelect(input) {
    const fileLabel = document.getElementById('file-label');
    const fileName = document.getElementById('file-name');

    if (input.files && input.files.length > 0) {
        const selectedFile = input.files[0];
        fileName.textContent = `Selected: ${selectedFile.name}`;
        fileName.style.display = 'block';
        fileLabel.textContent = 'Change file';
    } else {
        fileName.style.display = 'none';
        fileLabel.textContent = 'Upload a photo of your student ID for verification';
    }
}


function resendCode() {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/auth/student/register/resend-otp';

    const csrfToken = document.createElement('input');
    csrfToken.type = 'hidden';
    csrfToken.name = '_token';
    csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    form.appendChild(csrfToken);
    document.body.appendChild(form);
    form.submit();
}


document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);
    const step = urlParams.get('step');
    if (step === 'otp') {
        navigateToStep(2);
    } else if (step === 'complete') {
        navigateToStep(3);
    } else {
        navigateToStep(1);
    }

    const otpSuccess = document.querySelector('#step2 .alert-success');
    if (otpSuccess && otpSuccess.textContent.includes('OTP verified successfully')) {
        setTimeout(() => {
            showStep3();
        }, 1500);
    }

    const fileInput = document.getElementById('id-photo');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            handleFileSelect(e.target);
        });
    }
});
