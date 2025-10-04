<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AI Moderated Video Conference - PALS Tutor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
  <link rel="stylesheet" href="{{ asset('css/tutor.css') }}" />
  <script src="https://unpkg.com/peerjs@1.5.2/dist/peerjs.min.js"></script>
  <style>
    body { 
      font-family: 'Inter', sans-serif; 
      background: #f8f9fa;
      color: #212529; 
      margin: 0;
      padding: 0;
      height: 100vh;
      overflow: hidden;
    }
    .video-main-container { 
      background-color: #ffffff; 
      border-radius: 0;
    }
    #my-video { 
      position: absolute;   
      bottom: 1.5rem; 
      right: 1.5rem; 
      width: clamp(120px, 18vw, 220px); 
      border-radius: 0.75rem; 
      border: 2px solid rgba(255,255,255,0.2); 
      box-shadow: 0 4px 20px rgba(0,0,0,0.6); 
      z-index: 10; 
    }
    .control-bar { 
      background: #ffffff;
      border-top: 1px solid #e9ecef;
      padding: 20px 32px;
      display: flex;
      justify-content: center;
      gap: 12px;
    }
    .control-btn { 
      background: #ffffff;
      color: #212529;
      border: 2px solid #dee2e6;
      border-radius: 12px;
      width: 56px;
      height: 56px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.25rem;
      transition: all 0.2s ease;
      cursor: pointer;
    }
    .control-btn:hover { 
      background: #f8f9fa;
      border-color: #adb5bd;
      transform: scale(1.05); 
    }
    .control-btn.muted { 
      background: #dc3545;
      color: white;
      border-color: #dc3545;
    }
    .control-btn.camera-off { 
      background: #dc3545;
      color: white;
      border-color: #dc3545;
    }
    .control-btn.muted:hover { 
      background: #c82333;
      border-color: #c82333;
    }
    .control-btn.camera-off:hover { 
      background: #c82333;
      border-color: #c82333;
    }
    .end-call-btn { 
      background: #dc3545;
      color: white;
      border: 2px solid #dc3545;
      border-radius: 12px;
      width: 56px;
      height: 56px;
      font-size: 1.25rem;
    }
    .end-call-btn:hover { 
      background: #c82333;
      border-color: #c82333;
      transform: scale(1.05);
    }
    .warning-banner {
      position: fixed;
      top: 1rem;
      left: 50%;
      transform: translateX(-50%);
      background: linear-gradient(145deg, #d93025, #c5221f);
      color: white;
      padding: 0.75rem 1.25rem;
      border-radius: 0.5rem;
      font-weight: 600;
      z-index: 2147483647;
      display: none;
      box-shadow: 0 4px 20px rgba(217, 48, 37, 0.3);
    }
    #border-flash {
      position: fixed;
      inset: 0;
      pointer-events: none;
      border: 6px solid #d93025;
      border-radius: 10px;
      box-shadow: 0 0 0 4px rgba(217,48,37,0.5) inset;
      display: none;
      z-index: 2147483646;
      opacity: 0;
    }
    @keyframes flashBorder {
      0% { opacity: 0.15; }
      100% { opacity: 1; }
    }
    .moderation-pill {
      background: linear-gradient(145deg, #2d3748, #4a5568);
      color: #e2e8f0;
      padding: 0.5rem 1rem;
      border-radius: 999px;
      font-size: 0.875rem;
      border: 1px solid #4a5568;
      box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .kick-modal {
      background: linear-gradient(145deg, #2d3748, #4a5568);
      border: 1px solid #4a5568;
      border-radius: 0.75rem;
      box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    }
    .initial-state {
      background: #ffffff;
      border-radius: 12px;
      border: 1px solid #e9ecef;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .room-code-display {
      background: #f8f9fa;
      border: 1px solid #dee2e6;
      border-radius: 0.5rem;
      padding: 0.75rem 1rem;
      font-family: 'Courier New', monospace;
      font-size: 0.875rem;
      color: #495057;
    }
    .tutor-badge {
      background: linear-gradient(145deg, #4A55A2, #5C6BC0);
      color: white;
      padding: 0.25rem 0.75rem;
      border-radius: 999px;
      font-size: 0.75rem;
      font-weight: 600;
    }
  </style>
</head>
<body class="d-flex flex-column h-100">
  <div id="warning-banner" class="warning-banner">⚠️ Inappropriate language detected</div>
  <div id="moderation-pill" class="position-fixed top-0 end-0 m-3 moderation-pill d-none">
    <i class="bi bi-shield-check me-1"></i>AI moderation on
  </div>
  <div id="border-flash"></div>
  
  <div id="kick-modal" class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); z-index: 2147483647; display: none !important;">
    <div class="kick-modal p-4 text-center" style="max-width: 24rem; width: 90%;">
      <h2 class="h5 mb-3 text-white">Removed from conference</h2>
      <p class="text-light mb-0 small">You were removed due to inappropriate language.</p>
      <p class="text-muted small mt-3">Returning to lobby...</p>
    </div>
  </div>

  <!-- End Call Confirmation Modal -->
  <div id="end-call-modal" class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center d-none" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); z-index: 2147483647;">
    <div class="kick-modal p-4 text-center" style="max-width: 24rem; width: 90%;">
      <div class="mb-3">
        <i class="bi bi-telephone-x-fill text-danger" style="font-size: 3rem;"></i>
      </div>
      <h4 class="text-white mb-3">End Call</h4>
      <p class="text-light mb-4">Are you sure you want to end this call? This action cannot be undone.</p>
      <div class="d-flex gap-2 justify-content-center">
        <button id="confirm-end-call" class="btn btn-danger">Yes, End Call</button>
        <button id="cancel-end-call" class="btn btn-outline-light">Cancel</button>
      </div>
    </div>
  </div>

  <!-- Keyboard Shortcuts Modal -->
  <div id="shortcuts-modal" class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center d-none" style="background: rgba(0,0,0,0.7); backdrop-filter: blur(4px); z-index: 2147483647;">
    <div class="kick-modal p-4 text-center" style="max-width: 28rem; width: 90%;">
      <div class="mb-3">
        <i class="bi bi-keyboard-fill text-primary" style="font-size: 3rem;"></i>
      </div>
      <h4 class="text-white mb-3">Keyboard Shortcuts</h4>
      <div class="text-start text-light mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span><i class="bi bi-mic-mute me-2"></i>Mute/Unmute</span>
          <kbd class="bg-dark text-light px-2 py-1 rounded">M</kbd>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span><i class="bi bi-camera-video-off me-2"></i>Turn Camera On/Off</span>
          <kbd class="bg-dark text-light px-2 py-1 rounded">V</kbd>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span><i class="bi bi-telephone-x me-2"></i>End Call</span>
          <kbd class="bg-dark text-light px-2 py-1 rounded">E</kbd>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span><i class="bi bi-escape me-2"></i>End Call (Alternative)</span>
          <kbd class="bg-dark text-light px-2 py-1 rounded">ESC</kbd>
        </div>
      </div>
      <div class="d-flex gap-2 justify-content-center">
        <button id="close-shortcuts" class="btn btn-primary">Got it!</button>
      </div>
    </div>
  </div>

   <!-- Initial Screen -->
   <div id="initial-state" class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center p-4">
     <div class="initial-state p-4 w-100" style="max-width: 28rem;">
       <div class="text-center mb-4">
         <i class="bi bi-camera-video text-primary" style="font-size: 3rem;"></i>
         <div class="tutor-badge mt-2">TUTOR</div>
       </div>
       <h1 class="h3 mb-3 text-dark">Video Conference</h1>
       <p id="status-text" class="text-muted mb-4">Connecting...</p>
       
       @if(isset($session) && $session)
       <div class="session-info mb-4 p-3 rounded" style="background: #f8f9fa; border: 1px solid #dee2e6;">
         <h6 class="text-dark mb-2">
           <i class="bi bi-person-circle me-2"></i>
           Meeting with {{ $session->student->user->name }}
         </h6>
         <p class="mb-1 text-muted small">
           <i class="bi bi-book me-2"></i>
           Subject: {{ $session->tutorAvailability->subject->name ?? 'No Subject' }}
         </p>
         <p class="mb-0 text-muted small">
           <i class="bi bi-clock me-2"></i>
           {{ \Carbon\Carbon::parse($session->tutorAvailability->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::parse($session->tutorAvailability->end_time)->format('g:i A') }}
         </p>
       </div>
       @endif
       
       <div id="room-info" class="d-none">
         <p class="text-muted mb-3">Connecting to room: <span id="share-link" class="room-code-display"></span></p>
       </div>
     </div>
   </div>

  <!-- Conference View -->
  <div id="conference-view" class="d-none flex-grow-1 position-relative d-flex flex-column bg-light h-100 overflow-hidden">
    <div class="flex-grow-1 position-relative d-flex align-items-center justify-content-center h-100 w-100 overflow-hidden">
      <video id="peer-video" class="w-100 h-100" style="object-fit: cover; background: #f8f9fa;" autoplay playsinline></video>
      <video id="my-video" class="position-absolute bottom-0 end-0 m-3 rounded" style="width: 10rem; height: auto; border: 2px solid #dee2e6; box-shadow: 0 4px 20px rgba(0,0,0,0.15);" autoplay muted playsinline></video>
    </div>
  </div>

  <!-- Control Bar -->
  <div class="control-bar">
    <button id="toggle-mic-btn" class="control-btn" title="Mute/Unmute">
      <i id="mic-icon" class="bi bi-mic-mute"></i>
    </button>
    <button id="toggle-cam-btn" class="control-btn" title="Camera On/Off">
      <i id="cam-icon" class="bi bi-camera-video-off"></i>
    </button>
    <button id="document-btn" class="control-btn" title="Document">
      <i class="bi bi-file-text"></i>
    </button>
    <button id="settings-btn" class="control-btn" title="Settings">
      <i class="bi bi-gear"></i>
    </button>
    <button id="end-call-btn" class="end-call-btn" title="End Call">
      <i class="bi bi-telephone-x"></i>
    </button>
  </div>

  <script>
    const statusText = document.getElementById('status-text');
    const initialStateDiv = document.getElementById('initial-state');
    const conferenceView = document.getElementById('conference-view');
    const roomInfoDiv = document.getElementById('room-info');
    const shareLinkEl = document.getElementById('share-link');
    const copyBtn = document.getElementById('copy-btn');
    const myVideo = document.getElementById('my-video');
    const peerVideo = document.getElementById('peer-video');
    const endCallBtn = document.getElementById('end-call-btn');
    const toggleMicBtn = document.getElementById('toggle-mic-btn');
    const toggleCamBtn = document.getElementById('toggle-cam-btn');
    const documentBtn = document.getElementById('document-btn');
    const settingsBtn = document.getElementById('settings-btn');
    const micIcon = document.getElementById('mic-icon');
    const camIcon = document.getElementById('cam-icon');
    const warningBanner = document.getElementById('warning-banner');
    const moderationPill = document.getElementById('moderation-pill');
    const borderFlash = document.getElementById('border-flash');
    const kickModal = document.getElementById('kick-modal');
    const endCallModal = document.getElementById('end-call-modal');
    const confirmEndCallBtn = document.getElementById('confirm-end-call');
    const cancelEndCallBtn = document.getElementById('cancel-end-call');
    const shortcutsModal = document.getElementById('shortcuts-modal');
    const closeShortcutsBtn = document.getElementById('close-shortcuts');

    let peer, myStream, currentCall, recognition;
    let recognitionShouldRun = false;
    let recognitionRestartTimer = null;
    let recognitionStarting = false;
    let recognitionActive = false;
    let lastInterimViolationAt = 0;
    const INTERIM_COOLDOWN_MS = 300;
    let dataConn;
    const VIOLATION_KICK_THRESHOLD = 3;
    
    const GEMINI_API_KEY = "{{ env('GEMINI_API_KEY') }}";

    // Lightweight local moderation fallback
    const localBadWordPatterns = [
      /\b(fuck|shit|bitch|bitches|asshole|assholes|bastard|bastards)\b/i,
      /\b(slut|sluts|whore|whores|dick|dicks|pussy|pussies|cunt|cunts)\b/i,
      /\b(nigger|chink|spic|kike|wetback)\b/i,
      /\b(rape|raping)\b/i,
      /(kill\s+yourself|kys)/i
    ];

    function localModerationCheck(text) {
      if (!text || text.trim().length < 3) return false;
      return localBadWordPatterns.some((re) => re.test(text));
    }

    function debounce(fn, wait) {
      let timeoutId;
      return function (...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => fn.apply(this, args), wait);
      };
    }

    function normalizeTranscript(text) {
      return (text || '').replace(/\s+/g, ' ').trim();
    }

    const moderateInterimDebounced = debounce((text) => {
      const normalized = normalizeTranscript(text);
      if (!normalized || normalized.length < 2) return;
      const now = Date.now();
      if (localModerationCheck(normalized) && (now - lastInterimViolationAt) > INTERIM_COOLDOWN_MS) {
        lastInterimViolationAt = now;
        try { console.log('[AI Mod] Interim local hit'); } catch(_) {}
        handleViolation('interim', 1);
      }
    }, 150);

    async function checkWithGemini(text) {
      try {
        if (!GEMINI_API_KEY) return null;
        const response = await fetch("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" + GEMINI_API_KEY, {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({
            contents: [{ parts: [{ text: "Classify ONLY as SAFE or INAPPROPRIATE for tutoring context. Respond with exactly one word. Text:\n\n" + text }] }]
          })
        });
        if (!response.ok) {
          const errText = await response.text().catch(() => "");
          console.warn("Gemini HTTP", response.status, response.statusText, errText);
          return null;
        }
        const data = await response.json();
        const aiReply = data?.candidates?.[0]?.content?.parts?.[0]?.text?.trim();
        return aiReply || null;
      } catch (err) {
        console.warn('Gemini moderation error:', err);
        return null;
      }
    }

    function flashScreenBorder() {
      if (borderFlash) {
        borderFlash.style.display = 'block';
        borderFlash.style.animation = 'none';
        void borderFlash.offsetHeight;
        borderFlash.style.animation = 'flashBorder 160ms ease-in-out 6 alternate';
        setTimeout(() => { borderFlash.style.display = 'none'; }, 160 * 6 + 50);
      }
    }

    let violationCount = 0;

    function kickUserForViolations() {
      try { kickModal.style.display = 'flex'; } catch (_) {}
      stopSpeechModeration();
      try { currentCall && currentCall.close && currentCall.close(); } catch (_) {}
      try { peer && peer.destroy && peer.destroy(); } catch (_) {}
      try { myStream && myStream.getTracks && myStream.getTracks().forEach(t => t.stop()); } catch (_) {}
      setTimeout(() => { window.close(); }, 2200);
    }

    function sendViolationToPeer(count, source) {
      try {
        if (dataConn && dataConn.open) {
          dataConn.send({ t: 'v', c: count, s: source });
        }
      } catch (_) {}
    }

    function handleViolation(source, count = 1) {
      try { console.warn('[AI Mod] Violation via', source, 'count', count); } catch(_) {}
      showWarning();
      flashScreenBorder();
      violationCount += count;
      if (source !== 'remote') sendViolationToPeer(count, source);
      if (violationCount >= VIOLATION_KICK_THRESHOLD) {
        kickUserForViolations();
      }
    }

    const moderateTranscriptDebounced = debounce(async (text) => {
      if (!text || text.trim().length < 3) return;
      try { console.log('[AI Mod] Moderating text:', text); } catch(_) {}
      if (localModerationCheck(text)) {
        try { console.log('[AI Mod] Local moderation hit'); } catch(_) {}
        const matches = text.match(new RegExp(localBadWordPatterns.map(r=>r.source).join('|'), 'gi'));
        const count = matches ? matches.length : 1;
        handleViolation('local', count);
        return;
      }
      const result = await checkWithGemini(text);
      try { console.log('[AI Mod] Gemini result:', result); } catch(_) {}
      if (result && /INAPPROPRIATE/i.test(result)) {
        handleViolation('gemini', 1);
      }
    }, 150);

    function showWarning() {
      warningBanner.style.display = "block";
      setTimeout(() => {
        warningBanner.style.display = "none";
      }, 4000);
    }

    function clearRecognitionRestartTimer() {
      if (recognitionRestartTimer) {
        clearTimeout(recognitionRestartTimer);
        recognitionRestartTimer = null;
      }
    }

    function scheduleRecognitionRestart(delayMs) {
      clearRecognitionRestartTimer();
      recognitionRestartTimer = setTimeout(() => {
        if (recognitionShouldRun && !document.hidden) {
          ensureRecognitionStarted();
        }
      }, delayMs);
    }

    function ensureRecognitionStarted() {
      const SpeechRec = window.SpeechRecognition || window.webkitSpeechRecognition;
      if (!SpeechRec) {
        console.warn("Speech recognition not supported.");
        return;
      }
      if (!recognition) {
        recognition = new SpeechRec();
        recognition.continuous = true;
        recognition.interimResults = true;
        recognition.lang = "en-US";

        recognition.onstart = () => {
          recognitionActive = true;
          recognitionStarting = false;
        };
        recognition.onresult = (event) => {
          for (let i = event.resultIndex; i < event.results.length; i++) {
            const res = event.results[i];
            if (res.isFinal) {
              const finalTranscript = res[0].transcript;
              try { console.log('[AI Mod] Final transcript:', finalTranscript); } catch(_) {}
              moderateTranscriptDebounced(finalTranscript);
            } else {
              const interimTranscript = res[0].transcript;
              moderateInterimDebounced(interimTranscript);
            }
          }
        };
        recognition.onerror = (e) => {
          if (e && e.error !== 'aborted') {
            console.warn('Speech recognition error:', e.error);
          }
          recognitionActive = false;
          if (recognitionShouldRun && !document.hidden) {
            scheduleRecognitionRestart(600);
          }
        };
        recognition.onend = () => {
          recognitionActive = false;
          if (recognitionShouldRun && !document.hidden) {
            scheduleRecognitionRestart(600);
          }
        };
      }
      if (recognitionActive || recognitionStarting) return;
      recognitionStarting = true;
      try { recognition.start(); } catch (_) { recognitionStarting = false; }
    }

    function setupDataConnection(conn) {
      dataConn = conn;
      try { console.log('[AI Mod] Data connection status:', conn.open ? 'open' : 'connecting'); } catch(_) {}
      conn.on('open', () => { try { console.log('[AI Mod] Data connection open'); } catch(_) {} });
      conn.on('data', (payload) => {
        try {
          if (payload && payload.t === 'v' && typeof payload.c === 'number') {
            handleViolation('remote', payload.c);
          }
        } catch (_) {}
      });
      conn.on('close', () => { try { console.log('[AI Mod] Data connection closed'); } catch(_) {} });
      conn.on('error', (e) => { try { console.warn('[AI Mod] Data connection error', e); } catch(_) {} });
    }

    function startSpeechModeration() {
      moderationPill.classList.remove('d-none');
      recognitionShouldRun = true;
      ensureRecognitionStarted();
    }

    function stopSpeechModeration() {
      recognitionShouldRun = false;
      clearRecognitionRestartTimer();
      try { recognition && recognition.stop && recognition.stop(); } catch (_) {}
    }

    window.onload = () => {
      const urlParams = new URLSearchParams(window.location.search);
      const roomId = urlParams.get('room');

      if (!roomId) {
        statusText.textContent = "Error: No Room ID provided.";
        return;
      }

      shareLinkEl.textContent = roomId;
      roomInfoDiv.classList.remove('d-none');

      // Automatically start the video conference
      navigator.mediaDevices.getUserMedia({ video: true, audio: true }).then(stream => {
        myStream = stream;
        myVideo.srcObject = stream;
        initializePeerAndConnect(roomId);
        startSpeechModeration();
        document.addEventListener('visibilitychange', () => {
          if (document.hidden) {
            stopSpeechModeration();
          } else {
            startSpeechModeration();
          }
        });
      }).catch(err => {
        statusText.textContent = "Please allow camera and microphone access.";
        console.error(err);
      });
    };

    function initializePeerAndConnect(roomId) {
      peer = new Peer(roomId, { host: '0.peerjs.com', port: 443, path: '/', secure: true });

      peer.on('open', (id) => {
        statusText.textContent = 'Waiting for student to join...';
        roomInfoDiv.classList.remove('d-none');
        peer.on('call', (call) => {
          call.answer(myStream);
          setupCallListeners(call);
        });
        peer.on('connection', setupDataConnection);
      });

      peer.on('error', (err) => {
        if (err.type === 'unavailable-id' || err.type === 'id-taken') {
          peer = new Peer(null, { host: '0.peerjs.com', port: 443, path: '/', secure: true });
          peer.on('open', () => {
            statusText.textContent = 'Joining room...';
            const call = peer.call(roomId, myStream);
            if (!call) {
              statusText.textContent = 'Could not connect to the host.';
              return;
            }
            setupCallListeners(call);
            const conn = peer.connect(roomId);
            setupDataConnection(conn);
          });
        } else {
          console.error('PeerJS error:', err);
          statusText.textContent = `Error: ${err.message}`;
        }
      });
    }

    function setupCallListeners(call) {
      if (currentCall) currentCall.close();
      currentCall = call;

      initialStateDiv.classList.add('d-none');
      conferenceView.classList.remove('d-none');
      
      call.on('stream', remoteStream => {
        peerVideo.srcObject = remoteStream;
      });
      call.on('close', resetToLobby);
      call.on('error', resetToLobby);
    }

    function resetToLobby() {
      if (currentCall) currentCall.close();
      if (peer) peer.destroy();
      if (myStream) myStream.getTracks().forEach(track => track.stop());
      window.close();
    }

    endCallBtn.addEventListener('click', () => {
      // Show confirmation modal
      endCallModal.classList.remove('d-none');
      endCallModal.classList.add('d-flex');
    });

    // Modal event handlers
    confirmEndCallBtn.addEventListener('click', () => {
      endCallModal.classList.add('d-none');
      endCallModal.classList.remove('d-flex');
      resetToLobby();
    });

    cancelEndCallBtn.addEventListener('click', () => {
      endCallModal.classList.add('d-none');
      endCallModal.classList.remove('d-flex');
    });

    // Close modal when clicking outside
    endCallModal.addEventListener('click', (e) => {
      if (e.target === endCallModal) {
        endCallModal.classList.add('d-none');
        endCallModal.classList.remove('d-flex');
      }
    });
    
    toggleMicBtn.addEventListener('click', () => {
      try {
        const audioTracks = myStream ? myStream.getAudioTracks() : [];
        if (audioTracks.length) {
          const enabled = audioTracks[0].enabled = !audioTracks[0].enabled;
          micIcon.className = enabled ? 'bi bi-mic' : 'bi bi-mic-mute';
          
          // Update button styling
          if (enabled) {
            toggleMicBtn.classList.remove('muted');
          } else {
            toggleMicBtn.classList.add('muted');
          }
          
          // Update button title for accessibility
          toggleMicBtn.title = enabled ? 'Mute microphone' : 'Unmute microphone';
          
          // Visual feedback
          toggleMicBtn.style.transform = 'scale(0.95)';
          setTimeout(() => {
            toggleMicBtn.style.transform = 'scale(1)';
          }, 150);
        }
      } catch (e) { 
        console.warn('Toggle mic failed', e);
        alert('Failed to toggle microphone. Please try again.');
      }
    });
    
    toggleCamBtn.addEventListener('click', () => {
      try {
        const videoTracks = myStream ? myStream.getVideoTracks() : [];
        if (videoTracks.length) {
          const enabled = videoTracks[0].enabled = !videoTracks[0].enabled;
          camIcon.className = enabled ? 'bi bi-camera-video' : 'bi bi-camera-video-off';
          
          // Update button styling
          if (enabled) {
            toggleCamBtn.classList.remove('camera-off');
          } else {
            toggleCamBtn.classList.add('camera-off');
          }
          
          // Update button title for accessibility
          toggleCamBtn.title = enabled ? 'Turn off camera' : 'Turn on camera';
          
          // Visual feedback
          toggleCamBtn.style.transform = 'scale(0.95)';
          setTimeout(() => {
            toggleCamBtn.style.transform = 'scale(1)';
          }, 150);
          
          if (myVideo) {
            myVideo.style.opacity = enabled ? '1' : '0.4';
          }
        }
      } catch (e) { 
        console.warn('Toggle cam failed', e);
        alert('Failed to toggle camera. Please try again.');
      }
    });
    // Keyboard shortcuts for better user experience
    document.addEventListener('keydown', (e) => {
      // Prevent shortcuts when typing in input fields
      if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') {
        return;
      }
      
      switch(e.key.toLowerCase()) {
        case 'm':
          e.preventDefault();
          toggleMicBtn.click();
          break;
        case 'v':
          e.preventDefault();
          toggleCamBtn.click();
          break;
        case 'e':
          e.preventDefault();
          endCallBtn.click();
          break;
        case 'escape':
          e.preventDefault();
          endCallModal.classList.remove('d-none');
          endCallModal.classList.add('d-flex');
          break;
      }
    });
    
    // Show keyboard shortcuts help on first load
    let shortcutsShown = sessionStorage.getItem('videoShortcutsShown');
    if (!shortcutsShown) {
      setTimeout(() => {
        shortcutsModal.classList.remove('d-none');
        shortcutsModal.classList.add('d-flex');
        sessionStorage.setItem('videoShortcutsShown', 'true');
      }, 2000);
    }

    // Shortcuts modal event handlers
    closeShortcutsBtn.addEventListener('click', () => {
      shortcutsModal.classList.add('d-none');
      shortcutsModal.classList.remove('d-flex');
    });

    // Close shortcuts modal when clicking outside
    shortcutsModal.addEventListener('click', (e) => {
      if (e.target === shortcutsModal) {
        shortcutsModal.classList.add('d-none');
        shortcutsModal.classList.remove('d-flex');
      }
    });
  </script>
</body>
</html>
