<?php

namespace App\Http\Controllers;

use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\SendOtpMail;
use App\Models\User;
use App\Models\Student;
use App\Models\Subject;
use App\Models\StudentSubjectScore;
use App\Models\Tutor;
use App\Models\Friend;
use Illuminate\Support\Facades\DB;
use App\Models\TutorScore;
use App\Models\StudentSubjectTopic;
use App\Models\TutorAvailability;
use App\Models\SessionSchedule;
use App\Mail\RegistrationPending;
use App\Models\AdminNotification;
use App\Models\StudentNotification;
use App\Models\TutorNotification;


class StudentController extends BaseController
{
    /**
     * Cache duration in minutes
     */
    private $cacheDuration = 5;

    /**
     * Get cached user profile data or fetch from database
     */
    protected function getCachedUserProfile()
    {
        $userId = Auth::guard('user')->id();
        $cacheKey = "user_profile_{$userId}";
        
        // Check if cached data exists and is not expired
        if (session()->has($cacheKey)) {
            $cachedData = session($cacheKey);
            $cacheTime = $cachedData['cached_at'] ?? 0;
            
            // Check if cache is still valid (within cache duration)
            if ((time() - $cacheTime) < ($this->cacheDuration * 60)) {
                return $cachedData['data'];
            }
        }
        
        // Cache is expired or doesn't exist, fetch fresh data
        return $this->fetchAndCacheUserProfile($userId, $cacheKey);
    }

