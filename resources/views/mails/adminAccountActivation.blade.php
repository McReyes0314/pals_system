@extends('mails.layouts.master')

@section('title', 'Admin Account Activated - PALS')

@section('content')
<div class="email-title">Admin Account Activated!</div>

<div class="email-content">
    <p>Hello {{ $userName ?? 'there' }},</p>
    <p>Congratulations! Your admin account for <strong>PALS</strong> - Peer-to-Peer Assisted Learning System has been successfully activated.</p>
    <p>You now have administrative access to the PALS platform and can manage the system effectively.</p>
</div>

<div class="highlight-box" style="border-left-color: var(--success-color);">
    <h3 style="margin-top: 0; color: var(--success-color);">✓ Account Status: Active</h3>
    <p style="margin-bottom: 0;">Your admin account is ready to use with full administrative privileges.</p>
</div>

<div class="email-content">
    <p><strong>Important Security Information:</strong></p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li>Your account has been created with a <strong>default password</strong></li>
        <li>For security reasons, you <strong>must change this password</strong> on your first login</li>
        <li>Use the password reset link below to set up your secure password</li>
    </ul>
</div>

<div class="warning-box" style="background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 15px; margin: 20px 0;">
    <h4 style="margin-top: 0; color: #856404; display: flex; align-items: center;">
        <i class="bi bi-shield-exclamation" style="margin-right: 8px;"></i>
        Default Login Credentials
    </h4>
    <p style="margin-bottom: 10px; color: #856404;"><strong>Email:</strong> {{ $userEmail }}</p>
    <p style="margin-bottom: 0; color: #856404;"><strong>Default Password:</strong> <code style="background-color: #f8f9fa; padding: 2px 6px; border-radius: 4px; font-family: monospace;">12345678</code></p>
</div>

<div class="email-content">
    <p><strong>What you can do as an admin:</strong></p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li>Manage student and tutor accounts</li>
        <li>Monitor system activity and logs</li>
        <li>Review and approve registrations</li>
        <li>Access administrative dashboard and reports</li>
        <li>Configure system settings and permissions</li>
    </ul>
</div>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ route('login') }}" class="button" style="margin-right: 10px;">Login to Admin Panel</a>
    <a href="{{ url('auth/forgot-password') }}" class="button" style="background-color: #dc3545; border-color: #dc3545;">Reset Password Now</a>
</div>

<div class="info-box">
    <p style="margin: 0;"><strong>Security Reminder:</strong> Please change your default password immediately after logging in. If you have any questions or need assistance, contact the system administrator.</p>
</div>

<div class="email-content">
    <p>Welcome to the PALS administrative team!</p>
    <p>Best regards,<br>The PALS System Administrator</p>
</div>
@endsection
