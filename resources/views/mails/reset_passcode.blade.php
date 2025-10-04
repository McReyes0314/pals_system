@extends('mails.layouts.master')

@section('title', 'PALS Password Reset')

@section('content')
<div class="email-title">Password Reset Request</div>

<div class="email-content">
    <p>Hello!</p>
    <p>We received a request to reset the password for your <strong>PALS</strong> account.</p>
    <p>To proceed with the password reset, please use the following verification code:</p>
</div>

<div class="otp-code">{{ $pwdOtp }}</div>

<div class="warning-box">
    <p style="margin: 0;"><strong>Security Alert:</strong> This code will expire in <strong>10 minutes</strong> for your security.</p>
</div>

<div class="email-content">
    <p>Please enter this code in the password reset form to create a new password for your account.</p>
    <p><strong>Important:</strong> If you did not request a password reset, please ignore this email. Your account remains secure.</p>
</div>

<div class="error-box">
    <p style="margin: 0;"><strong>Security Notice:</strong> Never share this code with anyone. PALS support team will never ask for your verification code.</p>
</div>

<div class="email-content">
    <p>After resetting your password, you can:</p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li>Access your account with the new password</li>
        <li>Continue your learning sessions</li>
        <li>Update your security settings</li>
        <li>Review your account activity</li>
    </ul>
</div>

<div class="info-box">
    <p style="margin: 0;"><strong>Need help?</strong> If you're having trouble resetting your password or didn't request this reset, please contact our support team immediately.</p>
</div>
@endsection