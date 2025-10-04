@extends('mails.layouts.master')

@section('title', 'PALS Session Booking Confirmation')

@section('content')
<div class="email-title">Session Booked Successfully!</div>

<div class="email-content">
    <p>Hello!</p>
    <p>Your learning session has been successfully booked with PALS.</p>
    <p>Here are the details of your upcoming session:</p>
</div>

<div class="highlight-box">
    <h3 style="margin-top: 0; color: var(--success-color);">📚 Session Details</h3>
    <p><strong>Tutor:</strong> {{ $tutorName ?? 'Selected Tutor' }}</p>
    <p><strong>Subject:</strong> {{ $subject ?? 'Selected Subject' }}</p>
    <p><strong>Date:</strong> {{ $sessionDate ?? 'TBD' }}</p>
    <p><strong>Time:</strong> {{ $sessionTime ?? 'TBD' }}</p>
    <p><strong>Room Code:</strong> <span style="font-family: monospace; font-size: 18px; font-weight: bold; color: var(--success-color);">{{ $roomCode ?? 'TBD' }}</span></p>
</div>

<div class="info-box">
    <p style="margin: 0;"><strong>How to join your session:</strong></p>
    <ol style="margin: 10px 0 0 20px;">
        <li>Log in to your PALS account</li>
        <li>Go to "My Sessions" section</li>
        <li>Click on your scheduled session</li>
        <li>Use the room code to join the session</li>
    </ol>
</div>

<div class="email-content">
    <p>Your tutor will be notified about this session and will be ready to help you with your learning goals.</p>
    <p>If you need to reschedule or cancel this session, please do so at least 2 hours before the scheduled time.</p>
</div>

<div style="text-align: center; margin: 30px 0;">
    <a href="{{ url('student/my-session') }}" class="button">View Connected Sessions</a>
</div>

<div class="warning-box">
    <p style="margin: 0;"><strong>Reminder:</strong> Please ensure you have a stable internet connection and a quiet environment for your learning session.</p>
</div>
@endsection
