<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Accounts - PALS Admin</title>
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
                <!-- Admin Accounts Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="bi bi-people me-2"></i>Admin Accounts
                            </h4>
                            @if(auth('user')->check() && auth('user')->user()->role_id === 1)
                                <button class="btn btn-primary" onclick="openModal('addAdminModal')">
                                    <i class="bi bi-person-plus me-1"></i> Add Admin
                                </button>
                            @endif
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <!-- Search Bar -->
                        <div class="p-3 border-bottom">
                            <form action="{{ url('admin/admin_accounts') }}" method="GET">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text" name="admin_search" value="{{ $adminSearch ?? '' }}" 
                                           placeholder="Search admin (name or email)" 
                                           class="form-control">
                                </div>
                            </form>
                        </div>

                        <!-- Admin List -->
                        <div class="admin-wrapper" style="overflow-x: auto;">
                            <!-- Header Row -->
                            <div class="admin-acc-header-row">
                                <div class="col col-num">ID</div>
                                <div class="col col-username">Email</div>
                                <div class="col col-name">Name</div>
                                <div class="col col-status">Status</div>
                                <div class="col col-role">Role</div>
                                <div class="col col-actions">Actions</div>
                            </div>

                            <!-- Admin Rows -->
                            @forelse(($admins ?? []) as $admin)
                                @if($admin->role_id == 2)
                                <div class="admin-acc-row">
                                    <div class="col col-num">{{ $admin->id }}</div>
                                    <div class="col col-username">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-envelope me-2 text-muted"></i>
                                            {{ $admin->email }}
                                        </div>
                                    </div>
                                    <div class="col col-name">
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-person me-2 text-muted"></i>
                                            {{ $admin->first_name }} {{ $admin->last_name }}
                                        </div>
                                    </div>
                                    <div class="col col-status">
                                        <span class="badge {{ $admin->is_active ? 'bg-success' : 'bg-secondary' }}">
                                            {{ $admin->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>

                                    <div class="col col-role">
                                        @if($admin->role)
                                            <span class="badge bg-info">{{ $admin->role->role_name }}</span>
                                        @else
                                            <span class="badge bg-warning">
                                                @if($admin->role_id == 1)
                                                    Administrator
                                                @elseif($admin->role_id == 2)
                                                    Admin
                                                @else
                                                    Unknown
                                                @endif
                                            </span>
                                        @endif
                                    </div>
                                    <div class="col col-actions">
                                        <div class="admin-actions d-flex align-items-center">
                                            @if(auth('user')->check() && auth('user')->user()->role_id === 1)
                                                <button type="button" class="btn btn-outline-primary" 
                                                        data-edit-admin-id="{{ $admin->id }}" 
                                                        data-edit-first-name="{{ $admin->first_name }}" 
                                                        data-edit-last-name="{{ $admin->last_name }}" 
                                                        data-edit-email="{{ $admin->email }}"
                                                        onclick="openEditModal(this, event)"
                                                        title="Edit Admin">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ url('admin/admin_accounts/activate') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="admin_id" value="{{ $admin->id }}">
                                                    <button type="submit" class="btn {{ $admin->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                            title="{{ $admin->is_active ? 'Deactivate' : 'Activate' }} Admin">
                                                        <i class="bi bi-{{ $admin->is_active ? 'pause' : 'play' }}"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-outline-danger" 
                                                        data-admin-id="{{ $admin->id }}" 
                                                        data-admin-name="{{ $admin->first_name }} {{ $admin->last_name }}"
                                                        onclick="openRemoveModal(this, event)"
                                                        title="Remove Admin">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @elseif(auth('user')->check() && auth('user')->user()->role_id === 2)
                                                <!-- Regular Admin can only edit and activate/deactivate, but NOT remove -->
                                                <button type="button" class="btn btn-outline-primary" 
                                                        data-edit-admin-id="{{ $admin->id }}" 
                                                        data-edit-first-name="{{ $admin->first_name }}" 
                                                        data-edit-last-name="{{ $admin->last_name }}" 
                                                        data-edit-email="{{ $admin->email }}"
                                                        onclick="openEditModal(this, event)"
                                                        title="Edit Admin">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ url('admin/admin_accounts/activate') }}" method="POST">
                                                    @csrf
                                                    <input type="hidden" name="admin_id" value="{{ $admin->id }}">
                                                    <button type="submit" class="btn {{ $admin->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                                            title="{{ $admin->is_active ? 'Deactivate' : 'Activate' }} Admin">
                                                        <i class="bi bi-{{ $admin->is_active ? 'pause' : 'play' }}"></i>
                                                    </button>
                                                </form>
                                                <button type="button" class="btn btn-outline-secondary" 
                                                        disabled
                                                        title="Remove Admin (Administrator only)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            @else
                                                <span class="text-muted">No actions available</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                            @empty
                                <div class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        No admins found.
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

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"></script>
    <script src="{{asset('js/admin.js')}}"></script>
</body>
</html>
