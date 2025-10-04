<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PALS</title>
    <link rel="icon" href="{{ asset('assets/pals-logo.png') }}" type="image/png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <script>
    (function(){
        try {
            var params = new URLSearchParams(window.location.search);
            if (params.get('step') === 'otp') {
                document.documentElement.classList.add('show-step-2');
            }
        } catch(e) {}
    })();
    </script>
    <main>
        <div class="register-container step-1" id="step1">

            <a href="{{ url('/') }}" class="home-link">
                <i class='bx bx-left-arrow-alt'></i>
                <span>Back to Home</span>
            </a>

            <h2>Register</h2>
            <p>Step 1 of 2</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                    <br>
                    <button type="button" onclick="showOtpStep()" class="btn-login" style="margin-top: 10px; background-color: #28a745;">
                        Continue to OTP Verification
                    </button>
                </div>
            @endif

            <form action="{{ url('/auth/student/register/submit-initial') }}" class="stud-form" id="stud-form" enctype="multipart/form-data" autocomplete="off" method="POST">
                @csrf
                <div class="input-group">
                    <label for="studentID">Student ID</label>
                    <input type="text" id="studentID" name="student_id">
                    <small id="studentIDError" class="input-error" style="color: red"></small>
                </div>
                

                <div class="naming">
                    <div class="input-group">
                        <label for="fname">Firstname</label>
                        <input type="text" id="fname" name="first_name">
                        <small id="fnameError" class="input-error" style="color: red"></small>
                    </div>
                    <div class="input-group">
                        <label for="lname">Lastname</label>
                        <input type="text" id="lname" name="last_name">
                        <small id="lnameError" class="input-error" style="color: red"></small>
                    </div>
                </div>
                
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email">
                    <small id="emailError" class="input-error" style="color: red"></small>
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="password-input-container">
                        <input type="password" id="password" name="password">
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class='bx bx-hide'></i>
                        </button>
                    </div>
                    <small id="passwordError" class="input-error" style="color: red"></small>
                </div>
                
                <div class="input-group">
                    <label for="confirmPassword">Confirm Password</label>
                    <div class="password-input-container">
                        <input type="password" id="confirmPassword" name="password_confirmation">
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                            <i class='bx bx-hide'></i>
                        </button>
                    </div>
                    <small id="confirmPasswordError" class="input-error" style="color: red"></small>
                </div>
                
                <div class="input-group">
                    <label for="id-photo">Student ID Verification:</label>
                    <div class="upload-box">
                        <div class="upload-icon"><i class='bx bx-upload'></i></div>
                        <div id="file-label">Upload a photo of your student ID for verification</div>
                        <div id="file-name" style="display: none; color: #28a745; font-weight: 500; margin-top: 0.5rem;"></div>
                        <label class="choose-btn" for="id-photo">
                            Choose File
                        </label>
                        <input type="file" name="id_file" accept="image/*,.pdf" id="id-photo" style="display:none;" onchange="handleFileSelect(this)">
                        <small id="id_photoValError" class="input-error" style="color: red"></small>
                    </div>

                    <label class="checkbox-group">
                        <input type="checkbox" name="agree">
                        I agree to the <strong>Terms of Service</strong> and <strong>Privacy Policy</strong>
                        <small id="agreeValError" class="input-error" style="color: red"></small> 
                    </label>
                </div>
                
                <button type="submit" class="btn-login">Next</button>
                <p>Already have an account? <a href="{{ url('auth/login-form') }}">Sign in</a></p>
            </form>
        </div>

        <div class="register-container step-2" id="step2">
            <h2>Register</h2>
            <p>Step 2 of 3</p>

            <img src="assets/email-box.png" alt="">
            <h3>Code Verification</h3>
            <p>Enter the verification code sent to your email</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                    <br>
                    <button type="button" onclick="showSuccessModal()" class="btn-login" style="margin-top: 10px; background-color: #28a745;">
                        View Registration Details
                    </button>
                </div>
            @endif

            <form action="{{ url('/auth/student/register/verify-otp') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label for="verifyCode">Verification Code</label>
                    <input type="text" id="verifyCode" name="verifyCode" placeholder="Enter 6-digit code" maxlength="6" pattern="[0-9]{6}">
                </div>
                <small id="verificationError" class="input-error" style="color: red"></small>
                <button type="submit" class="btn-login">Verify Code</button>
            </form>

            <p style="margin-top: 1rem; color: var(--text-color-secondary);">Didn't receive the code?</p>
            <button type="button" class="btn-resend" onclick="resendCode()">Resend Code</button>

            <div class="btn-controls">
                <button class="prev btn">Previous</button>
            </div>
        </div>

        <div class="register-container step-3" id="step3">
            <h2>Registration Complete!</h2>
            <p>Step 3 of 3</p>

            <div class="success-icon">
                <i class='bx bx-check-circle'></i>
            </div>

            <img src="assets/check-box.png" alt="">
            <h3>Account Pending Approval</h3>
            <p>Your registration has been submitted successfully and is now under review by our admin team.</p>
            
            <div class="account-details">
                <p><strong>What happens next?</strong></p>
                <ul>
                    <li>
                        <div class="step-content">
                            <div class="step-title">Admin Review</div>
                            <div class="step-description">Our team will review your registration details and ID verification</div>
                        </div>
                    </li>
                    <li>
                        <div class="step-content">
                            <div class="step-title">Account Verification</div>
                            <div class="step-description">We'll verify your information and credentials for security</div>
                        </div>
                    </li>
                    <li>
                        <div class="step-content">
                            <div class="step-title">Activation Email</div>
                            <div class="step-description">You'll receive an email notification once your account is approved</div>
                        </div>
                    </li>
                    <li>
                        <div class="step-content">
                            <div class="step-title">Full Access</div>
                            <div class="step-description">Once approved, you'll have access to all PALS features and can start learning</div>
                        </div>
                    </li>
                </ul>
            </div>
            
            <div class="btn-controls">
                <a href="{{ url('auth/login-form') }}" class="btn-login">Go to Login</a>
                <a href="{{ url('/') }}" class="btn">Back to Home</a>
            </div>
        </div>

    </main>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal" style="display: none;">
        <div class="modal-content">
            <div class="success-icon">
                <i class='bx bx-check-circle'></i>
            </div>
            <h2>Registration Submitted!</h2>
            <div class="success-message">
                <p><strong>Thank you for registering with PALS!</strong></p>
                <p>Your registration has been submitted and is now under review.</p>
                
                <div class="account-details">
                    <p><strong>What happens next?</strong></p>
                    <ul>
                        <li><strong>Admin Review</strong> - Our team will review your registration details</li>
                        <li><strong>Account Verification</strong> - We'll verify your information and credentials</li>
                        <li><strong>Activation Email</strong> - You'll receive another email once your account is approved</li>
                        <li><strong>Full Access</strong> - Once approved, you'll have access to all PALS features</li>
                    </ul>
                </div>
                
            </div>
            <div class="modal-actions">
                <a href="{{ url('auth/login-form')}}" class="btn-login">Go to Login</a>
                <button type="button" onclick="closeSuccessModal()" class="btn-secondary">Close</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/register.js') }}"></script>
</body>
</html>