@extends('mails.layouts.master')

@section('title', 'Welcome to PALS')

@section('content')
<div class="email-title">Welcome to PALS!</div>

<div class="email-content">
    <p>Hello {{ $userName ?? 'there' }}!</p>
    <p>Welcome to <strong>PALS</strong> - Peer-to-Peer Assisted Learning System!</p>
    <p>We're excited to have you join our community of learners and tutors. You're now part of a platform that connects students with peer tutors for personalized learning experiences.</p>
</div>

<div class="highlight-box">
    <h3 style="margin-top: 0; color: var(--success-color);">🎉 Your Account is Ready!</h3>
    <p style="margin-bottom: 0;">You can now start exploring all the features PALS has to offer.</p>
</div>

<div class="email-content">
    <p><strong>Here's what you can do next:</strong></p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li><strong>Complete your profile</strong> - Add your subjects and learning goals</li>
        <li><strong>Browse tutors</strong> - Find peer tutors who match your learning needs</li>
        <li><strong>Book sessions</strong> - Schedule one-on-one learning sessions</li>
        <li><strong>Track progress</strong> - Monitor your learning journey</li>
        <li><strong>Join discussions</strong> - Connect with other learners</li>
    </ul>
</div>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ url('student/dashboard') }}" class="button">Get Started</a>
    <a href="{{ url('student/profile') }}" class="button button-secondary" style="margin-left: 15px;">Complete Profile</a>
</div>

<div class="info-box">
    <p style="margin: 0;"><strong>Need help getting started?</strong> Check out our <a href="#" style="color: var(--text-links);">Getting Started Guide</a> or contact our support team.</p>
</div>

<div class="email-content">
    <p>We're here to support your learning journey every step of the way. Happy learning!</p>
    <p>Best regards,<br>The PALS Team</p>
</div>
@endsection
