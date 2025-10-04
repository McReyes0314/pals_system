<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TutorController;

// landing page
Route::get('/', function () {
    // Reset any lingering subject selections on first load
    session()->forget(['topic', 'subject_id']);
    return view('index');
});


// authentication routes
Route::prefix('auth')->group(function () {
    // registration endpoints
    Route::get('register-form', [AuthController::class, 'showRegistrationForm']);
    Route::post('student/register/submit-initial', [StudentController::class, 'storeInitial']);
    Route::post('student/register/verify-otp', [StudentController::class, 'verifyOtp']);
    Route::post('student/register/resend-otp', [StudentController::class, 'resendOtp']);

    // login endpoints
    Route::get('login-form', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);

    // forgot password endpoints
    Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm']);
    Route::post('forgot-password/send-code', [AuthController::class, 'sentResetCode']);
    Route::post('forgot-password/resend-code', [AuthController::class, 'resendCode']);
    Route::post('forgot-password/verify-code', [AuthController::class, 'verifyResetCode']);
    Route::post('forgot-password/reset-password', [AuthController::class, 'resetPassword']);
    
    // Debug route for OTP verification
    Route::get('debug-otp', function() {
        return response()->json([
            'storedOtp' => session('pwd_otp'),
            'email' => session('resetEmail'),
            'otpCreatedAt' => session('otp_created_at'),
            'otpVerified' => session('otp_verified'),
            'session_id' => session()->getId(),
            'all_session_data' => session()->all(),
            'current_time' => now()->toDateTimeString(),
            'otp_age_minutes' => session('otp_created_at') ? now()->diffInMinutes(session('otp_created_at')) : null
        ]);
    });

    //logout endpoint
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Debug route to check current user session (no authentication required)
Route::get('debug-session', function() {
    $user = Auth::guard('user')->user();
    $sessionData = [
        'user_id' => $user ? $user->id : null,
        'user_email' => $user ? $user->email : null,
        'session_user_id' => session('current_user_id'),
        'session_tutor_id' => session('current_tutor_id'),
        'session_id' => session()->getId(),
        'all_session_data' => session()->all()
    ];
    
    return response()->json($sessionData);
});

// Debug route to check tutor availabilities for current user
Route::get('debug-tutor-availabilities', function() {
    $user = Auth::guard('user')->user();
    if (!$user) {
        return response()->json(['error' => 'Not authenticated']);
    }
    
    $student = DB::table('students')->where('user_id', $user->id)->first();
    if (!$student) {
        return response()->json(['error' => 'Student not found', 'user_id' => $user->id]);
    }
    
    $tutor = DB::table('tutors')->where('student_id', $student->id)->first();
    if (!$tutor) {
        return response()->json(['error' => 'Tutor not found', 'student_id' => $student->id]);
    }
    
    $availabilities = DB::table('tutor_availabilities')
        ->where('tutor_id', $tutor->id)
        ->get();
    
    return response()->json([
        'user_id' => $user->id,
        'student_id' => $student->id,
        'tutor_id' => $tutor->id,
        'availabilities_count' => $availabilities->count(),
        'availabilities' => $availabilities
    ]);
});

// Debug route to check reschedule requests
Route::get('debug-reschedule-requests', function() {
    $user = Auth::guard('user')->user();
    if (!$user) {
        return response()->json(['error' => 'Not authenticated']);
    }
    
    $student = DB::table('students')->where('user_id', $user->id)->first();
    if (!$student) {
        return response()->json(['error' => 'Student not found', 'user_id' => $user->id]);
    }
    
    $tutor = DB::table('tutors')->where('student_id', $student->id)->first();
    if (!$tutor) {
        return response()->json(['error' => 'Tutor not found', 'student_id' => $student->id]);
    }
    
    // Get reschedule requests
    $rescheduleRequests = DB::table('tutor_availabilities')
        ->leftJoin('sessions_schedules', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
        ->leftJoin('students', 'students.id', '=', 'sessions_schedules.student_id')
        ->leftJoin('users', 'users.id', '=', 'students.user_id')
        ->where('tutor_availabilities.tutor_id', $tutor->id)
        ->where('tutor_availabilities.status', 0)
        ->where('sessions_schedules.status', 3)
        ->select(
            'tutor_availabilities.*',
            'sessions_schedules.*',
            'users.first_name',
            'users.last_name'
        )
        ->get();
    
    return response()->json([
        'tutor_id' => $tutor->id,
        'reschedule_requests_count' => $rescheduleRequests->count(),
        'reschedule_requests' => $rescheduleRequests
    ]);
});

// Debug route to test conflict validation
Route::get('debug-conflict-check', function() {
    $user = Auth::guard('user')->user();
    if (!$user) {
        return response()->json(['error' => 'Not authenticated']);
    }
    
    $student = DB::table('students')->where('user_id', $user->id)->first();
    if (!$student) {
        return response()->json(['error' => 'Student not found', 'user_id' => $user->id]);
    }
    
    $tutor = DB::table('tutors')->where('student_id', $student->id)->first();
    if (!$tutor) {
        return response()->json(['error' => 'Tutor not found', 'student_id' => $student->id]);
    }
    
    $date = request('date', now()->format('Y-m-d'));
    $startTime = request('start_time', '09:00');
    $endTime = request('end_time', '10:00');
    
    // Check for conflicts
    $conflictExists = DB::table('tutor_availabilities')
        ->where('tutor_id', $tutor->id)
        ->where('date', $date)
        ->where('status', '!=', 0) // Not cancelled
        ->where(function($query) use ($startTime, $endTime) {
            $query->where(function($timeQuery) use ($startTime, $endTime) {
                $timeQuery->where('start_time', '<', $endTime)
                         ->where('end_time', '>', $startTime);
            });
        })
        ->exists();
    
    // Get all availabilities for that date for reference
    $availabilities = DB::table('tutor_availabilities')
        ->where('tutor_id', $tutor->id)
        ->where('date', $date)
        ->get();
    
    return response()->json([
        'tutor_id' => $tutor->id,
        'check_date' => $date,
        'check_start_time' => $startTime,
        'check_end_time' => $endTime,
        'conflict_exists' => $conflictExists,
        'existing_availabilities' => $availabilities
    ]);
});

// Debug route to check session data for reschedule requests
Route::get('debug-session-data', function() {
    $user = Auth::guard('user')->user();
    if (!$user) {
        return response()->json(['error' => 'Not authenticated']);
    }
    
    $student = DB::table('students')->where('user_id', $user->id)->first();
    if (!$student) {
        return response()->json(['error' => 'Student not found', 'user_id' => $user->id]);
    }
    
    $tutor = DB::table('tutors')->where('student_id', $student->id)->first();
    if (!$tutor) {
        return response()->json(['error' => 'Tutor not found', 'student_id' => $student->id]);
    }
    
    // Get all reschedule requests
    $rescheduleRequests = DB::table('tutor_availabilities')
        ->leftJoin('sessions_schedules', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
        ->leftJoin('students', 'students.id', '=', 'sessions_schedules.student_id')
        ->leftJoin('users', 'users.id', '=', 'students.user_id')
        ->where('tutor_availabilities.tutor_id', $tutor->id)
        ->where('tutor_availabilities.status', 0)
        ->where('sessions_schedules.status', 3)
        ->select(
            'tutor_availabilities.*',
            'sessions_schedules.*',
            'users.first_name',
            'users.last_name'
        )
        ->get();
    
    // Get session data for each reschedule request
    $sessionData = [];
    foreach ($rescheduleRequests as $request) {
        $sessionKey = 'reschedule_request_' . $request->id;
        $sessionData[$sessionKey] = session($sessionKey);
    }
    
    return response()->json([
        'tutor_id' => $tutor->id,
        'reschedule_requests' => $rescheduleRequests,
        'session_data' => $sessionData,
        'all_session_keys' => array_keys(session()->all())
    ]);
});

// admin routes (authenticated)
Route::prefix('admin')->middleware(['admin.auth'])->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('admin_accounts', [AdminController::class, 'admin_accounts'])->name('admin.admin_accounts');
    Route::get('student_accounts', [AdminController::class, 'student_accounts'])->name('admin.student_accounts');
    Route::get('logs', [AdminController::class, 'logs'])->name('admin.logs');
    Route::get('profile', [AdminController::class, 'profile'])->name('admin.profile');
    Route::post('profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');
    Route::post('profile/change-password', [AdminController::class, 'changePassword'])->name('admin.profile.change-password');
    Route::post('profile/upload-photo', [AdminController::class, 'uploadPhoto'])->name('admin.profile.upload-photo');
    Route::post('profile/remove-photo', [AdminController::class, 'removePhoto'])->name('admin.profile.remove-photo');
    Route::post('notifications/mark-read', [AdminController::class, 'markNotificationsAsRead'])->name('admin.notifications.mark-read');
    Route::get('settings', [AdminController::class, 'settings'])->name('admin.settings');
    
    // Admin account management routes
    Route::post('admin_accounts/store', [AdminController::class, 'addAdmin']);
    Route::post('admin_accounts/remove', [AdminController::class, 'removeAdmin']);
    Route::post('admin_accounts/activate', [AdminController::class, 'activateAdmin']);
    Route::post('admin_accounts/edit', [AdminController::class, 'editAdmin']);
    
    // Student account management routes
    Route::post('student_accounts/activate', [AdminController::class, 'activateStudent']);
    Route::post('student_accounts/edit', [AdminController::class, 'editStudent']);
    Route::post('student_accounts/remove', [AdminController::class, 'removeStudent'])->name('admin.student_accounts.remove');
    
    // Tutor account management routes
    Route::get('tutor_accounts', [AdminController::class, 'tutor_accounts'])->name('admin.tutor_accounts');
    Route::post('tutor_accounts/activate', [AdminController::class, 'activateTutor']);
    Route::post('tutor_accounts/edit', [AdminController::class, 'editTutor']);
});

// student routes (authenticated)
Route::prefix('student')->middleware(['auth:user'])->group(function () {
    // student dashboard routes
    Route::get('dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');
    Route::get('book', [StudentController::class, 'book']);

    // student book routes
    Route::post('book/store-subject', [StudentController::class, 'storeSubject']);
    Route::post('book/search-peer', [StudentController::class, 'searchPeer']);
    Route::post('book/store-session-data', [StudentController::class, 'storeSessionData']);
    Route::get('book/test-route', function() { return response()->json(['success' => true, 'message' => 'Route is working']); });
    Route::post('book/test-json', function() { return response()->json(['success' => true, 'message' => 'JSON test working', 'room_code' => 'TEST123']); });
    Route::post('book/session', [StudentController::class, 'bookSession']);
    Route::post('book/schedule-session', [StudentController::class, 'scheduleSession']);
    
    // tutor availability booking routes
    Route::get('book', [StudentController::class, 'book'])->name('student.book');
    Route::post('book/book-session', [StudentController::class, 'bookSession'])->name('student.book-session');
    Route::get('book/my-sessions', [StudentController::class, 'getMySessions'])->name('student.my-sessions');
    
    // student my session routes
    Route::get('my-session', [StudentController::class, 'mySession'])->name('student.my-session');
    Route::post('sessions/{id}/cancel', [StudentController::class, 'cancelSession'])->name('student.cancel-session');
    Route::post('sessions/reschedule', [StudentController::class, 'rescheduleSession'])->name('student.reschedule-session');
    
    // student scheduled sessions routes
    Route::get('scheduled-sessions', [StudentController::class, 'scheduledSessions'])->name('student.scheduled-sessions');
    Route::get('scheduled-sessions/data', [StudentController::class, 'getScheduledSessions'])->name('student.get-scheduled-sessions-data');
    
    // student courses routes
    Route::get('courses', [StudentController::class, 'courses']);

    // student chatbot routes
    Route::get('chatbot', [StudentController::class, 'chatbot']);
    Route::post('chatbot/send-message', [StudentController::class, 'sendChatMessage'])->name('student.chatbot.send-message');

    // student contact routes
    Route::get('contact', [StudentController::class, 'contact']);

    // student community routes
    Route::get('community', [StudentController::class, 'community'])->name('student.community');
    Route::post('community/connect', [StudentController::class, 'connect'])->name('student.connect');
    
    // Request management routes
    Route::get('tutor-requests', [StudentController::class, 'tutorRequests'])->name('student.tutor-requests');
    Route::post('requests/{id}/accept', [StudentController::class, 'acceptRequest'])->name('student.accept-request');
    Route::post('requests/{id}/decline', [StudentController::class, 'declineRequest'])->name('student.decline-request');
    
    // Connected tutors route
    Route::get('connected-tutors', [StudentController::class, 'connectedTutors'])->name('student.connected-tutors');
    
    // Declined tutors routes
    Route::get('declined-tutors', [StudentController::class, 'declinedTutors'])->name('student.declined-tutors');
    Route::post('declined-tutors/{tutorId}/accept', [StudentController::class, 'acceptDeclinedTutor'])->name('student.declined-tutors.accept');
    Route::delete('declined-tutors/{tutorId}/delete', [StudentController::class, 'deleteDeclinedTutor'])->name('student.declined-tutors.delete');
    
    // Tutors data route for auto-refresh
    Route::get('tutors-data', [StudentController::class, 'getTutorsData'])->name('student.tutors-data');
    
    // Debug route
    Route::get('debug-friends', [StudentController::class, 'debugFriends'])->name('student.debug-friends');
    
    // Debug route for connected tutors
    Route::get('debug-connected-tutors', function() {
        $currentUserId = auth()->id();
        $acceptedConnections = App\Models\Friend::where(function($query) use ($currentUserId) {
            $query->where('request_from', $currentUserId)
                  ->orWhere('request_to', $currentUserId);
        })
        ->where('is_accepted', true)
        ->with(['requester.student.tutor', 'requested.student.tutor'])
        ->get();
        
        $connectedUsers = $acceptedConnections->map(function($connection) use ($currentUserId) {
            return $connection->request_from == $currentUserId ? $connection->requested : $connection->requester;
        })->filter(function($user) {
            return $user->is_active === true && $user->student && $user->student->tutor;
        });
        
        return response()->json([
            'current_user_id' => $currentUserId,
            'accepted_connections' => $acceptedConnections,
            'connected_tutors' => $connectedUsers,
            'total_count' => $connectedUsers->count()
        ]);
    });
    


    // student recording routes
    Route::get('recording', [StudentController::class, 'recording']);

    // student profile routes
    Route::get('profile', [StudentController::class, 'profile']);
    Route::post('profile/update', [StudentController::class, 'updateProfile']);
    
    // view other user profiles
    Route::get('profile/view/{id}', [StudentController::class, 'viewProfile'])->name('student.view-profile');
    Route::get('profile/data/{id}', [StudentController::class, 'getTutorProfileData'])->name('student.profile-data');

    // student video conference routes
    Route::get('video-conference', [StudentController::class, 'videoConference']);
    
    // student notification routes
    Route::post('notifications/{id}/mark-read', [StudentController::class, 'markNotificationAsRead']);
});

// tutor routes (authenticated)
Route::prefix('tutor')->middleware(['auth:user'])->group(function () {
    // tutor register routes
    Route::get('register', [TutorController::class, 'register']);
    Route::post('register/store-subject', [TutorController::class, 'submitSubject']);

    // tutor expertise assessment routes
    Route::get('expertise-assessment', [TutorController::class, 'expertiseAssessment'])->name('tutor.expertise-assessment');

    // tutor reset subject routes
    Route::get('reset-subject', [TutorController::class, 'resetSubject'])->name('tutor.reset-subject');

    // tutor dashboard routes
    Route::get('dashboard', [TutorController::class, 'dashboard'])->name('tutor.dashboard');

    // tutor my session routes
    Route::get('my-session', [TutorController::class, 'mySession'])->name('tutor.my-session');

    // tutor scheduler routes
    Route::get('scheduler', [TutorController::class, 'scheduler'])->name('tutor.scheduler');
    Route::get('tutor-availabilities', [TutorController::class, 'getTutorAvailabilities'])->name('tutor.availabilities');
    Route::post('scheduler/submit-schedule', [TutorController::class, 'submitSchedule'])->name('tutor.submit-schedule');
    Route::get('scheduler/available-slots', [TutorController::class, 'getAvailableTimeSlots'])->name('tutor.available-slots');
    Route::post('scheduler/check-conflicts', [TutorController::class, 'checkAvailabilityConflicts'])->name('tutor.check-conflicts');
    
       // tutor scheduled availabilities routes
       Route::get('scheduled-availabilities', [TutorController::class, 'scheduledAvailabilities'])->name('tutor.scheduled-availabilities');
       Route::get('scheduled-availabilities/data', [TutorController::class, 'getScheduledAvailabilities'])->name('tutor.get-scheduled-availabilities-data');
       Route::get('scheduled-availabilities/{id}', [TutorController::class, 'getScheduledAvailability'])->name('tutor.get-scheduled-availability');
       Route::put('scheduled-availabilities/{id}', [TutorController::class, 'updateScheduledAvailability'])->name('tutor.update-scheduled-availability');
       Route::delete('scheduled-availabilities/{id}', [TutorController::class, 'deleteScheduledAvailability'])->name('tutor.delete-scheduled-availability');
       
       // tutor reschedule routes
       Route::post('reschedule/accept', [TutorController::class, 'acceptReschedule'])->name('tutor.accept-reschedule');
       Route::post('reschedule/decline', [TutorController::class, 'declineReschedule'])->name('tutor.decline-reschedule');
       
       // tutor scheduler routes
       Route::get('scheduler/existing-availabilities', [TutorController::class, 'getExistingAvailabilities'])->name('tutor.get-existing-availabilities');

    // tutor profile routes
    Route::get('profile', [TutorController::class, 'profile'])->name('tutor.profile');
    
    // view other user profiles
    Route::get('profile/view/{id}', [TutorController::class, 'viewProfile'])->name('tutor.view-profile');

    // tutor community routes
    Route::get('community', [TutorController::class, 'community'])->name('tutor.community');
    Route::post('community/connect', [TutorController::class, 'connect'])->name('tutor.connect');
    Route::get('debug-friends', function() {
        $friends = App\Models\Friend::all();
        $users = App\Models\User::whereIn('id', $friends->pluck('request_from')->merge($friends->pluck('request_to'))->unique())->get();
        
        echo "<h2>Friend Records:</h2>";
        foreach($friends as $friend) {
            $fromUser = $users->find($friend->request_from);
            $toUser = $users->find($friend->request_to);
            echo "ID: {$friend->id} | From: {$friend->request_from} ({$fromUser->first_name} {$fromUser->last_name}) | To: {$friend->request_to} ({$toUser->first_name} {$toUser->last_name}) | Accepted: " . ($friend->is_accepted ? 'Yes' : 'No') . "<br>";
        }
        
        echo "<h2>Users with 'Mo' in name:</h2>";
        $moUsers = App\Models\User::where('first_name', 'like', '%Mo%')->orWhere('last_name', 'like', '%Mo%')->get();
        foreach($moUsers as $user) {
            echo "ID: {$user->id} | Name: {$user->first_name} {$user->last_name} | Email: {$user->email}<br>";
        }
        
        echo "<h2>All Users with Role ID 3:</h2>";
        $allUsers = App\Models\User::where('role_id', 3)->get();
        foreach($allUsers as $user) {
            echo "ID: {$user->id} | Name: {$user->first_name} {$user->last_name} | Email: {$user->email} | Has Student: " . ($user->student ? 'Yes' : 'No') . " | Has Tutor: " . ($user->student && $user->student->tutor ? 'Yes' : 'No') . "<br>";
        }
        
        echo "<h2>Users with Tutor Records:</h2>";
        $tutorUsers = App\Models\User::where('role_id', 3)->whereHas('student.tutor')->get();
        foreach($tutorUsers as $user) {
            echo "ID: {$user->id} | Name: {$user->first_name} {$user->last_name} | Email: {$user->email}<br>";
        }
    });

    // tutor video conference routes
    Route::get('video-conference', [TutorController::class, 'videoConference'])->name('tutor.video-conference');

    // tutor quiz routes
    Route::get('quiz', [TutorController::class, 'showQuiz'])->name('tutor.quiz');
    Route::post('generate-quiz', [TutorController::class, 'generateQuiz'])->name('tutor.generate-quiz');
    Route::post('submit-quiz', [TutorController::class, 'submitQuiz'])->name('tutor.submit-quiz');
    Route::post('submit-availability', [TutorController::class, 'submitAvailability'])->name('tutor.submit-availability');
    
    // Request management routes
    Route::get('student-requests', [TutorController::class, 'studentRequests'])->name('tutor.student-requests');
    Route::post('requests/{id}/accept', [TutorController::class, 'acceptRequest'])->name('tutor.accept-request');
    Route::post('requests/{id}/decline', [TutorController::class, 'declineRequest'])->name('tutor.decline-request');
    
    // Connected students route
    Route::get('connected-students', [TutorController::class, 'connectedStudents'])->name('tutor.connected-students');
    
    // Declined students routes
    Route::get('declined-students', [TutorController::class, 'declinedStudents'])->name('tutor.declined-students');
    Route::post('declined-students/{studentId}/accept', [TutorController::class, 'acceptDeclinedStudent'])->name('tutor.declined-students.accept');
    Route::delete('declined-students/{studentId}/delete', [TutorController::class, 'deleteDeclinedStudent'])->name('tutor.declined-students.delete');
    
    // Students data route for auto-refresh
    Route::get('students-data', [TutorController::class, 'getStudentsData'])->name('tutor.students-data');
    
    // Debug route for connected students
    Route::get('debug-connected-students', function() {
        $currentUserId = auth()->id();
        $acceptedConnections = App\Models\Friend::where(function($query) use ($currentUserId) {
            $query->where('request_from', $currentUserId)
                  ->orWhere('request_to', $currentUserId);
        })
        ->where('is_accepted', true)
        ->with(['requester.student', 'requested.student'])
        ->get();
        
        $connectedUsers = $acceptedConnections->map(function($connection) use ($currentUserId) {
            return $connection->request_from == $currentUserId ? $connection->requested : $connection->requester;
        })->filter(function($user) {
            return $user->is_active === true && $user->student && !$user->student->tutor;
        });
        
        return response()->json([
            'current_user_id' => $currentUserId,
            'accepted_connections' => $acceptedConnections,
            'connected_students' => $connectedUsers,
            'total_count' => $connectedUsers->count()
        ]);
    });
    
    // tutor notification routes
    Route::post('notifications/{id}/mark-read', [TutorController::class, 'markNotificationAsRead']);
});

// Debug route to test HTTPS URLs
Route::get('/debug-https', function() {
    return response()->json([
        'is_secure' => request()->isSecure(),
        'x_forwarded_proto' => request()->header('x-forwarded-proto'),
        'url' => url('/'),
        'asset_url' => asset('css/tutor.css'),
        'route_url' => route('tutor.connect'),
    ]);
});





