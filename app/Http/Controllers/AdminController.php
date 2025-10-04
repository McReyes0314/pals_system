<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Log;
use Illuminate\Support\Facades\DB;
use Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\AccountActivation;
use App\Mail\AccountDeactivation;
use App\Mail\PalsMail;
use App\Models\AdminNotification;

class AdminController extends BaseController
{
    /**
     * Cache duration in minutes
     */
    private $cacheDuration = 5;

    /**
     * Get cached admin profile data or fetch from database
     */
    protected function getCachedAdminProfile()
    {
        $userId = Auth::guard('user')->id();
        $cacheKey = "admin_profile_{$userId}";
        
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
        return $this->fetchAndCacheAdminProfile($userId, $cacheKey);
    }

    /**
     * Fetch admin profile data from database and cache it
     */
    protected function fetchAndCacheAdminProfile($userId, $cacheKey)
    {
        try {
            $user = Auth::guard('user')->user();
            
            $profileData = [
                'user' => $user
            ];
            
            // Cache the data with timestamp
            session([$cacheKey => [
                'data' => $profileData,
                'cached_at' => time()
            ]]);
            
            return $profileData;
        } catch (\Exception $e) {
            \Log::error('AdminController::fetchAndCacheAdminProfile - Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get cached admin notifications or fetch from database
     */
    protected function getCachedAdminNotifications()
    {
        $cacheKey = "admin_notifications";
        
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
        return $this->fetchAndCacheAdminNotifications($cacheKey);
    }

    /**
     * Fetch admin notifications from database and cache them
     */
    protected function fetchAndCacheAdminNotifications($cacheKey)
    {
        try {
            // Get admin notifications (unread first, then by date)
            $notifications = AdminNotification::orderBy('is_read', 'asc')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            // Cache the data with timestamp
            session([$cacheKey => [
                'data' => $notifications,
                'cached_at' => time()
            ]]);

            return $notifications;
        } catch (\Exception $e) {
            \Log::error('AdminController::fetchAndCacheAdminNotifications - Error: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Get cached student accounts data or fetch from database
     */
    protected function getCachedStudentAccounts($studentSearch = null)
    {
        $cacheKey = "student_accounts_" . md5($studentSearch ?? 'all');
        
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
        return $this->fetchAndCacheStudentAccounts($studentSearch, $cacheKey);
    }

    /**
     * Fetch student accounts from database and cache them
     */
    protected function fetchAndCacheStudentAccounts($studentSearch, $cacheKey)
    {
        try {
            // Student accounts list with optional search (role_id = 3 for students)
            $studentsListQuery = User::with(['role', 'student'])->where('role_id', 3);
            if (!empty($studentSearch)) {
                $studentsListQuery->where(function($q) use ($studentSearch) {
                    $q->where('first_name', 'like', "%{$studentSearch}%")
                      ->orWhere('last_name', 'like', "%{$studentSearch}%")
                      ->orWhere('email', 'like', "%{$studentSearch}%");
                });
            }
            $students = $studentsListQuery->orderBy('first_name')->orderBy('last_name')->get();

            // Cache the data with timestamp
            session([$cacheKey => [
                'data' => $students,
                'cached_at' => time()
            ]]);

            return $students;
        } catch (\Exception $e) {
            \Log::error('AdminController::fetchAndCacheStudentAccounts - Error: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Get cached admin accounts data or fetch from database
     */
    protected function getCachedAdminAccounts($adminSearch = null)
    {
        $cacheKey = "admin_accounts_" . md5($adminSearch ?? 'all');
        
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
        return $this->fetchAndCacheAdminAccounts($adminSearch, $cacheKey);
    }

    /**
     * Fetch admin accounts from database and cache them
     */
    protected function fetchAndCacheAdminAccounts($adminSearch, $cacheKey)
    {
        try {
            // Admin accounts list with optional search (limit to role 1 or 2)
            $adminsListQuery = User::with('role')->whereIn('role_id', [1, 2]);
            if (!empty($adminSearch)) {
                $adminsListQuery->where(function($q) use ($adminSearch) {
                    $q->where('first_name', 'like', "%{$adminSearch}%")
                      ->orWhere('last_name', 'like', "%{$adminSearch}%")
                      ->orWhere('email', 'like', "%{$adminSearch}%");
                });
            }
            $admins = $adminsListQuery->orderBy('first_name')->orderBy('last_name')->get();

            // Cache the data with timestamp
            session([$cacheKey => [
                'data' => $admins,
                'cached_at' => time()
            ]]);

            return $admins;
        } catch (\Exception $e) {
            \Log::error('AdminController::fetchAndCacheAdminAccounts - Error: ' . $e->getMessage());
            return collect([]);
        }
    }

    /**
     * Clear admin profile cache
     */
    protected function clearAdminProfileCache($userId = null)
    {
        $userId = $userId ?? Auth::guard('user')->id();
        $cacheKey = "admin_profile_{$userId}";
        session()->forget($cacheKey);
    }

    /**
     * Clear admin notifications cache
     */
    protected function clearAdminNotificationsCache()
    {
        $cacheKey = "admin_notifications";
        session()->forget($cacheKey);
    }

    /**
     * Clear student accounts cache
     */
    protected function clearStudentAccountsCache()
    {
        // Clear all student account caches (different search terms)
        $sessionKeys = array_keys(session()->all());
        foreach ($sessionKeys as $key) {
            if (strpos($key, 'student_accounts_') === 0) {
                session()->forget($key);
            }
        }
    }

    /**
     * Clear admin accounts cache
     */
    protected function clearAdminAccountsCache()
    {
        // Clear all admin account caches (different search terms)
        $sessionKeys = array_keys(session()->all());
        foreach ($sessionKeys as $key) {
            if (strpos($key, 'admin_accounts_') === 0) {
                session()->forget($key);
            }
        }
    }

    /**
     * Clear all admin caches
     */
    protected function clearAllAdminCaches($userId = null)
    {
        $this->clearAdminProfileCache($userId);
        $this->clearAdminNotificationsCache();
        $this->clearStudentAccountsCache();
        $this->clearAdminAccountsCache();
    }

    /**
     * Get cached user data for views (used in sidebar and other components)
     */
    protected function getCachedUserForViews()
    {
        $cachedProfile = $this->getCachedAdminProfile();
        
        if ($cachedProfile && isset($cachedProfile['user'])) {
            return $cachedProfile['user'];
        }
        
        // Fallback to direct database query if cache fails
        return Auth::guard('user')->user();
    }

    public function dashboard(Request $request)
    {
        $selectedAdminId = $request->query('admin_id');
        $adminSearch = $request->query('admin_search');

        $adminsWithLogs = User::whereIn('role_id', [1, 2])
            ->whereHas('logs')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $logsQuery = Log::with('user')
            ->whereHas('user', function($q) {
                $q->whereIn('role_id', [1, 2]);
            });

        if (!empty($selectedAdminId)) {
            $logsQuery->where('admin_id', $selectedAdminId);
        }

        $logs = $logsQuery->orderBy('created_at', 'desc')->get();

        // Use cached admin accounts data
        $admins = $this->getCachedAdminAccounts($adminSearch);

        // Use cached admin notifications
        $notifications = $this->getCachedAdminNotifications();
        
        // Get cached user data for sidebar
        $user = $this->getCachedUserForViews();

        return view('admin.dashboard', compact('logs', 'adminsWithLogs', 'selectedAdminId', 'admins', 'adminSearch', 'notifications', 'user'));
    }

    public function addAdmin(Request $request){
        // Only allow administrators to add admins
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8'
        ]);

        $roleId = DB::table('roles')->where('role_name', 'Admin')->value('id');

        User::create([
            'first_name' => $request->first_name, 
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $roleId,
            'is_active' => true
        ]);

        // Send admin account activation email
        try {
            PalsMail::sendAdminAccountActivation(
                $request->email, 
                $request->first_name . ' ' . $request->last_name
            );
        } catch (\Exception $e) {
            // Log the error but don't fail the admin creation
            \Log::error('Failed to send admin activation email: ' . $e->getMessage());
        }

        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => 'Added a new admin'
        ]);  

        AdminNotification::create([
            'type' => 'Admin Added',
            'content' => "New admin account {$request->first_name} {$request->last_name} has been added."
        ]);

        // Clear caches since admin data has been modified
        $this->clearAdminAccountsCache();
        $this->clearAdminNotificationsCache();

        return redirect(url('admin/admin_accounts'))->with('success', 'Admin added successfully.');
    }

    public function removeAdmin(Request $request){
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'admin_id' => 'required|exists:users,id'
        ]);

        $admin = User::find($request->admin_id);
        if (!$admin) {
            return redirect(url('admin/admin_accounts'))->with('error', 'Admin not found.');
        }

        // Prevent self-removal
        if ((int)$admin->id === (int)$currentUser->id) {
            return redirect(url('admin/admin_accounts'))->with('error', 'You cannot remove your own account.');
        }

        // Optional: prevent removing other administrators (role_id == 1). Comment out if allowed.
        if ((int)$admin->role_id === 1) {
            return redirect(url('admin/admin_accounts'))->with('error', 'You cannot remove another administrator.');
        }

        $adminName = $admin->first_name . " " . $admin->last_name;
        $admin->delete();

        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => 'Removed an admin'
        ]);

        AdminNotification::create([
            'type' => 'Admin Removed',
            'content' => "Admin account {$adminName} has been removed."
        ]);

        // Clear caches since admin data has been modified
        $this->clearAdminAccountsCache();
        $this->clearAdminNotificationsCache();

        return redirect(url('admin/admin_accounts'))->with('success', 'Admin removed successfully.');
    }

    public function activateAdmin(Request $request){
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1])) {
            abort(403, 'Unauthorized');
        }
        
        $request->validate([
            'admin_id' => 'required|exists:users,id'
        ]);

        $admin = User::find($request->admin_id);
        if (!$admin) {
            return redirect(url('admin/admin_accounts'))->with('error', 'Admin not found.');
        }
        
        // Toggle the is_active status
        $admin->is_active = !$admin->is_active;
        $admin->save();
        
        $adminName = $admin->first_name . " " . $admin->last_name;
        $action = $admin->is_active ? 
            "Activated admin account: {$adminName}" : 
            "Deactivated admin account: {$adminName}";

        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => $action
        ]);

        AdminNotification::create([
            'type' => $admin->is_active ? 'Account Activated' : 'Account Deactivated',
            'content' => "Admin account {$adminName} has been {$statusText}."
        ]);

        // Clear caches since admin data has been modified
        $this->clearAdminAccountsCache();
        $this->clearAdminNotificationsCache();

        $statusText = $admin->is_active ? 'activated' : 'deactivated';
        return redirect(url('admin/admin_accounts'))->with('success', "User account {$statusText} successfully.");
    }

    public function editAdmin(Request $request){
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'admin_id' => 'required|exists:users,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $request->admin_id,
        ]);

        $admin = User::find($request->admin_id);
        if (!$admin) {
            return redirect(url('admin/admin_accounts'))->with('error', 'Admin not found.');
        }

        $admin->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
        ]);

        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => 'Edited an admin'
        ]);

        AdminNotification::create([
            'type' => 'Admin Edited',
            'content' => "Admin account {$request->first_name} {$request->last_name} has been edited."
        ]);

        // Clear caches since admin data has been modified
        $this->clearAdminAccountsCache();
        $this->clearAdminNotificationsCache();

        return redirect(url('admin/admin_accounts'))->with('success', 'Admin edited successfully.');
    }

    public function admin_accounts(Request $request)
    {
        $adminSearch = $request->query('admin_search');

        // Use cached admin accounts data
        $admins = $this->getCachedAdminAccounts($adminSearch);

        // Use cached admin notifications
        $notifications = $this->getCachedAdminNotifications();
        
        // Get cached user data for sidebar
        $user = $this->getCachedUserForViews();
        
        return view('admin.admin_accounts', compact('admins', 'adminSearch', 'notifications', 'user'));
    }

    public function logs(Request $request)
    {
        $selectedAdminId = $request->query('admin_id');

        $adminsWithLogs = User::whereIn('role_id', [1, 2])
            ->whereHas('logs')
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $logsQuery = Log::with('user')
            ->whereHas('user', function($q) {
                $q->whereIn('role_id', [1, 2]);
            });

        if (!empty($selectedAdminId)) {
            $logsQuery->where('admin_id', $selectedAdminId);
        }

        $logs = $logsQuery->orderBy('created_at', 'desc')->get();

        // Use cached admin notifications
        $notifications = $this->getCachedAdminNotifications();
        
        // Get cached user data for sidebar
        $user = $this->getCachedUserForViews();
        
        return view('admin.logs', compact('logs', 'adminsWithLogs', 'selectedAdminId', 'notifications', 'user'));
    }

    public function profile()
    {
        // Get cached admin profile data
        $cachedProfile = $this->getCachedAdminProfile();
        
        if ($cachedProfile) {
            $user = $cachedProfile['user'];
        } else {
            // Fallback to direct database query if cache fails
            $user = Auth::guard('user')->user();
        }
        
        // Use cached admin notifications
        $notifications = $this->getCachedAdminNotifications();
        
        return view('admin.profile', compact('user', 'notifications'));
    }

    public function student_accounts(Request $request)
    {
        $studentSearch = $request->query('student_search');

        // Use cached student accounts data (includes student IDs)
        $students = $this->getCachedStudentAccounts($studentSearch);

        // Use cached admin notifications
        $notifications = $this->getCachedAdminNotifications();
        
        // Get cached user data for sidebar
        $user = $this->getCachedUserForViews();
        
        return view('admin.student_accounts', compact('students', 'studentSearch', 'notifications', 'user'));
    }

    public function activateStudent(Request $request)
    {
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1, 2])) {
            abort(403, 'Unauthorized');
        }
        
        $request->validate([
            'student_id' => 'required|exists:users,id'
        ]);

        $student = User::find($request->student_id);
        if (!$student) {
            return redirect(url('admin/student_accounts'))->with('error', 'Student not found.');
        }
        
        // Toggle the is_active status
        $student->is_active = !$student->is_active;
        $student->save();
        
        $studentName = $student->first_name . " " . $student->last_name;
        $action = $student->is_active ? 
            "Activated student account: {$studentName}" : 
            "Deactivated student account: {$studentName}";

        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => $action
        ]);

        if ($student->is_active) {
            try {
                Mail::to($student->email)->send(new AccountActivation($studentName));
            } catch (\Exception $e) {
                \Log::error('Failed to send account activation email: ' . $e->getMessage());
            }

            AdminNotification::create([
                'type' => 'Account Activated',
                'content' => "Student account {$studentName} has been activated."
            ]);
        } else {
            try {
                Mail::to($student->email)->send(new AccountDeactivation($studentName));
            } catch (\Exception $e) {
                \Log::error('Failed to send account deactivation email: ' . $e->getMessage());
            }

            AdminNotification::create([
                'type' => 'Account Deactivated',
                'content' => "Student account {$studentName} has been deactivated."
            ]);
        }

        // Clear caches since student data has been modified
        $this->clearStudentAccountsCache();
        $this->clearAdminNotificationsCache();

        $statusText = $student->is_active ? 'activated' : 'deactivated';
        return redirect(url('admin/student_accounts'))->with('success', "Student account {$statusText} successfully.");
    }

    public function editStudent(Request $request)
    {
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $request->student_id,
        ]);

        $student = User::find($request->student_id);
        if (!$student) {
            return redirect(url('admin/student_accounts'))->with('error', 'Student not found.');
        }

        $student->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
        ]);

        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => 'Edited a student'
        ]);

        AdminNotification::create([
            'type' => 'Student Edited',
            'content' => "Student account {$studentName} has been edited."
        ]);

        return redirect(url('admin/student_accounts'))->with('success', 'Student edited successfully.');
    }

    public function removeStudent(Request $request)
    {
        \Log::info('Remove student method called', ['request_data' => $request->all()]);
        
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1, 2])) {
            \Log::error('Unauthorized access to remove student', ['user_id' => $currentUser ? $currentUser->id : 'not_authenticated']);
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'student_id' => 'required|exists:users,id'
        ]);

        $student = User::find($request->student_id);
        if (!$student) {
            return redirect(url('admin/student_accounts'))->with('error', 'Student not found.');
        }

        // Get student record to delete associated files
        $studentRecord = \App\Models\Student::where('user_id', $student->id)->first();
        
        // Delete ID file if it exists
        if ($studentRecord && $studentRecord->id_file) {
            $idFilePath = storage_path('app/public/' . $studentRecord->id_file);
            if (file_exists($idFilePath)) {
                unlink($idFilePath);
            }
        }

        // Delete student record first (foreign key constraint)
        if ($studentRecord) {
            $studentRecord->delete();
        }

        // Delete user account
        $studentName = $student->first_name . " " . $student->last_name;
        $student->delete();

        // Log the action
        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => "Removed student account: {$studentName}"
        ]);

        AdminNotification::create([
            'type' => 'Student Removed',
            'content' => "Student account {$studentName} has been removed."
        ]);

        // Clear caches since student data has been modified
        $this->clearStudentAccountsCache();
        $this->clearAdminNotificationsCache();

        return redirect(url('admin/student_accounts'))->with('success', 'Student account removed successfully.');
    }

    public function settings()
    {
        // Use cached admin notifications
        $notifications = $this->getCachedAdminNotifications();
        
        // Get cached user data for sidebar
        $user = $this->getCachedUserForViews();
        
        return view('admin.settings', compact('notifications', 'user'));
    }

    public function tutor_accounts(Request $request)
    {
        $tutorSearch = $request->query('tutor_search');

        // Get tutors (students who have tutor records) with optional search
        $tutorsQuery = User::with(['role', 'student'])
            ->where('role_id', 3) // Students
            ->whereHas('student', function($q) {
                $q->whereExists(function($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('tutors')
                        ->whereColumn('tutors.student_id', 'students.id');
                });
            });

        if (!empty($tutorSearch)) {
            $tutorsQuery->where(function($q) use ($tutorSearch) {
                $q->where('first_name', 'like', "%{$tutorSearch}%")
                  ->orWhere('last_name', 'like', "%{$tutorSearch}%")
                  ->orWhere('email', 'like', "%{$tutorSearch}%");
            });
        }

        $tutors = $tutorsQuery->orderBy('first_name')->orderBy('last_name')->get();

        // Get additional tutor information
        $tutorsWithDetails = $tutors->map(function($tutor) {
            $student = $tutor->student;
            $tutorRecord = null;
            $passedSubjects = collect();
            
            if ($student) {
                $tutorRecord = DB::table('tutors')->where('student_id', $student->id)->first();
                
                if ($tutorRecord) {
                    $passedSubjects = DB::table('tutor_subject_score')
                        ->join('subjects', 'subjects.id', '=', 'tutor_subject_score.subject_id')
                        ->where('tutor_subject_score.tutor_id', $tutorRecord->id)
                        ->where('tutor_subject_score.is_passed', true)
                        ->select('subjects.name', 'subjects.category')
                        ->get();
                }
            }

            $tutor->tutor_record = $tutorRecord;
            $tutor->passed_subjects = $passedSubjects;
            return $tutor;
        });

        // Use cached admin notifications
        $notifications = $this->getCachedAdminNotifications();
        
        // Get cached user data for sidebar
        $user = $this->getCachedUserForViews();
        
        return view('admin.tutor_accounts', compact('tutorsWithDetails', 'tutorSearch', 'notifications', 'user'));
    }

    public function activateTutor(Request $request)
    {
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1, 2])) {
            abort(403, 'Unauthorized');
        }
        
        $request->validate([
            'tutor_id' => 'required|exists:users,id'
        ]);

        $tutor = User::find($request->tutor_id);
        if (!$tutor) {
            return redirect(url('admin/tutor_accounts'))->with('error', 'Tutor not found.');
        }
        
        // Toggle the is_active status
        $tutor->is_active = !$tutor->is_active;
        $tutor->save();
        
        $tutorName = $tutor->first_name . " " . $tutor->last_name;
        $action = $tutor->is_active ? 
            "Activated tutor account: {$tutorName}" : 
            "Deactivated tutor account: {$tutorName}";

        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => $action
        ]);

        if ($tutor->is_active) {
            AdminNotification::create([
                'type' => 'Account Activated',
                'content' => "Tutor account {$tutorName} has been activated."
            ]);
        } else {
            AdminNotification::create([
                'type' => 'Account Deactivated',
                'content' => "Tutor account {$tutorName} has been deactivated."
            ]);
        }

        // Clear caches since tutor data has been modified
        $this->clearAdminNotificationsCache();

        $statusText = $tutor->is_active ? 'activated' : 'deactivated';
        return redirect(url('admin/tutor_accounts'))->with('success', "Tutor account {$statusText} successfully.");
    }

    public function editTutor(Request $request)
    {
        $currentUser = Auth::guard('user')->user();
        if (!$currentUser || !in_array($currentUser->role_id, [1, 2])) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'tutor_id' => 'required|exists:users,id',
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $request->tutor_id,
        ]);

        $tutor = User::find($request->tutor_id);
        if (!$tutor) {
            return redirect(url('admin/tutor_accounts'))->with('error', 'Tutor not found.');
        }

        $tutor->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
        ]);

        Log::create([
            'admin_id' => Auth::guard('user')->id(),
            'action' => 'Edited a tutor'
        ]);

        AdminNotification::create([
            'type' => 'Tutor Edited',
            'content' => "Tutor account {$tutorName} has been edited."
        ]);

        // Clear caches since tutor data has been modified
        $this->clearAdminNotificationsCache();

        return redirect(url('admin/tutor_accounts'))->with('success', 'Tutor edited successfully.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::guard('user')->user();
        
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        try {
            $user->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
            ]);

            Log::create([
                'admin_id' => $user->id,
                'action' => 'Updated own profile information'
            ]);

            AdminNotification::create([
                'type' => 'Profile Updated',
                'content' => "Profile information has been updated."
            ]);

            // Clear admin profile cache since profile data has been updated
            $this->clearAdminProfileCache($user->id);
            $this->clearAdminNotificationsCache();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile. Please try again.'
            ]);
        }
    }

    public function changePassword(Request $request)
    {
        $user = Auth::guard('user')->user();
        
        try {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|string|min:8',
                'confirm_password' => 'required|same:new_password',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed: ' . implode(', ', $e->errors())
            ], 422);
        }

        // Verify current password
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect.'
            ], 400);
        }

        try {
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);

            // Log the action
            try {
                Log::create([
                    'admin_id' => $user->id,
                    'action' => 'Changed own password'
                ]);
            } catch (\Exception $logError) {
                // Log the error but don't fail the password change
                \Log::error('Failed to log password change action: ' . $logError->getMessage());
            }

            AdminNotification::create([
                'type' => 'Password Changed',
                'content' => "Password has been changed successfully."
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Password changed successfully!'
            ]);
        } catch (\Exception $e) {
            \Log::error('Password change failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to change password. Please try again.'
            ]);
        }
    }

    public function uploadPhoto(Request $request)
    {
        // Debug: Log the request data
        \Log::info('Photo upload request received', [
            'has_file' => $request->hasFile('photo'),
            'file_valid' => $request->file('photo') ? $request->file('photo')->isValid() : false,
            'file_size' => $request->file('photo') ? $request->file('photo')->getSize() : 0,
            'file_extension' => $request->file('photo') ? $request->file('photo')->getClientOriginalExtension() : null,
            'all_files' => $request->allFiles()
        ]);

        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $user = Auth::guard('user')->user();

        try {
            // Delete old photo if exists
            if ($user->photo_file_name) {
                $oldPhotoPath = storage_path('app/public/profile_images/' . $user->photo_file_name);
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }

            // Store new photo
            $photo = $request->file('photo');
            
            // Generate filename using lastName_firstName_profile format
            $lastName = $user->last_name;
            $firstName = $user->first_name;
            $fileExtension = $photo->getClientOriginalExtension();
            $filename = $lastName . '_' . $firstName . '_profile.' . $fileExtension;
            
            // Check if file with same name already exists and add timestamp if needed
            $targetPath = storage_path('app/public/profile_images/' . $filename);
            
            if (file_exists($targetPath)) {
                // Add timestamp to avoid conflicts
                $filename = $lastName . '_' . $firstName . '_profile_' . time() . '.' . $fileExtension;
                \Log::info('Admin filename conflict detected, using timestamped name', [
                    'lastName' => $lastName,
                    'firstName' => $firstName,
                    'new' => $filename
                ]);
            }
            
            // Ensure the directory exists
            $profileImagesPath = storage_path('app/public/profile_images');
            if (!file_exists($profileImagesPath)) {
                mkdir($profileImagesPath, 0755, true);
            }
            
            // Move the file to the storage directory
            $photo->move($profileImagesPath, $filename);

            // Update user record
            $updateResult = $user->update(['photo_file_name' => $filename]);
            
            // Debug: Log the database update
            \Log::info('Database update result', [
                'update_result' => $updateResult,
                'user_id' => $user->id,
                'filename' => $filename,
                'current_photo_file_name' => $user->fresh()->photo_file_name
            ]);
            
            // Debug: Log the file path
            \Log::info('Photo uploaded', [
                'lastName' => $lastName,
                'firstName' => $firstName,
                'filename' => $filename,
                'user_id' => $user->id,
                'file_path' => storage_path('app/public/profile_images/' . $filename),
                'file_exists' => file_exists(storage_path('app/public/profile_images/' . $filename)),
                'directory_exists' => file_exists($profileImagesPath),
                'directory_writable' => is_writable($profileImagesPath),
                'file_size' => filesize(storage_path('app/public/profile_images/' . $filename))
            ]);

            // Log the action
            Log::create([
                'admin_id' => $user->id,
                'action' => 'Uploaded profile photo'
            ]);

            AdminNotification::create([
                'type' => 'Profile Photo Uploaded',
                'content' => "Profile photo has been uploaded."
            ]);

            // Clear admin profile cache since photo has been updated
            $this->clearAdminProfileCache($user->id);
            $this->clearAdminNotificationsCache();

            return response()->json([
                'success' => true,
                'message' => 'Photo uploaded successfully!',
                'photo_url' => asset('storage/profile_images/' . $filename)
            ]);
        } catch (\Exception $e) {
            \Log::error('Photo upload failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => $user->id ?? 'unknown'
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload photo. Please try again.'
            ]);
        }
    }

    public function removePhoto(Request $request)
    {
        $user = Auth::guard('user')->user();

        try {
            if ($user->photo_file_name) {
                // Delete photo file
                $photoPath = storage_path('app/public/profile_images/' . $user->photo_file_name);
                if (file_exists($photoPath)) {
                    unlink($photoPath);
                }

                // Update user record
                $user->update(['photo_file_name' => null]);

                // Log the action
                Log::create([
                    'admin_id' => $user->id,
                    'action' => 'Removed profile photo'
                ]);

                AdminNotification::create([
                    'type' => 'Profile Photo Removed',
                    'content' => "Profile photo has been removed."
                ]);

                // Clear admin profile cache since photo has been removed
                $this->clearAdminProfileCache($user->id);
                $this->clearAdminNotificationsCache();

                return response()->json([
                    'success' => true,
                    'message' => 'Photo removed successfully!'
                ]);
            }

            AdminNotification::create([
                'type' => 'Profile Photo Removed',
                'content' => "Profile photo has been removed."
            ]);

            return response()->json([
                'success' => false,
                'message' => 'No photo to remove.'
            ], 400);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove photo. Please try again.'
            ]);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markNotificationsAsRead(Request $request)
    {
        try {
            AdminNotification::where('is_read', false)->update(['is_read' => true]);
            
            // Clear admin notifications cache since notifications have been marked as read
            $this->clearAdminNotificationsCache();
            
            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notifications as read'
            ]);
        }
    }
}
