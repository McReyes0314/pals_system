<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AI Chatbot Support</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="{{ asset('css/student.css') }}" />
    <style>
      .chatbot-container {
        display: flex;
        flex-direction: column;
        height: 60vh;
        border: 1px solid #e9ecef;
        border-radius: 12px;
        overflow: hidden;
      }
      
      .chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 1rem;
        background: #f8f9fa;
        display: flex;
        flex-direction: column;
        gap: 1rem;
      }
      
      .message {
        display: flex;
        gap: 0.75rem;
        max-width: 80%;
      }
      
      .user-message {
        align-self: flex-end;
        flex-direction: row-reverse;
      }
      
      .bot-message {
        align-self: flex-start;
      }
      
      .message-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
      }
      
      .user-message .message-avatar {
        background: #007bff;
        color: white;
      }
      
      .bot-message .message-avatar {
        background: #28a745;
        color: white;
      }
      
      /* Override CSS pseudo-elements to prevent duplicate avatars */
      .message::before {
        display: none !important;
      }
      
      .message.bot-message::before {
        display: none !important;
      }
      
      .message.user-message::before {
        display: none !important;
      }
      
      .message-content {
        background: white;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        word-wrap: break-word;
      }
      
      .user-message .message-content {
        background: #007bff;
        color: white;
      }
      
      .chat-input {
        padding: 1rem;
        background: white;
        border-top: 1px solid #e9ecef;
      }
      
      .chat-input .form-control:focus {
        border-color: #ced4da;
        box-shadow: none;
        outline: none;
      }
      
      .chat-input .form-control:hover {
        border: 1px solid #ced4da !important;
        box-shadow: none !important;
        outline: none !important;
        background-color: white !important;
      }
      
      .chat-input .btn:hover {
        background-color: #0d6efd !important;
        border-color: #0d6efd !important;
        color: white !important;
      }
      
      .chatbot-container:hover {
        background-color: transparent !important;
      }
      
      .card:hover {
        border: 1px solid #ced4da !important;
        background-color: white !important;
      }
      
      .typing-indicator {
        display: none;
        align-items: center;
        gap: 0.5rem;
        color: #6c757d;
        font-style: italic;
        padding: 0.5rem 0;
      }
      
      .typing-dots {
        display: flex;
        gap: 2px;
      }
      
      .typing-dots span {
        width: 6px;
        height: 6px;
        background: #6c757d;
        border-radius: 50%;
        animation: typing 1.4s infinite ease-in-out;
      }
      
      .typing-dots span:nth-child(2) {
        animation-delay: 0.2s;
      }
      
      .typing-dots span:nth-child(3) {
        animation-delay: 0.4s;
      }
      
      @keyframes typing {
        0%, 60%, 100% {
          transform: translateY(0);
        }
        30% {
          transform: translateY(-10px);
        }
      }
    </style>
  </head>
  <body>
    <div class="dashboard-wrapper d-flex">
      @include('student.partials.sidebar')

      <!-- Main content -->
      <main class="main flex-grow-1">
        <!-- Topbar -->
        <div class="topbar d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
              <i class="bi bi-list"></i>
            </button>
          </div>
          <div class="d-flex align-items-center gap-2">
            @include('student.partials.notification-dropdown')
            @include('student.partials.profile-dropdown')
          </div>
        </div>

        <div class="container-xxl py-3">
          <!-- Page Header -->
          <div class="page-header">
            <h4>AI Chatbot</h4>
          </div>
          
          <p class="text-muted small">Get help and answers to your questions</p>
          <div class="row g-3">
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <div class="card-title mb-3">AI Chatbot Support</div>
                  <div class="chatbot-container">
                    <div class="chat-messages" id="chatMessages">
                      <div class="message bot-message">
                        <div class="message-avatar">
                          <i class="bi bi-robot"></i>
                        </div>
                        <div class="message-content">
                          <p>Hello! I'm your AI learning assistant. I can help you with:</p>
                          <ul>
                            <li>Study tips and techniques</li>
                            <li>Academic questions</li>
                            <li>Learning strategies</li>
                            <li>General educational support</li>
                          </ul>
                          <p>How can I help you today?</p>
                        </div>
                      </div>
                    </div>
                    
                    <div class="typing-indicator" id="typingIndicator">
                      <div class="message-avatar">
                        <i class="bi bi-robot"></i>
                      </div>
                      <span>AI is typing</span>
                      <div class="typing-dots">
                        <span></span>
                        <span></span>
                        <span></span>
                      </div>
                    </div>
                    
                    <div class="chat-input">
                      <div class="input-group">
                        <input type="text" class="form-control" id="messageInput" placeholder="Type your question here..." maxlength="1000">
                        <button class="btn btn-primary" type="button" id="sendButton" disabled>
                          <i class="bi bi-send"></i>
                        </button>
                      </div>
                      <small class="text-muted">Press Enter to send</small>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @include('student.partials.footer')
      </div>
    </main>
  </div>

  @include('student.partials.tutor-verification-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/student.js') }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const messageInput = document.getElementById('messageInput');
        const sendButton = document.getElementById('sendButton');
        const chatMessages = document.getElementById('chatMessages');
        const typingIndicator = document.getElementById('typingIndicator');
        
        // Enable/disable send button based on input
        messageInput.addEventListener('input', function() {
          sendButton.disabled = this.value.trim() === '';
        });
        
        // Send message on Enter key
        messageInput.addEventListener('keypress', function(e) {
          if (e.key === 'Enter' && !sendButton.disabled) {
            sendMessage();
          }
        });
        
        // Send message on button click
        sendButton.addEventListener('click', sendMessage);
        
        function sendMessage() {
          const message = messageInput.value.trim();
          if (!message) return;
          
          // Add user message to chat
          addMessage(message, 'user');
          
          // Clear input and disable button
          messageInput.value = '';
          sendButton.disabled = true;
          
          // Show typing indicator
          showTypingIndicator();
          
          // Debug: Log the request details
          console.log('Sending POST request to:', '{{ route("student.chatbot.send-message") }}');
          console.log('Message:', message);
          
          // Send to backend
          fetch('{{ route("student.chatbot.send-message") }}', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Accept': 'application/json'
            },
            body: JSON.stringify({ message: message })
          })
          .then(response => response.json())
          .then(data => {
            hideTypingIndicator();
            
            if (data.success) {
              addMessage(data.response, 'bot');
            } else {
              // Handle specific error types with better messages
              let errorMessage = 'Sorry, I encountered an error. Please try again.';
              
              if (data.type === 'quota_exceeded') {
                errorMessage = 'AI service is temporarily unavailable due to high usage. Please try again in a few minutes.';
              } else if (data.type === 'bad_request') {
                errorMessage = 'Invalid request. Please check your message and try again.';
              } else if (data.type === 'access_denied') {
                errorMessage = 'AI service access denied. Please contact support.';
              } else if (data.type === 'service_error') {
                errorMessage = 'AI service is temporarily unavailable. Please try again later.';
              } else if (data.type === 'invalid_response') {
                errorMessage = 'AI service returned an unexpected response. Please try again.';
              } else if (data.type === 'unexpected_error') {
                errorMessage = 'An unexpected error occurred. Please try again later.';
              } else if (data.error) {
                errorMessage = data.error;
              }
              
              addMessage(errorMessage, 'bot');
            }
          })
          .catch(error => {
            hideTypingIndicator();
            addMessage('Sorry, I\'m having trouble connecting. Please try again.', 'bot');
            console.error('Chatbot error:', error);
          });
        }
        
        function addMessage(text, sender) {
          const messageDiv = document.createElement('div');
          messageDiv.className = `message ${sender}-message`;
          
          const avatar = document.createElement('div');
          avatar.className = 'message-avatar';
          
          if (sender === 'user') {
            // Use student profile picture if available
            const userPhoto = '{{ auth("user")->user()->photo_file_name ? asset("storage/profile_images/" . auth("user")->user()->photo_file_name) : "" }}';
            if (userPhoto && userPhoto !== '') {
              avatar.style.backgroundImage = `url(${userPhoto})`;
              avatar.style.backgroundSize = 'cover';
              avatar.style.backgroundPosition = 'center';
              avatar.style.backgroundRepeat = 'no-repeat';
              avatar.style.border = '2px solid #e9ecef';
            } else {
              avatar.innerHTML = '<i class="bi bi-person"></i>';
              avatar.style.background = '#007bff';
              avatar.style.color = 'white';
            }
          } else {
            avatar.innerHTML = '<i class="bi bi-robot"></i>';
            avatar.style.background = '#28a745';
            avatar.style.color = 'white';
          }
          
          const content = document.createElement('div');
          content.className = 'message-content';
          content.innerHTML = `<p>${text}</p>`;
          
          messageDiv.appendChild(avatar);
          messageDiv.appendChild(content);
          
          chatMessages.appendChild(messageDiv);
          scrollToBottom();
        }
        
        function showTypingIndicator() {
          typingIndicator.style.display = 'flex';
          scrollToBottom();
        }
        
        function hideTypingIndicator() {
          typingIndicator.style.display = 'none';
        }
        
        function scrollToBottom() {
          chatMessages.scrollTop = chatMessages.scrollHeight;
        }
      });
    </script>
  </body>
</html>


