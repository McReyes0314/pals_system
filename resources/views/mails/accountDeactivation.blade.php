@extends('mails.layouts.master')

@section('title', 'PALS Account Deactivated')

@section('content')
<div class="email-title">Account Deactivated</div>

<div class="email-content">
    <p>Hello {{ $userName ?? 'there' }}!</p>
    <p>We're writing to inform you that your PALS account has been deactivated.</p>
    <p>This action was taken due to: <strong>{{ $reason ?? 'account policy violation' }}</strong></p>
</div>

<div class="error-box">
    <h3 style="margin-top: 0; color: var(--error-color);">⚠️ Account Status: Deactivated</h3>
    <p style="margin-bottom: 0;">Your account is no longer active and you cannot access PALS services.</p>
</div>

<div class="email-content">
    <p><strong>What this means:</strong></p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li>You cannot log in to your account</li>
        <li>All scheduled sessions have been cancelled</li>
        <li>Your profile is no longer visible to other users</li>
        <li>You will not receive notifications from PALS</li>
    </ul>
</div>

@if($canReactivate ?? false)
<div class="info-box">
    <h3 style="margin-top: 0; color: var(--info-color);">🔄 Account Reactivation</h3>
    <p style="margin-bottom: 0;">Your account can be reactivated. Please contact our support team to discuss reactivation options.</p>
</div>

<div style="text-align: center; margin: 30px 0;">
    <a href="mailto:support@pals.com?subject=Account Reactivation Request" class="button">Contact Support</a>
</div>
@endif

@if($dataRetention ?? false)
<div class="warning-box">
    <h3 style="margin-top: 0; color: var(--warning-color);">📁 Data Retention</h3>
    <p style="margin-bottom: 0;">Your account data will be retained for {{ $retentionPeriod ?? '30 days' }} from the deactivation date. After this period, your data will be permanently deleted in accordance with our privacy policy.</p>
</div>
@endif

<div class="email-content">
    <p><strong>If you believe this deactivation was made in error:</strong></p>
    <ul style="margin: 20px 0; padding-left: 20px;">
        <li>Contact our support team immediately</li>
        <li>Provide your account details and any relevant information</li>
        <li>We will review your case and respond within 24-48 hours</li>
    </ul>
</div>

<div class="email-content">
    <p>We appreciate your understanding and thank you for being part of the PALS community.</p>
    <p>If you have any questions or concerns, please don't hesitate to contact us.</p>
</div>

<div class="info-box">
    <p style="margin: 0;"><strong>Support Contact:</strong> Email us at <a href="mailto:support@pals.com" style="color: var(--text-links);">support@pals.com</a> or visit our help center for more information.</p>
</div>

<div class="email-content">
    <p>Best regards,<br>The PALS Team</p>
</div>
@endsection
