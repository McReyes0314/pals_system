<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>PALS Admin Dashboard</title>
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
                <!-- Dashboard Overview Section -->
                <div class="row g-4 mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                        <i class="bi bi-speedometer2 text-primary fs-4"></i>
                                    </div>
                                    <div>
                                        <h1 class="h3 mb-1">Welcome back, Admin!</h1>
                                        <p class="text-muted mb-0">Manage your PALS system efficiently</p>
                                    </div>
                                </div>
                                <p class="mb-0">Use the navigation menu to manage admin accounts, student accounts, and view system logs. All administrative functions are available through the sidebar.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats Cards -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-info bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-people text-info fs-4"></i>
                                </div>
                                <h5 class="card-title">Total Admins</h5>
                                <h3 class="text-info">{{ count($admins ?? []) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-success bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-person-check text-success fs-4"></i>
                                </div>
                                <h5 class="card-title">Active Admins</h5>
                                <h3 class="text-success">{{ collect($admins ?? [])->where('is_active', true)->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-file-text text-warning fs-4"></i>
                                </div>
                                <h5 class="card-title">Total Logs</h5>
                                <h3 class="text-warning">{{ count($logs ?? []) }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center">
                                <div class="bg-danger bg-opacity-10 rounded-circle p-3 mx-auto mb-3" style="width: 60px; height: 60px;">
                                    <i class="bi bi-shield-check text-danger fs-4"></i>
                                </div>
                                <h5 class="card-title">System Status</h5>
                                <h6 class="text-success">Operational</h6>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-people me-2"></i>Account Management
                                </h5>
                                <p class="card-text">Manage admin and student accounts, view user details, and control access permissions.</p>
                                <a href="{{ url('admin/admin_accounts') }}" class="btn btn-primary">
                                    <i class="bi bi-people me-1"></i>Admin Accounts
                                </a>
                                <a href="{{ url('admin/student_accounts') }}" class="btn btn-primary">
                                    <i class="bi bi-person-plus me-1"></i>Student Accounts
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="bi bi-file-text me-2"></i>System Logs
                                </h5>
                                <p class="card-text">View system activity logs, track user actions, and monitor system performance.</p>
                                <a href="{{ url('admin/logs') }}" class="btn btn-primary">
                                    <i class="bi bi-arrow-right me-1"></i>View Logs
                                </a>
                            </div>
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