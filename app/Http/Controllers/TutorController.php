<?php

namespace App\Http\Controllers;

use App\Services\QuizGenerator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Student;
use App\Models\Tutor;
use App\Models\Subject;
use Illuminate\Support\Facades\DB;
use App\Models\TutorScore;
use App\Models\TutorAttempts;
use App\Models\TutorSubject;
use App\Models\TutorAvailability;
use App\Models\SessionSchedule;
use App\Models\Friend;
use App\Models\TutorNotification;
use App\Models\StudentNotification;

class TutorController extends BaseController
{
    /**
     * Cache duration in minutes
     */
    private $cacheDuration = 5;

    /**
     * Get cached tutor profile data or fetch from database
     */
    protected function getCachedTutorProfile()
    {
        $userId = Auth::guard('user')->id();
        $cacheKey = "tutor_profile_{$userId}";
        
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
        return $this->fetchAndCacheTutorProfile($userId, $cacheKey);
    }

    /**
     * Fetch tutor profile data from database and cache it
     */
    protected function fetchAndCacheTutorProfile($userId, $cacheKey)
    {
        try {
            $user = Auth::guard('user')->user();
            $student = Student::where('user_id', $userId)->first();
            $tutor = $student ? Tutor::where('student_id', $student->id)->first() : null;
            
            $profileData = [
                'user' => $user,
                'student' => $student,
                'tutor' => $tutor
            ];
            
            // Cache the data with timestamp
            session([$cacheKey => [
                'data' => $profileData,
                'cached_at' => time()
            ]]);
            
            return $profileData;
        } catch (\Exception $e) {
            \Log::error('TutorController::fetchAndCacheTutorProfile - Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get cached notifications or fetch from database
     */
    protected function getCachedNotifications()
    {
        $userId = Auth::guard('user')->id();
        $cacheKey = "tutor_notifications_{$userId}";
        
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

            $tutor = Tutor::where('student_id', $student->id)->first();
            if (!$tutor) {
                return collect([]);
            }

            // Get recent notifications (unread first, then by date)
            $notifications = TutorNotification::where('tutor_id', $tutor->id)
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
            \Log::error('TutorController::fetchAndCacheNotifications - Error: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Clear tutor profile cache
     */
    protected function clearTutorProfileCache($userId = null)
    {
        $userId = $userId ?? Auth::guard('user')->id();
        $cacheKey = "tutor_profile_{$userId}";
        session()->forget($cacheKey);
    }

    /**
     * Clear notifications cache
     */
    protected function clearNotificationsCache($userId = null)
    {
        $userId = $userId ?? Auth::guard('user')->id();
        $cacheKey = "tutor_notifications_{$userId}";
        session()->forget($cacheKey);
    }

    /**
     * Clear all tutor caches
     */
    protected function clearAllTutorCaches($userId = null)
    {
        $this->clearTutorProfileCache($userId);
        $this->clearNotificationsCache($userId);
    }

    /**
     * Get notifications for the current tutor (used across all views)
     * Now uses caching to prevent repeated database queries
     */
    protected function getTutorNotifications()
    {
        return $this->getCachedNotifications();
    }

    public function register()
    {  
        // Always start registration at subject selection step
        session()->forget(['topic', 'subject_id']);

        $subjects = Subject::orderBy('category')->orderBy('name')->get();
        $subjectsByCategory = $subjects->groupBy('category');

        // Determine which subjects should be disabled due to max attempts
        $disabledSubjectIds = [];
        $user = Auth::guard('user')->user();
        if ($user) {
            $student = Student::where('user_id', $user->id)->first();
            if ($student) {
                $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
                if ($tutorId) {
                    $rows = DB::table('subject_attempts')
                        ->select('subject_id', DB::raw('COUNT(*) as cnt'))
                        ->where('tutor_id', $tutorId)
                        ->groupBy('subject_id')
                        ->get();
                    foreach ($rows as $row) {
                        if ((int)$row->cnt >= 3) {
                            $disabledSubjectIds[] = (int)$row->subject_id;
                        }
                    }
                }
            }
        }

        $notifications = $this->getTutorNotifications();
        return view('tutor.register', compact('subjectsByCategory', 'disabledSubjectIds', 'notifications'));
    }
    
    public function expertiseAssessment()
    {
        $notifications = $this->getTutorNotifications();
        return view('tutor.expertise-assessment', compact('notifications'));
    }

    public function submitSubject(Request $request){
        $request->validate([
            'subject' => 'required|integer|exists:subjects,id',
        ]);

        $subject = Subject::find($request->subject);

        // Replace any previous subject selection in the session
        $request->session()->forget(['subject_id','topic']);
        $request->session()->put('subject_id', $subject->id);
        $request->session()->put('topic', $subject->name);

        return redirect()->route('tutor.expertise-assessment');
    }

    public function resetSubject(Request $request)
    {
        $request->session()->forget('topic');
        $request->session()->forget('subject_id');
        $redirect = $request->query('redirect');
        if ($redirect === 'register') {
            return redirect()->to(url('tutor/register'));
        }
        return redirect()->to(url('student/dashboard'));
    }

    public function showQuiz(){
        $topic = session('topic');
        if (!$topic) {
            return redirect()->route('tutor.expertise-assessment')
                ->with('error', 'Please select a subject before taking the quiz.');
        }
        $notifications = $this->getTutorNotifications();
        return view('tutor.quiz', compact('notifications'));
    }

    public function generateQuiz(Request $request){
        $topic = $request->input('topic') ?: $request->session()->get('topic');
        $apiKey = env('GEMINI_API_KEY_TUTOR_QUIZ');
        
        // Debug logging for quiz generation
        \Log::info('Quiz generation started', [
            'topic' => $topic,
            'api_key_exists' => !empty($apiKey),
            'api_key_length' => $apiKey ? strlen($apiKey) : 0,
            'api_key_prefix' => $apiKey ? substr($apiKey, 0, 10) . '...' : 'null'
        ]);
        
        $prompt = "You are an expert assessment creator. Generate EXACTLY 20 multiple-choice questions of moderate difficulty based on this topic: $topic. Each question must have exactly four options (A, B, C, D) and one correct answer. You MUST generate exactly 20 questions - no more, no less. Return as a JSON array of exactly 20 objects with 'question', 'options', and 'answer' keys. The 'options' should be an array of exactly 4 strings, and 'answer' should be the LETTER (A, B, C, or D) corresponding to the correct option, NOT the full text.";
        $payload = [
            "contents" => [
                [
                    "role" => "user",
                    "parts" => [["text" => "Generate the quiz for \"$topic\"."]]
                ]
            ], 
            "system_instruction" => [
                "parts" => [["text" => $prompt]]
            ],
            "generationConfig" => [
                "responseMimeType" => "application/json",
                "temperature" => 0.7,
            ]
        ];

        if(!$topic){
            return redirect('tutor/expertise-assessment')->with('error', 'Please select a subject before taking the quiz.');
        }

        if(!$apiKey){
            return redirect('tutor/expertise-assessment')->with('error', 'API key not found.');
        }

        try{
            \Log::info('Sending quiz generation request to Gemini API', [
                'topic' => $topic,
                'payload_size' => strlen(json_encode($payload)),
                'api_endpoint' => 'gemini-2.5-flash'
            ]);
            
            // Retry logic for API overload errors
            $maxRetries = 3;
            $retryDelay = 2; // seconds
            $response = null;
            
            for ($attempt = 1; $attempt <= $maxRetries; $attempt++) {
                $response = Http::withOptions([
                    'verify' => false,
                    'timeout' => 60,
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

            Log::info('AI API Response: '.$response->body());

            if ($response->failed()) {
                \Log::error('Gemini API request failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'topic' => $topic,
                    'api_key_configured' => !empty($apiKey)
                ]);
                
                return response()->json([
                    'error' => 'AI API request failed',
                    'message' => 'Unable to generate quiz. Please try again later.',
                    'status' => $response->status(),
                    'details' => $response->body()
                ], 500);
            }

            $data = $response->json();

            // Check if API returned an error
            if (isset($data['error'])) {
                \Log::error('Gemini API returned error', [
                    'error' => $data['error'],
                    'message' => $data['message'] ?? 'Unknown error'
                ]);
                return response()->json([
                    'error' => 'AI service error: ' . ($data['message'] ?? 'Unknown error'),
                    'message' => 'Unable to generate quiz. Please try again later.',
                    'details' => 'API Error: ' . ($data['message'] ?? 'Unknown error')
                ], 500);
            }

            // Check if response has expected structure
            if (!isset($data['candidates']) || !isset($data['candidates'][0])) {
                \Log::error('Invalid Gemini API response structure - no candidates', ['response' => $data]);
                return response()->json([
                    'error' => 'AI response does not contain expected content',
                    'message' => 'Unable to generate quiz. Please try again later.',
                    'body' => $response->body()
                ], 500);
            }

            if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                \Log::error('Invalid Gemini API response structure - no text content', ['response' => $data]);
                return response()->json([
                    'error' => 'AI response does not contain expected content',
                    'message' => 'Unable to generate quiz. Please try again later.',
                    'body' => $response->body()
                ], 500);
            }

            $quizJson = $data['candidates'][0]['content']['parts'][0]['text'];

            // Decode AI JSON safely
            $quiz = json_decode($quizJson, true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                return response()->json([
                    'error' => 'Failed to decode AI JSON',
                    'json_error' => json_last_error_msg(),
                    'ai_response' => $quizJson
                ], 500);
            }

            // Validate that we have exactly 20 questions
            if (!is_array($quiz) || count($quiz) !== 20) {
                Log::error('Quiz generation returned incorrect number of questions', [
                    'expected' => 20,
                    'received' => is_array($quiz) ? count($quiz) : 'not_array',
                    'quiz_data' => $quiz
                ]);
                
                return response()->json([
                    'error' => 'Quiz generation failed',
                    'message' => 'Expected exactly 20 questions, but received ' . (is_array($quiz) ? count($quiz) : 'invalid format'),
                    'details' => 'Please try again or contact support if the issue persists.'
                ], 500);
            }

            // Validate each question has required structure
            foreach ($quiz as $index => $question) {
                if (!isset($question['question']) || !isset($question['options']) || !isset($question['answer'])) {
                    Log::error('Quiz question missing required fields', [
                        'question_index' => $index,
                        'question_data' => $question
                    ]);
                    
                    return response()->json([
                        'error' => 'Quiz generation failed',
                        'message' => 'Question ' . ($index + 1) . ' is missing required fields',
                        'details' => 'Please try again or contact support if the issue persists.'
                    ], 500);
                }
                
                // Validate options array has exactly 4 items
                if (!is_array($question['options']) || count($question['options']) !== 4) {
                    Log::error('Quiz question has incorrect number of options', [
                        'question_index' => $index,
                        'options_count' => is_array($question['options']) ? count($question['options']) : 'not_array',
                        'question_data' => $question
                    ]);
                    
                    return response()->json([
                        'error' => 'Quiz generation failed',
                        'message' => 'Question ' . ($index + 1) . ' must have exactly 4 options',
                        'details' => 'Please try again or contact support if the issue persists.'
                    ], 500);
                }
                
                // Validate answer is a valid letter (A, B, C, or D)
                if (!in_array($question['answer'], ['A', 'B', 'C', 'D'])) {
                    Log::error('Quiz question has invalid answer format', [
                        'question_index' => $index,
                        'answer' => $question['answer'],
                        'question_data' => $question
                    ]);
                    
                    return response()->json([
                        'error' => 'Quiz generation failed',
                        'message' => 'Question ' . ($index + 1) . ' has invalid answer format. Answer must be A, B, C, or D.',
                        'details' => 'Please try again or contact support if the issue persists.'
                    ], 500);
                }
            }

            Log::info('Quiz generated successfully', [
                'topic' => $topic,
                'question_count' => count($quiz),
                'questions_validated' => true
            ]);

            return response()->json($quiz);

        } catch(\Exception $e){
            \Log::error('Quiz generation failed', [
                'topic' => $topic,
                'error_message' => $e->getMessage(),
                'error_trace' => $e->getTraceAsString(),
                'api_key_configured' => !empty($apiKey)
            ]);
            
            return response()->json([
                'error' => 'Quiz generation failed',
                'message' => 'Unable to generate quiz at this time. Please try again later.',
                'details' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function submitQuiz(Request $request){

        $data = $request->validate([
            'topic' => 'required|string|max:255',
            'score' => 'required|integer|min:0',
            'total_questions' => 'required|integer|min:1',
        ]);

        $user = Auth::guard('user')->user();
        if(!$user){
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        
        $student = Student::where('user_id', $user->id)->first();
        if(!$student){
            return response()->json(['error' => 'Student not found'], 404);
        }

        // Ensure tutor row exists (tutors table uses student_id per migration)
        $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
        if(!$tutorId){
            $tutorId = DB::table('tutors')->insertGetId([
                'student_id' => $student->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
       
        // Prefer exact subject by ID from session; fall back to name if missing
        $subjectIdFromSession = $request->session()->get('subject_id');
        if ($subjectIdFromSession) {
            $subject = Subject::find($subjectIdFromSession);
        } else {
            $subject = Subject::where('name', $data['topic'])->first();
        }
        if(!$subject){
            return response()->json(['error' => 'Subject not found'], 422);
        }

        // Check attempts (limit to 3 per tutor+subject)
        // If already passed for this subject, block further attempts and disable selection
        $alreadyPassed = DB::table('tutor_subject_score')
            ->where('tutor_id', $tutorId)
            ->where('subject_id', $subject->id)
            ->where('is_passed', true)
            ->exists();
        if ($alreadyPassed) {
            return response()->json([
                'error' => 'already_passed',
                'message' => 'You already passed this subject. Further attempts are not allowed.'
            ], 422);
        }

        $attemptCount = DB::table('subject_attempts')
            ->where('tutor_id', $tutorId)
            ->where('subject_id', $subject->id)
            ->count();

        if ($attemptCount >= 3) {
            return response()->json([
                'error' => 'max_attempts',
                'message' => 'Maximum attempts reached for this subject.',
                'attempts_left' => 0
            ], 422);
        }

        $attemptNumber = $attemptCount + 1;

        $total = $data['total_questions'];
        $percent = $total > 0 ? round(($data['score'] / $total) * 100) : 0;
        $isPassed = $percent >= 70;

        DB::beginTransaction();
        try {
            // Ensure pivot exists
            $exists = DB::table('tutor_subject')
                ->where('tutor_id', $tutorId)
                ->where('subject_id', $subject->id)
                ->exists();
            if (!$exists) {
                DB::table('tutor_subject')->insert([
                    'tutor_id' => $tutorId,
                    'subject_id' => $subject->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Record attempt
            DB::table('subject_attempts')->insert([
                'tutor_id' => $tutorId,
                'subject_id' => $subject->id,
                'attempt_number' => $attemptNumber,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Save score
            DB::table('tutor_subject_score')->insert([
                'tutor_id' => $tutorId,
                'subject_id' => $subject->id,
                'score' => $data['score'],
                'is_passed' => $isPassed,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // If passed, mark student as verified and set congratulatory modal flag
            if ($isPassed) {
                DB::table('students')->where('id', $student->id)->update([
                    'is_verified' => true,
                    'updated_at' => now(),
                ]);
                
                // Create notification for passing assessment
                TutorNotification::create([
                    'tutor_id' => $tutorId,
                    'type' => 'assessment_passed',
                    'message' => 'Congratulations! You passed the ' . $subject->name . ' assessment with ' . $percent . '% score. You can now schedule sessions for this subject.',
                    'is_read' => false,
                ]);
                
                // Set session flag to show congratulatory modal
                session(['show_congratulatory_modal' => true, 'passed_subject' => $subject->name]);
                
                // Force session save
                session()->save();
            } else {
                // Create notification for failing assessment
                TutorNotification::create([
                    'tutor_id' => $tutorId,
                    'type' => 'assessment_failed',
                    'message' => 'You scored ' . $percent . '% on the ' . $subject->name . ' assessment. You need 70% to pass. Attempts remaining: ' . max(0, 3 - $attemptNumber),
                    'is_read' => false,
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('submitQuiz failed: '.$e->getMessage());
            return response()->json(['error' => 'Failed to save quiz. Please try again.'], 500);
        }

        return response()->json([
            'success' => true,
            'passed' => $isPassed,
            'percentage' => $percent,
            'attempts_left' => max(0, 3 - $attemptNumber),
            'redirect_url' => $isPassed ? url('tutor/dashboard?congrats=1&subject=' . urlencode($subject->name) . '&new_subject=1') : null
        ], 200);
    }
    public function dashboard(Request $request){
        // Check for URL parameter first (for when switching from quiz)
        $showCongratulatoryModal = $request->has('congrats') || session('show_congratulatory_modal', false);
        $passedSubject = $request->get('subject', session('passed_subject', 'Mathematics'));
        
        // Always show modal if congrats parameter is present
        if ($request->has('congrats')) {
            $showCongratulatoryModal = true;
            $passedSubject = $request->get('subject', 'Mathematics');
        }
        
        // Clear the session flags after retrieving them (only if not from URL)
        if ($showCongratulatoryModal && !$request->has('congrats')) {
            session()->forget(['show_congratulatory_modal', 'passed_subject']);
        }
        
        // Get all subjects the tutor can now schedule based on their passed assessments
        $tutor = Tutor::where('student_id', auth('user')->user()->student->id)->first();
        $availableSubjects = [];
        
        if ($tutor) {
            $availableSubjects = DB::table('tutor_subject_score')
                ->join('subjects', 'tutor_subject_score.subject_id', '=', 'subjects.id')
                ->where('tutor_subject_score.tutor_id', $tutor->id)
                ->where('tutor_subject_score.is_passed', true)
                ->select('subjects.name as subject_name', 'subjects.category')
                ->get();
        }
        
        $notifications = $this->getTutorNotifications();
        return view('tutor.dashboard', compact('showCongratulatoryModal', 'passedSubject', 'availableSubjects', 'notifications'));
    }

    public function mySession(){
        $account_id = auth('user')->user()->id;
        
        // Find tutor through the user relationship
        $tutor = Tutor::whereHas('user', function($query) use ($account_id) {
            $query->where('users.id', $account_id);
        })->first();
        
        if (!$tutor) {
            return redirect()->back()->with('error', 'Tutor profile not found.');
        }
        
        // Only show booked sessions where both tutor_availabilities.status = 1 AND sessions_schedules.status = 1
        $sessions = SessionSchedule::where('tutor_id', $tutor->id)
            ->where('status', 1) // sessions_schedules.status = 1 (booked)
            ->whereHas('tutorAvailability', function($query) {
                $query->where('status', 1); // tutor_availabilities.status = 1 (booked)
            })
            ->with(['student.user', 'tutorAvailability.subject'])
            ->get();

        $notifications = $this->getTutorNotifications();
        return view('tutor.my-session', compact('sessions', 'notifications'));
    }

    public function profile(){
        // Get cached tutor profile data
        $cachedProfile = $this->getCachedTutorProfile();
        
        if ($cachedProfile) {
            $user = $cachedProfile['user'];
            $student = $cachedProfile['student'];
            $tutor = $cachedProfile['tutor'];
        } else {
            // Fallback to direct database queries if cache fails
            $user = Auth::guard('user')->user();
            $student = Student::where('user_id', $user->id)->first();
            $tutor = $student ? Tutor::where('student_id', $student->id)->first() : null;
        }
        
        // Get expertise subjects (this data changes less frequently, could be cached separately)
        $expertiseSubjects = [];
        if ($student && $tutor) {
            $expertiseSubjects = DB::table('tutor_subject_score')
                ->join('subjects', 'tutor_subject_score.subject_id', '=', 'subjects.id')
                ->where('tutor_subject_score.tutor_id', $tutor->id)
                ->where('tutor_subject_score.is_passed', true)
                ->select('subjects.name as subject_name', 'subjects.category')
                ->get();
        }
        
        $notifications = $this->getTutorNotifications();
        return view('tutor.profile', compact('expertiseSubjects', 'notifications'));
    }

    public function community(){
        // Get all students from the users table where role_id = 3 (student role)
        // Tutors should see students (non-tutors) in their community
        $currentUserId = auth()->id();
        
        $students = User::where('role_id', 3) // Students
            ->where('is_active', true) // Only show active students
            ->whereDoesntHave('student.tutor'); // Who are NOT tutors
        
        // Only exclude current user if we have a valid authenticated user
        if ($currentUserId) {
            $students = $students->where('id', '!=', $currentUserId);
        }
        
        $students = $students->get();
        
        // Debug: Log all students found
        \Log::info('TutorController::community - All students found: ' . $students->pluck('id', 'first_name')->toJson());
        
        // Filter out students that have ANY friend record with the current tutor (accepted or pending)
        if ($currentUserId) {
            // Get all user IDs that have ANY friend record with the current user
            // This includes both directions: user->student and student->user
            $connectedUserIds = Friend::where(function($query) use ($currentUserId) {
                $query->where('request_from', $currentUserId)  // User initiated connection
                      ->orWhere('request_to', $currentUserId); // Student initiated connection
            })
            // Include all connections (accepted, pending, and declined) to filter them out from Find Students
            ->get()
            ->map(function($friend) use ($currentUserId) {
                // Return the other user ID (not the current user's ID)
                return $friend->request_from == $currentUserId ? $friend->request_to : $friend->request_from;
            })
            ->unique()
            ->values()
            ->toArray();
            
            // Debug logging
            \Log::info('TutorController::community - Current User ID: ' . $currentUserId);
            \Log::info('TutorController::community - All connected/pending user IDs (any direction): ' . implode(',', $connectedUserIds));
            
            // Log all students before filtering
            \Log::info('TutorController::community - Students before filtering: ' . $students->pluck('id', 'first_name')->toJson());
            
            // Filter out connected students by comparing user IDs
            $students = $students->filter(function($student) use ($connectedUserIds) {
                $isConnected = in_array($student->id, $connectedUserIds);
                \Log::info('TutorController::community - Student ' . $student->id . ' (' . $student->first_name . ' ' . $student->last_name . ') has friend record (accepted/pending): ' . ($isConnected ? 'YES' : 'NO'));
                return !$isConnected;
            });
            
            // Log students after filtering
            \Log::info('TutorController::community - Students after filtering: ' . $students->pluck('id', 'first_name')->toJson());
        }
            
        $notifications = $this->getTutorNotifications();
        return view('tutor.community', [
            'pals' => $students, // Students for tutors to connect with
            'authUser' => auth()->user(), // Authenticated user
            'notifications' => $notifications
        ]);
    }

    public function connect(Request $request){
        \Log::info('TutorController::connect - Request data:', $request->all());
        
        $request->validate([
            'student_id' => 'required|integer',
        ]);
        
        // Validate that the target user is a student (not a tutor)
        $targetUser = User::where('id', $request->student_id)
            ->where('role_id', 3) // Student role
            ->whereDoesntHave('student.tutor') // Who is NOT a tutor
            ->where('is_active', true) // And is active
            ->first();
            
        if (!$targetUser) {
            \Log::warning('TutorController::connect - Invalid student ID: ' . $request->student_id);
            if ($request->ajax()) {
                return response()->json(['error' => 'Invalid student selected.'], 400);
            }
            return redirect()->back()->with('error', 'Invalid student selected.');
        }
        
        // Check if connection already exists
        $existingConnection = Friend::where('request_from', auth()->id())
            ->where('request_to', $request->student_id)
            ->orWhere(function($query) use ($request) {
                $query->where('request_from', $request->student_id)
                      ->where('request_to', auth()->id());
            })
            ->first();
            
        if ($existingConnection) {
            if ($request->ajax()) {
                return response()->json(['error' => 'Connection request already exists.'], 400);
            }
            return redirect()->back()->with('error', 'Connection request already exists.');
        }
        
        $friend = Friend::create([
            'request_from' => auth()->id(), // Current user ID (tutor)
            'request_to' => $request->student_id, // Student user ID
            'is_accepted' => false,
        ]);
        
        // Create notification for tutor
        $tutor = Tutor::where('student_id', auth()->user()->student->id)->first();
        if ($tutor) {
            TutorNotification::create([
                'tutor_id' => $tutor->id,
                'type' => 'connection_request_sent',
                'message' => 'Connection request sent to ' . $targetUser->first_name . ' ' . $targetUser->last_name . '.',
                'is_read' => false,
            ]);
        }
        
        // Create notification for student
        $student = Student::where('user_id', $request->student_id)->first();
        if ($student) {
            StudentNotification::create([
                'student_id' => $student->id,
                'type' => 'connection_request_received',
                'message' => 'New connection request from ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . '.',
                'is_read' => false,
            ]);
        }
        
        \Log::info('TutorController::connect - Friend record created:', $friend->toArray());
        
        if ($request->ajax()) {
            return response()->json(['success' => 'Connection request sent successfully.']);
        }
        
        return redirect()->back()->with('success', 'Connection request sent successfully.');
    }

    public function videoConference(Request $request){
        $roomId = $request->get('room');
        $sessionId = $request->get('session_id');
        
        if (!$roomId) {
            return redirect()->route('tutor.my-session')->with('error', 'No room ID provided.');
        }
        
        // If session_id is provided, validate the session
        if ($sessionId) {
            $session = SessionSchedule::with(['tutorAvailability', 'student.user'])
                ->where('id', $sessionId)
                ->where('room_code', $roomId)
                ->first();
                
            if (!$session) {
                return redirect()->route('tutor.my-session')->with('error', 'Session not found or invalid room code.');
            }
            
            $notifications = $this->getTutorNotifications();
            return view('tutor.video-conference', compact('session', 'roomId', 'notifications'));
        }
        
        $notifications = $this->getTutorNotifications();
        return view('tutor.video-conference', compact('roomId', 'notifications'));
    }

    public function scheduler(){
        // Identify current tutor
        $user = Auth::guard('user')->user();
        $tutorId = null;
        if ($user) {
            $student = Student::where('user_id', $user->id)->first();
            if ($student) {
                $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            }
        }

        // Fetch only subjects the tutor has PASSED
        $passedSubjects = collect();
        if ($tutorId) {
            $passedSubjects = DB::table('tutor_subject_score')
                ->join('subjects', 'subjects.id', '=', 'tutor_subject_score.subject_id')
                ->where('tutor_subject_score.tutor_id', $tutorId)
                ->where('tutor_subject_score.is_passed', true)
                ->orderBy('subjects.category')
                ->orderBy('subjects.name')
                ->get(['subjects.id', 'subjects.name', 'subjects.category']);
        }

        $subjectsByCategory = $passedSubjects->groupBy('category');
        $hasPassedSubjects = $passedSubjects->isNotEmpty();

        // Preselect the subject chosen during registration only if it is passed
        $selectedSubjectId = null;
        $selectedSubjectName = null;
        $sessionSubjectId = session('subject_id');
        if ($sessionSubjectId && $passedSubjects->where('id', (int)$sessionSubjectId)->isNotEmpty()) {
            $selectedSubjectId = (int)$sessionSubjectId;
            $selectedSubjectName = optional(Subject::find($selectedSubjectId))->name;
        }

        $notifications = $this->getTutorNotifications();
        return view('tutor.scheduler', compact('subjectsByCategory', 'selectedSubjectId', 'selectedSubjectName', 'hasPassedSubjects', 'notifications'));
    }

    public function submit_schedule(Request $request)
    {
        // Identify current tutor
        $user = Auth::guard('user')->user();
        $tutorId = null;
        if ($user) {
            $student = Student::where('user_id', $user->id)->first();
            if ($student) {
                $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            }
        }

        // Fetch only subjects the tutor has PASSED
        $passedSubjects = collect();
        if ($tutorId) {
            $passedSubjects = DB::table('tutor_subject_score')
                ->join('subjects', 'subjects.id', '=', 'tutor_subject_score.subject_id')
                ->where('tutor_subject_score.tutor_id', $tutorId)
                ->where('tutor_subject_score.is_passed', true)
                ->orderBy('subjects.category')
                ->orderBy('subjects.name')
                ->get(['subjects.id', 'subjects.name', 'subjects.category']);
        }

        $subjectsByCategory = $passedSubjects->groupBy('category');
        $hasPassedSubjects = $passedSubjects->isNotEmpty();

        // Preselect the subject chosen during registration only if it is passed
        $selectedSubjectId = null;
        $selectedSubjectName = null;
        $sessionSubjectId = session('subject_id');
        if ($sessionSubjectId && $passedSubjects->where('id', (int)$sessionSubjectId)->isNotEmpty()) {
            $selectedSubjectId = (int)$sessionSubjectId;
            $selectedSubjectName = optional(Subject::find($selectedSubjectId))->name;
        }

        $notifications = $this->getTutorNotifications();
        return view('tutor.scheduler', compact('subjectsByCategory', 'selectedSubjectId', 'selectedSubjectName', 'hasPassedSubjects', 'notifications'));
    }

    public function submitAvailability(Request $request)
    {
        \Log::info('Submit availability request received', $request->all());
        
        $data = $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject_id' => 'required|integer|exists:subjects,id',
        ]);
        
        \Log::info('Validation passed', $data);

        // Basic range guard (08:00 - 18:00)
        if ($data['start_time'] < '08:00' || $data['end_time'] > '18:00') {
            return back()->with('error', 'Schedule must be between 08:00 and 18:00.')->withInput();
        }

        $user = Auth::guard('user')->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $student = Student::where('user_id', $user->id)->first();
        if (!$student) {
            return back()->with('error', 'Student record not found.');
        }
        $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
        if (!$tutorId) {
            $tutorId = DB::table('tutors')->insertGetId([
                'student_id' => $student->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        try {
            $insertData = [
                'tutor_id' => $tutorId,
                'subject_id' => $data['subject_id'],
                'date' => $data['date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            \Log::info('Inserting availability data', $insertData);
            
            DB::table('tutor_availabilities')->insert($insertData);
            
            // Create notification for availability submission
            TutorNotification::create([
                'tutor_id' => $tutorId,
                'type' => 'availability_added',
                'message' => 'New availability added for ' . Subject::find($data['subject_id'])->name . ' on ' . $data['date'] . ' from ' . $data['start_time'] . ' to ' . $data['end_time'] . '.',
                'is_read' => false,
            ]);
            
            \Log::info('Availability saved successfully');
            
            return back()->with('success', 'Schedule saved.');
        } catch (\Exception $e) {
            \Log::error('Failed to save availability', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to save schedule: ' . $e->getMessage())->withInput();
        }
    }

    public function submitSchedule(Request $request)
    {
        \Log::info('Submit schedule request received', $request->all());
        
        $data = $request->validate([
            'date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'subject_id' => 'required|integer|exists:subjects,id',
        ]);
        
        \Log::info('Validation passed', $data);

        // Basic range guard (08:00 - 18:00)
        if ($data['start_time'] < '08:00' || $data['end_time'] > '18:00') {
            return back()->with('error', 'Schedule must be between 08:00 and 18:00.')->withInput();
        }

        $user = Auth::guard('user')->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $student = Student::where('user_id', $user->id)->first();
        if (!$student) {
            return back()->with('error', 'Student record not found.');
        }
        $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
        if (!$tutorId) {
            $tutorId = DB::table('tutors')->insertGetId([
                'student_id' => $student->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        try {
            $insertData = [
                'tutor_id' => $tutorId,
                'subject_id' => $data['subject_id'],
                'date' => $data['date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'status' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ];
            
            \Log::info('Inserting schedule data', $insertData);
            
            DB::table('tutor_availabilities')->insert($insertData);
            
            // Create notification for schedule submission
            TutorNotification::create([
                'tutor_id' => $tutorId,
                'type' => 'schedule_added',
                'message' => 'New schedule added for ' . Subject::find($data['subject_id'])->name . ' on ' . $data['date'] . ' from ' . $data['start_time'] . ' to ' . $data['end_time'] . '.',
                'is_read' => false,
            ]);
            
            \Log::info('Schedule saved successfully');
            
            return redirect()->route('tutor.scheduler')->with('success', 'Schedule saved successfully!');
        } catch (\Exception $e) {
            \Log::error('Failed to save schedule', ['error' => $e->getMessage()]);
            return back()->with('error', 'Failed to save schedule: ' . $e->getMessage())->withInput();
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
            
            $notifications = $this->getTutorNotifications();
            return view('tutor.profile-view', [
                'user' => $user,
                'isTutor' => $isTutor,
                'notifications' => $notifications
            ]);

        } catch (\Exception $e) {
            \Log::error('Error viewing profile: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while loading the profile.');
        }
    }
    
    public function studentRequests(){
        $currentUserId = auth()->id();
        
        // Get outgoing requests (sent by current tutor) - only pending requests to students
        $outgoingRequests = Friend::where('request_from', $currentUserId)
            ->where('is_accepted', false) // Only pending requests
            ->whereHas('requested', function($query) {
                $query->where('role_id', 3) // Only to students
                      ->whereDoesntHave('student.tutor'); // Who are NOT tutors
            })
            ->with('requested') // The student who received the request
            ->get();
            
        // Get incoming requests (received by current tutor) - only pending requests from students
        $incomingRequests = Friend::where('request_to', $currentUserId)
            ->where('is_accepted', false) // Only pending requests
            ->whereHas('requester', function($query) {
                $query->where('role_id', 3) // Only from students
                      ->whereDoesntHave('student.tutor'); // Who are NOT tutors
            })
            ->with('requester') // The student who sent the request
            ->get();
            
        return response()->json([
            'outgoing' => $outgoingRequests,
            'incoming' => $incomingRequests
        ]);
    }
    
    public function acceptRequest(Request $request, $id){
        try {
            \Log::info('TutorController::acceptRequest - Request ID: ' . $id);
            \Log::info('TutorController::acceptRequest - Current user ID: ' . auth()->id());
            
            $friendRequest = Friend::where('id', $id)
                ->where('request_to', auth()->id())
                ->where('is_accepted', false) // Only accept pending requests
                ->first();
                
            if (!$friendRequest) {
                \Log::warning('TutorController::acceptRequest - Request not found or not pending');
                return response()->json(['error' => 'Request not found or already processed.'], 404);
            }
            
            // Update the request to accepted
            $friendRequest->update(['is_accepted' => true]);
            
            // Create notification for tutor who accepted
            $tutor = Tutor::where('student_id', auth()->user()->student->id)->first();
            if ($tutor) {
                TutorNotification::create([
                    'tutor_id' => $tutor->id,
                    'type' => 'connection_accepted',
                    'message' => 'You accepted connection request from ' . $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            // Create notification for student whose request was accepted
            $student = Student::where('user_id', $friendRequest->request_from)->first();
            if ($student) {
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'connection_accepted',
                    'message' => 'Your connection request was accepted by ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            \Log::info('TutorController::acceptRequest - Request accepted successfully');
            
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
            \Log::error('TutorController::acceptRequest - Error: ' . $e->getMessage());
            \Log::error('TutorController::acceptRequest - Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Failed to accept request. Please try again.'], 500);
        }
    }
    
    public function declineRequest(Request $request, $id){
        try {
            \Log::info('TutorController::declineRequest - Request ID: ' . $id);
            \Log::info('TutorController::declineRequest - Current user ID: ' . auth()->id());
            
            $friendRequest = Friend::where('id', $id)
                ->where('request_to', auth()->id())
                ->where('is_accepted', false) // Only decline pending requests
                ->first();
                
            if (!$friendRequest) {
                \Log::warning('TutorController::declineRequest - Request not found or not pending');
                return response()->json(['error' => 'Request not found or already processed.'], 404);
            }
            
            // Set is_accepted to null (declined)
            $friendRequest->update(['is_accepted' => null]);
            
            // Create notification for tutor who declined
            $tutor = Tutor::where('student_id', auth()->user()->student->id)->first();
            if ($tutor) {
                TutorNotification::create([
                    'tutor_id' => $tutor->id,
                    'type' => 'connection_declined',
                    'message' => 'You declined connection request from ' . $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            // Create notification for student whose request was declined
            $student = Student::where('user_id', $friendRequest->request_from)->first();
            if ($student) {
                StudentNotification::create([
                    'student_id' => $student->id,
                    'type' => 'connection_declined',
                    'message' => 'Your connection request was declined by ' . auth()->user()->first_name . ' ' . auth()->user()->last_name . '.',
                    'is_read' => false,
                ]);
            }
            
            \Log::info('TutorController::declineRequest - Request declined successfully');
            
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
            \Log::error('TutorController::declineRequest - Error: ' . $e->getMessage());
            \Log::error('TutorController::declineRequest - Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Failed to decline request. Please try again.'], 500);
        }
    }
    
    public function connectedStudents(){
        $currentUserId = auth()->id();
        
        // Get accepted connections where current user is either sender or receiver
        $acceptedConnections = Friend::where(function($query) use ($currentUserId) {
            $query->where('request_from', $currentUserId)
                  ->orWhere('request_to', $currentUserId);
        })
        ->where('is_accepted', true)
        ->with(['requester.student', 'requester.student.tutor', 'requested.student', 'requested.student.tutor'])
        ->get();
        
        // Debug logging
        \Log::info('TutorController::connectedStudents - Current User ID: ' . $currentUserId);
        \Log::info('TutorController::connectedStudents - Found connections: ' . $acceptedConnections->count());
        
        foreach($acceptedConnections as $connection) {
            \Log::info('TutorController::connectedStudents - Connection: ' . $connection->id . ', From: ' . $connection->request_from . ', To: ' . $connection->request_to . ', Accepted: ' . $connection->is_accepted);
        }
        
        // Process connections to get the other user information
        $connectedUsers = $acceptedConnections->map(function($connection) use ($currentUserId) {
            // Return the other user (not the current user)
            return $connection->request_from == $currentUserId ? $connection->requested : $connection->requester;
        })->filter(function($user) {
            // Only include active users who are students (have student relationship but are NOT tutors)
            return $user->is_active == 1 && $user->student && !$user->student->tutor;
        });
        
        \Log::info('TutorController::connectedStudents - Final users count: ' . $connectedUsers->count());
        
        return response()->json([
            'connected_students' => $connectedUsers,
            'total_count' => $connectedUsers->count()
        ]);
    }

    public function declinedStudents(){
        $currentUserId = auth()->id();

        // Get declined connections where current user is the receiver (students who were declined by this tutor)
        $declinedConnections = Friend::where('request_to', $currentUserId)
            ->where('is_accepted', null) // Only declined connections
            ->whereHas('requester', function($query) {
                $query->where('role_id', 3) // Only from students
                      ->whereDoesntHave('student.tutor'); // Who are NOT tutors
            })
            ->with(['requester.student']) // Load student information
            ->get();

        // Debug logging
        \Log::info('TutorController::declinedStudents - Current User ID: ' . $currentUserId);
        \Log::info('TutorController::declinedStudents - Found connections: ' . $declinedConnections->count());
        
        foreach($declinedConnections as $connection) {
            \Log::info('TutorController::declinedStudents - Connection: ' . $connection->id . ', From: ' . $connection->request_from . ', To: ' . $connection->request_to . ', Accepted: ' . ($connection->is_accepted ?? 'NULL'));
        }

        // Process connections to get the student information
        $declinedStudents = $declinedConnections->map(function($connection) {
            return $connection->requester;
        })->filter(function($student) {
            // Only include active students
            return $student->is_active == 1;
        });

        \Log::info('TutorController::declinedStudents - Final students count: ' . $declinedStudents->count());

        return response()->json([
            'declined_students' => $declinedStudents,
            'total_count' => $declinedStudents->count()
        ]);
    }

    public function acceptDeclinedStudent(Request $request, $studentId){
        try {
            \Log::info('TutorController::acceptDeclinedStudent - Student ID: ' . $studentId);
            \Log::info('TutorController::acceptDeclinedStudent - Current user ID: ' . auth()->id());

            $friendRequest = Friend::where('request_to', auth()->id())
                ->where('request_from', $studentId)
                ->where('is_accepted', null) // Only accept declined requests
                ->first();

            if (!$friendRequest) {
                \Log::warning('TutorController::acceptDeclinedStudent - Request not found or not declined');
                return response()->json(['error' => 'Request not found or not declined.'], 404);
            }

            // Update the request to accepted
            $friendRequest->update(['is_accepted' => true]);

            \Log::info('TutorController::acceptDeclinedStudent - Request accepted successfully');

            return response()->json([
                'success' => true,
                'message' => 'Student accepted successfully.',
                'data' => [
                    'student_id' => $friendRequest->request_from,
                    'student_name' => $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name,
                    'status' => 'accepted'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('TutorController::acceptDeclinedStudent - Error: ' . $e->getMessage());
            \Log::error('TutorController::acceptDeclinedStudent - Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Failed to accept student. Please try again.'], 500);
        }
    }

    public function deleteDeclinedStudent(Request $request, $studentId){
        try {
            \Log::info('TutorController::deleteDeclinedStudent - Student ID: ' . $studentId);
            \Log::info('TutorController::deleteDeclinedStudent - Current user ID: ' . auth()->id());

            $friendRequest = Friend::where('request_to', auth()->id())
                ->where('request_from', $studentId)
                ->where('is_accepted', null) // Only delete declined requests
                ->first();

            if (!$friendRequest) {
                \Log::warning('TutorController::deleteDeclinedStudent - Request not found or not declined');
                return response()->json(['error' => 'Request not found or not declined.'], 404);
            }

            // Store student name before deletion
            $studentName = $friendRequest->requester->first_name . ' ' . $friendRequest->requester->last_name;

            // Delete the friend request
            $friendRequest->delete();

            \Log::info('TutorController::deleteDeclinedStudent - Request deleted successfully');

            return response()->json([
                'success' => true,
                'message' => 'Student deleted successfully.',
                'data' => [
                    'student_id' => $studentId,
                    'student_name' => $studentName,
                    'status' => 'deleted'
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('TutorController::deleteDeclinedStudent - Error: ' . $e->getMessage());
            \Log::error('TutorController::deleteDeclinedStudent - Stack trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Failed to delete student. Please try again.'], 500);
        }
    }
    
    public function getStudentsData(Request $request){
        // Get all students from the users table where role_id = 3 (student role)
        $currentUserId = auth()->id();
        $searchTerm = $request->get('search', '');
        
        $students = User::where('role_id', 3) // Students
            ->where('is_active', true) // Only show active students
            ->whereDoesntHave('student.tutor'); // Who are NOT tutors
        
        // Only exclude current user if we have a valid authenticated user
        if ($currentUserId) {
            $students = $students->where('id', '!=', $currentUserId);
        }
        
        // Apply search filter if search term is provided
        if (!empty($searchTerm)) {
            $students = $students->where(function($query) use ($searchTerm) {
                $query->where('first_name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('last_name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('email', 'LIKE', "%{$searchTerm}%");
            });
        }
        
        $students = $students->get();
        
        // Only apply friend filtering if NOT searching (to allow declined users in search results)
        if ($currentUserId && empty($searchTerm)) {
            // Get users with pending requests (is_accepted = 0) and accepted connections (is_accepted = 1)
            // Exclude declined users (is_accepted = null) so they can appear in Find Students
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
            
            $students = $students->filter(function($student) use ($excludedUserIds) {
                return !in_array($student->id, $excludedUserIds);
            });
        }
        
        return response()->json([
            'students' => $students,
            'count' => $students->count()
        ]);
    }

    /**
     * Get tutor availabilities for the scheduler
     */
    public function getTutorAvailabilities()
    {
        try {
            $user = Auth::guard('user')->user();
            \Log::info('getTutorAvailabilities - User: ' . ($user ? $user->id : 'null'));
            \Log::info('getTutorAvailabilities - Request headers: ' . json_encode(request()->headers->all()));
            $tutorId = null;
            if ($user) {
                $student = Student::where('user_id', $user->id)->first();
                \Log::info('getTutorAvailabilities - Student: ' . ($student ? $student->id : 'null'));
                if ($student) {
                    $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
                    \Log::info('getTutorAvailabilities - Tutor ID: ' . ($tutorId ?: 'null'));
                }
            }

            if (!$tutorId) {
                \Log::warning('getTutorAvailabilities - Tutor not found for user: ' . ($user ? $user->id : 'null'));
                return response()->json([
                    'success' => false,
                    'error' => 'Tutor not found',
                    'debug' => [
                        'user_id' => $user ? $user->id : null,
                        'student_found' => $user ? (Student::where('user_id', $user->id)->exists() ? 'yes' : 'no') : 'no user'
                    ]
                ], 404);
            }
            
            $availabilities = DB::table('tutor_availabilities')
                ->join('subjects', 'subjects.id', '=', 'tutor_availabilities.subject_id')
                ->where('tutor_availabilities.tutor_id', $tutorId)
                ->orderBy('tutor_availabilities.date', 'asc')
                ->orderBy('tutor_availabilities.start_time', 'asc')
                ->get([
                    'tutor_availabilities.id',
                    'tutor_availabilities.date',
                    'tutor_availabilities.start_time',
                    'tutor_availabilities.end_time',
                    'tutor_availabilities.status',
                    'tutor_availabilities.created_at',
                    'subjects.name as subject_name'
                ]);

            $formattedAvailabilities = $availabilities->map(function ($availability) {
                return [
                    'id' => $availability->id,
                    'subject_name' => $availability->subject_name,
                    'date' => $availability->date,
                    'start_time' => $availability->start_time,
                    'end_time' => $availability->end_time,
                    'status' => $availability->status == 1 ? 'booked' : 'available',
                    'created_at' => $availability->created_at
                ];
            });

            \Log::info('getTutorAvailabilities - Returning ' . $formattedAvailabilities->count() . ' availabilities');

            return response()->json([
                'success' => true,
                'data' => $formattedAvailabilities,
                'count' => $formattedAvailabilities->count()
            ]);

        } catch (\Exception $e) {
            \Log::error('TutorController::getTutorAvailabilities - Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch tutor availabilities'
            ], 500);
        }
    }

    /**
     * Check availability conflicts for a specific date and time range
     */
    public function checkAvailabilityConflicts(Request $request)
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $request->validate([
                'date' => 'required|date',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|after:start_time',
                'subject_id' => 'required|integer|exists:subjects,id'
            ]);

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return response()->json(['error' => 'Student not found'], 404);
            }

            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            if (!$tutorId) {
                return response()->json(['error' => 'Tutor not found'], 404);
            }

            // Check for conflicts with existing availability
            $conflicts = DB::table('tutor_availabilities')
                ->where('tutor_id', $tutorId)
                ->where('date', $request->date)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                          ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                          ->orWhere(function ($q) use ($request) {
                              $q->where('start_time', '<=', $request->start_time)
                                ->where('end_time', '>=', $request->end_time);
                          });
                })
                ->get();

            return response()->json([
                'success' => true,
                'has_conflicts' => $conflicts->isNotEmpty(),
                'conflicts' => $conflicts,
                'available' => $conflicts->isEmpty()
            ]);

        } catch (\Exception $e) {
            \Log::error('TutorController::checkAvailabilityConflicts - Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to check availability conflicts'
            ], 500);
        }
    }

    /**
     * Get available time slots for a specific date
     */
    public function getAvailableTimeSlots(Request $request)
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $request->validate([
                'date' => 'required|date'
            ]);

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return response()->json(['error' => 'Student not found'], 404);
            }

            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            if (!$tutorId) {
                return response()->json(['error' => 'Tutor not found'], 404);
            }

            // Get existing availabilities for the date
            $existingAvailabilities = DB::table('tutor_availabilities')
                ->where('tutor_id', $tutorId)
                ->where('date', $request->date)
                ->get(['start_time', 'end_time']);

            // Generate all possible time slots (8:00 AM to 6:00 PM, 30-minute intervals)
            $timeSlots = [];
            $start = strtotime('08:00');
            $end = strtotime('18:00');
            
            for ($time = $start; $time < $end; $time += 1800) { // 1800 seconds = 30 minutes
                $timeStr = date('H:i', $time);
                $timeLabel = date('g:i A', $time);
                
                // Check if this time slot conflicts with existing availability
                $isAvailable = true;
                foreach ($existingAvailabilities as $availability) {
                    if ($timeStr >= $availability->start_time && $timeStr < $availability->end_time) {
                        $isAvailable = false;
                        break;
                    }
                }
                
                $timeSlots[] = [
                    'value' => $timeStr,
                    'label' => $timeLabel,
                    'available' => $isAvailable
                ];
            }

            return response()->json([
                'success' => true,
                'date' => $request->date,
                'time_slots' => $timeSlots
            ]);

        } catch (\Exception $e) {
            \Log::error('TutorController::getAvailableTimeSlots - Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to get available time slots'
            ], 500);
        }
    }

    /**
     * Show the scheduled availabilities page
     */
    public function scheduledAvailabilities(Request $request)
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return redirect()->route('login')->with('error', 'Please log in to access this page.');
            }

            // Store user ID in session for consistency
            session(['current_user_id' => $user->id]);
            \Log::info('scheduledAvailabilities: User authenticated - ID: ' . $user->id . ', Email: ' . $user->email);

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return redirect()->back()->with('error', 'Student profile not found.');
            }

            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            if (!$tutorId) {
                return redirect()->back()->with('error', 'Tutor profile not found.');
            }

            // Store tutor ID in session for consistency
            session(['current_tutor_id' => $tutorId]);
            \Log::info('scheduledAvailabilities: Found tutor ID: ' . $tutorId . ' for user: ' . $user->id);

            // Get all subjects for the filter dropdown
            $subjects = Subject::orderBy('category')->orderBy('name')->get();
            $subjectsByCategory = $subjects->groupBy('category');

            $notifications = $this->getTutorNotifications();
            return view('tutor.scheduled-availabilities', compact('subjectsByCategory', 'notifications'));

        } catch (\Exception $e) {
            \Log::error('TutorController::scheduledAvailabilities - Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to load scheduled availabilities page.');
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
     * Get scheduled availabilities with filtering and pagination
     */
    public function getScheduledAvailabilities(Request $request)
    {
        try {
            // Mark past sessions as missed before processing
            $this->markPastSessionsAsMissed();

            $user = Auth::guard('user')->user();
            if (!$user) {
                \Log::error('getScheduledAvailabilities: No authenticated user');
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            // Store user ID in session for debugging and consistency
            session(['current_user_id' => $user->id]);
            \Log::info('getScheduledAvailabilities: User authenticated - ID: ' . $user->id . ', Email: ' . $user->email);

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                \Log::error('getScheduledAvailabilities: Student not found for user ID: ' . $user->id);
                return response()->json(['error' => 'Student not found'], 404);
            }

            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            if (!$tutorId) {
                \Log::error('getScheduledAvailabilities: Tutor not found for student ID: ' . $student->id);
                return response()->json(['error' => 'Tutor not found'], 404);
            }

            // Store tutor ID in session for consistency
            session(['current_tutor_id' => $tutorId]);
            \Log::info('getScheduledAvailabilities: Found tutor ID: ' . $tutorId . ' for user: ' . $user->id);

            // Get query parameters
            $status = $request->get('status');
            $subject = $request->get('subject');
            $page = $request->get('page', 1);
            $perPage = 12;

            // First, let's check if there are any availabilities for this tutor at all
            $totalAvailabilities = DB::table('tutor_availabilities')->where('tutor_id', $tutorId)->count();
            \Log::info('getScheduledAvailabilities: Total availabilities for tutor ' . $tutorId . ': ' . $totalAvailabilities);

            // Get current date and time for filtering past availabilities
            $currentDateTime = now();
            $currentDate = $currentDateTime->format('Y-m-d');
            $currentTime = $currentDateTime->format('H:i:s');

            // Build the query
            $query = DB::table('tutor_availabilities')
                ->leftJoin('subjects', 'subjects.id', '=', 'tutor_availabilities.subject_id')
                ->leftJoin('sessions_schedules', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
                ->leftJoin('students', 'students.id', '=', 'sessions_schedules.student_id')
                ->leftJoin('users', 'users.id', '=', 'students.user_id')
                ->where('tutor_availabilities.tutor_id', $tutorId)
                ->select(
                    'tutor_availabilities.*',
                    'subjects.name as subject_name',
                    'subjects.id as subject_id',
                    'sessions_schedules.id as session_id',
                    'sessions_schedules.status as session_status',
                    'sessions_schedules.reason as reschedule_reason',
                    'sessions_schedules.new_date',
                    'sessions_schedules.new_start_time',
                    'sessions_schedules.new_end_time',
                    DB::raw("CONCAT(users.first_name, ' ', users.last_name) as student_name")
                );

            // Apply filters
            if ($status) {
                switch ($status) {
                    case 'available':
                        // tutor_availabilities.status == 0 AND sessions_schedules.status != 2 AND sessions_schedules.status != 3
                        $query->where('tutor_availabilities.status', 0)
                              ->where(function($subQuery) {
                                  $subQuery->whereNull('sessions_schedules.status')
                                           ->orWhere('sessions_schedules.status', '!=', 2)
                                           ->orWhere('sessions_schedules.status', '!=', 3);
                              })
                              // Filter out past availabilities for available status - only show future available slots
                              ->where(function($subQuery) use ($currentDate, $currentTime) {
                                  $subQuery->where('tutor_availabilities.date', '>', $currentDate)
                                           ->orWhere(function($timeQuery) use ($currentDate, $currentTime) {
                                               $timeQuery->where('tutor_availabilities.date', '=', $currentDate)
                                                        ->where('tutor_availabilities.start_time', '>', $currentTime);
                                           });
                              });
                        break;
                    case 'booked':
                        // tutor_availabilities.status == 1 AND sessions_schedules.status == 1
                        // Show all booked sessions (both future and past)
                        $query->where('tutor_availabilities.status', 1)
                              ->where('sessions_schedules.status', 1);
                        break;
                    case 'missed':
                        // Past sessions that were booked (missed sessions)
                        $query->where('tutor_availabilities.status', 1)
                              ->where('sessions_schedules.status', 4) // missed status
                              ->where(function($missedQuery) use ($currentDate, $currentTime) {
                                  $missedQuery->where(function($pastDate) use ($currentDate) {
                                      $pastDate->where('tutor_availabilities.date', '<', $currentDate);
                                  })
                                  ->orWhere(function($pastTime) use ($currentDate, $currentTime) {
                                      $pastTime->where('tutor_availabilities.date', '=', $currentDate)
                                              ->where('tutor_availabilities.start_time', '<=', $currentTime);
                                  });
                              });
                        break;
                    case 'cancelled':
                        // tutor_availabilities.status == 0 AND sessions_schedules.status == 2
                        $query->where('tutor_availabilities.status', 0)
                              ->where('sessions_schedules.status', 2);
                        break;
                    case 'rescheduled':
                        // tutor_availabilities.status == 0 AND sessions_schedules.status == 3
                        $query->where('tutor_availabilities.status', 0)
                              ->where('sessions_schedules.status', 3);
                        break;
                    case 'completed':
                        $query->where('tutor_availabilities.status', 2);
                        break;
                }
            } else {
                // If no status filter, show all availabilities but exclude past available slots
                // Only show future available slots, but keep all other statuses (booked, cancelled, rescheduled, completed, missed)
                $query->where(function($subQuery) use ($currentDate, $currentTime) {
                    $subQuery->where('tutor_availabilities.status', '!=', 0) // Not available status
                             ->orWhere(function($availableQuery) use ($currentDate, $currentTime) {
                                 // If it's available status, only show future slots
                                 $availableQuery->where('tutor_availabilities.status', 0)
                                               ->where(function($futureQuery) use ($currentDate, $currentTime) {
                                                   $futureQuery->where('tutor_availabilities.date', '>', $currentDate)
                                                              ->orWhere(function($timeQuery) use ($currentDate, $currentTime) {
                                                                  $timeQuery->where('tutor_availabilities.date', '=', $currentDate)
                                                                           ->where('tutor_availabilities.start_time', '>', $currentTime);
                                                              });
                                               });
                             });
                });
            }

            if ($subject) {
                $query->where('tutor_availabilities.subject_id', $subject);
            }

            // Get total count for pagination
            $totalCount = $query->count();
            \Log::info('getScheduledAvailabilities: Query total count: ' . $totalCount);
            
            // Debug: Log the SQL query for rescheduled status
            if ($status === 'rescheduled') {
                \Log::info('Rescheduled query SQL: ' . $query->toSql());
                \Log::info('Rescheduled query bindings: ' . json_encode($query->getBindings()));
            }

            // Apply pagination
            $availabilities = $query
                ->orderBy('tutor_availabilities.date', 'desc')
                ->orderBy('tutor_availabilities.start_time', 'asc')
                ->offset(($page - 1) * $perPage)
                ->limit($perPage)
                ->get();

            \Log::info('getScheduledAvailabilities: Retrieved ' . $availabilities->count() . ' availabilities');

            // Format the data
            $formattedAvailabilities = $availabilities->map(function ($availability) use ($currentDate, $currentTime) {
                // Determine status based on tutor_availabilities and sessions_schedules status
                $status = 'available'; // Default
                
                if ($availability->status == 0) {
                    // tutor_availabilities.status == 0
                    if ($availability->session_status == 2) {
                        // Check if it's a declined reschedule or student cancellation
                        if ($availability->reschedule_reason === 'Reschedule request declined by tutor') {
                            $status = 'cancelled'; // Only declined reschedules show as cancelled
                        } else {
                            $status = 'available'; // Student cancellations make the slot available again
                        }
                    } elseif ($availability->session_status == 3) {
                        $status = 'rescheduled';
                    } else {
                        $status = 'available';
                    }
                } elseif ($availability->status == 1 && $availability->session_status == 1) {
                    // tutor_availabilities.status == 1 && sessions_schedules.status == 1
                    $status = 'booked';
                } elseif ($availability->status == 1 && $availability->session_status == 4) {
                    // tutor_availabilities.status == 1 && sessions_schedules.status == 4
                    $status = 'missed';
                } elseif ($availability->status == 2) {
                    $status = 'completed';
                }

                // Get reschedule data from database if available
                $rescheduleData = null;
                if ($status === 'rescheduled' && $availability->session_id) {
                    // Check if we have data in the new database columns
                    if ($availability->new_date && $availability->new_start_time && $availability->new_end_time) {
                        $rescheduleData = [
                            'new_date' => $availability->new_date,
                            'new_start_time' => $availability->new_start_time,
                            'new_end_time' => $availability->new_end_time,
                            'reason' => $availability->reschedule_reason
                        ];
                    } else {
                        // Fallback to session storage for old reschedule requests
                        $rescheduleData = session('reschedule_request_' . $availability->session_id);
                    }
                    
                    // Debug logging
                    \Log::info('Reschedule data retrieval:', [
                        'session_id' => $availability->session_id,
                        'database_data' => [
                            'new_date' => $availability->new_date,
                            'new_start_time' => $availability->new_start_time,
                            'new_end_time' => $availability->new_end_time
                        ],
                        'session_data' => session('reschedule_request_' . $availability->session_id),
                        'final_reschedule_data' => $rescheduleData
                    ]);
                }

                return [
                    'id' => $availability->id,
                    'subject_name' => $availability->subject_name,
                    'subject_id' => $availability->subject_id,
                    'date' => $availability->date,
                    'start_time' => $availability->start_time,
                    'end_time' => $availability->end_time,
                    'status' => $status,
                    'student_name' => $availability->student_name,
                    'session_id' => $availability->session_id,
                    'created_at' => $availability->created_at,
                    'reschedule_reason' => $availability->reschedule_reason,
                    'reschedule_data' => $rescheduleData
                ];
            });

            // Get statistics - use separate queries to avoid query builder state issues
            $statistics = [
                'total' => DB::table('tutor_availabilities')->where('tutor_id', $tutorId)->count(),
                'available' => DB::table('tutor_availabilities')
                    ->where('tutor_id', $tutorId)
                    ->where('status', 0)
                    ->whereNotExists(function($query) {
                        $query->select(DB::raw(1))
                              ->from('sessions_schedules')
                              ->whereColumn('sessions_schedules.tutor_availability_id', 'tutor_availabilities.id')
                              ->whereIn('sessions_schedules.status', [2, 3]);
                    })
                    ->count(),
                'completed' => DB::table('tutor_availabilities')->where('tutor_id', $tutorId)->where('status', 2)->count()
            ];
            
            // Count booked sessions where BOTH tutor_availabilities.status = 1 AND sessions_schedules.status = 1
            $bookedCount = DB::table('sessions_schedules')
                ->join('tutor_availabilities', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
                ->where('tutor_availabilities.tutor_id', $tutorId)
                ->where('tutor_availabilities.status', 1) // availability is booked
                ->where('sessions_schedules.status', 1)   // session is booked
                ->count();
            
            // Count rescheduled sessions (status = 3)
            $rescheduledCount = DB::table('sessions_schedules')
                ->join('tutor_availabilities', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
                ->where('tutor_availabilities.tutor_id', $tutorId)
                ->where('sessions_schedules.status', 3)   // session is rescheduled
                ->count();
            
            // Count canceled sessions (only declined reschedules, not student cancellations)
            $canceledCount = DB::table('sessions_schedules')
                ->join('tutor_availabilities', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
                ->where('tutor_availabilities.tutor_id', $tutorId)
                ->where('sessions_schedules.status', 2)   // session is canceled
                ->where('sessions_schedules.reason', 'Reschedule request declined by tutor')   // only declined reschedules
                ->count();
            
            // Count missed sessions (status = 4)
            $missedCount = DB::table('sessions_schedules')
                ->join('tutor_availabilities', 'sessions_schedules.tutor_availability_id', '=', 'tutor_availabilities.id')
                ->where('tutor_availabilities.tutor_id', $tutorId)
                ->where('sessions_schedules.status', 4) // missed status
                ->where('tutor_availabilities.status', 1)
                ->count();
            
            $statistics['booked'] = $bookedCount;
            $statistics['missed'] = $missedCount;
            $statistics['rescheduled'] = $rescheduledCount;
            $statistics['canceled'] = $canceledCount;

            return response()->json([
                'success' => true,
                'data' => $formattedAvailabilities,
                'statistics' => $statistics,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $totalCount,
                    'last_page' => ceil($totalCount / $perPage)
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('TutorController::getScheduledAvailabilities - Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch scheduled availabilities'
            ], 500);
        }
    }

    /**
     * Accept a reschedule request
     */
    public function acceptReschedule(Request $request)
    {
        try {
            // Debug logging
            \Log::info('AcceptReschedule Request Data:', $request->all());
            \Log::info('AcceptReschedule Raw Input: ' . $request->getContent());
            \Log::info('AcceptReschedule Headers:', $request->headers->all());
            
            $request->validate([
                'session_id' => 'required|exists:sessions_schedules,id',
                'new_date' => 'required|date',
                'new_start_time' => 'required|date_format:H:i:s',
                'new_end_time' => 'required|date_format:H:i:s|after:new_start_time'
            ]);

            $user = Auth::guard('user')->user();
            $student = Student::where('user_id', $user->id)->first();
            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');

            $sessionSchedule = SessionSchedule::find($request->session_id);
            
            // Verify this is the tutor's session
            if ($sessionSchedule->tutor_id != $tutorId) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to accept this reschedule request.'
                ], 403);
            }

            // Check if this is a reschedule request
            if ($sessionSchedule->status != 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'This is not a reschedule request.'
                ], 400);
            }

            // Validate for conflicts with existing availabilities
            $conflictExists = TutorAvailability::where('tutor_id', $tutorId)
                ->where('date', $request->new_date)
                ->where('status', '!=', 0) // Not cancelled
                ->where(function($query) use ($request) {
                    $query->where(function($timeQuery) use ($request) {
                        // Check if new time overlaps with existing time
                        $timeQuery->where('start_time', '<', $request->new_end_time)
                                 ->where('end_time', '>', $request->new_start_time);
                    });
                })
                ->exists();

            if ($conflictExists) {
                // Auto-decline the reschedule request due to conflict
                DB::beginTransaction();
                try {
                    // Update tutor availability status to 0 (cancelled)
                    $tutorAvailability = TutorAvailability::find($sessionSchedule->tutor_availability_id);
                    if ($tutorAvailability) {
                        $tutorAvailability->update(['status' => 0]);
                    }

                    // Delete the session schedule
                    $sessionSchedule->delete();

                    DB::commit();

                    return response()->json([
                        'success' => false,
                        'message' => 'The requested time conflicts with an existing availability. The reschedule request has been automatically declined.',
                        'auto_declined' => true
                    ], 400);
                } catch (\Exception $e) {
                    DB::rollback();
                    throw $e;
                }
            }

            DB::beginTransaction();

            try {
                // Get reschedule data from database or session storage
                $rescheduleData = null;
                if ($sessionSchedule->new_date && $sessionSchedule->new_start_time && $sessionSchedule->new_end_time) {
                    // Use database data
                    $rescheduleData = [
                        'new_date' => $sessionSchedule->new_date,
                        'new_start_time' => $sessionSchedule->new_start_time,
                        'new_end_time' => $sessionSchedule->new_end_time
                    ];
                } else {
                    // Fallback to session storage for old reschedule requests
                    $rescheduleData = session('reschedule_request_' . $sessionSchedule->id);
                    if (!$rescheduleData) {
                        throw new \Exception('Reschedule data not found in database or session');
                    }
                }

                // Validate that the requested time matches the reschedule data
                if ($rescheduleData['new_date'] !== $request->new_date || 
                    $rescheduleData['new_start_time'] !== $request->new_start_time || 
                    $rescheduleData['new_end_time'] !== $request->new_end_time) {
                    throw new \Exception('Reschedule data mismatch');
                }

                // Update the existing tutor availability with the new date/time
                $tutorAvailability = TutorAvailability::find($sessionSchedule->tutor_availability_id);
                $tutorAvailability->update([
                    'date' => $request->new_date,
                    'start_time' => $request->new_start_time,
                    'end_time' => $request->new_end_time,
                    'status' => 1 // booked
                ]);

                // Update session schedule status to booked and clear reschedule data
                $sessionSchedule->update([
                    'status' => 1, // booked
                    'reason' => null, // clear reason since it's accepted
                    'new_date' => null, // clear reschedule data
                    'new_start_time' => null,
                    'new_end_time' => null
                ]);
                
                // Create notification for tutor
                TutorNotification::create([
                    'tutor_id' => $tutorId,
                    'type' => 'reschedule_accepted',
                    'message' => 'You accepted a reschedule request. Session updated to ' . $request->new_date . ' at ' . $request->new_start_time . '.',
                    'is_read' => false,
                ]);
                
                // Create notification for student
                $student = Student::find($sessionSchedule->student_id);
                if ($student) {
                    StudentNotification::create([
                        'student_id' => $student->id,
                        'type' => 'reschedule_accepted',
                        'message' => 'Your reschedule request was accepted. Session updated to ' . $request->new_date . ' at ' . $request->new_start_time . '.',
                        'is_read' => false,
                    ]);
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Reschedule request accepted successfully.'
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
            \Log::error('Error accepting reschedule: ' . $e->getMessage(), [
                'session_id' => $request->session_id,
                'tutor_id' => $tutorId ?? null,
                'error' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while accepting the reschedule request. Please try again.'
            ], 500);
        }
    }

    /**
     * Decline a reschedule request
     */
    public function declineReschedule(Request $request)
    {
        try {
            $request->validate([
                'session_id' => 'required|exists:sessions_schedules,id'
            ]);

            $user = Auth::guard('user')->user();
            $student = Student::where('user_id', $user->id)->first();
            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');

            $sessionSchedule = SessionSchedule::find($request->session_id);
            
            // Verify this is the tutor's session
            if ($sessionSchedule->tutor_id != $tutorId) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to decline this reschedule request.'
                ], 403);
            }

            // Check if this is a reschedule request
            if ($sessionSchedule->status != 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'This is not a reschedule request.'
                ], 400);
            }

            DB::beginTransaction();

            try {
                // Update tutor availability status to 0 (cancelled)
                $tutorAvailability = TutorAvailability::find($sessionSchedule->tutor_availability_id);
                if ($tutorAvailability) {
                    $tutorAvailability->update(['status' => 0]);
                }

                // Update session schedule status to cancelled (status = 2) with reason
                $sessionSchedule->update([
                    'status' => 2, // cancelled
                    'reason' => 'Reschedule request declined by tutor',
                    'new_date' => null, // clear reschedule data
                    'new_start_time' => null,
                    'new_end_time' => null
                ]);
                
                // Create notification for tutor
                TutorNotification::create([
                    'tutor_id' => $tutorId,
                    'type' => 'reschedule_declined',
                    'message' => 'You declined a reschedule request. The session has been cancelled.',
                    'is_read' => false,
                ]);
                
                // Create notification for student
                $student = Student::find($sessionSchedule->student_id);
                if ($student) {
                    StudentNotification::create([
                        'student_id' => $student->id,
                        'type' => 'reschedule_declined',
                        'message' => 'Your reschedule request was declined. The session has been cancelled.',
                        'is_read' => false,
                    ]);
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Reschedule request declined successfully.'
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
            \Log::error('Error declining reschedule: ' . $e->getMessage(), [
                'session_id' => $request->session_id,
                'tutor_id' => $tutorId ?? null,
                'error' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while declining the reschedule request. Please try again.'
            ], 500);
        }
    }

    /**
     * Get a single scheduled availability for editing
     */
    public function getScheduledAvailability($id)
    {
        try {
            \Log::info('getScheduledAvailability called with ID: ' . $id);
            
            $user = Auth::guard('user')->user();
            if (!$user) {
                \Log::error('getScheduledAvailability: No authenticated user');
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            \Log::info('getScheduledAvailability: User authenticated - ID: ' . $user->id);

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                \Log::error('getScheduledAvailability: Student not found for user ID: ' . $user->id);
                return response()->json(['error' => 'Student not found'], 404);
            }

            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            if (!$tutorId) {
                \Log::error('getScheduledAvailability: Tutor not found for student ID: ' . $student->id);
                return response()->json(['error' => 'Tutor not found'], 404);
            }

            \Log::info('getScheduledAvailability: Found tutor ID: ' . $tutorId . ' for user: ' . $user->id);

            $availability = DB::table('tutor_availabilities')
                ->join('subjects', 'subjects.id', '=', 'tutor_availabilities.subject_id')
                ->where('tutor_availabilities.id', $id)
                ->where('tutor_availabilities.tutor_id', $tutorId)
                ->select(
                    'tutor_availabilities.id',
                    'tutor_availabilities.date',
                    'tutor_availabilities.start_time',
                    'tutor_availabilities.end_time',
                    'tutor_availabilities.subject_id',
                    'tutor_availabilities.status',
                    'subjects.name as subject_name'
                )
                ->first();

            if (!$availability) {
                \Log::error('getScheduledAvailability: Availability not found for ID: ' . $id . ' and tutor ID: ' . $tutorId);
                return response()->json(['error' => 'Availability not found'], 404);
            }

            \Log::info('getScheduledAvailability: Found availability:', (array)$availability);

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $availability->id,
                    'date' => $availability->date,
                    'start_time' => $availability->start_time,
                    'end_time' => $availability->end_time,
                    'subject_id' => $availability->subject_id,
                    'subject_name' => $availability->subject_name,
                    'status' => $availability->status
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('TutorController::getScheduledAvailability - Error: ' . $e->getMessage());
            \Log::error('TutorController::getScheduledAvailability - Stack trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch availability'
            ], 500);
        }
    }

    /**
     * Update a scheduled availability
     */
    public function updateScheduledAvailability(Request $request, $id)
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $request->validate([
                'date' => 'required|date',
                'start_time' => 'required|date_format:H:i',
                'end_time' => 'required|date_format:H:i|after:start_time',
                'subject_id' => 'required|integer|exists:subjects,id'
            ]);

            // Time range validation (8 AM - 6 PM)
            if ($request->start_time < '08:00' || $request->end_time > '18:00') {
                return response()->json([
                    'success' => false,
                    'message' => 'Schedule must be between 08:00 and 18:00.'
                ], 422);
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return response()->json(['error' => 'Student not found'], 404);
            }

            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            if (!$tutorId) {
                return response()->json(['error' => 'Tutor not found'], 404);
            }

            // Check if availability exists and belongs to the tutor
            $availability = DB::table('tutor_availabilities')
                ->where('id', $id)
                ->where('tutor_id', $tutorId)
                ->first();

            if (!$availability) {
                return response()->json(['error' => 'Availability not found'], 404);
            }

            // Check for conflicts with other availabilities (excluding current one)
            $conflicts = DB::table('tutor_availabilities')
                ->where('tutor_id', $tutorId)
                ->where('id', '!=', $id)
                ->where('date', $request->date)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                          ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                          ->orWhere(function ($q) use ($request) {
                              $q->where('start_time', '<=', $request->start_time)
                                ->where('end_time', '>=', $request->end_time);
                          });
                })
                ->exists();

            if ($conflicts) {
                return response()->json([
                    'success' => false,
                    'message' => 'This time slot conflicts with another availability'
                ], 422);
            }

            // Update the availability
            DB::table('tutor_availabilities')
                ->where('id', $id)
                ->update([
                    'date' => $request->date,
                    'start_time' => $request->start_time,
                    'end_time' => $request->end_time,
                    'subject_id' => $request->subject_id,
                    'updated_at' => now()
                ]);

            // Create notification for availability update
            TutorNotification::create([
                'tutor_id' => $tutorId,
                'type' => 'availability_updated',
                'message' => 'Availability updated for ' . Subject::find($request->subject_id)->name . ' on ' . $request->date . ' from ' . $request->start_time . ' to ' . $request->end_time . '.',
                'is_read' => false,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Availability updated successfully'
            ]);

        } catch (\Exception $e) {
            \Log::error('TutorController::updateScheduledAvailability - Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to update availability'
            ], 500);
        }
    }

    /**
     * Delete a scheduled availability
     */
    public function deleteScheduledAvailability($id)
    {
        try {
            \Log::info('TutorController::deleteScheduledAvailability - Starting deletion for ID: ' . $id);
            
            $user = Auth::guard('user')->user();
            if (!$user) {
                \Log::warning('TutorController::deleteScheduledAvailability - Unauthorized access attempt');
                return response()->json(['success' => false, 'error' => 'Unauthorized'], 401);
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                \Log::warning('TutorController::deleteScheduledAvailability - Student not found for user ID: ' . $user->id);
                return response()->json(['success' => false, 'error' => 'Student not found'], 404);
            }

            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            if (!$tutorId) {
                \Log::warning('TutorController::deleteScheduledAvailability - Tutor not found for student ID: ' . $student->id);
                return response()->json(['success' => false, 'error' => 'Tutor not found'], 404);
            }

            // Check if availability exists and belongs to the tutor
            $availability = DB::table('tutor_availabilities')
                ->where('id', $id)
                ->where('tutor_id', $tutorId)
                ->first();

            if (!$availability) {
                \Log::warning('TutorController::deleteScheduledAvailability - Availability not found for ID: ' . $id . ', Tutor ID: ' . $tutorId);
                return response()->json(['success' => false, 'error' => 'Availability not found'], 404);
            }

            // Get subject information for notification
            $subject = Subject::find($availability->subject_id);

            \Log::info('TutorController::deleteScheduledAvailability - Found availability, checking for sessions');

            // Check if there are any sessions scheduled for this availability
            $hasSessions = DB::table('sessions_schedules')
                ->where('tutor_availability_id', $id)
                ->where('status', '!=', 2) // 2 = cancelled
                ->exists();

            if ($hasSessions) {
                \Log::info('TutorController::deleteScheduledAvailability - Found sessions, cancelling them');
                // Cancel any scheduled sessions
                $cancelledCount = DB::table('sessions_schedules')
                    ->where('tutor_availability_id', $id)
                    ->update([
                        'status' => 2, // 2 = cancelled
                        'reason' => 'Availability deleted by tutor',
                        'updated_at' => now()
                    ]);
                \Log::info('TutorController::deleteScheduledAvailability - Cancelled ' . $cancelledCount . ' sessions');
            }

            // Delete the availability
            $deleted = DB::table('tutor_availabilities')->where('id', $id)->delete();
            
            if ($deleted) {
                // Create notification for availability deletion
                TutorNotification::create([
                    'tutor_id' => $tutorId,
                    'type' => 'availability_deleted',
                    'message' => 'Availability deleted for ' . ($subject ? $subject->name : 'Unknown Subject') . ' on ' . $availability->date . ' from ' . $availability->start_time . ' to ' . $availability->end_time . '.',
                    'is_read' => false,
                ]);

                \Log::info('TutorController::deleteScheduledAvailability - Successfully deleted availability ID: ' . $id);
                return response()->json([
                    'success' => true,
                    'message' => 'Availability deleted successfully'
                ]);
            } else {
                \Log::error('TutorController::deleteScheduledAvailability - Failed to delete availability ID: ' . $id);
                return response()->json([
                    'success' => false,
                    'error' => 'Failed to delete availability'
                ], 500);
            }

        } catch (\Exception $e) {
            \Log::error('TutorController::deleteScheduledAvailability - Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to delete availability'
            ], 500);
        }
    }

    /**
     * Get existing availabilities for the current tutor on a specific date
     */
    public function getExistingAvailabilities(Request $request)
    {
        try {
            $user = Auth::guard('user')->user();
            if (!$user) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            $student = Student::where('user_id', $user->id)->first();
            if (!$student) {
                return response()->json(['error' => 'Student not found'], 404);
            }

            $tutorId = DB::table('tutors')->where('student_id', $student->id)->value('id');
            if (!$tutorId) {
                return response()->json(['error' => 'Tutor not found'], 404);
            }

            $date = $request->input('date');
            if (!$date) {
                return response()->json(['error' => 'Date is required'], 400);
            }

            // Get existing availabilities for this tutor on this date
            $availabilities = DB::table('tutor_availabilities')
                ->where('tutor_id', $tutorId)
                ->where('date', $date)
                ->whereIn('status', [0, 1]) // Both available (0) and booked (1) are considered existing
                ->select('id', 'start_time', 'end_time', 'status')
                ->get();

            return response()->json([
                'success' => true,
                'availabilities' => $availabilities
            ]);

        } catch (\Exception $e) {
            \Log::error('TutorController::getExistingAvailabilities - Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch existing availabilities'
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

            $tutor = Tutor::where('student_id', $student->id)->first();
            if (!$tutor) {
                return response()->json(['success' => false, 'message' => 'Tutor not found'], 404);
            }

            $notification = TutorNotification::where('id', $notificationId)
                ->where('tutor_id', $tutor->id)
                ->where('is_read', false)
                ->first();

            if (!$notification) {
                return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
            }

            $notification->update(['is_read' => true]);

            return response()->json(['success' => true, 'message' => 'Notification marked as read']);

        } catch (\Exception $e) {
            \Log::error('Error marking tutor notification as read: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'An error occurred'], 500);
        }
    }
    
}
