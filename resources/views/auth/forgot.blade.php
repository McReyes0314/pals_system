<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PALS</title>
    <link rel="icon" href="{{ asset('assets/pals-logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/forgot.css') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    @if ($errors->has('email'))
        <script>
            window.forgotError = {!! json_encode($errors->first('email')) !!};
        </script>
    @endif

    <!-- Remove conflicting step variables - let JavaScript handle step display via URL parameters -->

    @if(session('resent'))
        <script>
            window.resentCode = true;
        </script>
    @endif

    <!-- Remove success modal variable - let JavaScript handle via URL parameters -->
    
    <main>
        <div class="forgot-container step1">
            <h2>Forgot Password</h2>
            <p>Enter your email address to receive a password reset code.</p>
            
            @if(session('message'))
                <div class="success-message" style="color: green; margin-bottom: 1rem; padding: 0.5rem; background: #e8f5e8; border-radius: 4px;">
                    {{ session('message') }}
                </div>
            @endif
            
            @if(config('app.debug') && session('pwd_otp'))
                <div class="debug-message" style="color: red; margin-bottom: 1rem; padding: 0.5rem; background: #ffe6e6; border-radius: 4px; border: 1px solid red;">
                    <strong>DEBUG MODE:</strong> Your OTP code is: <strong>{{ session('pwd_otp') }}</strong>
                </div>
            @endif

            <form action="{{ url('auth/forgot-password/send-code') }}" method="POST">
                @csrf
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}">
                    <small id="emailError" class="input-error" style="color: red"></small>
                    @if ($errors->has('email'))
                        <small class="input-error" style="color: red">{{ $errors->first('email') }}</small>
                    @endif
                </div>

                <button type="submit" class="btn-login"><i class='bx bx-envelope'></i> Send Code</button>
            </form>

            <a href="{{ url('auth/login-form') }}"><i class='bx bx-arrow-back'></i> Back to Sign In</a>
        </div>

        <div class="forgot-container step2">
            <h2>Forgot Password</h2>

            <img src="{{ asset('assets/email-box.png') }}" alt="">
            <h3>Code Verification</h3>
            <p>Enter the verification code sent to your email</p>
            
            @if(session('message'))
                <div class="success-message">
                    {{ session('message') }}
                </div>
            @endif

            <form action="{{ url('auth/forgot-password/verify-code') }}" method="POST">
                @csrf
                <div class="input-group">
                    @if ($errors->has('verifyCode'))
                        <small class="input-error server-error">{{ $errors->first('verifyCode') }}</small>
                    @endif
                    <label for="verifyCode">Verification Code</label>
                    <input type="text" id="verifyCode" name="verifyCode" maxlength="6" pattern="[0-9]{6}" placeholder="Enter 6-digit code" autocomplete="off">
                    <div class="otp-timer">Time remaining: <span id="timerDisplay">05:00</span></div>
                    <small id="codeVerifyError" class="input-error" style="color: red; display: none;"></small>
                </div>
                <button type="submit" class="btn-login"><i class='bx bx-check'></i> Verify Code</button>
            </form>

            <form action="{{ url('auth/forgot-password/resend-code') }}" method="POST">
                @csrf
                <button type="submit" class="btn-resend">Resend Code?</button>
            </form>
               
            

            <div class="btn-controls">
                <button type="button" class="prev btn">Previous</button>
            </div>
        </div>

        <div class="forgot-container step3">
            <h2>Create New Password</h2>
            <p>Enter your new password below</p>

            <form action="{{ url('auth/forgot-password/reset-password') }}" method="POST">
                @csrf
                <div class="input-group">
                    @if ($errors->has('password'))
                        <small class="input-error server-error">{{ $errors->first('password') }}</small>
                    @endif
                    <label for="password">Password</label>
                    <div class="password-input-container">
                        <input type="password" id="password" name="password" minlength="8" placeholder="Enter new password">
                        <button type="button" class="password-toggle" onclick="togglePassword('password')">
                            <i class='bx bx-hide'></i>
                        </button>
                    </div>
                    <small id="passwordError" class="input-error" style="color: red; display: none;"></small>
                </div>
                <div class="input-group">
                    @if ($errors->has('password_confirmation'))
                        <small class="input-error server-error">{{ $errors->first('password_confirmation') }}</small>
                    @endif
                    <label for="confirmPassword">Confirm Password</label>
                    <div class="password-input-container">
                        <input type="password" id="confirmPassword" name="password_confirmation" minlength="8" placeholder="Confirm new password">
                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                            <i class='bx bx-hide'></i>
                        </button>
                    </div>
                    <small id="confirmPasswordError" class="input-error" style="color: red; display: none;"></small>
                </div>
                <button type="submit" class="btn-login"><i class='bx bx-lock'></i> Update Password</button>
            </form>
        </div>
    </main>

    <div class="success-modal" style="display: none;">
        <div class="modal-content">
            <h2>Password Reset Complete!</h2>
            <p>Your password has been successfully updated!</p>
            <img src="{{ asset('assets/check-box.png') }}" alt="">
            <p>You can now login with your new password.</p>
            <a href="{{ url('auth/login-form') }}" class="go-dashboard">Continue to Login</a>
        </div>
    </div>

    <script src="{{ asset('js/forgot.js') }}"></script>
    
    <!-- Debug information -->
    <script>
        // Simple test to see if JavaScript is working
        console.log('Blade template loaded');
        console.log('Step 1 element:', document.querySelector('.step1'));
        console.log('Step 2 element:', document.querySelector('.step2'));
        console.log('Step 3 element:', document.querySelector('.step3'));
        
        // Clear any Laravel session data that might be causing issues
        console.log('Clearing any existing session data...');
        
        // Test button to manually show step 1
        document.addEventListener('DOMContentLoaded', function() {
            const testButton = document.createElement('button');
            testButton.textContent = 'Test: Show Step 1';
            testButton.style.position = 'fixed';
            testButton.style.top = '10px';
            testButton.style.right = '10px';
            testButton.style.zIndex = '10000';
            testButton.onclick = function() {
                document.querySelector('.step1').style.display = 'block';
                document.querySelector('.step2').style.display = 'none';
                document.querySelector('.step3').style.display = 'none';
                console.log('Test button clicked - Step 1 should be visible');
            };
            document.body.appendChild(testButton);
        });
    </script>
</body>
</html>