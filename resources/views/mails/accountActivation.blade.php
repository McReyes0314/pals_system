@extends('mails.layouts.master')

@section('title', 'PALS Account Verified')

@section('content')
<div class="email-title">Account Verified Successfully!</div>

<div class="email-content">
    <p>Hello {{ $userName }},</p>
    <p>Congratulations! Your PALS account has been successfully verified and is now active.</p>
    <p>You can now access all the features of our peer-to-peer learning platform.</p>
</div>

<div class="highlight-box">
    <h3 style="margin-top: 0; color: var(--success-color);">✓ Account Status: Active</h3>
    <p style="margin-bottom: 0;">Your email has been verified and your account is ready to use.</p>
</div>

<div class="email-content">
    <p>What's next?</p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li>Complete your profile setup</li>
        <li>Browse available tutors</li>
        <li>Book your first learning session</li>
        <li>Start your peer-to-peer learning journey</li>
    </ul>
</div>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('login') }}" class="button">Login to Your Account</a>
</div>

<div class="info-box">
    <p style="margin: 0;"><strong>Need help?</strong> If you have any questions or need assistance, please don't hesitate to contact our support team.</p>
</div>
@endsection