document.addEventListener("DOMContentLoaded", function () {
    const studentBtns = document.querySelectorAll(".student-btn");
    const adminBtns = document.querySelectorAll(".admin-btn");
    const studentLogin = document.querySelector(".student-login");
    const adminLogin = document.querySelector(".admin-login");

    studentBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            studentLogin.style.display = "block";
            adminLogin.style.display = "none";
        });
    });

    adminBtns.forEach(btn => {
        btn.addEventListener("click", () => {
            adminLogin.style.display = "block";
            studentLogin.style.display = "none";
        });
    });

    if (window.studentLoginError) {
        document.querySelector(".student-login").style.display = "block";
        document.querySelector(".admin-login").style.display = "none";

        const emailInput = document.getElementById("emailStud");
        const emailError = document.getElementById("emailErrorStud");
        emailInput.style.borderColor = "red";
        emailError.textContent = window.studentLoginError;
        setTimeoutForError(emailInput.id, emailError);
    }

    if (window.adminLoginError) {
        document.querySelector(".admin-login").style.display = "block";
        document.querySelector(".student-login").style.display = "none";

        const emailInput = document.getElementById("emailAdmin");
        const emailError = document.getElementById("emailError");
        emailInput.style.borderColor = "red";
        emailError.textContent = window.adminLoginError;
        setTimeoutForError(emailInput.id, emailError);
    }

    document.querySelectorAll(".login-form").forEach(form => {
        form.addEventListener("submit", function (e) {
            let hasErrors = false;

            const emailInput = form.querySelector("input[type=email]");
            const passwordInput = form.querySelector("input[type=password]");
            const errorElements = form.querySelectorAll(".input-error");
            const emailError = errorElements[0];
            const passwordError = errorElements[1];

            emailError.textContent = "";
            passwordError.textContent = "";
            emailInput.style.borderColor = "";
            passwordInput.style.borderColor = "";

            if (emailInput.value.trim() === "") {
                hasErrors = true;
                emailError.textContent = "Email is required.";
                emailInput.style.borderColor = "red";
                setTimeoutForError(emailInput.id, emailError);
            }

            if (passwordInput.value.trim() === "") {
                hasErrors = true;
                passwordError.textContent = "Password is required.";
                passwordInput.style.borderColor = "red";
                setTimeoutForError(passwordInput.id, passwordError);
            }

            if (hasErrors) {
                e.preventDefault();
            }
        });
    });
});

function setTimeoutForError(inputId, errorElement) {
    setTimeout(() => {
        document.getElementById(inputId).style.borderColor = "";
        errorElement.textContent = "";
    }, 4000);
}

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