    /**
     * Fetch user profile data from database and cache it
     */
    protected function fetchAndCacheUserProfile($userId, $cacheKey)
    {
        try {
            $user = Auth::guard('user')->user();
            $student = Student::where('user_id', $userId)->first();
            $learningPreferences = $student && $student->learning_preferences ? json_decode($student->learning_preferences, true) : [];
            
            $profileData = [
                'user' => $user,
                'student' => $student,
                'learning_preferences' => $learningPreferences
            ];
            
            // Cache the data with timestamp
            session([$cacheKey => [
                'data' => $profileData,
                'cached_at' => time()
            ]]);
            
            return $profileData;
        } catch (\Exception $e) {
            \Log::error('StudentController::fetchAndCacheUserProfile - Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get cached notifications or fetch from database
     */
    protected function getCachedNotifications()
    {
        $userId = Auth::guard('user')->id();
        $cacheKey = "notifications_{$userId}";
        
        // Check if cached data exists and is not expired
        if (session()->has($cacheKey)) {
            $cachedData = session($cacheKey);
            $cacheTime = $cachedData['cached_at'] ?? 0;
            
            // Check if cache is still valid (within cache duration)
            if ((time() - $cacheTime) < ($this->cacheDuration * 60)) {
                return $cachedData['data'];
            }
        }
        
        // Cache is expired or doesn't exist, fetch fresh data
        return $this->fetchAndCacheNotifications($userId, $cacheKey);
    }

    /**
     * Fetch notifications from database and cache them
     */
    protected function fetchAndCacheNotifications($userId, $cacheKey)
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return collect([]);
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return collect([]);
            }

            // Get recent notifications (unread first, then by date)
            $notifications = StudentNotification::where('student_id', $student->id)
                ->orderBy('is_read', 'asc')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            // Cache the data with timestamp
            session([$cacheKey => [
                'data' => $notifications,
                'cached_at' => time()
            ]]);

            return $notifications;
        } catch (\Exception $e) {
            \Log::error('StudentController::fetchAndCacheNotifications - Error: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Clear user profile cache
     */
    protected function clearUserProfileCache($userId = null)
    {
        $userId = $userId ?? Auth::guard('user')->id();
        $cacheKey = "user_profile_{$userId}";
        session()->forget($cacheKey);
    }

    /**
     * Clear notifications cache
     */
    protected function clearNotificationsCache($userId = null)
    {
        $userId = $userId ?? Auth::guard('user')->id();
        $cacheKey = "notifications_{$userId}";
        session()->forget($cacheKey);
    }

    /**
     * Clear all user caches
     */
    protected function clearAllUserCaches($userId = null)
    {
        $this->clearUserProfileCache($userId);
        $this->clearNotificationsCache($userId);
    }

    /**
     * Get cached subjects data or fetch from database
     */
    protected function getCachedSubjects()
    {
        $cacheKey = "subjects_data";
        
        // Check if cached data exists and is not expired (subjects change less frequently)
        if (session()->has($cacheKey)) {
            $cachedData = session($cacheKey);
            $cacheTime = $cachedData['cached_at'] ?? 0;
            
            // Check if cache is still valid (within 30 minutes for subjects)
            if ((time() - $cacheTime) < (30 * 60)) {
                return $cachedData['data'];
            }
        }
        
        // Cache is expired or doesn't exist, fetch fresh data
        try {
            $subjects = Subject::all();
            
            // Cache the data with timestamp
            session([$cacheKey => [
                'data' => $subjects,
                'cached_at' => time()
            ]]);
            
            return $subjects;
        } catch (\Exception $e) {
            \Log::error('StudentController::getCachedSubjects - Error: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Get notifications for the current student (used across all views)
     * Now uses caching to prevent repeated database queries
     */
    protected function getStudentNotifications()
    {
        return $this->getCachedNotifications();
    }

    public function dashboard()
    {
        // Logic for displaying the student dashboard
        $notifications = $this->getStudentNotifications();
        return view('student.dashboard', compact('notifications'));
    }

    public function book(){
        // Clear any previous search results to ensure fresh start
        session()->forget([
            'search_results', 
            'total_matches', 
            'student_name',
            'selected_subject',
            'assessment_results_'
        ]);
        
        // Clear all assessment results from session
        $sessionKeys = array_keys(session()->all());
        foreach ($sessionKeys as $key) {
            if (strpos($key, 'assessment_results_') === 0) {
                session()->forget($key);
            }
        }
        
        $notifications = $this->getStudentNotifications();
        return view('student.book', compact('notifications'));
    }

    public function storeSessionData(Request $request){
        try {
            \Log::info('Store session data method called', [
                'request_data' => $request->all(),
                'session_id' => session()->getId(),
                'method' => $request->method(),
                'url' => $request->fullUrl()
            ]);
            
            $request->validate([
                'tutorId' => 'required|string',
                'tutorName' => 'required|string',
                'availabilityId' => 'required|string',
                'selectedDate' => 'required|string',
                'selectedTime' => 'required|string',
            ]);

            // Store session data in PHP session
            $sessionData = [
                'tutor_id' => $request->tutorId,
                'tutor_name' => $request->tutorName,
                'availability_id' => $request->availabilityId,
                'selected_date' => $request->selectedDate,
                'selected_time' => $request->selectedTime,
            ];
            
            session(['selected_session' => $sessionData]);

            \Log::info('Session data stored successfully', [
                'stored_data' => $sessionData,
                'session_id' => session()->getId(),
                'verification' => session('selected_session')
            ]);

            // Get the current student
            $user = auth('user')->user();
            $student = Student::where('user_id', $user->id)->first();

            StudentNotification::create([
                'student_id' => $student->id,
                'type' => 'session_booked',
                'message' => 'Your session has been booked successfully.',
                'is_read' => false,
            ]);
            
            TutorNotification::create([
                'tutor_id' => $request->tutorId,
                'type' => 'session_booked',
                'message' => 'Your session has been booked successfully.',
                'is_read' => false,
            ]);


            return response()->json([
                'success' => true,
                'message' => 'Session data stored successfully'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Store session data error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while storing session data.'
            ], 500);
        }
    }


    public function storeSubject(Request $request){
        $request->validate([
            'subject' => 'required|string|max:100',
        ]);

        // Store the subject in session
        session(['selected_subject' => $request->subject]);
        
        return response()->json([
            'success' => true,
            'message' => 'Subject stored successfully'
        ]);
    }

    public function searchPeer(Request $request){
        try {
            \Log::info('SearchPeer method called', [
                'request_data' => $request->all(),
                'session_data' => session()->all()
            ]);
            
            $apiKey = env('GEMINI_API_KEY_MATCHING');
            
            if (!$apiKey) {
                \Log::warning('GEMINI_API_KEY_MATCHING not found, proceeding without AI matching');
            }

            // Get data from session that was stored during the booking process
            $subjectName = session('selected_subject');
            
            \Log::info('Subject from session', ['subject_name' => $subjectName]);
            
            if (!$subjectName) {
                // Check if this is an AJAX request
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please select a subject first to search for peers.'
                    ], 400);
                }
                return redirect()->back()->with('error', 'Please select a subject first to search for peers.');
            }
            
            // Find the subject by name (try exact match first, then partial match)
            $subject = Subject::where('name', $subjectName)->first();
            
            if (!$subject) {
                // Try partial match
                $subject = Subject::where('name', 'like', '%' . $subjectName . '%')->first();
            }
            
            if (!$subject) {
                \Log::error('Subject not found', [
                    'requested_subject_name' => $subjectName,
                    'available_subjects' => Subject::all(['id', 'name'])->toArray()
                ]);
                
                // Check if this is an AJAX request
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Subject "' . $subjectName . '" not found. Available subjects: ' . implode(', ', Subject::pluck('name')->toArray())
                    ], 404);
                }
                return redirect()->back()->with('error', 'Subject not found.');
            }
            
            \Log::info('Subject found', [
                'subject_id' => $subject->id,
                'subject_name' => $subject->name
            ]);

            // Get the current authenticated student
            $user = auth('user')->user();
            if (!$user) {
                // Check if this is an AJAX request
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please login to search for peers.'
                    ], 401);
                }
                return redirect()->route('login')->with('error', 'Please login to search for peers.');
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                // Check if this is an AJAX request
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Student record not found.'
                    ], 404);
                }
                return redirect()->back()->with('error', 'Student record not found.');
            }

            // Get tutors based on availability and subject only (no scores needed)
            // Only show future dates and times
            $currentDateTime = now();
            $currentDate = $currentDateTime->format('Y-m-d');
            $currentTime = $currentDateTime->format('H:i:s');
            
            try {
                $tutorScores = DB::table('tutor_availabilities')
                    ->join('tutors', 'tutors.id', '=', 'tutor_availabilities.tutor_id')
                    ->join('students', 'students.id', '=', 'tutors.student_id')
                    ->join('users', 'users.id', '=', 'students.user_id')
                    ->where('tutor_availabilities.subject_id', $subject->id)
                    ->where('tutor_availabilities.status', 0) // Available (0 = available, 1 = unavailable)
                    ->where('users.is_active', true)
                    ->where('users.id', '!=', $user->id) // Exclude the current student
                    ->where(function($query) use ($currentDate, $currentTime) {
                        $query->where('tutor_availabilities.date', '>', $currentDate)
                              ->orWhere(function($subQuery) use ($currentDate, $currentTime) {
                                  $subQuery->where('tutor_availabilities.date', '=', $currentDate)
                                           ->where('tutor_availabilities.start_time', '>', $currentTime);
                              });
                    })
                ->select(
                    'users.id as user_id',
                    'users.first_name', 
                    'users.last_name', 
                    'users.email', 
                    'tutors.id as tutor_id',
                    'tutor_availabilities.id as availability_id',
                    'tutor_availabilities.date',
                    'tutor_availabilities.start_time',
                    'tutor_availabilities.end_time',
                    'tutor_availabilities.status',
                        DB::raw('1 as has_availability') // All results have availability
                )
                    ->orderBy('tutor_availabilities.date', 'asc') // Order by date first
                    ->orderBy('tutor_availabilities.start_time', 'asc') // Then by time
                ->get();

                \Log::info('Availability-based query executed successfully', [
                    'tutor_count' => $tutorScores->count(),
                    'current_date' => $currentDate,
                    'current_time' => $currentTime,
                    'filter_applied' => 'Only future dates and times'
                ]);
            } catch (\Exception $e) {
                \Log::error('Availability query failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                $tutorScores = collect([]);
            }

            // Group tutors by tutor_id and collect their available times
            try {
                $groupedTutors = [];
                foreach ($tutorScores as $tutor) {
                    // Convert to array if it's an object
                    $tutorData = is_array($tutor) ? $tutor : (array) $tutor;
                    $tutorId = $tutorData['tutor_id'] ?? null;
                    
                    if (!isset($groupedTutors[$tutorId])) {
                        $groupedTutors[$tutorId] = [
                            'tutor_id' => $tutorId,
                            'user_id' => $tutorData['user_id'] ?? null,
                            'first_name' => $tutorData['first_name'] ?? '',
                            'last_name' => $tutorData['last_name'] ?? '',
                            'email' => $tutorData['email'] ?? 'no-email@example.com',
                            'score' => 0,
                            'has_availability' => true,
                            'available_times' => []
                        ];
                    }
                    
                    // Add this time slot to the tutor's available times
                    $groupedTutors[$tutorId]['available_times'][] = [
                        'date' => $tutorData['date'] ?? null,
                        'start_time' => $tutorData['start_time'] ?? null,
                        'end_time' => $tutorData['end_time'] ?? null,
                        'availability_id' => $tutorData['availability_id'] ?? null,
                        'status' => $tutorData['status'] ?? 0
                    ];
                }
                
                // Convert back to collection
                $tutorScores = collect(array_values($groupedTutors));
                
                \Log::info('Tutor grouping completed successfully', [
                    'grouped_count' => count($groupedTutors),
                    'tutor_ids' => array_keys($groupedTutors)
                ]);
            } catch (\Exception $e) {
                \Log::error('Tutor grouping failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                // Continue with original data if grouping fails
            }

            // Debug logging
            \Log::info('Tutor search results (grouped by tutor)', [
                'subject_id' => $subject->id,
                'subject_name' => $subjectName,
                'current_date' => $currentDate,
                'current_time' => $currentTime,
                'total_tutors_found' => $tutorScores->count(),
                'tutors_data' => $tutorScores->toArray()
            ]);

            if ($tutorScores->isEmpty()) {
                \Log::info('No tutors found in database for subject: ' . $subjectName);
                
                // Return empty results instead of sample data
                $tutorScores = collect([]);
            }

            // For now, skip AI processing and return direct results
            $matches = [];
            foreach ($tutorScores as $tutor) {
                $tutorData = is_array($tutor) ? $tutor : (array) $tutor;
                $matches[] = [
                    'tutor_id' => $tutorData['tutor_id'] ?? null,
                    'user_id' => $tutorData['user_id'] ?? null,
                    'name' => trim(($tutorData['first_name'] ?? '') . ' ' . ($tutorData['last_name'] ?? '')),
                    'email' => $tutorData['email'] ?? 'no-email@example.com',
                    'score' => $tutorData['score'] ?? 0,
                    'has_availability' => $tutorData['has_availability'] ?? false,
                    'available_times' => $tutorData['available_times'] ?? [],
                    'matching_reason' => 'Available tutor for ' . $subjectName
                ];
            }

            \Log::info('Direct matching completed', [
                'matches_count' => count($matches)
            ]);

            if (empty($matches)) {
                \Log::error('No matches found after grouping', [
                    'tutor_scores_count' => $tutorScores->count()
                ]);
                
                // Check if this is an AJAX request
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No tutors found for ' . $subjectName . '. Please try a different subject.'
                    ], 404);
                }
                return redirect()->back()->with('error', 'No tutors found for ' . $subjectName . '. Please try a different subject.');
            }

            $matchingResults = [
                'matches' => $matches,
                'total_found' => count($matches)
            ];

            // Store the search results in session for the peer found section
            session([
                'search_results' => $matchingResults['matches'],
                'selected_subject' => $subjectName,
                'student_name' => $user->first_name . ' ' . $user->last_name,
                'total_matches' => $matchingResults['total_found']
            ]);

            // Check if this is an AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Found ' . $matchingResults['total_found'] . ' matching tutors!',
                    'matches' => $matchingResults['matches'],
                    'total_found' => $matchingResults['total_found']
                ]);
            }
            
            // Redirect to the peer found section
            return redirect()->back()->with('success', 'Found ' . $matchingResults['total_found'] . ' matching tutors!');

        } catch (\Exception $e) {
            \Log::error('Search peer error: ' . $e->getMessage());
            
            // Check if this is an AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred while searching for peers. Please try again.',
                    'error' => $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()->with('error', 'An error occurred while searching for peers. Please try again.');
        }
    }

    public function mySession(){

        $account_id = auth('user')->user()->id;
        $student = Student::where('user_id', $account_id)->first();
        
        // Show booked sessions and rescheduled sessions
        $sessions = SessionSchedule::where('student_id', $student->id)
            ->whereIn('status', [1, 3]) // sessions_schedules.status = 1 (booked) or 3 (rescheduled)
            ->whereHas('tutorAvailability', function($query) {
                $query->whereIn('status', [1, 0]); // tutor_availabilities.status = 1 (booked) or 0 (cancelled for rescheduled)
            })
            ->with(['tutor.student.user', 'tutorAvailability.subject'])
            ->get();
        
        
        $notifications = $this->getStudentNotifications();
        return view('student.my-session', compact('sessions', 'notifications'));
    }

    public function courses(){
        $notifications = $this->getStudentNotifications();
        return view('student.courses', compact('notifications'));
    }

    public function profile(){
        // Get cached user profile data
        $cachedProfile = $this->getCachedUserProfile();
        
        if ($cachedProfile) {
            $authUser = $cachedProfile['user'];
            $student = $cachedProfile['student'];
            $learningPreferences = $cachedProfile['learning_preferences'];
        } else {
            // Fallback to direct database queries if cache fails
            $authUser = auth('user')->user();
            $student = Student::where('user_id', $authUser->id)->first();
            $learningPreferences = $student && $student->learning_preferences ? json_decode($student->learning_preferences, true) : [];
        }
        
        // Cache subjects data as well (they don't change often)
        $subjects = $this->getCachedSubjects();
        
        $notifications = $this->getStudentNotifications();
        return view('student.profile', compact('authUser', 'subjects', 'learningPreferences', 'notifications'));
    }


    public function videoConference(Request $request){
        $roomId = $request->get('room');
        $sessionId = $request->get('session_id');
        
        if (!$roomId) {
            return redirect()->route('student.my-session')->with('error', 'No room ID provided.');
        }
        
        // If session_id is provided, validate the session
        if ($sessionId) {
            $session = SessionSchedule::with(['tutorAvailability', 'tutor.student.user'])
                ->where('id', $sessionId)
                ->where('room_code', $roomId)
                ->first();
                
            if (!$session) {
                return redirect()->route('student.my-session')->with('error', 'Session not found or invalid room code.');
            }
            
            $notifications = $this->getStudentNotifications();
            return view('student.video-conference', compact('session', 'roomId', 'notifications'));
        }
        
        $notifications = $this->getStudentNotifications();
        return view('student.video-conference', compact('roomId', 'notifications'));
    }

    public function updateProfile(Request $request){
        \Log::info('Profile update request received', [
            'user_id' => $request->user_id,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'student_id' => $request->student_id
        ]);

        $request->validate([
            'user_id' => 'required|integer',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'student_id' => 'required|string|max:50',
            'learning_preferences' => 'nullable|array',
            'learning_preferences.*' => 'integer|exists:subjects,id',
            'learning_styles' => 'nullable|array',
            'learning_styles.*' => 'integer|min:1|max:8',
            'photo_file_name' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $user = User::findOrFail($request->user_id);
            
            // Handle photo upload
            $updateData = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
            ];
            
            if ($request->hasFile('photo_file_name')) {
                \Log::info('Photo upload detected', [
                    'user_id' => $user->id,
                    'file_name' => $request->file('photo_file_name')->getClientOriginalName(),
                    'file_size' => $request->file('photo_file_name')->getSize(),
                    'file_type' => $request->file('photo_file_name')->getMimeType()
                ]);
                
                // Delete old photo if exists
                if ($user->photo_file_name) {
                    $oldPhotoPath = storage_path('app/public/profile_images/' . $user->photo_file_name);
                    if (file_exists($oldPhotoPath)) {
                        unlink($oldPhotoPath);
                        \Log::info('Old photo deleted', ['path' => $oldPhotoPath]);
                    }
                }
                
                // Store new photo
                $photo = $request->file('photo_file_name');
                $originalFilename = $photo->getClientOriginalName();
                
                // Generate filename using lastName_firstName_profile format
                $lastName = $request->last_name;
                $firstName = $request->first_name;
                $fileExtension = $photo->getClientOriginalExtension();
                $filename = $lastName . '_' . $firstName . '_profile.' . $fileExtension;
                
                // Check if file with same name already exists and add timestamp if needed
                $targetPath = storage_path('app/public/profile_images/' . $filename);
                
                if (file_exists($targetPath)) {
                    // Add timestamp to avoid conflicts
                    $filename = $lastName . '_' . $firstName . '_profile_' . time() . '.' . $fileExtension;
                    \Log::info('Filename conflict detected, using timestamped name', [
                        'original' => $originalFilename,
                        'lastName' => $lastName,
                        'firstName' => $firstName,
                        'new' => $filename
                    ]);
                }
                
                \Log::info('Attempting to store photo', [
                    'original_filename' => $originalFilename,
                    'lastName' => $lastName,
                    'firstName' => $firstName,
                    'filename' => $filename,
                    'storage_path' => 'public/profile_images'
                ]);
                
                // Try multiple storage methods
                $storedPath = null;
                $storageSuccess = false;
                
                // Method 1: Using Storage facade
                try {
                    $storedPath = $photo->storeAs('public/profile_images', $filename);
                    \Log::info('Method 1 - storeAs result', ['stored_path' => $storedPath]);
                    
                    // Verify the file exists
                    $fullPath = storage_path('app/' . $storedPath);
                    if (file_exists($fullPath)) {
                        $storageSuccess = true;
                        \Log::info('Method 1 - File verified', ['path' => $fullPath, 'size' => filesize($fullPath)]);
                    } else {
                        \Log::warning('Method 1 - File not found after storeAs', ['expected_path' => $fullPath]);
                    }
                } catch (\Exception $e) {
                    \Log::error('Method 1 - storeAs failed', ['error' => $e->getMessage()]);
                }
                
                // Method 2: Direct file move if Method 1 failed
                if (!$storageSuccess) {
                    try {
                        $targetPath = storage_path('app/public/profile_images/' . $filename);
                        $photo->move(storage_path('app/public/profile_images'), $filename);
                        
                        if (file_exists($targetPath)) {
                            $storageSuccess = true;
                            $storedPath = 'public/profile_images/' . $filename;
                            \Log::info('Method 2 - Direct move successful', ['path' => $targetPath, 'size' => filesize($targetPath)]);
                        } else {
                            \Log::error('Method 2 - Direct move failed, file not found', ['target_path' => $targetPath]);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Method 2 - Direct move failed', ['error' => $e->getMessage()]);
                    }
                }
                
                // Method 3: Using Storage::put if both methods failed
                if (!$storageSuccess) {
                    try {
                        $fileContent = file_get_contents($photo->getRealPath());
                        $storedPath = 'public/profile_images/' . $filename;
                        Storage::put($storedPath, $fileContent);
                        
                        $fullPath = storage_path('app/' . $storedPath);
                        if (file_exists($fullPath)) {
                            $storageSuccess = true;
                            \Log::info('Method 3 - Storage::put successful', ['path' => $fullPath, 'size' => filesize($fullPath)]);
                        } else {
                            \Log::error('Method 3 - Storage::put failed, file not found', ['expected_path' => $fullPath]);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Method 3 - Storage::put failed', ['error' => $e->getMessage()]);
                    }
                }
                
                if (!$storageSuccess) {
                    \Log::error('All storage methods failed', [
                        'filename' => $filename,
                        'original_name' => $photo->getClientOriginalName(),
                        'size' => $photo->getSize(),
                        'temp_path' => $photo->getRealPath()
                    ]);
                    throw new \Exception('Failed to store profile photo');
                }
                
                $updateData['photo_file_name'] = $filename;
                
                \Log::info('Student profile photo uploaded successfully', [
                    'user_id' => $user->id,
                    'lastName' => $lastName,
                    'firstName' => $firstName,
                    'filename' => $filename,
                    'stored_path' => $storedPath
                ]);
            } else {
                \Log::info('No photo file in request');
            }
            
            $user->update($updateData);

            $student = Student::where('user_id', $request->user_id)->first();
            if ($student) {
                $studentUpdateData = [
                    'student_id' => $request->student_id
                ];
                
                // Handle learning preferences
                if ($request->has('learning_preferences')) {
                    $studentUpdateData['learning_preferences'] = json_encode($request->learning_preferences);
                }
                
                // Handle learning styles
                if ($request->has('learning_styles')) {
                    $studentUpdateData['learning_styles'] = json_encode($request->learning_styles);
                }
                
                $student->update($studentUpdateData);
                
                // Create notification for profile update
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'profile_updated',
                    'message' => 'Your profile has been updated successfully.',
                    'is_read' => false,
                ]);
                
                \Log::info('Student record updated', [
                    'student_id' => $student->id, 
                    'new_student_id' => $request->student_id,
                    'learning_preferences' => $request->learning_preferences,
                    'learning_styles' => $request->learning_styles
                ]);
            }

            // Clear user profile cache since data has been updated
            $this->clearUserProfileCache($request->user_id);
            $this->clearNotificationsCache($request->user_id);

            return redirect(url('student/profile'))->with('success', 'Profile updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Profile update failed: ' . $e->getMessage());
            return redirect(url('student/profile'))->with('error', 'Profile update failed. Please try again.');
        }
    }

    public function chatbot(){
        // Debug logging to identify if chat history is being loaded
        \Log::info('chatbot method called', [
            'user_id' => auth('user')->id(),
            'stack_trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10)
        ]);
        
        $notifications = $this->getStudentNotifications();
        return view('student.chatbot', compact('notifications'));
    }

    public function sendChatMessage(Request $request){
        try {
            // Debug logging to identify the source of the error
            \Log::info('sendChatMessage called', [
                'user_id' => auth('user')->id(),
                'stack_trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 10)
            ]);
            
            $request->validate([
                'message' => 'required|string|max:1000',
            ]);

            $user = auth('user')->user();

            if (!$user) {
                \Log::error('Chatbot: User not authenticated');
                return response()->json(['error' => 'User not authenticated'], 401);
            }

            $message = $request->input('message');
            $apiKey = env('GEMINI_API_KEY_CHATBOT');
            
            // Debug: Log any database queries that might be happening
            \DB::listen(function ($query) {
                if (strpos($query->sql, 'logs') !== false && strpos($query->sql, 'user_id') !== false) {
                    \Log::error('PROBLEMATIC QUERY DETECTED', [
                        'sql' => $query->sql,
                        'bindings' => $query->bindings,
                        'stack_trace' => debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 15)
                    ]);
                }
            }); 
            
            \Log::info('API Key Debug', [
                'api_key_exists' => !empty($apiKey),
                'api_key_length' => $apiKey ? strlen($apiKey) : 0,
                'api_key_prefix' => $apiKey ? substr($apiKey, 0, 10) . '...' : 'null',
                'env_key_exists' => !empty($_ENV['GEMINI_API_KEY_CHATBOT']),
                'config_key' => config('services.gemini.api_key')
            ]);
            
            if (!$apiKey || $apiKey === 'your-gemini-api-key-here') {
                \Log::error('Gemini API key not found in environment variables or not properly configured', [
                    'api_key' => $apiKey,
                    'env_vars' => array_keys($_ENV)
                ]);
                return response()->json(['error' => 'AI service unavailable - API key not configured'], 500);
            }
            
            \Log::info('Sending request to Gemini API', [
                'api_key_length' => strlen($apiKey),
                'api_key_prefix' => substr($apiKey, 0, 10) . '...',
                'message_length' => strlen($message)
            ]);

            try {
                $prompt = "You are a helpful AI learning assistant for students. Help them with their questions about academics, study tips, and general learning support. Be friendly, encouraging, and educational. Keep responses concise but helpful.";
                
                $payload = [
                    "contents" => [
                        [
                            "role" => "user",
                            "parts" => [["text" => $message]]
                        ]
                    ],
                    "system_instruction" => [
                        "parts" => [["text" => $prompt]]
                    ],
                    "generationConfig" => [
                        "temperature" => 0.7,
                        "maxOutputTokens" => 500,
                    ]
                ];

                // Retry logic for API overload errors
                $maxRetries = 3;
                $retryDelay = 2; // seconds
                $response = null;
                
                for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
                    $response = \Illuminate\Support\Facades\Http::withOptions([
                        'verify' => false,
                        'timeout' => 30,
                    ])
                    ->withBody(json_encode($payload), 'application/json')
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=$apiKey");
                    
                    // If successful, break out of retry loop
                    if ($response->successful()) {
                        break;
                    }
                    
                    // Check if it's a retryable error (503 - Service Unavailable)
                    $responseData = $response->json();
                    if ($response->status() === 503 && 
                        isset($responseData['error']['message']) && 
                        strpos($responseData['error']['message'], 'overloaded') !== false) {
                        
                        \Log::warning("API overloaded, retrying attempt $attempt/$maxRetries", [
                            'attempt' => $attempt,
                            'max_retries' => $maxRetries,
                            'error' => $responseData['error']['message']
                        ]);
                        
                        if ($attempt < $maxRetries) {
                            sleep($retryDelay * $attempt); // Exponential backoff
                            continue;
                        }
                    }
                    
                    // If not a retryable error, break out of loop
                    break;
                }

                if ($response->failed()) {
                    $statusCode = $response->status();
                    $responseData = $response->json();
                    
                    // Handle specific error cases
                    if ($statusCode === 429) {
                        \Log::warning('Gemini API quota exceeded', ['response' => $responseData]);
                        return response()->json([
                            'success' => false,
                            'error' => 'AI service is temporarily unavailable due to high usage. Please try again in a few minutes.',
                            'type' => 'quota_exceeded'
                        ], 429);
                    } elseif ($statusCode === 400) {
                        \Log::warning('Gemini API bad request', ['response' => $responseData]);
                        return response()->json([
                            'success' => false,
                            'error' => 'Invalid request. Please check your message and try again.',
                            'type' => 'bad_request'
                        ], 400);
                    } elseif ($statusCode === 403) {
                        \Log::warning('Gemini API forbidden', ['response' => $responseData]);
                        return response()->json([
                            'success' => false,
                            'error' => 'AI service access denied. Please check your API key configuration.',
                            'type' => 'access_denied'
                        ], 403);
                    } else {
                        \Log::error('Gemini API error', [
                            'status' => $statusCode,
                            'response' => $responseData
                        ]);
                        return response()->json([
                            'success' => false,
                            'error' => 'AI service is temporarily unavailable. Please try again later.',
                            'type' => 'service_error'
                        ], 500);
                    }
                }

                $data = $response->json();
                
                // Check if API returned an error
                if (isset($data['error'])) {
                    \Log::error('Gemini API returned error', [
                        'error' => $data['error'],
                        'message' => $data['message'] ?? 'Unknown error'
                    ]);
                    return response()->json([
                        'success' => false,
                        'error' => 'AI service error: ' . ($data['message'] ?? 'Unknown error'),
                        'type' => 'api_error'
                    ], 500);
                }
                
                // Check if response has expected structure
                if (!isset($data['candidates']) || !isset($data['candidates'][0])) {
                    \Log::error('Invalid Gemini API response structure - no candidates', ['response' => $data]);
                    return response()->json([
                        'success' => false,
                        'error' => 'AI service returned an unexpected response. Please try again.',
                        'type' => 'invalid_response'
                    ], 500);
                }
                
                if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    \Log::error('Invalid Gemini API response structure - no text content', ['response' => $data]);
                    return response()->json([
                        'success' => false,
                        'error' => 'AI service returned an unexpected response. Please try again.',
                        'type' => 'invalid_response'
                    ], 500);
                }

                $aiResponse = $data['candidates'][0]['content']['parts'][0]['text'];

                return response()->json([
                    'success' => true,
                    'response' => $aiResponse
                ]);

            } catch (\Exception $e) {
                \Log::error('Chatbot error: ' . $e->getMessage(), [
                    'exception' => $e,
                    'trace' => $e->getTraceAsString()
                ]);
                return response()->json([
                    'success' => false,
                    'error' => 'An unexpected error occurred. Please try again later.',
                    'type' => 'unexpected_error'
                ], 500);
            }
            
        } catch (\Exception $e) {
            \Log::error('Chatbot method error: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'error' => 'An unexpected error occurred. Please try again later.',
                'type' => 'unexpected_error'
            ], 500);
        }
    }

    public function contact(){
        $notifications = $this->getStudentNotifications();
        return view('student.contact', compact('notifications'));
    }

    public function community(){
        // Get all tutors by joining through the Student and Tutor models
        // Students should see tutors in their community
        $currentUserId = auth()->id();
        
        // Debug logging
        \Log::info('StudentController::community - Current User ID: ' . ($currentUserId ?? 'NULL'));
        \Log::info('StudentController::community - Is authenticated: ' . (auth()->check() ? 'YES' : 'NO'));
        
        // Debug: Check total users with role_id 3
        $totalStudents = User::where('role_id', 3)->count();
        \Log::info('StudentController::community - Total users with role_id 3: ' . $totalStudents);
        
        // Debug: Check users with student records
        $usersWithStudent = User::where('role_id', 3)->whereHas('student')->count();
        \Log::info('StudentController::community - Users with student records: ' . $usersWithStudent);
        
        // Debug: Check users with tutor records
        $usersWithTutor = User::where('role_id', 3)->whereHas('student.tutor')->count();
        \Log::info('StudentController::community - Users with tutor records: ' . $usersWithTutor);
        
        $tutors = User::where('role_id', 3) // Students
            ->where('is_active', true) // Only show active/verified tutors
            ->whereHas('student.tutor') // Who have a tutor record (are also tutors)
            ->with(['student.tutor', 'student.tutor.subjects']); // Load tutor and their subjects
        
        // Only exclude current user if we have a valid authenticated user
        if ($currentUserId) {
            $tutors = $tutors->where('id', '!=', $currentUserId);
            \Log::info('StudentController::community - Excluding user ID: ' . $currentUserId);
        } else {
            \Log::info('StudentController::community - No current user to exclude');
        }
        
        $tutors = $tutors->get();
        
        // Debug logging
        \Log::info('StudentController::community - Tutors found before filtering: ' . $tutors->count());
        \Log::info('StudentController::community - Tutor IDs before filtering: ' . $tutors->pluck('id')->implode(', '));
        
        // Filter out tutors that have ANY friend record with the current student (accepted or pending)
        if ($currentUserId) {
            // Get all user IDs that have ANY friend record with the current user
            // This includes both directions: user->tutor and tutor->user
            $connectedUserIds = Friend::where(function($query) use ($currentUserId) {
                $query->where('request_from', $currentUserId)  // User initiated connection
                      ->orWhere('request_to', $currentUserId); // Tutor initiated connection
            })
            // Include all connections (accepted, pending, and declined) to filter them out from Find Tutors
            ->get()
            ->map(function($friend) use ($currentUserId) {
                // Return the other user ID (not the current user's ID)
                return $friend->request_from == $currentUserId ? $friend->request_to : $friend->request_from;
            })
            ->unique()
            ->values()
            ->toArray();
            
            // Debug logging
            \Log::info('StudentController::community - Current User ID: ' . $currentUserId);
            \Log::info('StudentController::community - All connected/pending user IDs (any direction): ' . implode(',', $connectedUserIds));
            
            // Filter out connected tutors by comparing user IDs
            $tutors = $tutors->filter(function($tutor) use ($connectedUserIds) {
                $isConnected = in_array($tutor->id, $connectedUserIds);
                \Log::info('StudentController::community - Tutor ' . $tutor->id . ' (' . $tutor->first_name . ' ' . $tutor->last_name . ') has friend record (accepted/pending): ' . ($isConnected ? 'YES' : 'NO'));
                return !$isConnected;
            });
        }
        
        // If current user is also a tutor, filter out tutors with the same subjects
        if ($currentUserId) {
            $currentUser = User::with('student.tutor.subjects')->find($currentUserId);
            if ($currentUser && $currentUser->student && $currentUser->student->tutor) {
                $currentUserSubjects = $currentUser->student->tutor->subjects->pluck('id')->toArray();
                
                if (!empty($currentUserSubjects)) {
                    $tutors = $tutors->filter(function($tutor) use ($currentUserSubjects) {
                        $tutorSubjects = $tutor->student->tutor->subjects->pluck('id')->toArray();
                        // Exclude tutors who teach any of the same subjects
                        return empty(array_intersect($currentUserSubjects, $tutorSubjects));
                    });
                }
            }
        }
        
        \Log::info('StudentController::community - Tutors found after filtering: ' . $tutors->count());
        \Log::info('StudentController::community - Tutor IDs: ' . $tutors->pluck('id')->implode(', '));
            
        $notifications = $this->getStudentNotifications();
        return view('student.community', [
            'pals' => $tutors, // Tutors for students to connect with
            'authUser' => auth()->user(), // Authenticated user
            'notifications' => $notifications
        ]);
    }

    public function connect(Request $request){
        try {
            \Log::info('StudentController::connect - Request data:', $request->all());
            \Log::info('StudentController::connect - Current user ID: ' . auth()->id());
            
            $request->validate([
                'tutor_id' => 'required|integer',
            ]);
            
            // Validate that the target user is a tutor
            $targetUser = User::where('id', $request->tutor_id)
                ->where('role_id', 3) // Student role
                ->whereHas('student.tutor') // Who is also a tutor
                ->where('is_active', true) // And is active
                ->first();
                
            if (!$targetUser) {
                \Log::warning('StudentController::connect - Invalid tutor ID: ' . $request->tutor_id);
                if ($request->ajax()) {
                    return response()->json(['error' => 'Invalid tutor selected.'], 400);
                }
                return redirect()->back()->with('error', 'Invalid tutor selected.');
            }
            
            // Check if connection already exists
            $existingConnection = Friend::where('request_from', auth()->id())
                ->where('request_to', $request->tutor_id)
                ->first();
                
            if ($existingConnection) {
                if ($request->ajax()) {
                    return response()->json(['error' => 'Connection request already exists.'], 400);
                }
                return redirect()->back()->with('error', 'Connection request already exists.');
            }
            
            $friend = Friend::create([
                'request_from' => auth()->id(), // Current user ID (student)
                'request_to' => $request->tutor_id, // Tutor user ID
                'is_accepted' => false,
            ]);
            
            // Create notification for student
            $student = Student::where('user_id', auth()->id())->first();
            if ($student) {
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'connection_request_sent',
                    'message' => 'Connection request sent to ' . $targetUser->first_name . ' ' . $targetUser->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            // Create notification for tutor
            $tutorStudent = Student::where('user_id', $request->tutor_id)->first();
            if ($tutorStudent && $tutorStudent->tutor) {
                TutorNotification::create([
                    'tutor_id' => $tutorStudent->tutor->id,
                    'type' => 'connection_request_received',
                    'message' => 'New connection request from ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            \Log::info('StudentController::connect - Friend record created:', $friend->toArray());
            
            if ($request->ajax()) {
                return response()->json(['success' => 'Connection request sent successfully.']);
            }
            
            return redirect()->back()->with('success', 'Connection request sent successfully.');
        } catch (\Exception $e) {
            \Log::error('StudentController::connect - Error: ' . $e->getMessage());
            \Log::error('StudentController::connect - Stack trace: ' . $e->getTraceAsString());
            
            if ($request->ajax()) {
                return response()->json(['error' => 'Failed to send connection request. Please try again.'], 500);
            }
            
            return redirect()->back()->with('error', 'Failed to send connection request. Please try again.');
        }
    }
    public function tutorRequests(){
        $currentUserId = auth()->id();
        
        // Get outgoing requests (sent by current student) - only pending requests to tutors
        $outgoingRequests = Friend::where('request_from', $currentUserId)
            ->where('is_accepted', false) // Only pending requests
            ->whereHas('requested', function($query) {
                $query->where('role_id', 3) // Only to students
                      ->whereHas('student.tutor'); // Who are tutors
            })
            ->with('requested') // The tutor who received the request
            ->get();
            
        // Get incoming requests (received by current student) - only pending requests from tutors
        $incomingRequests = Friend::where('request_to', $currentUserId)
            ->where('is_accepted', false) // Only pending requests
            ->whereHas('requester', function($query) {
                $query->where('role_id', 3) // Only from students
                      ->whereHas('student.tutor'); // Who are tutors
            })
            ->with('requester') // The tutor who sent the request
            ->get();
            
        return response()->json([
            'outgoing' => $outgoingRequests,
            'incoming' => $incomingRequests
        ]);
    }
    
    public function acceptRequest(Request $request, $id){
        try {
            \Log::info('StudentController::acceptRequest - Request ID: ' . $id);
            \Log::info('StudentController::acceptRequest - Current user ID: ' . auth()->id());
            
            $friendRequest = Friend::where('id', $id)
                ->where('request_to', auth()->id())
                ->where('is_accepted', false) // Only accept pending requests
                ->first();
                
            if (!$friendRequest) {
                \Log::warning('StudentController::acceptRequest - Request not found or not pending');
                return response()->json(['error' => 'Request not found or already processed.'], 404);
            }
            
            // Update the request to accepted
            $friendRequest->update(['is_accepted' => true]);
            
            // Create notification for student who accepted
            $student = Student::where('user_id', auth()->id())->first();
            if ($student) {
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'connection_accepted',
                    'message' => 'You accepted connection request from ' . $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            // Create notification for tutor whose request was accepted
            $tutorStudent = Student::where('user_id', $friendRequest->request_from)->first();
            if ($tutorStudent && $tutorStudent->tutor) {
                TutorNotification::create([
                    'tutor_id' => $tutorStudent->tutor->id,
                    'type' => 'connection_accepted',
                    'message' => 'Your connection request was accepted by ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            \Log::info('StudentController::acceptRequest - Request accepted successfully');
            
            return response()->json([
                'success' => true,
                'message' => 'Request accepted successfully.',
                'data' => [
                    'request_id' => $friendRequest->id,
                    'requester_name' => $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name,
                    'status' => 'accepted'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('StudentController::acceptRequest - Error: ' . $e->getMessage());
            \Log::error('StudentController::acceptRequest - Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Failed to accept request. Please try again.'], 500);
        }
    }
    
    public function declineRequest(Request $request, $id){
        try {
            \Log::info('StudentController::declineRequest - Request ID: ' . $id);
            \Log::info('StudentController::declineRequest - Current user ID: ' . auth()->id());
            
            $friendRequest = Friend::where('id', $id)
                ->where('request_to', auth()->id())
                ->where('is_accepted', false) // Only decline pending requests
                ->first();
                
            if (!$friendRequest) {
                \Log::warning('StudentController::declineRequest - Request not found or not pending');
                return response()->json(['error' => 'Request not found or already processed.'], 404);
            }
            
            // Set is_accepted to null (declined)
            $friendRequest->update(['is_accepted' => null]);
            
            // Create notification for student who declined
            $student = Student::where('user_id', auth()->id())->first();
            if ($student) {
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'connection_declined',
                    'message' => 'You declined connection request from ' . $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            // Create notification for tutor whose request was declined
            $tutorStudent = Student::where('user_id', $friendRequest->request_from)->first();
            if ($tutorStudent && $tutorStudent->tutor) {
                TutorNotification::create([
                    'tutor_id' => $tutorStudent->tutor->id,
                    'type' => 'connection_declined',
                    'message' => 'Your connection request was declined by ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            \Log::info('StudentController::declineRequest - Request declined successfully');
            
            return response()->json([
                'success' => true,
                'message' => 'Request declined successfully.',
                'data' => [
                    'request_id' => $friendRequest->id,
                    'requester_name' => $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name,
                    'status' => 'declined'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('StudentController::declineRequest - Error: ' . $e->getMessage());
            \Log::error('StudentController::declineRequest - Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Failed to decline request. Please try again.'], 500);
        }
    }

    public function connectedTutors(){
        $currentUserId = auth()->id();
        
        // Get accepted connections where current user is either sender or receiver
        $acceptedConnections = Friend::where(function($query) use ($currentUserId) {
            $query->where('request_from', $currentUserId)
                  ->orWhere('request_to', $currentUserId);
        })
        ->where('is_accepted', true)
        ->with(['requester.student.tutor', 'requester.student.tutor.subjects', 'requested.student.tutor', 'requested.student.tutor.subjects'])
        ->get();
        
        // Debug logging
        \Log::info('StudentController::connectedTutors - Current User ID: ' . $currentUserId);
        \Log::info('StudentController::connectedTutors - Found connections: ' . $acceptedConnections->count());
        
        foreach($acceptedConnections as $connection) {
            \Log::info('StudentController::connectedTutors - Connection: ' . $connection->id . ', From: ' . $connection->request_from . ', To: ' . $connection->request_to . ', Accepted: ' . $connection->is_accepted);
        }
        
        // Process connections to get the other user information
        $connectedUsers = $acceptedConnections->map(function($connection) use ($currentUserId) {
            // Return the other user (not the current user)
            return $connection->request_from == $currentUserId ? $connection->requested : $connection->requester;
        })->filter(function($user) {
            // Only include active users who are tutors (have student.tutor relationship)
            return $user->is_active == 1 && $user->student && $user->student->tutor;
        });
        
        \Log::info('StudentController::connectedTutors - Final users count: ' . $connectedUsers->count());
        
        return response()->json([
            'connected_tutors' => $connectedUsers,
            'total_count' => $connectedUsers->count()
        ]);
    }

    public function declinedTutors(){
        $currentUserId = auth()->id();

        // Get declined connections where current user is the receiver (tutors who were declined by this student)
        $declinedConnections = Friend::where('request_to', $currentUserId)
            ->where('is_accepted', null) // Only declined connections
            ->whereHas('requester', function($query) {
                $query->where('role_id', 3) // Only from students
                      ->whereHas('student.tutor'); // Who are tutors
            })
            ->with(['requester.student.tutor', 'requester.student.tutor.subjects']) // Load tutor and their subjects
            ->get();

        // Debug logging
        \Log::info('StudentController::declinedTutors - Current User ID: ' . $currentUserId);
        \Log::info('StudentController::declinedTutors - Found connections: ' . $declinedConnections->count());
        
        foreach($declinedConnections as $connection) {
            \Log::info('StudentController::declinedTutors - Connection: ' . $connection->id . ', From: ' . $connection->request_from . ', To: ' . $connection->request_to . ', Accepted: ' . ($connection->is_accepted ?? 'NULL'));
        }

        // Process connections to get the tutor information
        $declinedTutors = $declinedConnections->map(function($connection) {
            return $connection->requester;
        })->filter(function($tutor) {
            // Only include active tutors
            return $tutor->is_active == 1;
        });

        \Log::info('StudentController::declinedTutors - Final tutors count: ' . $declinedTutors->count());

        return response()->json([
            'declined_tutors' => $declinedTutors,
            'total_count' => $declinedTutors->count()
        ]);
    }

    // Debug method to check all friends records
    public function debugFriends(){
        $allFriends = Friend::with(['requester', 'requested'])->get();
        
        \Log::info('StudentController::debugFriends - All friends records:');
        foreach($allFriends as $friend) {
            \Log::info('Friend ID: ' . $friend->id . ', From: ' . $friend->request_from . ' (' . ($friend->requester->first_name ?? 'N/A') . '), To: ' . $friend->request_to . ' (' . ($friend->requested->first_name ?? 'N/A') . '), Accepted: ' . ($friend->is_accepted ?? 'NULL'));
        }
        
        return response()->json([
            'all_friends' => $allFriends,
            'count' => $allFriends->count()
        ]);
    }

    public function acceptDeclinedTutor(Request $request, $tutorId){
        try {
            \Log::info('StudentController::acceptDeclinedTutor - Tutor ID: ' . $tutorId);
            \Log::info('StudentController::acceptDeclinedTutor - Current user ID: ' . auth()->id());

            $friendRequest = Friend::where('request_to', auth()->id())
                ->where('request_from', $tutorId)
                ->where('is_accepted', null) // Only accept declined requests
                ->first();

            if (!$friendRequest) {
                \Log::warning('StudentController::acceptDeclinedTutor - Request not found or not declined');
                return response()->json(['error' => 'Request not found or not declined.'], 404);
            }

            // Update the request to accepted
            $friendRequest->update(['is_accepted' => true]);
            
            // Create notification for student
            $student = Student::where('user_id', auth()->id())->first();
            if ($student) {
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'connection_accepted',
                    'message' => 'You accepted connection request from ' . $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            // Create notification for tutor
            $tutorStudent = Student::where('user_id', $friendRequest->request_from)->first();
            if ($tutorStudent && $tutorStudent->tutor) {
                TutorNotification::create([
                    'tutor_id' => $tutorStudent->tutor->id,
                    'type' => 'connection_accepted',
                    'message' => 'Your connection request was accepted by ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . '.',
                    'is_read' => false,
                ]);
            }

            \Log::info('StudentController::acceptDeclinedTutor - Request accepted successfully');

            return response()->json([
                'success' => true,
                'message' => 'Tutor accepted successfully.',
                'data' => [
                    'tutor_id' => $friendRequest->request_from,
                    'tutor_name' => $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name,
                    'status' => 'accepted'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('StudentController::acceptDeclinedTutor - Error: ' . $e->getMessage());
            \Log::error('StudentController::acceptDeclinedTutor - Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Failed to accept tutor. Please try again.'], 500);
        }
    }

    public function deleteDeclinedTutor(Request $request, $tutorId){
        try {
            \Log::info('StudentController::deleteDeclinedTutor - Tutor ID: ' . $tutorId);
            \Log::info('StudentController::deleteDeclinedTutor - Current user ID: ' . auth()->id());

            $friendRequest = Friend::where('request_to', auth()->id())
                ->where('request_from', $tutorId)
                ->where('is_accepted', null) // Only delete declined requests
                ->first();

            if (!$friendRequest) {
                \Log::warning('StudentController::deleteDeclinedTutor - Request not found or not declined');
                return response()->json(['error' => 'Request not found or not declined.'], 404);
            }

            // Store tutor name before deletion
            $tutorName = $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name;

            // Delete the friend request
            $friendRequest->delete();
            
            // Create notification for student
            $student = Student::where('user_id', auth()->id())->first();
            if ($student) {
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'connection_deleted',
                    'message' => 'You permanently removed ' . $tutorName . ' from your declined connections.',
                    'is_read' => false,
                ]);
            }

            \Log::info('StudentController::deleteDeclinedTutor - Request deleted successfully');

            return response()->json([
                'success' => true,
                'message' => 'Tutor deleted successfully.',
                'data' => [
                    'tutor_id' => $tutorId,
                    'tutor_name' => $tutorName,
                    'status' => 'deleted'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('StudentController::deleteDeclinedTutor - Error: ' . $e->getMessage());
            \Log::error('StudentController::deleteDeclinedTutor - Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Failed to delete tutor. Please try again.'], 500);
        }
    }

    public function getTutorsData(Request $request){
        // Get all users who are tutors (role_id = 3, have a tutor record, and are active/verified)
        $currentUserId = auth()->id();
        $searchTerm = $request->get('search', '');
        
        $tutors = User::where('role_id', 3) // Students
            ->where('is_active', true) // Only show active/verified tutors
            ->whereHas('student.tutor') // Who have a tutor record (are also tutors)
            ->with(['student.tutor', 'student.tutor.subjects']); // Load tutor and their subjects
        
        // Only exclude current user if we have a valid authenticated user
        if ($currentUserId) {
            $tutors = $tutors->where('id', '!=', $currentUserId);
        }
        
        // Apply search filter if search term is provided
        if (!empty($searchTerm)) {
            $tutors = $tutors->where(function($query) use ($searchTerm) {
                $query->where('first_name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('email', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        $tutors = $tutors->get();
        
        // Only apply friend filtering if NOT searching (to allow declined users in search results)
        if ($currentUserId && empty($searchTerm)) {
            // Get users with pending requests (is_accepted = 0) and accepted connections (is_accepted = 1)
            // Exclude declined users (is_accepted = null) so they can appear in Find Tutors
            $excludedUserIds = Friend::where(function($query) use ($currentUserId) {
                $query->where('request_from', $currentUserId)
                      ->orWhere('request_to', $currentUserId);
            })
            ->whereIn('is_accepted', [0, 1]) // Only exclude pending (0) and accepted (1) connections
            ->get()
            ->map(function($friend) use ($currentUserId) {
                return $friend->request_from == $currentUserId ? $friend->request_to : $friend->request_from;
            })
            ->unique()
            ->values()
            ->toArray();
            
            $tutors = $tutors->filter(function($tutor) use ($excludedUserIds) {
                return !in_array($tutor->id, $excludedUserIds);
            });
        }
        
        return response()->json([
            'tutors' => $tutors,
            'count' => $tutors->count()
        ]);
    }



    /**
     * Get notifications for dropdown (used in topbar)
     */
    public function getNotificationsForDropdown()
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return collect([]);
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return collect([]);
            }

            // Get recent notifications (unread first, then by date)
            $notifications = StudentNotification::where('student_id', $student->id)
                ->orderBy('is_read', 'asc')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return $notifications;
        } catch (\Exception $e) {
            \Log::error('StudentController::getNotificationsForDropdown - Error: ' . $e->getMessage());
            return collect([]);
        }
    }


    public function recording(){
        $notifications = $this->getStudentNotifications();
        return view('student.recording', compact('notifications'));
    }

    public function storeInitial(Request $request){
        try {
            $validated = $request->validate([
                'student_id' => 'required|string|max:50|unique:students,student_id',
                'first_name' => 'required|string|max:100',
                'last_name' => 'required|string|max:100',
                'email' => 'required|email|max:100|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
                'id_file' => 'required|file|mimes:jpeg,png,jpg,gif,svg|max:2048'
            ]);

            // Store the uploaded file with lastName_firstName_id format
            $originalFilename = $request->file('id_file')->getClientOriginalName();
            $lastName = $request->last_name;
            $firstName = $request->first_name;
            $fileExtension = $request->file('id_file')->getClientOriginalExtension();
            $filename = $lastName . '_' . $firstName . '_id.' . $fileExtension;
            
            // Ensure the id_files directory exists
            $idFilesPath = storage_path('app/public/id_files');
            if (!file_exists($idFilesPath)) {
                mkdir($idFilesPath, 0755, true);
            }
            
            // Check if file with same name already exists and add timestamp if needed
            $targetPath = $idFilesPath . '/' . $filename;
            if (file_exists($targetPath)) {
                $filename = $lastName . '_' . $firstName . '_id_' . time() . '.' . $fileExtension;
            }
            
            // Move the file with the new filename
            $filePath = 'id_files/' . $filename;
            $request->file('id_file')->move($idFilesPath, $filename);
            
            \Log::info('File uploaded - Original name: ' . $originalFilename . ', New filename: ' . $filename . ', Stored path: ' . $filePath);
            unset($validated['id_file']);

            $otp = rand(100000, 999999);

            session([
                'otp' => $otp,
                'registration_data' => $validated + ['id_file' => $filePath, 'original_filename' => $filename],
            ]);

            Mail::to($validated['email'])->send(new SendOtpMail($otp));

            return redirect('auth/register-form?step=otp')->with([
                'message' => 'OTP sent to your email'
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Registration initial step failed: ' . $e->getMessage());
            return back()->withErrors(['general' => 'Registration failed. Please try again.'])->withInput();
        }
    }

    public function resendOtp(Request $request)
    {
        // Check if session data exists
        if (!session('registration_data')) {
            return redirect(url('auth/register-form'))->withErrors([
                'general' => 'Session expired. Please start registration again.'
            ]);
        }

        try {
            // Generate new OTP
            $otp = rand(100000, 999999);
            session(['registration_otp' => $otp]);

            // Send OTP email
            $email = session('registration_data.email');
            Mail::to($email)->send(new SendOtpMail($otp));

            return redirect()->back()->with('success', 'OTP resent successfully!');

        } catch (\Exception $e) {
            \Log::error('Resend OTP failed: ' . $e->getMessage());
            return redirect(url('auth/register-form?step=otp'))->withErrors([
                'general' => 'Failed to send OTP. Please try again.'
            ]);
        }
    }

    public function verifyOtp(Request $request){
        $request->validate([
            'verifyCode' => 'required|numeric|digits:6',
        ]);

        // Check if session data exists
        if (!session('otp') || !session('registration_data')) {
            return redirect(url('auth/register-form'))->withErrors([
                'verifyCode' => 'Session expired. Please start registration again.'
            ]);
        }

        if($request->verifyCode == session('otp')){
            $data = session('registration_data');

            try {
                DB::beginTransaction();

                // Debug logging
                \Log::info('Registration data:', $data);
                \Log::info('OTP verification successful');
                \Log::info('Session OTP: ' . session('otp'));
                \Log::info('Request OTP: ' . $request->verifyCode);

                // Use the stored file path for database storage
                $filePath = $data['id_file']; // This is already 'id_files/filename'
                
                // Verify the file exists in storage
                $source = storage_path('app/public/' . $filePath);
                
                \Log::info('File handling - File path: ' . $filePath . ', Full path: ' . $source);

                if (!file_exists($source)) {
                    \Log::error('Source file not found: ' . $source);
                    return back()->withErrors(['verifyCode' => 'Verification failed: ID file not found.']);
                }

                $roleId = DB::table('roles')->where('role_name', 'Student')->value('id');

                \Log::info('Found role_id: ' . $roleId);

                if (!$roleId) {
                    throw new \Exception('Student role not found');
                }

                \Log::info('Creating user with role_id: ' . $roleId);

                // Check if user already exists
                $existingUser = User::where('email', $data['email'])->first();
                if ($existingUser) {
                    \Log::error('User already exists with email: ' . $data['email']);
                    return back()->withErrors(['verifyCode' => 'This email is already registered. Please use a different email or try logging in.']);
                }

                $user = User::create([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'],
                    'password' => bcrypt($data['password']),
                    'role_id' => $roleId,
                    'is_active' => false,
                ]);

                \Log::info('User created successfully with ID: ' . $user->id);

                $student = Student::create([
                    'student_id' => $data['student_id'],
                    'id_file' => $filePath,
                    'is_verified' => false,
                    'user_id' => $user->id,
                ]);

                \Log::info('Student created successfully with ID: ' . $student->id);

                DB::commit();

                try {
                    Mail::to($data['email'])->send(new RegistrationPending($data['first_name']));
                } catch (\Exception $e) {
                    \Log::error('Failed to send registration pending email: ' . $e->getMessage());
                }

                AdminNotification::create([
                    'type' => 'New Student Registration',
                    'content' => 'A new student (' . $data['first_name'] . ' ' . $data['last_name'] . ') has registered and is waiting for approval. Please review the registration and approve or reject the account.'
                ]);
                
                // Create notification for student registration
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'registration_completed',
                    'message' => 'Welcome to PALS! Your registration is complete and pending admin approval.',
                    'is_read' => false,
                ]);

                // Don't authenticate the user yet - they need admin approval first
                // Auth::guard('user')->login($user);

                session()->forget('registration_data');
                session()->forget('otp');   

                // Redirect to step 3 showing pending approval
                return redirect(url('auth/register-form?step=complete'))->with('success', 'Registration successful! Your account is pending admin approval.');
            } catch (\Exception $e) {
                DB::rollback();
                \Log::error('Registration failed: ' . $e->getMessage());
                return back()->withErrors(['verifyCode' => 'Registration failed. Please try again.']);
            }
        } else {
            return back()->withErrors(['verifyCode' => 'Invalid OTP. Please try again.']);
        }
    }


    /**
     * Book a tutor session
     */
    public function bookSession(Request $request)
    {
        $request->validate([
            'tutor_availability_id' => 'required|exists:tutor_availabilities,id',
        ]);

        $authUser = auth('user')->user();
        $student = Student::where('user_id', $authUser->id)->first();
        
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student profile not found.'
            ], 404);
        }

        $availability = TutorAvailability::with(['tutor.user', 'subject'])
            ->where('id', $request->tutor_availability_id)
            ->where('status', 0) // Ensure it's still available
            ->first();

        if (!$availability) {
            return response()->json([
                'success' => false,
                'message' => 'This session is no longer available for booking.'
            ], 400);
        }

        // Check if already booked (only check for active bookings, not cancelled ones)
        $existingBooking = SessionSchedule::where('tutor_availability_id', $request->tutor_availability_id)
            ->where('status', 1) // Only check for active bookings
            ->first();
        if ($existingBooking) {
            return response()->json([
                'success' => false,
                'message' => 'This session has already been booked by another student.'
            ], 400);
        }

        try {
            DB::beginTransaction();

            // Create the session schedule
            $sessionSchedule = SessionSchedule::create([
                'student_id' => $student->id,
                'tutor_id' => $availability->tutor_id,
                'tutor_availability_id' => $availability->id,
                'status' => 1,
                'room_code' => SessionSchedule::generateRoomCode(),
            ]);

            // Update availability status to booked (status = 1)
            $availability->update(['status' => 1]);

            // Create notification for student
            StudentNotification::create([
                'student_id' => $student->id,
                'type' => 'session_booked',
                'message' => 'Your ' . $availability->subject->name . ' session with ' . $availability->tutor->user->first_name . ' ' . $availability->tutor->user->last_name . ' has been booked for ' . $availability->date . ' at ' . $availability->start_time . '.',
                'is_read' => false,
            ]);
            
            // Create notification for tutor
            TutorNotification::create([
                'tutor_id' => $availability->tutor->id,
                'type' => 'session_booked',
                'message' => 'Your ' . $availability->subject->name . ' session has been booked by ' . $authUser->first_name . ' ' . $authUser->last_name . ' for ' . $availability->date . ' at ' . $availability->start_time . '.',
                'is_read' => false,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Session booked successfully!',
                'session' => [
                    'id' => $sessionSchedule->id,
                    'room_code' => $sessionSchedule->room_code,
                    'tutor_name' => $availability->tutor->user->first_name . ' ' . $availability->tutor->user->last_name,
                    'subject' => $availability->subject->name,
                    'date' => $availability->date,
                    'start_time' => $availability->start_time,
                    'end_time' => $availability->end_time,
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Session booking failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to book session. Please try again.'
            ], 500);
        }
    }

    /**
     * Get student's booked sessions
     */
    public function getMySessions()
    {
        $authUser = auth('user')->user();
        $student = Student::where('user_id', $authUser->id)->first();
        
        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Student profile not found.'
            ], 404);
        }

        $mySessions = SessionSchedule::with(['tutor.user', 'tutorAvailability.subject'])
            ->where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'sessions' => $mySessions->map(function($session) {
                return [
                    'id' => $session->id,
                    'room_code' => $session->room_code,
                    'tutor_name' => $session->tutor->user->first_name . ' ' . $session->tutor->user->last_name,
                    'subject' => $session->tutorAvailability->subject->name,
                    'date' => $session->tutorAvailability->date,
                    'start_time' => $session->tutorAvailability->start_time,
                    'end_time' => $session->tutorAvailability->end_time,
                    'booked_at' => $session->created_at->format('M d, Y H:i'),
                ];
            })
        ]);
    }

    public function rescheduleSession(Request $request)
    {
        try {
            $request->validate([
                'session_id' => 'required|exists:sessions_schedules,id',
                'date' => 'required|date|after_or_equal:today',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|after:start_time',
                'reason' => 'nullable|string|max:500'
            ]);

            $account_id = auth('user')->user()->id;
            $student = Student::where('user_id', $account_id)->first();
            
            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student not found.'
                ], 404);
            }

            // Find the session schedule
            $sessionSchedule = SessionSchedule::where('id', $request->session_id)
                ->where('student_id', $student->id)
                ->first();

            if (!$sessionSchedule) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session not found or you do not have permission to reschedule it.'
                ], 404);
            }

            // Check if session is in a reschedulable state (status = 1 for booked)
            if ($sessionSchedule->status != 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'This session cannot be rescheduled.'
                ], 400);
            }

            DB::beginTransaction();

            try {
                // Update tutor_availabilities status to 0 (cancelled)
                $tutorAvailability = TutorAvailability::find($sessionSchedule->tutor_availability_id);
                if ($tutorAvailability) {
                    $tutorAvailability->update(['status' => 0]);
                }

                // Update sessions_schedules status to 3 (rescheduled) and store reason and new date/time
                $sessionSchedule->update([
                    'status' => 3, // rescheduled
                    'reason' => $request->reason,
                    'new_date' => $request->date,
                    'new_start_time' => $request->start_time,
                    'new_end_time' => $request->end_time
                ]);

                // Debug logging
                \Log::info('Reschedule data stored in database:', [
                    'session_schedule_id' => $sessionSchedule->id,
                    'new_date' => $request->date,
                    'new_start_time' => $request->start_time,
                    'new_end_time' => $request->end_time,
                    'reason' => $request->reason
                ]);

                // Create notification for student
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'session_rescheduled',
                    'message' => 'Your session reschedule request has been submitted. The tutor will be notified.',
                    'is_read' => false,
                ]);
                
                // Create notification for tutor
                $tutor = $sessionSchedule->tutor;
                if ($tutor) {
                    TutorNotification::create([
                        'tutor_id' => $tutor->id,
                        'type' => 'session_reschedule_request',
                        'message' => 'A student has requested to reschedule a session. Please check your schedule.',
                        'is_read' => false,
                    ]);
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Session reschedule request submitted successfully. The tutor will be notified.'
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error rescheduling session: ' . $e->getMessage(), [
                'session_id' => $request->session_id,
                'student_id' => $student->id ?? null,
                'error' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while rescheduling the session. Please try again.'
            ], 500);
        }
    }

    public function viewProfile($id){
        try {
            $user = User::with(['student', 'student.tutor', 'student.tutor.subjects'])->find($id);
            
            if (!$user) {
                return redirect()->back()->with('error', 'User not found.');
            }

            // Check if user is a tutor (has tutor record)
            $isTutor = $user->student && $user->student->tutor;
            
            $notifications = $this->getStudentNotifications();
            return view('student.profile-view', [
                'user' => $user,
                'isTutor' => $isTutor,
                'notifications' => $notifications
            ]);

        } catch (\Exception $e) {
            \Log::error('Error viewing profile: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while loading the profile.');
        }
    }

    public function getTutorProfileData($id){
        try {
            $user = User::with(['student', 'student.tutor', 'student.tutor.subjects'])->find($id);
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 404);
            }

            // Check if user is a tutor (has tutor record)
            $isTutor = $user->student && $user->student->tutor;
            
            // Prepare profile data
            $profileData = [
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'created_at' => $user->created_at,
                    'is_tutor' => $isTutor
                ]
            ];

            // Add tutor-specific data
            if ($isTutor && $user->student && $user->student->tutor) {
                $profileData['tutor'] = [
                    'subjects' => $user->student->tutor->subjects->map(function($subject) {
                        return [
                            'id' => $subject->id,
                            'name' => $subject->name,
                            'category' => $subject->category
                        ];
                    })
                ];
            }

            // Add student learning preferences if not a tutor
            if (!$isTutor && $user->student && $user->student->learning_preferences) {
                $preferences = json_decode($user->student->learning_preferences, true);
                if ($preferences && is_array($preferences)) {
                    $profileData['learning_preferences'] = collect($preferences)->map(function($preferenceId) {
                        $subject = Subject::find($preferenceId);
                        return $subject ? [
                            'id' => $subject->id,
                            'name' => $subject->name,
                            'category' => $subject->category
                        ] : null;
                    })->filter()->values();
                }
            }

            return response()->json($profileData);

        } catch (\Exception $e) {
            \Log::error('Error getting tutor profile data: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while loading the profile.'
            ], 500);
        }
    }

    /**
     * Cancel a session
     */
    public function cancelSession($sessionId)
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return response()->json(['success' => false, 'message' => 'Student not found'], 404);
            }

            // Find the session and verify ownership
            $session = SessionSchedule::where('id', $sessionId)
                ->where('student_id', $student->id)
                ->first();

            if (!$session) {
                return response()->json(['success' => false, 'message' => 'Session not found or access denied'], 404);
            }

            // Update session status to canceled (status = 2) with reason
            $session->update([
                'status' => 2,
                'reason' => 'Cancelled by student'
            ]);

            // Update tutor availability status back to available (status = 0)
            if ($session->tutorAvailability) {
                $session->tutorAvailability->update(['status' => 0]);
            }
            
            // Create notification for student
            StudentNotification::create([
                'student_id' => $student->id,
                'type' => 'session_cancelled',
                'message' => 'Your session has been cancelled successfully.',
                'is_read' => false,
            ]);
            
            // Create notification for tutor
            $tutor = $session->tutor;
            if ($tutor) {
                TutorNotification::create([
                    'tutor_id' => $tutor->id,
                    'type' => 'session_cancelled',
                    'message' => 'A student has cancelled their session with you.',
                    'is_read' => false,
                ]);
            }

            \Log::info("Session {$sessionId} canceled by student {$student->id}");

            return response()->json([
                'success' => true,
                'message' => 'Session canceled successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error canceling session: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while canceling the session'
            ], 500);
        }
    }

    /**
     * Show scheduled sessions page
     */
    public function scheduledSessions()
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return redirect()->route('login')->with('error', 'Please log in to view your sessions.');
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return redirect()->back()->with('error', 'Student profile not found.');
            }

            // Store session data for consistency
            session(['current_user_id' => $user->id]);
            session(['current_student_id' => $student->id]);

            $notifications = $this->getStudentNotifications();
            return view('student.scheduled-sessions', compact('notifications'));

        } catch (\Exception $e) {
            \Log::error('StudentController::scheduledSessions - Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while loading your sessions.');
        }
    }

    /**
     * Mark past sessions as missed
     */
    private function markPastSessionsAsMissed()
    {
        $currentDateTime = now();
        $currentDate = $currentDateTime->format('Y-m-d');
        $currentTime = $currentDateTime->format('H:i:s');

        // Find sessions that are past their scheduled time and are still booked
        $pastSessions = SessionSchedule::where('status', 1) // booked
            ->whereHas('tutorAvailability', function($query) use ($currentDate, $currentTime) {
                $query->where('status', 1) // booked
                      ->where(function($pastQuery) use ($currentDate, $currentTime) {
                          $pastQuery->where('date', '<', $currentDate)
                                   ->orWhere(function($timeQuery) use ($currentDate, $currentTime) {
                                       $timeQuery->where('date', '=', $currentDate)
                                                ->where('start_time', '<=', $currentTime);
                                   });
                      });
            })
            ->get();

        // Mark them as missed
        foreach ($pastSessions as $session) {
            $session->update(['status' => 4]); // missed
        }

        return $pastSessions->count();
    }

    /**
     * Get scheduled sessions data (API endpoint)
     */
    public function getScheduledSessions(Request $request)
    {
        try {
            // Mark past sessions as missed before processing
            $this->markPastSessionsAsMissed();

            $user = Auth::guard('user')->user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return response()->json(['error' => 'Student not found'], 404);
            }

            $studentId = $student->id;
            $page = $request->input('page', 1);
            $perPage = $request->input('per_page', 10);
            $statusFilter = $request->input('status', 'all');

            \Log::info("StudentController::getScheduledSessions - Student ID: {$studentId}, Page: {$page}, Status: {$statusFilter}");

            // Get current date and time for filtering past sessions
            $currentDateTime = now();
            $currentDate = $currentDateTime->format('Y-m-d');
            $currentTime = $currentDateTime->format('H:i:s');

            // Build the base query
            $query = DB::table('sessions_schedules')
                ->join('tutor_availabilities', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
                ->join('tutors', 'tutor_availabilities.tutor_id', '=', 'tutors.id')
                ->join('students as tutor_students', 'tutors.student_id', '=', 'tutor_students.id')
                ->join('users as tutor_users', 'tutor_students.user_id', '=', 'tutor_users.id')
                ->join('subjects', 'tutor_availabilities.subject_id', '=', 'subjects.id')
                ->where('sessions_schedules.student_id', $studentId);

            // Apply status filter with proper date/time logic
            if ($statusFilter !== 'all') {
                switch ($statusFilter) {
                    case 'missed':
                        // Only past sessions that were booked (missed sessions)
                        $query->where(function($missedQuery) use ($currentDate, $currentTime) {
                            $missedQuery->where(function($pastDate) use ($currentDate) {
                                $pastDate->where('tutor_availabilities.date', '<', $currentDate);
                            })
                            ->orWhere(function($pastTime) use ($currentDate, $currentTime) {
                                $pastTime->where('tutor_availabilities.date', '=', $currentDate)
                                        ->where('tutor_availabilities.start_time', '<=', $currentTime);
                            })
                            ->where('sessions_schedules.status', 4) // missed status
                            ->where('tutor_availabilities.status', 1);
                        });
                        break;
                    case 'booked':
                        // Show all booked sessions (both future and past)
                        $query->where('sessions_schedules.status', 1)
                              ->where('tutor_availabilities.status', 1);
                        break;
                    case 'canceled':
                        $query->where('sessions_schedules.status', 2);
                        break;
                    case 'rescheduled':
                        $query->where('sessions_schedules.status', 3);
                        break;
                    case 'completed':
                        $query->where('sessions_schedules.status', 4);
                        break;
                }
            } else {
                // When no status filter, show future sessions and past missed sessions
                $query->where(function($includeFutureAndMissed) use ($currentDate, $currentTime) {
                    $includeFutureAndMissed->where(function($futureQuery) use ($currentDate, $currentTime) {
                        // Future sessions (booked, rescheduled, etc.)
                        $futureQuery->where(function($futureDate) use ($currentDate) {
                            $futureDate->where('tutor_availabilities.date', '>', $currentDate);
                        })
                        ->orWhere(function($futureTime) use ($currentDate, $currentTime) {
                            $futureTime->where('tutor_availabilities.date', '=', $currentDate)
                                      ->where('tutor_availabilities.start_time', '>', $currentTime);
                        });
                    })
                    // Or past missed sessions (past sessions that were booked)
                    ->orWhere(function($missedQuery) use ($currentDate, $currentTime) {
                        $missedQuery->where(function($pastDate) use ($currentDate) {
                            $pastDate->where('tutor_availabilities.date', '<', $currentDate);
                        })
                        ->orWhere(function($pastTime) use ($currentDate, $currentTime) {
                            $pastTime->where('tutor_availabilities.date', '=', $currentDate)
                                    ->where('tutor_availabilities.start_time', '<=', $currentTime);
                        })
                        ->where('sessions_schedules.status', 4) // missed status
                        ->where('tutor_availabilities.status', 1);
                    });
                });
            }


            // Get total count
            $totalCount = $query->count();

            // Get paginated results
            $sessions = $query->select(
                'sessions_schedules.id as session_id',
                'sessions_schedules.status as session_status',
                'sessions_schedules.room_code',
                'sessions_schedules.created_at',
                'tutor_availabilities.date',
                'tutor_availabilities.start_time',
                'tutor_availabilities.end_time',
                'tutor_availabilities.status as availability_status',
                'tutor_users.first_name as tutor_first_name',
                'tutor_users.last_name as tutor_last_name',
                'subjects.name as subject_name',
                'subjects.id as subject_id'
            )
            ->orderBy('tutor_availabilities.date', 'desc')
            ->orderBy('tutor_availabilities.start_time', 'desc')
            ->offset(($page - 1) * $perPage)
            ->limit($perPage)
            ->get();

            \Log::info("StudentController::getScheduledSessions - Found {$totalCount} total sessions, returning " . $sessions->count() . " for page {$page}");

            // Format the sessions
            $formattedSessions = $sessions->map(function($session) use ($currentDate, $currentTime, $statusFilter) {
                $status = 'canceled'; // default
                if ($session->session_status == 1 && $session->availability_status == 1) {
                    $status = 'booked';
                } elseif ($session->session_status == 2) {
                    $status = 'canceled';
                } elseif ($session->session_status == 3) {
                    $status = 'rescheduled';
                } elseif ($session->session_status == 4 && $session->availability_status == 1) {
                    $status = 'missed';
                } elseif ($session->session_status == 4) {
                    $status = 'completed';
                }
                
                // If a specific status filter is applied, ensure the status matches
                if ($statusFilter !== 'all' && $status !== $statusFilter) {
                    // This shouldn't happen with proper filtering, but just in case
                    $status = $statusFilter;
                }

                return [
                    'id' => $session->session_id,
                    'tutor_name' => $session->tutor_first_name . ' ' . $session->tutor_last_name,
                    'subject_name' => $session->subject_name,
                    'subject_id' => $session->subject_id,
                    'date' => $session->date,
                    'start_time' => $session->start_time,
                    'end_time' => $session->end_time,
                    'status' => $status,
                    'room_code' => $session->room_code,
                    'created_at' => $session->created_at
                ];
            });

            // Get statistics
            $statistics = [
                'total' => DB::table('sessions_schedules')->where('student_id', $studentId)->count(),
                'booked' => DB::table('sessions_schedules')
                    ->join('tutor_availabilities', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
                    ->where('sessions_schedules.student_id', $studentId)
                    ->where('sessions_schedules.status', 1)
                    ->where('tutor_availabilities.status', 1)
                    ->count(),
                'missed' => DB::table('sessions_schedules')
                    ->join('tutor_availabilities', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
                    ->where('sessions_schedules.student_id', $studentId)
                    ->where('sessions_schedules.status', 4) // missed status
                    ->where('tutor_availabilities.status', 1)
                    ->count(),
                'canceled' => DB::table('sessions_schedules')
                    ->where('student_id', $studentId)
                    ->where('status', 2)
                    ->count(),
                'rescheduled' => DB::table('sessions_schedules')
                    ->where('student_id', $studentId)
                    ->where('status', 3)
                    ->count(),
                'completed' => DB::table('sessions_schedules')
                    ->where('student_id', $studentId)
                    ->where('status', 4)
                    ->count()
            ];

            return response()->json([
                'success' => true,
                'data' => $formattedSessions,
                'statistics' => $statistics,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $totalCount,
                    'last_page' => ceil($totalCount / $perPage)
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('StudentController::getScheduledSessions - Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch scheduled sessions'
            ], 500);
        }
    }

    /**
     * Mark a notification as read
     */
    public function markNotificationAsRead($notificationId)
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return response()->json(['success' => false, 'message' => 'Student not found'], 404);
            }

            $notification = StudentNotification::where('id', $notificationId)
                ->where('student_id', $student->id)
                ->where('is_read', false)
                ->first();

            if (!$notification) {
                return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
            }

            $notification->update(['is_read' => true]);

            return response()->json(['success' => true, 'message' => 'Notification marked as read']);

        } catch (\Exception $e) {
            \Log::error('Error marking student notification as read: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }
}
