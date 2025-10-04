<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PALS - Peer-to-Peer Assisted Learning System')</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');
        
        :root {
            --primary-color: #222;
            --secondary-color: #eee;
            --text-color: hsl(0, 0%, 5%);
            --text-color-secondary: hsl(0, 0%, 30%);
            --text-links: hsl(240, 100%, 60%);
            --border-color: hsl(0, 0%, 30%);
            --primary-bg-color: hsl(0, 0%, 100%);
            --secondary-bg-color: hsl(0, 0%, 95%);
            --tertiary-bg-color: hsl(0, 0%, 90%);
            --font-family: 'Montserrat', sans-serif;
            --success-color: #19B900;
            --warning-color: #ff9800;
            --error-color: #f44336;
            --info-color: #2196f3;
            --card-radius: 12px;
            --shadow: 0px 2px 2px hsl(0, 0%, 0%, 0.7), 0px 4px 4px hsl(0, 0%, 0%, 0.15);
        }

        * {
            font-family: var(--font-family);
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #f6f7f9 0%, #e9ecef 100%);
            color: var(--text-color);
            line-height: 1.6;
            padding: 20px;
            min-height: 100vh;
        }

        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background: var(--primary-bg-color);
            border-radius: var(--card-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .email-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #333 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
        }

        .email-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }

        .logo {
            position: relative;
            z-index: 1;
            max-width: 200px;
            height: auto;
            margin-bottom: 15px;
        }

        .logo-text {
            position: relative;
            z-index: 1;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .logo-subtitle {
            position: relative;
            z-index: 1;
            font-size: 14px;
            opacity: 0.9;
            font-weight: 300;
        }

        .email-body {
            padding: 40px 30px;
        }

        .email-title {
            font-size: 24px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 20px;
            text-align: center;
        }

        .email-content {
            font-size: 16px;
            line-height: 1.8;
            color: var(--text-color);
            margin-bottom: 30px;
        }

        .highlight-box {
            background: var(--secondary-bg-color);
            border-left: 4px solid var(--success-color);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 var(--card-radius) var(--card-radius) 0;
        }

        .otp-code {
            font-size: 36px;
            font-weight: 700;
            color: var(--success-color);
            text-align: center;
            margin: 25px 0;
            padding: 20px;
            background: var(--secondary-bg-color);
            border-radius: var(--card-radius);
            letter-spacing: 8px;
            border: 2px dashed var(--success-color);
        }

        .button {
            display: inline-block;
            padding: 15px 30px;
            background: linear-gradient(135deg, var(--success-color) 0%, #16a085 100%);
            color: white;
            text-decoration: none;
            border-radius: var(--card-radius);
            font-weight: 600;
            text-align: center;
            transition: all 0.3s ease;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(25, 185, 0, 0.3);
        }

        .button:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(25, 185, 0, 0.4);
        }

        .button-secondary {
            background: linear-gradient(135deg, var(--primary-color) 0%, #333 100%);
            box-shadow: 0 4px 15px rgba(34, 34, 34, 0.3);
        }

        .button-secondary:hover {
            box-shadow: 0 6px 20px rgba(34, 34, 34, 0.4);
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid var(--info-color);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 var(--card-radius) var(--card-radius) 0;
        }

        .warning-box {
            background: #fff3e0;
            border-left: 4px solid var(--warning-color);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 var(--card-radius) var(--card-radius) 0;
        }

        .error-box {
            background: #ffebee;
            border-left: 4px solid var(--error-color);
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 var(--card-radius) var(--card-radius) 0;
        }

        .email-footer {
            background: var(--secondary-bg-color);
            padding: 30px;
            text-align: center;
            border-top: 1px solid var(--tertiary-bg-color);
        }

        .footer-text {
            font-size: 14px;
            color: var(--text-color-secondary);
            margin-bottom: 15px;
        }

        .footer-links {
            margin: 20px 0;
        }

        .footer-links a {
            color: var(--text-links);
            text-decoration: none;
            margin: 0 15px;
            font-size: 14px;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        .social-links {
            margin: 20px 0;
        }

        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: var(--text-color-secondary);
            text-decoration: none;
            font-size: 18px;
        }

        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--tertiary-bg-color), transparent);
            margin: 30px 0;
        }

        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            
            .email-container {
                margin: 0;
                border-radius: 0;
            }
            
            .email-header {
                padding: 20px;
            }
            
            .email-body {
                padding: 30px 20px;
            }
            
            .email-footer {
                padding: 20px;
            }
            
            .otp-code {
                font-size: 28px;
                letter-spacing: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <div class="logo-text">PALS</div>
            <div class="logo-subtitle">Peer-to-Peer Assisted Learning System</div>
        </div>

        <!-- Body -->
        <div class="email-body">
            @yield('content')
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="footer-text">
                © {{ date('Y') }} PALS. All rights reserved.
            </div>
            
            <div class="divider"></div>
            
            <div class="footer-links">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/login') }}">Login</a>
                <a href="{{ url('/register') }}">Register</a>
                <a href="mailto:support@pals.com">Support</a>
            </div>
            
            <div class="footer-text">
                This email was sent from PALS system. Please do not reply to this email.
            </div>
        </div>
    </div>
</body>
</html>
