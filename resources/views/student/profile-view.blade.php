<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $user->first_name }} {{ $user->last_name }} - Profile - PALS</title>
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
                    <a href="{{ url('student/community') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Back to Community
                    </a>
                </div>
                <div class="d-flex align-items-center gap-2">
                    @include('student.partials.notification-dropdown')
                    @include('student.partials.profile-dropdown')
                </div>
            </div>

            <div class="container-xxl py-4">
                <!-- Profile Header -->
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="row align-items-center">
                                    <div class="col-md-3 text-center mb-3 mb-md-0">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-4 d-inline-block" style="width: 100px; height: 100px; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-person text-primary" style="font-size: 3rem;"></i>
                                        </div>
                                    </div>
                                    <div class="col-md-9">
                                        <h2 class="fw-bold text-dark mb-2">{{ $user->first_name }} {{ $user->last_name }}</h2>
                                        <p class="text-muted mb-2">
                                            <i class="bi bi-envelope me-2"></i>{{ $user->email }}
                                        </p>
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            @if($isTutor)
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                                    <i class="bi bi-mortarboard me-1"></i>Tutor
                                                </span>
                                            @else
                                                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                                    <i class="bi bi-person me-1"></i>Student
                                                </span>
                                            @endif
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2">
                                                <i class="bi bi-calendar me-1"></i>Member since {{ \Carbon\Carbon::parse($user->created_at)->format('M Y') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Content -->
                <div class="row">
                    @if($isTutor && $user->student && $user->student->tutor && $user->student->tutor->subjects->count() > 0)
                        <!-- Tutor Subjects -->
                        <div class="col-12 mb-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-book me-2"></i>Teaching Subjects
                                    </h5>
                                </div>
                                <div class="card-body">
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($user->student->tutor->subjects as $subject)
                                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                                {{ $subject->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(!$isTutor && $user->student && $user->student->learning_preferences)
                        <!-- Student Learning Preferences -->
                        <div class="col-12 mb-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h5 class="mb-0">
                                        <i class="bi bi-heart me-2"></i>Learning Preferences
                                    </h5>
                                </div>
                                <div class="card-body">
                                    @php
                                        $preferences = json_decode($user->student->learning_preferences, true);
                                    @endphp
                                    @if($preferences && is_array($preferences))
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach($preferences as $preferenceId)
                                                @php
                                                    $subject = \App\Models\Subject::find($preferenceId);
                                                @endphp
                                                @if($subject)
                                                    <span class="badge bg-info bg-opacity-10 text-info px-3 py-2">
                                                        {{ $subject->name }}
                                                    </span>
                                                @endif
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">No learning preferences specified</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Contact Information -->
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="bi bi-info-circle me-2"></i>Contact Information
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <strong>Email:</strong>
                                        <p class="text-muted mb-0">{{ $user->email }}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <strong>Full Name:</strong>
                                        <p class="text-muted mb-0">{{ $user->first_name }} {{ $user->last_name }}</p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <strong>Account Type:</strong>
                                        <p class="text-muted mb-0">
                                            @if($isTutor)
                                                Tutor
                                            @else
                                                Student
                                            @endif
                                        </p>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <strong>Member Since:</strong>
                                        <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($user->created_at)->format('F d, Y') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>

    @include('student.partials.tutor-verification-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
