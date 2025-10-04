@extends('mails.layouts.master')

@section('title', 'PALS Email Verification')

@section('content')
<div class="email-title">Email Verification Required</div>

<div class="email-content">
    <p>Hello!</p>
    <p>Thank you for registering with <strong>PALS</strong> - Peer-to-Peer Assisted Learning System.</p>
    <p>To complete your registration and activate your account, please use the verification code below:</p>
</div>

<div class="otp-code">{{ $otp }}</div>

<div class="warning-box">
    <p style="margin: 0;"><strong>Important:</strong> This verification code will expire in <strong>10 minutes</strong>.</p>
</div>

<div class="email-content">
    <p>Please enter this code in the verification form to complete your account setup.</p>
    <p><strong>Security Note:</strong> Never share this code with anyone. PALS will never ask for your verification code via phone or email.</p>
</div>

<div class="info-box">
    <p style="margin: 0;"><strong>Didn't request this?</strong> If you didn't create an account with PALS, please ignore this email. Your email address will not be used for any purpose.</p>
</div>

<div class="email-content">
    <p>Once verified, you'll be able to:</p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li>Access your personalized dashboard</li>
        <li>Connect with peer tutors</li>
        <li>Book learning sessions</li>
        <li>Track your learning progress</li>
    </ul>
</div>
@endsection