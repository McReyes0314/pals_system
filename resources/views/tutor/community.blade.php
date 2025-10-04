<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tutor Community - PALS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/tutor.css') }}">
</head>
<body>
    <div class="dashboard-wrapper d-flex">
        @include('tutor.partials.sidebar')
        <main class="main flex-grow-1">
            <!-- Topbar -->
            <div class="topbar d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @include('tutor.partials.notification-dropdown')
                    @include('tutor.partials.profileTutor-dropdown')
                </div>
            </div>
            <div class="container-xxl py-4">
                <!-- Header Section -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h1 class="h3 mb-1 text-dark">
                                    <i class="bi bi-people-fill me-2"></i>Tutor Community Hub
                                </h1>
                                <p class="text-muted mb-0">Connect with students and grow your tutoring network</p>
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
                                            <i class="bi bi-person-plus me-2"></i><span class="d-none d-sm-inline">Find Students</span><span class="d-inline d-sm-none">Find</span>
                                        </button>
                                        <button type="button" class="btn community-nav-btn mb-2 mb-md-0" data-community-section="pals-requests" style="background-color: white; color: #000; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px 20px; font-weight: 500; transition: all 0.3s ease; margin-right: 8px; white-space: nowrap;">
                                            <i class="bi bi-envelope me-2"></i><span class="d-none d-sm-inline">Student Requests</span><span class="d-inline d-sm-none">Requests</span>
                                        </button>
                                        <button type="button" class="btn community-nav-btn mb-2 mb-md-0" data-community-section="pals-friends" style="background-color: white; color: #000; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px 20px; font-weight: 500; transition: all 0.3s ease; margin-right: 8px; white-space: nowrap;">
                                            <i class="bi bi-people-fill me-2"></i><span class="d-none d-sm-inline">Connected Students</span><span class="d-inline d-sm-none">Students</span>
                                        </button>
                                        <button type="button" class="btn community-nav-btn mb-2 mb-md-0" data-community-section="pals-declined" style="background-color: white; color: #000; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px 20px; font-weight: 500; transition: all 0.3s ease; margin-right: 8px; white-space: nowrap;">
                                            <i class="bi bi-x-circle me-2"></i><span class="d-none d-sm-inline">Declined</span><span class="d-inline d-sm-none">Declined</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Community Content Sections -->
                        <div id="community-content" style="overflow-x: hidden; overflow-y: auto;">
                            <!-- Find Students Content (Default) -->
                            <div id="add-pals-content" class="community-content-section">
                                <div class="row g-4">
                                    <div class="col-12 px-2 px-md-3">
                                        <!-- Header Section -->
                                        <div class="text-center mb-5">
                                            <div class="rounded-circle p-4 d-inline-block mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-person-plus text-dark" style="font-size: 2rem;"></i>
                                            </div>
                                            <h3 class="fw-bold text-dark mb-3">Find Students</h3>
                                            <p class="text-muted fs-5 mb-4" style="max-width: 600px; margin: 0 auto;">
                                                Find students who need tutoring assistance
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

                                        <!-- Suggested Students Section -->
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-0">
                                                        Suggested Students
                                                        <span id="refreshIndicator" class="spinner-border spinner-border-sm ms-2" style="display: none;" role="status">
                                                            <span class="visually-hidden">Refreshing...</span>
                                                        </span>
                                                    </h4>
                                                    <span id="studentCount" class="badge bg-primary bg-opacity-10 text-primary px-3 py-2" style="font-size: 0.9rem;">
                                                        @php
                                                            $displayableStudents = collect($pals ?? [])->filter(function($pal) {
                                                                return auth()->check() && $pal->id != auth()->id();
                                                            });
                                                        @endphp
                                                        {{ $displayableStudents->count() }} {{ $displayableStudents->count() === 1 ? 'student' : 'students' }}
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
                                                    <p class="text-muted small mb-2">Student • {{ $pal->email }}</p>
                                                    <div class="d-flex align-items-center flex-wrap">
                                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">Available</span>
                                                        <small class="text-muted">Member since {{ \Carbon\Carbon::parse($pal->created_at)->format('M Y') }}</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-grid gap-2">
                                                <a href="{{ url('tutor/profile/view/' . $pal->id) }}" class="btn btn-outline-secondary btn-sm" style="font-weight: 500; border-radius: 8px;">
                                                    <i class="bi bi-person me-2"></i><span class="d-none d-sm-inline">View Profile</span><span class="d-inline d-sm-none">Profile</span>
                                                </a>
                                                <form action="{{ route('tutor.connect') }}" method="POST" class="connect-form">
                                                    @csrf
                                                    <input type="hidden" name="student_id" value="{{ $pal->id }}">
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
                                    <h5 class="text-muted mt-3">No students found</h5>
                                    <p class="text-muted">There are no students available to connect with at the moment.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>

                            <!-- Student Requests Content -->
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
                                                Manage your incoming and outgoing student connection requests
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
                                                    <p class="text-muted">You don't have any pending student requests at the moment.</p>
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
                                                    <p class="text-muted">You haven't sent any student requests yet.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Connected Students Content -->
                            <div id="pals-friends-content" class="community-content-section" style="display: none;">
                                <div class="row g-4">
                                    <div class="col-12 px-2 px-md-3">
                                        <!-- Header Section -->
                                        <div class="text-center mb-5">
                                            <div class="rounded-circle p-4 d-inline-block mb-4" style="width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-people-fill text-dark" style="font-size: 2rem;"></i>
                                            </div>
                                            <h3 class="fw-bold text-dark mb-3">Connected Students</h3>
                                            <p class="text-muted fs-5 mb-4" style="max-width: 600px; margin: 0 auto;">
                                                Connect with your students and mentees
                                            </p>
                                        </div>

                                        <!-- Students List Section -->
                                        <div class="row mb-5">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-0">
                                                        <i class="bi bi-heart-fill me-2 text-danger"></i>Connected Students
                                                    </h4>
                                                    <span id="connectedStudentsCount" class="badge bg-danger bg-opacity-10 text-danger px-3 py-2" style="font-size: 0.9rem;">
                                                        0 students
                                                    </span>
                                                </div>
                                                
                                                <div id="connectedStudentsContainer" class="row g-3">
                                                    <!-- Dynamic content will be loaded here -->
                                                    </div>
                                                    
                                                <div id="noConnectedStudents" class="text-center py-5" style="display: none;">
                                                    <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                                                    <h5 class="text-muted mt-3">No connected students</h5>
                                                    <p class="text-muted">You don't have any connected students yet. Start by finding students in the "Find Students" section.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Declined Students Content -->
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
                                                Manage students you previously declined
                                            </p>
                                        </div>

                                        <!-- Declined Students List Section -->
                                        <div class="row mb-5">
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between align-items-center mb-4">
                                                    <h4 class="fw-bold text-dark mb-0">
                                                        <i class="bi bi-x-circle-fill me-2 text-danger"></i>Declined Students
                                                    </h4>
                                                    <span id="declinedStudentsCount" class="badge bg-danger bg-opacity-10 text-danger px-3 py-2" style="font-size: 0.9rem;">
                                                        0 students
                                                    </span>
                                                </div>
                                                
                                                <div id="declinedStudentsContainer" class="row g-3">
                                                    <!-- Dynamic content will be loaded here -->
                                                </div>
                                                
                                                <div id="noDeclinedStudents" class="text-center py-5" style="display: none;">
                                                    <i class="bi bi-x-circle text-muted" style="font-size: 3rem;"></i>
                                                    <h5 class="text-muted mt-3">No declined students</h5>
                                                    <p class="text-muted">You haven't declined any student requests yet.</p>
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
                    <p class="text-muted mb-4">Your connection request has been sent successfully. The student will be notified and can accept or decline your request.</p>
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

        // Search functionality for Find Students
        function searchPALS() {
            const searchInput = document.getElementById('palsSearchInput');
            if (!searchInput) return;
            
            const searchTerm = searchInput.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                // If search is empty, show all suggested students (filtered)
                refreshStudentsList();
                return;
            }
            
            // Make AJAX call to search all students (including declined ones)
            fetch(`{{ route('tutor.students-data') }}?search=${encodeURIComponent(searchTerm)}`)
                .then(response => response.json())
                .then(data => {
                    displaySearchResults(data.students, searchTerm);
                })
                .catch(error => {
                    console.error('Error searching students:', error);
                    // Fallback to local search
                    performLocalSearch();
                });
        }
        
        // Display search results (including declined students)
        function displaySearchResults(students, searchTerm) {
            const container = document.getElementById('pals-students-content');
            const noSearchResults = document.getElementById('noSearchResults');
            
            if (students.length === 0) {
                container.innerHTML = '';
                if (noSearchResults) {
                    noSearchResults.style.display = 'block';
                }
                return;
            }
            
            if (noSearchResults) {
                noSearchResults.style.display = 'none';
            }
            
            container.innerHTML = students.map(student => `
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100 pals-card" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-fill text-primary fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${student.first_name} ${student.last_name}</h6>
                                    <p class="text-muted small mb-2">Student</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">Available</span>
                                        <small class="text-muted">${student.email}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-primary btn-sm" onclick="connectToStudent(${student.id})" style="font-weight: 500; border-radius: 8px;">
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
            
            if (searchTerm === '') {
                // Show all cards if search is empty
                palsCards.forEach(card => {
                    card.style.display = 'block';
                });
                return;
            }
            
            palsCards.forEach(card => {
                const nameElement = card.querySelector('h6.fw-bold');
                const subjectElement = card.querySelector('p.text-muted.small');
                
                const name = nameElement ? nameElement.textContent.toLowerCase() : '';
                const subject = subjectElement ? subjectElement.textContent.toLowerCase() : '';
                
                if (name.includes(searchTerm) || subject.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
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
                    
                    console.log('Sending tutor connect request to:', this.action);
                    console.log('Form data:', Object.fromEntries(formData));
                    
                    fetch(this.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || formData.get('_token')
                        }
                    })
                    .then(response => {
                        console.log('Response status:', response.status);
                        if (response.ok) {
                            return response.json();
                        }
                        throw new Error(`Network response was not ok: ${response.status}`);
                    })
                    .then(data => {
                        if (data.success) {
                            // Show success modal
                            const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                            successModal.show();
                            
                            // Update student count
                            const studentCountElement = document.getElementById('studentCount');
                            if (studentCountElement) {
                                const currentText = studentCountElement.textContent.trim();
                                const match = currentText.match(/(\d+)\s+(student|students)/);
                                if (match) {
                                    const currentCount = parseInt(match[1]);
                                    const newCount = currentCount - 1;
                                    const word = newCount === 1 ? 'student' : 'students';
                                    studentCountElement.textContent = `${newCount} ${word}`;
                                }
                            }
                            
                            // Hide the student card after successful connection
                            const studentCard = form.closest('.pals-card');
                            if (studentCard) {
                                studentCard.style.transition = 'opacity 0.5s ease';
                                studentCard.style.opacity = '0';
                                setTimeout(() => {
                                    studentCard.style.display = 'none';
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
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                    });
                });
            });
        });

        // Load student requests when Student Requests tab is clicked
        function loadStudentRequests() {
            fetch('{{ route("tutor.student-requests") }}')
                .then(response => response.json())
                .then(data => {
                    displayIncomingRequests(data.incoming);
                    displayOutgoingRequests(data.outgoing);
                })
                .catch(error => {
                    console.error('Error loading student requests:', error);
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
                                    <p class="text-muted small mb-2">Wants to connect as student</p>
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
            fetch(`/tutor/requests/${requestId}/accept`, {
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
                    loadStudentRequests();
                    // Show success modal with requester name
                    const requesterName = data.data?.requester_name || 'the student';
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
            fetch(`/tutor/requests/${requestId}/decline`, {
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
                    loadStudentRequests();
                    // Show success modal with requester name
                    const requesterName = data.data?.requester_name || 'the student';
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
        let studentRequestsInterval;
        let connectedStudentsInterval;
        let studentsInterval;
        let declinedStudentsInterval;

        // Update the showCommunitySection function to load requests when needed
        const originalShowCommunitySection = showCommunitySection;
        showCommunitySection = function(sectionName) {
            originalShowCommunitySection(sectionName);
            
            // Clear existing intervals
            clearInterval(studentRequestsInterval);
            clearInterval(connectedStudentsInterval);
            clearInterval(studentsInterval);
            clearInterval(declinedStudentsInterval);
            
            if (sectionName === 'pals-requests') {
                loadStudentRequests();
                // Auto-refresh every 10 seconds
                studentRequestsInterval = setInterval(loadStudentRequests, 10000);
            } else if (sectionName === 'pals-friends') {
                loadConnectedStudents();
                // Auto-refresh every 15 seconds
                connectedStudentsInterval = setInterval(loadConnectedStudents, 15000);
            } else if (sectionName === 'pals-students') {
                // Auto-refresh students list every 20 seconds
                studentsInterval = setInterval(refreshStudentsList, 20000);
            } else if (sectionName === 'pals-declined') {
                loadDeclinedStudents();
                // Auto-refresh every 15 seconds
                declinedStudentsInterval = setInterval(loadDeclinedStudents, 15000);
            }
        };

        // Function to refresh students list
        function refreshStudentsList() {
            // Show loading indicator
            showRefreshIndicator();
            
            fetch('{{ route("tutor.students-data") }}')
                .then(response => response.json())
                .then(data => {
                    updateStudentsList(data.students);
                    updateStudentsCount(data.count);
                    hideRefreshIndicator();
                })
                .catch(error => {
                    console.error('Error refreshing students list:', error);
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

        function updateStudentsList(students) {
            const container = document.querySelector('#pals-students-content .row.g-3');
            const noStudentsElement = document.getElementById('noSearchResults');
            
            if (!container) return;
            
            if (students.length === 0) {
                container.innerHTML = '';
                if (noStudentsElement) {
                    noStudentsElement.style.display = 'block';
                }
                return;
            }
            
            if (noStudentsElement) {
                noStudentsElement.style.display = 'none';
            }
            
            container.innerHTML = students.map(student => `
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card border-0 shadow-sm h-100" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person text-dark fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${student.first_name} ${student.last_name}</h6>
                                    <p class="text-muted small mb-2">Student</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">Available</span>
                                        <small class="text-muted">${student.email}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <form class="connect-form" data-student-id="${student.id}">
                                    <input type="hidden" name="student_id" value="${student.id}">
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

        function updateStudentsCount(count) {
            const countElement = document.querySelector('#studentCount');
            if (countElement) {
                countElement.textContent = `${count} student${count !== 1 ? 's' : ''}`;
            }
        }

        // Load connected students when Connected Students tab is clicked
        function loadConnectedStudents() {
            fetch('{{ route("tutor.connected-students") }}')
                .then(response => response.json())
                .then(data => {
                    displayConnectedStudents(data.connected_students);
                    updateConnectedStudentsCount(data.total_count);
                })
                .catch(error => {
                    console.error('Error loading connected students:', error);
                });
        }

        function displayConnectedStudents(students) {
            const container = document.getElementById('connectedStudentsContainer');
            const countElement = document.getElementById('connectedStudentsCount');
            const noStudentsElement = document.getElementById('noConnectedStudents');
            
            if (students.length === 0) {
                container.innerHTML = '';
                noStudentsElement.style.display = 'block';
                return;
            }
            
            noStudentsElement.style.display = 'none';
            container.innerHTML = students.map(student => `
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-check text-success fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${student.first_name} ${student.last_name}</h6>
                                    <p class="text-muted small mb-2">Connected Student</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-success bg-opacity-10 text-success me-2 mb-1" style="font-size: 0.75rem;">Connected</span>
                                        <small class="text-muted">${student.email}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-secondary btn-sm" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-chat me-2"></i>Message
                                </button>
                                <a href="/tutor/profile/view/${student.id}" class="btn btn-dark btn-sm" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-person me-2"></i>View Profile
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function updateConnectedStudentsCount(count) {
            const countElement = document.getElementById('connectedStudentsCount');
            if (countElement) {
                countElement.textContent = `${count} student${count !== 1 ? 's' : ''}`;
            }
        }

        // Load declined students when Declined tab is clicked
        function loadDeclinedStudents() {
            fetch('{{ route("tutor.declined-students") }}')
                .then(response => response.json())
                .then(data => {
                    displayDeclinedStudents(data.declined_students);
                    updateDeclinedStudentsCount(data.total_count);
                })
                .catch(error => {
                    console.error('Error loading declined students:', error);
                });
        }

        function displayDeclinedStudents(students) {
            const container = document.getElementById('declinedStudentsContainer');
            const countElement = document.getElementById('declinedStudentsCount');
            const noStudentsElement = document.getElementById('noDeclinedStudents');
            
            if (students.length === 0) {
                container.innerHTML = '';
                noStudentsElement.style.display = 'block';
                return;
            }
            
            noStudentsElement.style.display = 'none';
            container.innerHTML = students.map(student => `
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100" style="transition: all 0.3s ease; border-radius: 12px;">
                        <div class="card-body p-3 p-md-4">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-danger bg-opacity-10 rounded-circle p-3 me-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-x-circle text-danger fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold text-dark mb-1">${student.first_name} ${student.last_name}</h6>
                                    <p class="text-muted small mb-2">Declined Student</p>
                                    <div class="d-flex align-items-center flex-wrap">
                                        <span class="badge bg-danger bg-opacity-10 text-danger me-2 mb-1" style="font-size: 0.75rem;">Declined</span>
                                        <small class="text-muted">${student.email}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-secondary btn-sm accept-declined-student" data-student-id="${student.id}" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-check me-2"></i>Accept
                                </button>
                                <button class="btn btn-dark btn-sm delete-declined-student" data-student-id="${student.id}" style="font-weight: 500; border-radius: 8px;">
                                    <i class="bi bi-trash me-2"></i>Delete
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
            
            // Add event listeners for accept/delete buttons
            container.querySelectorAll('.accept-declined-student').forEach(button => {
                button.addEventListener('click', function() {
                    const studentId = this.dataset.studentId;
                    acceptDeclinedStudent(studentId);
                });
            });
            
            container.querySelectorAll('.delete-declined-student').forEach(button => {
                button.addEventListener('click', function() {
                    const studentId = this.dataset.studentId;
                    deleteDeclinedStudent(studentId);
                });
            });
        }

        function updateDeclinedStudentsCount(count) {
            const countElement = document.getElementById('declinedStudentsCount');
            if (countElement) {
                countElement.textContent = `${count} student${count !== 1 ? 's' : ''}`;
            }
        }

        function acceptDeclinedStudent(studentId) {
            fetch(`/tutor/declined-students/${studentId}/accept`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Reload declined students
                    loadDeclinedStudents();
                    // Also reload connected students to show the newly accepted student
                    loadConnectedStudents();
                    // Show success modal
                    const studentName = data.data?.student_name || 'the student';
                    showSuccessModal('Student accepted successfully!', `You have accepted ${studentName} and they are now connected.`);
                } else {
                    showErrorModal('Error', data.error || 'Failed to accept student.');
                }
            })
            .catch(error => {
                console.error('Error accepting declined student:', error);
                showErrorModal('Error', 'Failed to accept student. Please try again.');
            });
        }

        function deleteDeclinedStudent(studentId) {
            // Store the student ID for the confirmation modal
            window.pendingDeleteStudentId = studentId;
            
            // Show confirmation modal
            const modal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
            modal.show();
        }

        // Handle confirm delete button click
        document.addEventListener('DOMContentLoaded', function() {
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            if (confirmDeleteBtn) {
                confirmDeleteBtn.addEventListener('click', function() {
                    const studentId = window.pendingDeleteStudentId;
                    if (studentId) {
                        // Close confirmation modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('deleteConfirmationModal'));
                        modal.hide();
                        
                        // Perform delete
                        fetch(`/tutor/declined-students/${studentId}/delete`, {
                            method: 'DELETE',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Reload declined students
                                loadDeclinedStudents();
                                // Show success modal
                                const studentName = data.data?.student_name || 'the student';
                                showSuccessModal('Student deleted successfully!', `${studentName} has been permanently removed from your declined list.`);
                            } else {
                                showErrorModal('Error', data.error || 'Failed to delete student.');
                            }
                        })
                        .catch(error => {
                            console.error('Error deleting declined student:', error);
                            showErrorModal('Error', 'Failed to delete student. Please try again.');
                        });
                        
                        // Clear pending delete ID
                        window.pendingDeleteStudentId = null;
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
                    <h5 class="fw-bold text-dark mb-3" id="acceptSuccessTitle">Student Accepted!</h5>
                    <p class="text-muted mb-4" id="acceptSuccessMessage">The student has been successfully accepted and moved to your connected students list.</p>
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
                    <p class="text-muted mb-4" id="deleteConfirmationMessage">Are you sure you want to permanently delete this declined student? This action cannot be undone.</p>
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
                    <h5 class="fw-bold text-dark mb-3" id="deleteSuccessTitle">Student Deleted!</h5>
                    <p class="text-muted mb-4" id="deleteSuccessMessage">The student has been successfully removed from your declined students list.</p>
                    <button type="button" class="btn btn-dark px-4" data-bs-dismiss="modal" style="border-radius: 8px; font-weight: 500;">Got it!</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
