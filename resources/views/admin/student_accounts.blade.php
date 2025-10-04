<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Student Accounts - PALS Admin</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"/>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
    />
    <link rel="icon" href="{{ asset('assets/pals-logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="dashboard-wrapper d-flex">
        @include('admin.partials.sidebar')

        <!-- Main content -->
        <main class="main flex-grow-1">
            @include('admin.partials.topbar')
            
            <div class="container-xxl py-3">
                <!-- Student Accounts Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="bi bi-person-check me-2"></i>Student Accounts
                            </h4>
                            <span class="badge bg-primary">{{ count($students ?? []) }} students</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <!-- Search Bar -->
                        <div class="p-3 border-bottom">
                            <form action="{{ url('admin/student_accounts') }}" method="GET">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" name="student_search" value="{{ $studentSearch ?? '' }}" 
                                           placeholder="Search students (name or email)" 
                                           class="form-control">
                                </div>
                            </form>
                        </div>

                        <!-- Students List -->
                        <div class="admin-wrapper" style="overflow-x: auto;">
                            <!-- Header Row -->
                            <div class="admin-acc-header-row">
                                <div class="col col-num">User ID</div>
                                <div class="col col-student-id">Student ID</div>
                                <div class="col col-username">Email</div>
                                <div class="col col-name">Name</div>
                                <div class="col col-status">Status</div>
                                <div class="col col-role">Role</div>
                                <div class="col col-actions">Actions</div>
                            </div>

                            <!-- Student Rows -->
                            @forelse(($students ?? []) as $student)
                                <div class="admin-acc-row">
                                    <div class="col col-num">{{ $student->id }}</div>
                                    <div class="col col-student-id">
                                        <div class="d-flex align-items-center justify-content-center">
                                            @if($student->student && $student->student->id_file)
                                                <button type="button" class="btn btn-outline-primary btn-sm student-id-btn" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#idPhotoModal"
                                                        data-student-id="{{ $student->student->id }}"
                                                        data-student-name="{{ $student->first_name }} {{ $student->last_name }}"
                                                        data-id-file="{{ $student->student->id_file }}"
                                                        onclick="showIdPhoto(this)"
                                                        title="Click to view ID photo - Student ID: {{ $student->student->id }}">
                                                    <i class="bi bi-person-badge"></i>
                                                </button>
                                            @else
                                                <span class="text-muted">{{ $student->student ? $student->student->id : 'N/A' }}</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col col-username">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-envelope me-2 text-muted"></i>
                                            {{ $student->email }}
                                        </div>
                                    </div>
                                    <div class="col col-name">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person me-2 text-muted"></i>
                                            {{ $student->first_name }} {{ $student->last_name }}
                                        </div>
                                    </div>
                                    <div class="col col-status">
                                        <span class="badge {{ $student->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $student->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <div class="col col-role">
                                        @if($student->role)
                                            <span class="badge bg-info">{{ $student->role->role_name }}</span>
                                        @else
                                            <span class="badge bg-warning">
                                                @if($student->role_id == 3)
                                                    Student
                                                @else
                                                    Unknown
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col col-actions">
                                        <div class="admin-actions d-flex align-items-center">
                                            @if(auth('user')->check() && in_array(auth('user')->user()->role_id, [1, 2]))
                                                <button type="button" class="btn btn-outline-primary" 
                                                        data-edit-student-id="{{ $student->id }}" 
                                                        data-edit-first-name="{{ $student->first_name }}" 
                                                        data-edit-last-name="{{ $student->last_name }}" 
                                                        data-edit-email="{{ $student->email }}"
                                                        onclick="openEditStudentModal(this, event)"
                                                        title="Edit Student">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ url('admin/student_accounts/activate') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="student_id" value="{{ $student->id }}">
                                                    <button type="submit" class="btn {{ $student->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                            title="{{ $student->is_active ? 'Deactivate' : 'Activate' }} Student">
                                                        <i class="bi bi-{{ $student->is_active ? 'pause' : 'play' }}"></i>
                                                    </button>
                                                </form>
                                                @if(auth('user')->check() && auth('user')->user()->role_id === 1)
                                                    <!-- Only Administrators can remove students -->
                                                    <button type="button" class="btn btn-outline-danger" 
                                                            data-student-id="{{ $student->id }}" 
                                                            data-student-name="{{ $student->first_name }} {{ $student->last_name }}"
                                                            onclick="openRemoveStudentModal(this, event)"
                                                            title="Remove Student">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @else
                                                    <!-- Regular Admins cannot remove students -->
                                                    <button type="button" class="btn btn-outline-secondary" 
                                                            disabled
                                                            title="Remove Student (Administrator only)">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            @else
                                                <span class="text-muted">No actions available</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        No students found.
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    <!-- Hidden elements for session messages -->
    @if(session('success'))
        <div id="success-message" style="display: none;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div id="error-message" style="display: none;">{{ session('error') }}</div>
    @endif

    <!-- Modals -->
    @include('admin.partials.modals')

    <!-- ID Photo Modal -->
    <div class="modal fade" id="idPhotoModal" tabindex="-1" aria-labelledby="idPhotoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="idPhotoModalLabel">
                        <i class="bi bi-person-badge me-2"></i>
                        Student ID Photo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3">
                        <h6 class="text-muted" id="studentInfo">Student: <span id="studentName" class="fw-bold"></span></h6>
                        <p class="text-muted mb-0">Student ID: <span id="studentIdNumber" class="fw-bold text-primary"></span></p>
                    </div>
                    <div class="id-photo-container">
                        <img id="idPhotoImage" src="" alt="Student ID Photo" class="img-fluid rounded" style="max-height: 500px; max-width: 100%;">
                    </div>
                    <div class="mt-3">
                        <small class="text-muted">
                            <i class="bi bi-info-circle me-1"></i>
                            Click outside the image or press ESC to close
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Close
                    </button>
                    <a id="downloadIdPhoto" href="" class="btn btn-primary" download>
                        <i class="bi bi-download me-1"></i>Download
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"></script>
    <script src="{{asset('js/admin.js')}}"></script>
    
    <script>
        function showIdPhoto(button) {
            const studentId = button.getAttribute('data-student-id');
            const studentName = button.getAttribute('data-student-name');
            const idFile = button.getAttribute('data-id-file');
            
            // Update modal content
            document.getElementById('studentName').textContent = studentName;
            document.getElementById('studentIdNumber').textContent = studentId;
            
            // Set image source
            const imageSrc = "{{ asset('storage/') }}/" + idFile;
            document.getElementById('idPhotoImage').src = imageSrc;
            
            // Set download link
            document.getElementById('downloadIdPhoto').href = imageSrc;
            document.getElementById('downloadIdPhoto').download = `student_${studentId}_id_photo.jpg`;
            
            // Show loading state
            document.getElementById('idPhotoImage').style.display = 'none';
            document.querySelector('.id-photo-container').innerHTML = `
                <div class="d-flex justify-content-center align-items-center" style="height: 300px;">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `;
            
            // Load image
            const img = new Image();
            img.onload = function() {
                document.querySelector('.id-photo-container').innerHTML = `
                    <img id="idPhotoImage" src="${imageSrc}" alt="Student ID Photo" class="img-fluid rounded shadow" style="max-height: 500px; max-width: 100%;">
                `;
            };
            img.onerror = function() {
                document.querySelector('.id-photo-container').innerHTML = `
                    <div class="alert alert-warning d-flex align-items-center" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <div>ID photo not found or failed to load</div>
                    </div>
                `;
            };
            img.src = imageSrc;
        }
    </script>
</body>
</html>
