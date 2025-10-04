<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PALS</title>
    <link rel="icon" href="{{ asset('assets/pals-logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
    <main>
        @if ($errors->has('student_email'))
            <script>
                window.studentLoginError = {!! json_encode($errors->first('student_email')) !!};
            </script>
        @endif

        @if ($errors->has('admin_email'))
            <script>
                window.adminLoginError = {!! json_encode($errors->first('admin_email')) !!};
            </script>
        @endif

        <!-- STUDENT LOGIN -->
        <div class="login-container student-login">
            <a href="{{ url('/') }}" class="home-link">
                <i class="bx bx-left-arrow-alt"></i>
                <span>Back to Home</span>
            </a>

            <h2>Login</h2>
            <div class="switcher">
                <button class="student-btn btn">Student</button>
                <button class="admin-btn btn">Admin</button>
            </div>
            <img src="{{ asset('assets/adminIcon.png') }}" alt="">
            <p>Enter your credentials to access your PALS account</p>

            <form action="{{ url('auth/login') }}" method="POST" class="login-form">
                @csrf
                <input type="hidden" name="user_type" value="student">
                <div class="input-group">
                    <label for="emailStud">Email</label>
                    <input type="email" id="emailStud" name="email">
                    <small id="emailErrorStud" class="input-error" style="color: red"></small>
                </div>
                <div class="input-group">
                    <label for="passwordStud">Password</label>
                    <div class="password-input-container">
                        <input type="password" id="passwordStud" name="password">
                        <button type="button" class="password-toggle" onclick="togglePassword('passwordStud')">
                            <i class='bx bx-hide'></i>
                        </button>
                    </div>
                    <small id="passwordErrorStud" class="input-error" style="color: red"></small>
                </div>
                <button type="submit" class="btn-login">Sign in as Student</button>
            </form>

            <p>Don't have an account? <a href="{{ url('auth/register-form') }}">Register here</a></p>
            <a href="{{ url('auth/forgot-password') }}">Forgot password?</a>
        </div>

        <!-- ADMIN LOGIN -->
        <div class="login-container admin-login" style="display: none;">
            <a href="{{ url('/') }}" class="home-link">
                <i class="bx bx-left-arrow-alt"></i>
                <span>Back to Home</span>
            </a>

            <h2>Login</h2>
            <div class="switcher">
                <button class="student-btn btn">Student</button>
                <button class="admin-btn btn">Admin</button>
            </div>
            <img src="{{ asset('assets/studentIcon.png') }}" alt="">
            <p>Admin Portal</p>

            <form action="{{ url('auth/login') }}" method="POST" class="login-form">
                @csrf
                <input type="hidden" name="user_type" value="admin">

                <div class="input-group">
                    <label for="emailAdmin">Email</label>
                    <input type="email" id="emailAdmin" name="email">
                    <small id="emailError" class="input-error" style="color: red"></small>
                </div>
                <div class="input-group">
                    <label for="passwordAdmin">Password</label>
                    <div class="password-input-container">
                        <input type="password" id="passwordAdmin" name="password">
                        <button type="button" class="password-toggle" onclick="togglePassword('passwordAdmin')">
                            <i class='bx bx-hide'></i>
                        </button>
                    </div>
                    <small id="passwordError" class="input-error" style="color: red"></small>
                </div>
                <button type="submit" class="btn-login">Sign in as Admin</button>
            </form>

            <p><br></p>
            <a href="{{ url('auth/forgot-password') }}">Forgot password?</a>
        </div>
    </main>

    <script src="{{ asset('js/login.js') }}"></script>
</body>
</html>
