<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Community - PALS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>
    <div class="dashboard-wrapper d-flex">
        @include('student.partials.sidebar')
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
            <div class="container-xxl py-4">
                <!-- Header Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="h3 mb-1 text-dark">
                                    <i class="bi bi-people-fill me-2"></i>Student Community Hub
                                </h1>
                                <p class="text-muted mb-0">Connect with tutors and grow with your PALS network</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Community Section -->
                <div class="content-section" style="overflow-x: hidden;">
                        <!-- Community Navigation -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-start flex-wrap">
                                    <div class="d-flex flex-wrap" role="group" aria-label="Community Navigation">
                                        <button type="button" class="btn community-nav-btn active mb-2 mb-md-0" data-community-section="add-pals" style="background-color: #000; color: white; border: none; border-radius: 8px; padding: 12px 20px; font-weight: 500; transition: all 0.3s ease; margin-right: 8px; white-space: nowrap;">
                                            <i class="bi bi-person-plus me-2"></i><span class="d-none d-sm-inline">Find Tutors</span><span class="d-inline d-sm-none">Find</span>
                                        </button>
                                        <button type="button" class="btn community-nav-btn mb-2 mb-md-0" data-community-section="pals-requests" style="background-color: white; color: #000; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px 20px; font-weight: 500; transition: all 0.3s ease; margin-right: 8px; white-space: nowrap;">
                                            <i class="bi bi-envelope me-2"></i><span class="d-none d-sm-inline">Tutor Requests</span><span class="d-inline d-sm-none">Requests</span>
                                        </button>
                                        <button type="button" class="btn community-nav-btn mb-2 mb-md-0" data-community-section="pals-friends" style="background-color: white; color: #000; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px 20px; font-weight: 500; transition: all 0.3s ease; margin-right: 8px; white-space: nowrap;">
                                            <i class="bi bi-people-fill me-2"></i><span class="d-none d-sm-inline">Connected Tutors</span><span class="d-inline d-sm-none">Tutors</span>
                                        </button>
                                        <button type="button" class="btn community-nav-btn mb-2 mb-md-0" data-community-section="pals-declined" style="background-color: white; color: #000; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px 20px; font-weight: 500; transition: all 0.3s ease; margin-right: 8px; white-space: nowrap;">
                                            <i class="bi bi-x-circle me-2"></i><span class="d-none d-sm-inline">Declined</span><span class="d-inline d-sm-none">Declined</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Community Content Sections -->
                        <div id="community-content" style="overflow-x: hidden;">
                            <!-- Find Tutors Content (Default) -->
                            <div id="add-pals-content" class="community-content-section">
                                <div class="row g-4">
                                    <div class="col-12 px-2 px-md-3">
                                        <!-- Header Section -->
                                        <div class="text-center mb-5">
                                            <div class="rounded-circle p-4 d-inline-block mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-person-plus text-dark" style="font-size: 2rem;"></i>
                                            </div>
                                            <h3 class="fw-bold text-dark mb-3">Find New Tutors</h3>
                                            <p class="text-muted fs-5 mb-4" style="max-width: 600px; margin: 0 auto;">
                                                Connect with tutors who can help you with your studies
                                            </p>
                                        </div>

                                        <!-- Search Section -->
                                        <div class="row justify-content-center mb-5">
                                            <div class="col-12 col-md-10 col-lg-8">
                                                <div class="search-container" style="position: relative; max-width: 100%; margin: 0 auto;">
                                                    <div class="d-flex flex-column flex-sm-row" style="height: auto; min-height: 50px; border-radius: 25px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); background: #f8f9fa; border: 1px solid #e9ecef; width: 100%;">
                                                        <div class="d-flex align-items-center justify-content-center" style="width: 60px; min-height: 50px; background: #f8f9fa; border-right: 1px solid #e9ecef; flex-shrink: 0;">
                                                            <i class="bi bi-search text-muted" style="font-size: 1.1rem;"></i>
                                                        </div>
                                                        <input type="text" 
                                                               id="palsSearchInput"
                                                               placeholder="Search by name or subject..." 
                                                               class="form-control border-0"
                                                               style="flex: 1; background: #f8f9fa; padding: 12px 15px; font-size: 1rem; outline: none; min-height: 50px; min-width: 0;">
                                                        <button type="button" 
                                                                id="palsSearchButton"
                                                                class="btn btn-dark"
                                                                style="border-radius: 0; padding: 12px 20px; font-weight: 500; min-width: 100px; min-height: 50px; flex-shrink: 0;">
                                                            <span class="d-none d-sm-inline">Search</span>
                                                            <span class="d-inline d-sm-none">Go</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Suggested Tutors Section -->
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-0">
                                                        Suggested Tutors
                                                        <span id="refreshIndicator" class="spinner-border spinner-border-sm ms-2" style="display: none;" role="status">
                                                            <span class="visually-hidden">Refreshing...</span>
                                                        </span>
                                                    </h4>
                                                    <span id="tutorCount" class="badge bg-primary bg-opacity-10 text-primary px-3 py-2" style="font-size: 0.9rem;">
                                                        @php
                                                            $displayableTutors = collect($pals ?? [])->filter(function($pal) {
                                                                return auth()->check() && $pal->id != auth()->id();
                                                            });
                                                        @endphp
                                                        {{ $displayableTutors->count() }} {{ $displayableTutors->count() === 1 ? 'tutor' : 'tutors' }}
                                                    </span>
                                                </div>
                                                
                    <div class="row g-3">
                        @forelse($pals ?? [] as $pal)
                            @if(auth()->check() && $pal->id != auth()->id())
                                <div class="col-12 col-sm-6 col-lg-4">
                                    <div class="card border-0 shadow-sm h-100 pals-card" style="transition: all 0.3s ease; border-radius: 12px;">
                                        <div class="card-body p-3 p-md-4">
                                            <div class="d-flex align-items-start mb-3">
                                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                                    <i class="bi bi-person text-primary fs-5"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="fw-bold text-dark mb-1">{{ $pal->first_name }} {{ $pal->last_name }}</h6>
                                                    <p class="text-muted small mb-2">Tutor • {{ $pal->email }}</p>
                                                    <div class="d-flex align-items-center flex-wrap">
                                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">Available</span>
                                                        <small class="text-muted">Member since {{ \Carbon\Carbon::parse($pal->created_at)->format('M Y') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <a href="{{ url('student/profile/view/' . $pal->id) }}" class="btn btn-outline-secondary btn-sm" style="font-weight: 500; border-radius: 8px;">
                                                    <i class="bi bi-person me-2"></i><span class="d-none d-sm-inline">View Profile</span><span class="d-inline d-sm-none">Profile</span>
                                                </a>
                                                <form action="{{ route('student.connect') }}" method="POST" class="connect-form">
                                                    @csrf
                                                    <input type="hidden" name="tutor_id" value="{{ $pal->id }}">
                                                    <button class="btn btn-primary btn-sm w-100" style="font-weight: 500; border-radius: 8px;" type="submit">
                                                        <i class="bi bi-person-plus me-2"></i><span class="d-none d-sm-inline">Connect</span><span class="d-inline d-sm-none">Connect</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @empty
                            <div class="col-12">
                                <div class="text-center py-5">
                                    <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                                    <h5 class="text-muted mt-3">No tutors found</h5>
                                    <p class="text-muted">There are no tutors available to connect with at the moment.</p>
                                </div>
                            </div>
                        @endforelse
                        
                        <!-- No search results message (initially hidden) -->
                        <div id="noSearchResults" class="col-12" style="display: none;">
                            <div class="text-center py-5">
                                <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                                <h5 class="text-muted mt-3">No tutors found</h5>
                                <p class="text-muted">No tutors match your search criteria. Try searching with different keywords.</p>
                                <button class="btn btn-outline-secondary mt-3" onclick="clearSearch()">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Clear Search
                                </button>
                            </div>
                        </div>
                    </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Tutor Requests Content -->
                            <div id="pals-requests-content" class="community-content-section" style="display: none;">
                                <div class="row g-4">
                                    <div class="col-12 px-2 px-md-3">
                                        <!-- Header Section -->
                                        <div class="text-center mb-5">
                                            <div class="rounded-circle p-4 d-inline-block mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-envelope text-dark" style="font-size: 2rem;"></i>
                                            </div>
                                            <h3 class="fw-bold text-dark mb-3">Pending Requests</h3>
                                            <p class="text-muted fs-5 mb-4" style="max-width: 600px; margin: 0 auto;">
                                                Manage your incoming and outgoing tutor connection requests
                                            </p>
                                        </div>

                                        <!-- Incoming Requests Section -->
                                        <div class="row mb-5">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-0">
                                                        <i class="bi bi-arrow-down-circle me-2 text-success"></i>Incoming Requests
                                                    </h4>
                                                    <span id="incomingRequestsCount" class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="font-size: 0.9rem;">
                                                        0 requests
                                                    </span>
                                                </div>
                                                
                                                <div id="incomingRequestsContainer" class="row g-3">
                                                    <!-- Dynamic content will be loaded here -->
                                                                </div>
                                                
                                                <div id="noIncomingRequests" class="text-center py-5" style="display: none;">
                                                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                                                    <h5 class="text-muted mt-3">No incoming requests</h5>
                                                    <p class="text-muted">You don't have any pending tutor requests at the moment.</p>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Outgoing Requests Section -->
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-0">
                                                        <i class="bi bi-arrow-up-circle me-2 text-info"></i>Outgoing Requests
                                                    </h4>
                                                    <span id="outgoingRequestsCount" class="badge bg-info bg-opacity-10 text-info px-3 py-2" style="font-size: 0.9rem;">
                                                        0 requests
                                                    </span>
                                                </div>
                                                
                                                <div id="outgoingRequestsContainer" class="row g-3">
                                                    <!-- Dynamic content will be loaded here -->
                                                                </div>
                                                
                                                <div id="noOutgoingRequests" class="text-center py-5" style="display: none;">
                                                    <i class="bi bi-send text-muted" style="font-size: 3rem;"></i>
                                                    <h5 class="text-muted mt-3">No outgoing requests</h5>
                                                    <p class="text-muted">You haven't sent any tutor requests yet.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Connected Tutors Content -->
                            <div id="pals-friends-content" class="community-content-section" style="display: none;">
                                <div class="row g-4">
                                    <div class="col-12 px-2 px-md-3">
                                        <!-- Header Section -->
                                        <div class="text-center mb-5">
                                            <div class="rounded-circle p-4 d-inline-block mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-people-fill text-dark" style="font-size: 2rem;"></i>
                                            </div>
                                            <h3 class="fw-bold text-dark mb-3">Connected Tutors</h3>
                                            <p class="text-muted fs-5 mb-4" style="max-width: 600px; margin: 0 auto;">
                                                Connect with your tutors and mentors
                                            </p>
                                        </div>

                                        <!-- Tutors List Section -->
                                        <div class="row mb-5">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-0">
                                                        <i class="bi bi-heart-fill me-2 text-danger"></i>Connected Tutors
                                                    </h4>
                                                    <span id="connectedTutorsCount" class="badge bg-danger bg-opacity-10 text-danger px-3 py-2" style="font-size: 0.9rem;">
                                                        0 tutors
                                                    </span>
                                                </div>
                                                
                                                <div id="connectedTutorsContainer" class="row g-3">
                                                    <!-- Dynamic content will be loaded here -->
                                                    </div>
                                                    
                                                <div id="noConnectedTutors" class="text-center py-5" style="display: none;">
                                                    <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                                                    <h5 class="text-muted mt-3">No connected tutors</h5>
                                                    <p class="text-muted">You don't have any connected tutors yet. Start by finding tutors in the "Find Tutors" section.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Declined Tutors Content -->
                            <div id="pals-declined-content" class="community-content-section" style="display: none;">
                                <div class="row g-4">
                                    <div class="col-12 px-2 px-md-3">
                                        <!-- Header Section -->
                                        <div class="text-center mb-5">
                                            <div class="rounded-circle p-4 d-inline-block mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-x-circle text-dark" style="font-size: 2rem;"></i>
                                            </div>
                                            <h3 class="fw-bold text-dark mb-3">Declined Connections</h3>
                                            <p class="text-muted fs-5 mb-4" style="max-width: 600px; margin: 0 auto;">
                                                Manage tutors you previously declined
                                            </p>
                                        </div>

                                        <!-- Declined Tutors List Section -->
                                        <div class="row mb-5">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-0">
                                                        <i class="bi bi-x-circle-fill me-2 text-danger"></i>Declined Tutors
                                                    </h4>
                                                    <span id="declinedTutorsCount" class="badge bg-danger bg-opacity-10 text-danger px-3 py-2" style="font-size: 0.9rem;">
                                                        0 tutors
                                                    </span>
                                                </div>
                                                
                                                <div id="declinedTutorsContainer" class="row g-3">
                                                    <!-- Dynamic content will be loaded here -->
                                                </div>
                                                
                                                <div id="noDeclinedTutors" class="text-center py-5" style="display: none;">
                                                    <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                                                    <h5 class="text-muted mt-3">No declined tutors</h5>
                                                    <p class="text-muted">You haven't declined any tutor requests yet.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- Footer -->
                    @include('student.partials.footer')

                    </div>
                </div>
            </div>
        </main>

        @include('student.partials.tutor-verification-modal')
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="modal-title text-success mb-3" id="successModalLabel">Connection Request Sent!</h5>
                    <p class="text-muted mb-4">Your connection request has been sent successfully. The tutor will be notified and can accept or decline your request.</p>
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Got it!</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        /* Custom scrollbar for PALS container */
        .pals-scrollable-container::-webkit-scrollbar {
            width: 6px;
        }
        
        .pals-scrollable-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .pals-scrollable-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        
        .pals-scrollable-container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
    
    <script>
        function showCommunitySection(sectionName) {
            // Hide all community content sections
            const communitySections = document.querySelectorAll('.community-content-section');
            communitySections.forEach(section => {
                section.style.display = 'none';
            });
            
            // Remove active class from all community nav buttons and reset styling
            const communityNavButtons = document.querySelectorAll('.community-nav-btn');
            communityNavButtons.forEach(button => {
                button.classList.remove('active');
                button.style.backgroundColor = 'white';
                button.style.color = '#000';
                button.style.border = '1px solid #e0e0e0';
            });
            
            // Show selected community section
            document.getElementById(sectionName + '-content').style.display = 'block';
            
            // Add active class to clicked community nav button and apply black styling
            const activeButton = document.querySelector(`[data-community-section="${sectionName}"]`);
            activeButton.classList.add('active');
            activeButton.style.backgroundColor = '#000';
            activeButton.style.color = 'white';
            activeButton.style.border = 'none';
        }

        // Search functionality for Find Tutors
        function searchPALS() {
            const searchInput = document.getElementById('palsSearchInput');
            if (!searchInput) return;
            
            const searchTerm = searchInput.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                // If search is empty, show all suggested tutors (filtered)
                refreshTutorsList();
                return;
            }
            
            // Make AJAX call to search all tutors (including declined ones)
            fetch(`{{ route('student.tutors-data') }}?search=${encodeURIComponent(searchTerm)}`)
                .then(response => response.json())
                .then(data => {
                    displaySearchResults(data.tutors, searchTerm);
                })
                .catch(error => {
                    console.error('Error searching tutors:', error);
                    // Fallback to local search
                    performLocalSearch();
                });
        }
        
        // Display search results (including declined tutors)
        function displaySearchResults(tutors, searchTerm) {
            const container = document.getElementById('pals-tutors-content');
            const noSearchResults = document.getElementById('noSearchResults');
            
            if (tutors.length === 0) {
                container.innerHTML = '';
                if (noSearchResults) {
                    noSearchResults.style.display = 'block';
                }
                return;
            }
            
            if (noSearchResults) {
                noSearchResults.style.display = 'none';
            }
            
            container.innerHTML = tutors.map(tutor => `
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 pals-card" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-fill text-primary fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${tutor.first_name} ${tutor.last_name}</h6>
                                    <p class="text-muted small mb-2">Tutor</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">Available</span>
                                        <small class="text-muted">${tutor.email}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-sm" onclick="connectToTutor(${tutor.id})" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-person-plus me-2"></i>Connect
                                </button>
                                <button class="btn btn-outline-secondary btn-sm" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-person me-2"></i>View Profile
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }
        
        // Fallback local search function
        function performLocalSearch() {
            const searchInput = document.getElementById('palsSearchInput');
            const searchTerm = searchInput.value.toLowerCase().trim();
            const palsCards = document.querySelectorAll('.pals-card');
            const noSearchResults = document.getElementById('noSearchResults');
            let visibleCardsCount = 0;
            
            if (searchTerm === '') {
                // Show all cards if search is empty
                palsCards.forEach(card => {
                    card.style.display = 'block';
                });
                // Hide no search results message
                if (noSearchResults) {
                    noSearchResults.style.display = 'none';
                }
                return;
            }
            
            palsCards.forEach(card => {
                const nameElement = card.querySelector('h6.fw-bold');
                const subjectElement = card.querySelector('p.text-muted.small');
                
                const name = nameElement ? nameElement.textContent.toLowerCase() : '';
                const subject = subjectElement ? subjectElement.textContent.toLowerCase() : '';
                
                if (name.includes(searchTerm) || subject.includes(searchTerm)) {
                    card.style.display = 'block';
                    visibleCardsCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show/hide no search results message
            if (noSearchResults) {
                if (visibleCardsCount === 0) {
                    noSearchResults.style.display = 'block';
                } else {
                    noSearchResults.style.display = 'none';
                }
            }
        }
        
        // Clear search function
        function clearSearch() {
            const searchInput = document.getElementById('palsSearchInput');
            if (searchInput) {
                searchInput.value = '';
                searchPALS(); // This will show all cards and hide no results message
            }
        }

        // Add event listeners for community navigation and search
        document.addEventListener('DOMContentLoaded', function() {
            const communityNavButtons = document.querySelectorAll('.community-nav-btn');
            communityNavButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const sectionName = this.getAttribute('data-community-section');
                    showCommunitySection(sectionName);
                });
            });

            // Add search functionality
            const searchInput = document.getElementById('palsSearchInput');
            const searchButton = document.getElementById('palsSearchButton');
            
            if (searchInput) {
                // Search on Enter key press
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        searchPALS();
                    }
                });
                
                // Search on input change (real-time search)
                searchInput.addEventListener('input', function() {
                    searchPALS();
                });
            }
            
            if (searchButton) {
                searchButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    searchPALS();
                });
            }

            // Handle connect form submissions
            const connectForms = document.querySelectorAll('.connect-form');
            connectForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;
                    
                    // Show loading state
                    submitButton.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Sending...';
                    submitButton.disabled = true;
                    
                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || formData.get('_token')
                        }
                    })
                    .then(response => {
                        if (response.ok) {
                            return response.json();
                        }
                        throw new Error('Network response was not ok');
                    })
                    .then(data => {
                        if (data.success) {
                            // Show success modal
                            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                            successModal.show();
                            
                            // Update tutor count
                            const tutorCountElement = document.getElementById('tutorCount');
                            if (tutorCountElement) {
                                const currentText = tutorCountElement.textContent.trim();
                                const match = currentText.match(/(\d+)\s+(tutor|tutors)/);
                                if (match) {
                                    const currentCount = parseInt(match[1]);
                                    const newCount = currentCount - 1;
                                    const word = newCount === 1 ? 'tutor' : 'tutors';
                                    tutorCountElement.textContent = `${newCount} ${word}`;
                                }
                            }
                            
                            // Hide the tutor card after successful connection
                            const tutorCard = form.closest('.pals-card');
                            if (tutorCard) {
                                tutorCard.style.transition = 'opacity 0.5s ease';
                                tutorCard.style.opacity = '0';
                                setTimeout(() => {
                                    tutorCard.style.display = 'none';
                                }, 500);
                            }
                        } else if (data.error) {
                            alert(data.error);
                        }
                        
                        // Reset button state
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Failed to send connection request. Please try again.');
                        
                        // Reset button state
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                    });
                });
            });
        });

        // Load tutor requests when Tutor Requests tab is clicked
        function loadTutorRequests() {
            fetch('{{ route("student.tutor-requests") }}')
                .then(response => response.json())
                .then(data => {
                    displayIncomingRequests(data.incoming);
                    displayOutgoingRequests(data.outgoing);
                })
                .catch(error => {
                    console.error('Error loading tutor requests:', error);
                });
        }

        function displayIncomingRequests(requests) {
            const container = document.getElementById('incomingRequestsContainer');
            const countElement = document.getElementById('incomingRequestsCount');
            const noRequestsElement = document.getElementById('noIncomingRequests');
            
            countElement.textContent = `${requests.length} request${requests.length !== 1 ? 's' : ''}`;
            
            if (requests.length === 0) {
                container.innerHTML = '';
                noRequestsElement.style.display = 'block';
                return;
            }
            
            noRequestsElement.style.display = 'none';
            container.innerHTML = requests.map(request => `
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person text-dark fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${request.requester.first_name} ${request.requester.last_name}</h6>
                                    <p class="text-muted small mb-2">Wants to be your tutor</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">New</span>
                                        <small class="text-muted">${formatDate(request.created_at)}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-dark btn-sm accept-request" data-request-id="${request.id}" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-check me-2"></i>Accept
                                </button>
                                <button class="btn btn-outline-secondary btn-sm decline-request" data-request-id="${request.id}" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-x me-2"></i>Decline
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
            
            // Add event listeners for accept/decline buttons
            container.querySelectorAll('.accept-request').forEach(button => {
                button.addEventListener('click', function() {
                    const requestId = this.dataset.requestId;
                    acceptRequest(requestId);
                });
            });
            
            container.querySelectorAll('.decline-request').forEach(button => {
                button.addEventListener('click', function() {
                    const requestId = this.dataset.requestId;
                    declineRequest(requestId);
                });
            });
        }

        function displayOutgoingRequests(requests) {
            const container = document.getElementById('outgoingRequestsContainer');
            const countElement = document.getElementById('outgoingRequestsCount');
            const noRequestsElement = document.getElementById('noOutgoingRequests');
            
            countElement.textContent = `${requests.length} request${requests.length !== 1 ? 's' : ''}`;
            
            if (requests.length === 0) {
                container.innerHTML = '';
                noRequestsElement.style.display = 'block';
                return;
            }
            
            noRequestsElement.style.display = 'none';
            container.innerHTML = requests.map(request => `
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person text-dark fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${request.requested.first_name} ${request.requested.last_name}</h6>
                                    <p class="text-muted small mb-2">Request sent</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-warning bg-opacity-10 text-warning me-2 mb-1" style="font-size: 0.75rem;">Pending</span>
                                        <small class="text-muted">${formatDate(request.created_at)}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button class="btn btn-outline-dark btn-sm" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-clock me-2"></i>Pending
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function acceptRequest(requestId) {
            fetch(`/student/requests/${requestId}/accept`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload requests
                    loadTutorRequests();
                    // Show success modal with requester name
                    const requesterName = data.data?.requester_name || 'the tutor';
                    showSuccessModal('Request accepted successfully!', `The request from ${requesterName} has been accepted and you are now connected.`);
                } else {
                    showErrorModal('Error', data.error || 'Failed to accept request.');
                }
            })
            .catch(error => {
                console.error('Error accepting request:', error);
                showErrorModal('Error', 'Failed to accept request. Please try again.');
            });
        }

        function declineRequest(requestId) {
            fetch(`/student/requests/${requestId}/decline`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload requests
                    loadTutorRequests();
                    // Show success modal with requester name
                    const requesterName = data.data?.requester_name || 'the tutor';
                    showSuccessModal('Request declined successfully!', `The request from ${requesterName} has been declined.`);
                } else {
                    showErrorModal('Error', data.error || 'Failed to decline request.');
                }
            })
            .catch(error => {
                console.error('Error declining request:', error);
                showErrorModal('Error', 'Failed to decline request. Please try again.');
            });
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diffTime = Math.abs(now - date);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            if (diffDays === 1) {
                return '1 day ago';
            } else if (diffDays < 7) {
                return `${diffDays} days ago`;
            } else {
                return date.toLocaleDateString();
            }
        }

        // Auto-refresh intervals
        let tutorRequestsInterval;
        let connectedTutorsInterval;
        let tutorsInterval;
        let declinedTutorsInterval;

        // Update the showCommunitySection function to load requests when needed
        const originalShowCommunitySection = showCommunitySection;
        showCommunitySection = function(sectionName) {
            originalShowCommunitySection(sectionName);
            
            // Clear existing intervals
            clearInterval(tutorRequestsInterval);
            clearInterval(connectedTutorsInterval);
            clearInterval(tutorsInterval);
            clearInterval(declinedTutorsInterval);
            
            if (sectionName === 'pals-requests') {
                loadTutorRequests();
                // Auto-refresh every 10 seconds
                tutorRequestsInterval = setInterval(loadTutorRequests, 10000);
            } else if (sectionName === 'pals-friends') {
                loadConnectedTutors();
                // Auto-refresh every 15 seconds
                connectedTutorsInterval = setInterval(loadConnectedTutors, 15000);
            } else if (sectionName === 'pals-tutors') {
                // Auto-refresh tutors list every 20 seconds
                tutorsInterval = setInterval(refreshTutorsList, 20000);
            } else if (sectionName === 'pals-declined') {
                loadDeclinedTutors();
                // Auto-refresh every 15 seconds
                declinedTutorsInterval = setInterval(loadDeclinedTutors, 15000);
            }
        };

        // Function to refresh tutors list
        function refreshTutorsList() {
            // Show loading indicator
            showRefreshIndicator();
            
            fetch('{{ route("student.tutors-data") }}')
                .then(response => response.json())
                .then(data => {
                    updateTutorsList(data.tutors);
                    updateTutorsCount(data.count);
                    hideRefreshIndicator();
                })
                .catch(error => {
                    console.error('Error refreshing tutors list:', error);
                    hideRefreshIndicator();
                });
        }

        function showRefreshIndicator() {
            const indicator = document.getElementById('refreshIndicator');
            if (indicator) {
                indicator.style.display = 'block';
            }
        }

        function hideRefreshIndicator() {
            const indicator = document.getElementById('refreshIndicator');
            if (indicator) {
                indicator.style.display = 'none';
            }
        }

        function updateTutorsList(tutors) {
            const container = document.querySelector('#pals-tutors-content .row.g-3');
            const noTutorsElement = document.getElementById('noSearchResults');
            
            if (!container) return;
            
            if (tutors.length === 0) {
                container.innerHTML = '';
                if (noTutorsElement) {
                    noTutorsElement.style.display = 'block';
                }
                return;
            }
            
            if (noTutorsElement) {
                noTutorsElement.style.display = 'none';
            }
            
            container.innerHTML = tutors.map(tutor => `
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person text-dark fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${tutor.first_name} ${tutor.last_name}</h6>
                                    <p class="text-muted small mb-2">Tutor</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">Available</span>
                                        <small class="text-muted">${tutor.email}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <form class="connect-form" data-tutor-id="${tutor.id}">
                                    <input type="hidden" name="tutor_id" value="${tutor.id}">
                                    <button type="submit" class="btn btn-dark btn-sm w-100" style="font-weight: 500; border-radius: 8px;">
                                        <i class="bi bi-person-plus me-2"></i>Connect
                                    </button>
                                </form>
                                <button class="btn btn-outline-secondary btn-sm w-100" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-person me-2"></i>View Profile
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
            
            // Re-attach event listeners to new forms
            attachConnectFormListeners();
        }

        function updateTutorsCount(count) {
            const countElement = document.querySelector('#tutorCount');
            if (countElement) {
                countElement.textContent = `${count} tutor${count !== 1 ? 's' : ''}`;
            }
        }

        // Load connected tutors when Connected Tutors tab is clicked
        function loadConnectedTutors() {
            fetch('{{ route("student.connected-tutors") }}')
                .then(response => response.json())
                .then(data => {
                    displayConnectedTutors(data.connected_tutors);
                    updateConnectedTutorsCount(data.total_count);
                })
                .catch(error => {
                    console.error('Error loading connected tutors:', error);
                });
        }

        function displayConnectedTutors(tutors) {
            const container = document.getElementById('connectedTutorsContainer');
            const countElement = document.getElementById('connectedTutorsCount');
            const noTutorsElement = document.getElementById('noConnectedTutors');
            
            if (tutors.length === 0) {
                container.innerHTML = '';
                noTutorsElement.style.display = 'block';
                return;
            }
            
            noTutorsElement.style.display = 'none';
            container.innerHTML = tutors.map(tutor => `
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-check text-success fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${tutor.first_name} ${tutor.last_name}</h6>
                                    <p class="text-muted small mb-2">Connected Tutor</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">Connected</span>
                                        <small class="text-muted">${tutor.email}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-secondary btn-sm" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-chat me-2"></i>Message
                                </button>
                                <a href="/student/profile/view/${tutor.id}" class="btn btn-dark btn-sm" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-person me-2"></i>View Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function updateConnectedTutorsCount(count) {
            const countElement = document.getElementById('connectedTutorsCount');
            if (countElement) {
                countElement.textContent = `${count} tutor${count !== 1 ? 's' : ''}`;
            }
        }

        // Load declined tutors when Declined tab is clicked
        function loadDeclinedTutors() {
            fetch('{{ route("student.declined-tutors") }}')
                .then(response => response.json())
                .then(data => {
                    displayDeclinedTutors(data.declined_tutors);
                    updateDeclinedTutorsCount(data.total_count);
                })
                .catch(error => {
                    console.error('Error loading declined tutors:', error);
                });
        }

        function displayDeclinedTutors(tutors) {
            const container = document.getElementById('declinedTutorsContainer');
            const countElement = document.getElementById('declinedTutorsCount');
            const noTutorsElement = document.getElementById('noDeclinedTutors');
            
            if (tutors.length === 0) {
                container.innerHTML = '';
                noTutorsElement.style.display = 'block';
                return;
            }
            
            noTutorsElement.style.display = 'none';
            container.innerHTML = tutors.map(tutor => `
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-x-circle text-danger fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${tutor.first_name} ${tutor.last_name}</h6>
                                    <p class="text-muted small mb-2">Declined Tutor</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-danger bg-opacity-10 text-danger me-2 mb-1" style="font-size: 0.75rem;">Declined</span>
                                        <small class="text-muted">${tutor.email}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-secondary btn-sm accept-declined-tutor" data-tutor-id="${tutor.id}" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-check me-2"></i>Accept
                                </button>
                                <button class="btn btn-dark btn-sm delete-declined-tutor" data-tutor-id="${tutor.id}" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-trash me-2"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
            
            // Add event listeners for accept/delete buttons
            container.querySelectorAll('.accept-declined-tutor').forEach(button => {
                button.addEventListener('click', function() {
                    const tutorId = this.dataset.tutorId;
                    acceptDeclinedTutor(tutorId);
                });
            });
            
            container.querySelectorAll('.delete-declined-tutor').forEach(button => {
                button.addEventListener('click', function() {
                    const tutorId = this.dataset.tutorId;
                    deleteDeclinedTutor(tutorId);
                });
            });
        }

        function updateDeclinedTutorsCount(count) {
            const countElement = document.getElementById('declinedTutorsCount');
            if (countElement) {
                countElement.textContent = `${count} tutor${count !== 1 ? 's' : ''}`;
            }
        }

        function acceptDeclinedTutor(tutorId) {
            fetch(`/student/declined-tutors/${tutorId}/accept`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload declined tutors
                    loadDeclinedTutors();
                    // Also reload connected tutors to show the newly accepted tutor
                    loadConnectedTutors();
                    // Show success modal
                    const tutorName = data.data?.tutor_name || 'the tutor';
                    showSuccessModal('Tutor accepted successfully!', `You have accepted ${tutorName} and they are now connected.`);
                } else {
                    showErrorModal('Error', data.error || 'Failed to accept tutor.');
                }
            })
            .catch(error => {
                console.error('Error accepting declined tutor:', error);
                showErrorModal('Error', 'Failed to accept tutor. Please try again.');
            });
        }

        function deleteDeclinedTutor(tutorId) {
            // Store the tutor ID for the confirmation modal
            window.pendingDeleteTutorId = tutorId;
            
            // Show confirmation modal
            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
            modal.show();
        }

        // Handle confirm delete button click
        document.addEventListener('DOMContentLoaded', function() {
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            if (confirmDeleteBtn) {
                confirmDeleteBtn.addEventListener('click', function() {
                    const tutorId = window.pendingDeleteTutorId;
                    if (tutorId) {
                        // Close confirmation modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmationModal'));
                        modal.hide();
                        
                        // Perform delete
                        fetch(`/student/declined-tutors/${tutorId}/delete`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Reload declined tutors
                                loadDeclinedTutors();
                                // Show success modal
                                const tutorName = data.data?.tutor_name || 'the tutor';
                                showSuccessModal('Tutor deleted successfully!', `${tutorName} has been permanently removed from your declined list.`);
                            } else {
                                showErrorModal('Error', data.error || 'Failed to delete tutor.');
                            }
                        })
                        .catch(error => {
                            console.error('Error deleting declined tutor:', error);
                            showErrorModal('Error', 'Failed to delete tutor. Please try again.');
                        });
                        
                        // Clear pending delete ID
                        window.pendingDeleteTutorId = null;
                    }
                });
            }
        });

        // Success and Error Modal Functions
        function showSuccessModal(title, message) {
            const modalHtml = `
                <div class="modal fade" id="actionSuccessModal" tabindex="-1" aria-labelledby="actionSuccessModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                            <div class="modal-body text-center py-4">
                                <div class="mb-3">
                                    <i class="bi bi-check-circle-fill text-success" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">${title}</h5>
                                <p class="text-muted mb-3">${message}</p>
                                <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal" style="border-radius: 8px;">
                                    <i class="bi bi-check me-2"></i>Got it
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            const existingModal = document.getElementById('actionSuccessModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('actionSuccessModal'));
            modal.show();
        }

        function showErrorModal(title, message) {
            const modalHtml = `
                <div class="modal fade" id="actionErrorModal" tabindex="-1" aria-labelledby="actionErrorModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
                            <div class="modal-body text-center py-4">
                                <div class="mb-3">
                                    <i class="bi bi-exclamation-triangle-fill text-danger" style="font-size: 3rem;"></i>
                                </div>
                                <h5 class="fw-bold text-dark mb-2">${title}</h5>
                                <p class="text-muted mb-3">${message}</p>
                                <button type="button" class="btn btn-danger px-4" data-bs-dismiss="modal" style="border-radius: 8px;">
                                    <i class="bi bi-x me-2"></i>Close
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            const existingModal = document.getElementById('actionErrorModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Add modal to body
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('actionErrorModal'));
            modal.show();
        }

    </script>

    <!-- Success Modals -->
    <!-- Accept Success Modal -->
    <div class="modal fade" id="acceptSuccessModal" tabindex="-1" aria-labelledby="acceptSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="modal-body text-center p-4">
                    <div class="mb-3">
                        <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-check-circle text-success" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold text-dark mb-3" id="acceptSuccessTitle">Tutor Accepted!</h5>
                    <p class="text-muted mb-4" id="acceptSuccessMessage">The tutor has been successfully accepted and moved to your connected tutors list.</p>
                    <button type="button" class="btn btn-success px-4" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 500;">Great!</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="modal-body text-center p-4">
                    <div class="mb-3">
                        <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold text-dark mb-3">Confirm Deletion</h5>
                    <p class="text-muted mb-4" id="deleteConfirmationMessage">Are you sure you want to permanently delete this declined tutor? This action cannot be undone.</p>
                    <div class="d-flex gap-2 justify-content-center">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 500;">Cancel</button>
                        <button type="button" class="btn btn-danger px-4" id="confirmDeleteBtn" style="border-radius: 8px; font-weight: 500;">
                            <i class="bi bi-trash me-2"></i>Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Success Modal -->
    <div class="modal fade" id="deleteSuccessModal" tabindex="-1" aria-labelledby="deleteSuccessModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="modal-body text-center p-4">
                    <div class="mb-3">
                        <div class="rounded-circle bg-danger bg-opacity-10 d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-trash text-danger" style="font-size: 2rem;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold text-dark mb-3" id="deleteSuccessTitle">Tutor Deleted!</h5>
                    <p class="text-muted mb-4" id="deleteSuccessMessage">The tutor has been successfully removed from your declined tutors list.</p>
                    <button type="button" class="btn btn-dark px-4" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 500;">Got it!</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
