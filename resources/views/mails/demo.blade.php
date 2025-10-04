<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PALS Email Templates Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        .template-card {
            margin-bottom: 30px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }
        .template-header {
            background: #343a40;
            color: white;
            padding: 15px;
            font-weight: bold;
        }
        .template-preview {
            background: white;
            padding: 0;
        }
        .preview-frame {
            width: 100%;
            height: 600px;
            border: none;
            transform: scale(0.8);
            transform-origin: top left;
            width: 125%;
            height: 750px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="mb-4">PALS Email Templates Preview</h1>
        <p class="text-muted mb-4">Preview of all email templates with consistent PALS branding and theme.</p>

        <div class="row">
            <!-- Account Activation -->
            <div class="col-12">
                <div class="template-card">
                    <div class="template-header">Account Activation Email</div>
                    <div class="template-preview">
                        <iframe src="{{ route('mails.preview', 'accountActivation') }}" class="preview-frame"></iframe>
                    </div>
                </div>
            </div>

            <!-- OTP Email -->
            <div class="col-12">
                <div class="template-card">
                    <div class="template-header">OTP Verification Email</div>
                    <div class="template-preview">
                        <iframe src="{{ route('mails.preview', 'otp') }}" class="preview-frame"></iframe>
                    </div>
                </div>
            </div>

            <!-- Password Reset -->
            <div class="col-12">
                <div class="template-card">
                    <div class="template-header">Password Reset Email</div>
                    <div class="template-preview">
                        <iframe src="{{ route('mails.preview', 'reset_passcode') }}" class="preview-frame"></iframe>
                    </div>
                </div>
            </div>

            <!-- Session Booking -->
            <div class="col-12">
                <div class="template-card">
                    <div class="template-header">Session Booking Confirmation</div>
                    <div class="template-preview">
                        <iframe src="{{ route('mails.preview', 'sessionBooking') }}" class="preview-frame"></iframe>
                    </div>
                </div>
            </div>

            <!-- Welcome Email -->
            <div class="col-12">
                <div class="template-card">
                    <div class="template-header">Welcome Email</div>
                    <div class="template-preview">
                        <iframe src="{{ route('mails.preview', 'welcome') }}" class="preview-frame"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
