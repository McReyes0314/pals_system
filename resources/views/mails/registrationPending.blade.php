@extends('mails.layouts.master')

@section('title', 'Registration Under Review - PALS')

@section('content')
<div class="email-title">Registration Received!</div>

<div class="email-content">
    <p>Hello {{ $userName ?? 'there' }}!</p>
    <p>Thank you for registering with <strong>PALS</strong> - Peer-to-Peer Assisted Learning System!</p>
    <p>We're excited that you want to join our community of learners and tutors. Your registration has been successfully received and is currently under review by our admin team.</p>
</div>

<div class="warning-box">
    <h3 style="margin-top: 0; color: var(--warning-color);">⏳ Registration Status: Pending Review</h3>
    <p style="margin-bottom: 0;">Your account is currently being reviewed by our admin team. This process typically takes 24-48 hours.</p>
</div>

<div class="email-content">
    <p><strong>What happens next?</strong></p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li><strong>Admin Review</strong> - Our team will review your registration details</li>
        <li><strong>Account Verification</strong> - We'll verify your information and credentials</li>
        <li><strong>Activation Email</strong> - You'll receive another email once your account is approved</li>
        <li><strong>Full Access</strong> - Once approved, you'll have access to all PALS features</li>
    </ul>
</div>

<div class="info-box">
    <p style="margin: 0;"><strong>What you can do while waiting:</strong></p>
    <ul style="margin: 10px 0 0 0; padding-left: 20px;">
        <li>Prepare your profile information</li>
        <li>Think about your learning goals or tutoring subjects</li>
        <li>Check out our <a href="#" style="color: var(--text-links);">Getting Started Guide</a></li>
    </ul>
</div>

<div class="email-content">
    <p><strong>Important Notes:</strong></p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li>Please keep this email for your records</li>
        <li>Do not attempt to log in until you receive the activation email</li>
        <li>If you have any questions, contact our support team</li>
    </ul>
</div>

<div class="email-content">
    <p>We appreciate your patience during the review process. Our team works hard to ensure the quality and safety of our learning community.</p>
    <p>You'll hear from us soon with the next steps!</p>
    <p>Best regards,<br>The PALS Team</p>
</div>
@endsection
