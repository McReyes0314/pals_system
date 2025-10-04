<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>System Logs - PALS Admin</title>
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
                <!-- System Logs Section -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">
                                <i class="bi bi-file-text me-2"></i>System Logs
                            </h4>
                            <span class="badge bg-primary">{{ count($logs ?? []) }} entries</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <!-- Filter Bar -->
                        <div class="p-3 border-bottom">
                            <form action="{{ url('admin/logs') }}" method="GET">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="admin_id" class="form-label">Filter by Admin</label>
                                        <select name="admin_id" id="admin_id" class="form-select" onchange="this.form.submit()">
                                            <option value="">All Admins</option>
                                            @isset($adminsWithLogs)
                                                @foreach ($adminsWithLogs as $admin)
                                                    <option value="{{ $admin->id }}" {{ (isset($selectedAdminId) && (string)$selectedAdminId === (string)$admin->id) ? 'selected' : '' }}>
                                                        {{ $admin->first_name }} {{ $admin->last_name }} ({{ $admin->email }})
                                                    </option>
                                                @endforeach
                                            @endisset
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Quick Actions</label>
                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-outline-secondary btn-sm">
                                                <i class="bi bi-download me-1"></i> Export
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash me-1"></i> Clear Old
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Logs Table -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="20%">Time</th>
                                        <th width="50%">Action</th>
                                        <th width="30%">User</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($logs ?? [] as $log)
                                        @php
                                            $createdAt = $log && $log->created_at ? $log->created_at->format('Y-m-d H:i') : '';
                                            $action = $log->action ?? '';
                                            $userObj = $log->user ?? null;
                                            $fullName = trim(($userObj->first_name ?? '') . ' ' . ($userObj->last_name ?? ''));
                                            if ($fullName === '') { $fullName = 'Unknown'; }
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-clock me-2 text-muted"></i>
                                                    <small class="text-muted">{{ $createdAt }}</small>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-activity me-2 text-primary"></i>
                                                    <span>{{ $action }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-person me-2 text-muted"></i>
                                                    <span>{{ $fullName }}</span>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="bi bi-file-text fs-1 d-block mb-3"></i>
                                                    <h5>No Logs Found</h5>
                                                    <p class="mb-0">No system logs available at the moment.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    
    @include('admin.partials.modals')

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
      crossorigin="anonymous"></script>
    <script src="{{asset('js/admin.js')}}"></script>
</body>
</html>
