<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Conference Lobby - PALS Tutor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/tutor.css') }}" />
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .main-container { 
            background-color: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .btn-primary { 
            background: linear-gradient(45deg, #4A55A2, #5C6BC0); 
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-primary:hover { 
            background: linear-gradient(45deg, #5C6BC0, #6C7CE7);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(74, 85, 162, 0.3);
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
            border-radius: 12px;
            padding: 12px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        .input-field { 
            background-color: #f8f9fa; 
            border: 2px solid #e9ecef;
            border-radius: 12px;
            padding: 12px 16px;
            transition: all 0.3s ease;
        }
        .input-field:focus { 
            border-color: #4A55A2; 
            box-shadow: 0 0 0 0.2rem rgba(74, 85, 162, 0.25);
            background-color: white;
        }
        .video-icon {
            font-size: 4rem;
            color: #4A55A2;
            margin-bottom: 1rem;
        }
        .room-info {
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1rem;
        }
        .room-code {
            font-family: 'Courier New', monospace;
            font-size: 1.2rem;
            font-weight: bold;
            color: #4A55A2;
            background: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
        .session-info {
            background: linear-gradient(45deg, #e3f2fd, #f3e5f5);
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            border-left: 4px solid #4A55A2;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="main-container p-5 text-center">
                    <div class="video-icon">
                        <i class="bi bi-camera-video"></i>
                    </div>
                    <h1 class="h2 mb-3 text-dark fw-bold">Tutor Video Conference</h1>
                    <p class="text-muted mb-4">Connect with your students for personalized learning sessions</p>
                    
                    @if(isset($session) && $session)
                    <div class="session-info text-start">
                        <h6 class="fw-bold text-dark mb-2">
                            <i class="bi bi-person-circle me-2"></i>
                            Session with {{ $session->student->user->first_name ?? 'Student' }} {{ $session->student->user->last_name ?? '' }}
                        </h6>
                        <p class="mb-1 text-muted">
                            <i class="bi bi-book me-2"></i>
                            Subject: {{ $session->tutorAvailability->subject->name ?? 'No Subject' }}
                        </p>
                        <p class="mb-0 text-muted">
                            <i class="bi bi-clock me-2"></i>
                            {{ \Carbon\Carbon::parse($session->tutorAvailability->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($session->tutorAvailability->end_time)->format('g:i A') }}
                        </p>
                    </div>
                    @endif
                    
                    <div class="space-y-4">
                        <!-- Join Room Section -->
                        <div class="mb-4">
                            <input type="text" id="join-room-input" placeholder="Enter Room ID" 
                                   class="form-control input-field mb-3" />
                            <button id="join-room-btn" class="btn btn-primary w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                Join Room
                            </button>
                        </div>

                        <div class="position-relative my-4">
                            <div class="position-absolute top-50 start-0 end-0">
                                <hr class="my-0">
                            </div>
                            <div class="position-relative d-flex justify-content-center">
                                <span class="bg-white px-3 text-muted">OR</span>
                            </div>
                        </div>

                        <!-- Create Room Section -->
                        <div class="mb-4">
                            <button id="create-room-btn" class="btn btn-secondary w-100">
                                <i class="bi bi-plus-circle me-2"></i>
                                Create a New Room
                            </button>
                        </div>
                    </div>
                    
                    <div id="error-message" class="text-danger mt-3" style="min-height: 1.5rem;"></div>
                    
                    <!-- Room Info (hidden initially) -->
                    <div id="room-info" class="room-info d-none">
                        <h5 class="text-dark mb-3">Room Created Successfully!</h5>
                        <p class="text-muted mb-3">Share this Room ID with your student:</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span id="share-link" class="room-code flex-grow-1 me-3"></span>
                            <button id="copy-btn" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-clipboard me-1"></i>Copy
                            </button>
                        </div>
                        <div class="mt-3">
                            <button id="join-created-room-btn" class="btn btn-primary">
                                <i class="bi bi-camera-video me-2"></i>
                                Join Room Now
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ url('tutor/my-session') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>
                            Back to Connected Sessions
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const createRoomBtn = document.getElementById('create-room-btn');
        const joinRoomBtn = document.getElementById('join-room-btn');
        const joinCreatedRoomBtn = document.getElementById('join-created-room-btn');
        const joinRoomInput = document.getElementById('join-room-input');
        const errorMessageEl = document.getElementById('error-message');
        const roomInfoDiv = document.getElementById('room-info');
        const shareLinkEl = document.getElementById('share-link');
        const copyBtn = document.getElementById('copy-btn');

        function generateRoomCode(length = 8) {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let result = '';
            for (let i = 0; i < length; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            return result;
        }

        function clearError() {
            errorMessageEl.textContent = '';
        }

        createRoomBtn.addEventListener('click', () => {
            clearError();
            const today = new Date();
            const dateStr = today.toISOString().slice(0, 10).replace(/-/g, ''); // YYYYMMDD
            const roomId = dateStr + generateRoomCode(8);
            
            shareLinkEl.textContent = roomId;
            roomInfoDiv.classList.remove('d-none');
        });

        joinCreatedRoomBtn.addEventListener('click', () => {
            const roomId = shareLinkEl.textContent;
            if (roomId) {
                window.location.href = `{{ url('tutor/video-conference') }}?room=${roomId}`;
            }
        });

        joinRoomBtn.addEventListener('click', () => {
            clearError();
            let roomId = joinRoomInput.value.trim();
            if (roomId) {
                if (roomId.includes('?room=')) {
                    try {
                        const url = new URL(roomId);
                        roomId = url.searchParams.get('room');
                    } catch {
                        errorMessageEl.textContent = 'Invalid URL format.';
                        return;
                    }
                }
                window.location.href = `{{ url('tutor/video-conference') }}?room=${roomId}`;
            } else {
                errorMessageEl.textContent = 'Please enter a Room ID.';
            }
        });

        copyBtn.addEventListener('click', () => {
            navigator.clipboard.writeText(shareLinkEl.textContent).then(() => {
                const originalText = copyBtn.innerHTML;
                copyBtn.innerHTML = '<i class="bi bi-check me-1"></i>Copied!';
                copyBtn.classList.remove('btn-outline-primary');
                copyBtn.classList.add('btn-success');
                setTimeout(() => {
                    copyBtn.innerHTML = originalText;
                    copyBtn.classList.remove('btn-success');
                    copyBtn.classList.add('btn-outline-primary');
                }, 2000);
            });
        });

        // UX: allow pressing Enter to join and clear errors while typing
        joinRoomInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                joinRoomBtn.click();
            }
        });
        
        joinRoomInput.addEventListener('input', clearError);
    </script>
</body>
</html>
