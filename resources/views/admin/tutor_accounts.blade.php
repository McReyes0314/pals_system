<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Tutor Accounts - PALS Admin</title>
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
                <!-- Tutor Accounts Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="bi bi-mortarboard me-2"></i>Tutor Accounts
                            </h4>
                            <span class="badge bg-primary">{{ count($tutorsWithDetails ?? []) }} tutors</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <!-- Search Bar -->
                        <div class="p-3 border-bottom">
                            <form action="{{ url('admin/tutor_accounts') }}" method="GET">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" name="tutor_search" value="{{ $tutorSearch ?? '' }}" 
                                           placeholder="Search tutors (name or email)" 
                                           class="form-control">
                                </div>
                            </form>
                        </div>

                        <!-- Tutors List -->
                        <div class="admin-wrapper" style="overflow-x: auto;">
                            <!-- Header Row -->
                            <div class="admin-acc-header-row">
                                <div class="col col-num">ID</div>
                                <div class="col col-username">Email</div>
                                <div class="col col-name">Name</div>
                                <div class="col col-status">Status</div>
                                <div class="col col-role">Passed Subjects</div>
                                <div class="col col-verified">Verified</div>
                                <div class="col col-actions">Actions</div>
                            </div>

                            <!-- Tutor Rows -->
                            @forelse($tutorsWithDetails ?? [] as $tutor)
                                <div class="admin-acc-row">
                                    <div class="col col-num">{{ $tutor->id }}</div>
                                    <div class="col col-username">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-envelope me-2 text-muted"></i>
                                            {{ $tutor->email }}
                                        </div>
                                    </div>
                                    <div class="col col-name">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person me-2 text-muted"></i>
                                            {{ $tutor->first_name }} {{ $tutor->last_name }}
                                        </div>
                                    </div>
                                    <div class="col col-status">
                                        <span class="badge {{ $tutor->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $tutor->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <div class="col col-role">
                                        @if($tutor->passed_subjects && $tutor->passed_subjects->count() > 0)
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($tutor->passed_subjects as $subject)
                                                    <span class="badge bg-info">{{ $subject->name }}</span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted">No subjects passed</span>
                                        @endif
                                    </div>
                                    <div class="col col-verified">
                                        @if($tutor->student && $tutor->student->is_verified)
                                            <span class="badge bg-success">Verified</span>
                                        @else
                                            <span class="badge bg-warning">Not Verified</span>
                                        @endif
                                    </div>
                                    <div class="col col-actions">
                                        <div class="admin-actions d-flex align-items-center">
                                            @if(auth('user')->check() && in_array(auth('user')->user()->role_id, [1, 2]))
                                                <!-- Edit Button -->
                                                <button type="button" class="btn btn-outline-primary" 
                                                        data-edit-tutor-id="{{ $tutor->id }}" 
                                                        data-edit-first-name="{{ $tutor->first_name }}" 
                                                        data-edit-last-name="{{ $tutor->last_name }}" 
                                                        data-edit-email="{{ $tutor->email }}"
                                                        onclick="openEditTutorModal(this, event)"
                                                        title="Edit Tutor">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                
                                                <!-- Activate/Deactivate Button -->
                                                <form action="{{ url('admin/tutor_accounts/activate') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="tutor_id" value="{{ $tutor->id }}">
                                                    <button type="submit" class="btn {{ $tutor->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                            title="{{ $tutor->is_active ? 'Deactivate' : 'Activate' }} Tutor">
                                                        <i class="bi bi-{{ $tutor->is_active ? 'pause' : 'play' }}"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted">No actions available</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-mortarboard fs-1 d-block mb-2"></i>
                                        No tutors found
                                    </div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Edit Tutor Modal -->
    <div class="modal fade" id="editTutorModal" tabindex="-1" aria-labelledby="editTutorModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editTutorModalLabel">Edit Tutor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ url('admin/tutor_accounts/edit') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="tutor_id" id="edit_tutor_id">
                        
                        <div class="mb-3">
                            <label for="edit_first_name" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="edit_first_name" 
                                   name="first_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_last_name" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="edit_last_name" 
                                   name="last_name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" 
                                   name="email" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    <div id="success-message" style="display: none;">{{ session('success') }}</div>
    <div id="error-message" style="display: none;">{{ session('error') }}</div>

    <!-- Modals -->
    @include('admin.partials.modals')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
