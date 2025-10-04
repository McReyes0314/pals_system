<?php

namespace App\Http\Controllers;

use App\Mail\SendResetOtp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;

class AuthController extends BaseController 
{
    // registration methods
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    // login methods
    public function showLoginForm(Request $request)
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $userType = $request->input('user_type');

        if (!in_array($userType, ['admin', 'student'])) {
            return back()->withErrors([
                $userType === 'admin' ? 'admin_email' : 'student_email' => 'Invalid user type.',
            ]);
        }

        if (Auth::guard('user')->attempt($credentials)) {
            $user = Auth::guard('user')->user();
            $roleName = $user->role->role_name;

            if ($user->is_active === 1) {
                if ($userType === 'admin' && in_array($roleName, ['Administrator', 'Admin'])) {
                    return redirect()->intended(route('admin.dashboard'));
                } elseif ($userType === 'student' && $roleName === 'Student') {
                    return redirect()->intended(route('student.dashboard'));
                } else {
                    Auth::guard('user')->logout();
                    $request->session()->invalidate();
                    return back()->withErrors([
                        $userType === 'admin' ? 'admin_email' : 'student_email' => 'Access denied for this role.',
                    ]);
                }
            } else {
                Auth::guard('user')->logout();
                $request->session()->invalidate();
                return back()->withErrors([
                    $userType === 'admin' ? 'admin_email' : 'student_email' =>
                        $userType === 'student'
                            ? 'This student account has been deactivated.'
                            : 'This admin account has been deactivated.',
                ]);
            }
        }

        return back()->withErrors([
            $userType === 'admin' ? 'admin_email' : 'student_email' =>
                $userType === 'student'
                    ? 'Invalid credentials for Student.'
                    : 'Invalid credentials for Admin.',
        ]);
    }

    // Forgot Password methods
    public function showForgotPasswordForm()
    {
        // Debug: Log what's in the session
        \Log::info('showForgotPasswordForm called');
        \Log::info('Session data:', session()->all());
        
        // Only clear session data if we're starting fresh (no step parameter)
        $urlParams = request()->query();
        if (!isset($urlParams['step']) || $urlParams['step'] == '1') {
            // Only clear session data when starting fresh
            session()->forget(['pwd_otp', 'resetEmail', 'otp_verified', 'otp_created_at', 'step', 'resent']);
        }
        
        return view('auth.forgot');
    }

    public function sentResetCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();
       
        if($user){
            // Check if user is active
            if (!$user->is_active) {
                return back()->withErrors([
                    'email' => 'This account has been deactivated. Please contact an administrator.',
                ]);
            }

            // Generate OTP as string to ensure consistent data type
            $pwdOTP = (string) rand(100000, 999999);
            
            // Store in session with timestamp
            session([
                'pwd_otp' => $pwdOTP, 
                'resetEmail' => $request->email,
                'otp_created_at' => now()
            ]);
            
            \Log::info('OTP generated and stored', [
                'otp' => $pwdOTP,
                'otp_type' => gettype($pwdOTP),
                'email' => $request->email
            ]);

            try {
                Mail::to($user->email)->send(new SendResetOtp($pwdOTP));
                
                return redirect(url('auth/forgot-password?step=2'))->with([
                    'message' => 'Verification code has been sent to your email.'
                ]);
            } catch (\Exception $e) {
                return back()->withErrors([
                    'email' => 'Failed to send verification code. Please try again later.',
                ]);
            }
        } else {
            return back()->withErrors([
                'email' => 'Email not found.',
            ]);
        }
    }   

    public function resendCode(){
        $email = session('resetEmail');

        if(!$email){
            return redirect(url('auth/forgot-password'))->withErrors([
                'email' => 'Session expired. Please start the reset process again'
            ]);
        }

        $user = User::where('email', $email)->first();

        if($user){
            // Check if user is still active
            if (!$user->is_active) {
                return redirect(url('auth/forgot-password'))->withErrors([
                    'email' => 'This account has been deactivated. Please contact an administrator.'
                ]);
            }

            $newOtp = (string) rand(100000, 999999);

            session([
                'pwd_otp' => $newOtp,
                'otp_created_at' => now(),
                'resetEmail' => $email  // Ensure email is still in session
            ]);
            
            \Log::info('OTP resent and stored', [
                'otp' => $newOtp,
                'otp_type' => gettype($newOtp),
                'email' => $email
            ]);

            try {
                Mail::to($user->email)->send(new SendResetOtp($newOtp));

                return redirect(url('auth/forgot-password?step=2&resent=1'))->with([
                    'resent' => true,
                    'message' => 'New verification code has been sent to your email.'
                ]);
            } catch (\Exception $e) {
                return redirect(url('auth/forgot-password'))->withErrors([
                    'email' => 'Failed to send verification code. Please try again later.'
                ]);
            }
        } else {
            return redirect(url('auth/forgot-password'))->withErrors([
                'email' => 'User not found',
            ]);
        }
    }

    public function verifyResetCode(Request $request)
    {
        \Log::info('OTP Verification attempt', [
            'verifyCode' => $request->verifyCode,
            'session_id' => session()->getId(),
            'all_session_data' => session()->all()
        ]);

        $request->validate([
            'verifyCode' => 'required|numeric|digits:6',
        ]);

        $storedOtp = session('pwd_otp');
        $email = session('resetEmail');
        $otpCreatedAt = session('otp_created_at');

        \Log::info('Session data before verification', [
            'storedOtp' => $storedOtp,
            'email' => $email,
            'otpCreatedAt' => $otpCreatedAt,
            'session_id' => session()->getId()
        ]);

        if (!$storedOtp || !$email || !$otpCreatedAt) {
            \Log::warning('Session expired during OTP verification', [
                'storedOtp_exists' => !is_null($storedOtp),
                'email_exists' => !is_null($email),
                'otpCreatedAt_exists' => !is_null($otpCreatedAt),
                'session_id' => session()->getId()
            ]);
            return redirect(url('auth/forgot-password'))->withErrors([
                'verifyCode' => 'Session expired. Please start the reset process again.'
            ]);
        }

        // Check if OTP has expired (10 minutes)
        if (now()->diffInMinutes($otpCreatedAt) > 10) {
            \Log::warning('OTP expired during verification', [
                'otpCreatedAt' => $otpCreatedAt,
                'currentTime' => now(),
                'diffInMinutes' => now()->diffInMinutes($otpCreatedAt)
            ]);
            session()->forget(['pwd_otp', 'resetEmail', 'otp_created_at']);
            return redirect(url('auth/forgot-password'))->withErrors([
                'verifyCode' => 'Verification code has expired. Please request a new one.'
            ]);
        }

        // Ensure both values are strings for comparison
        $enteredCode = (string) $request->verifyCode;
        $storedCode = (string) $storedOtp;
        
        \Log::info('Code comparison details', [
            'enteredCode' => $enteredCode,
            'storedCode' => $storedCode,
            'entered_type' => gettype($enteredCode),
            'stored_type' => gettype($storedCode),
            'strict_comparison' => $enteredCode === $storedCode,
            'loose_comparison' => $enteredCode == $storedCode,
            'length_entered' => strlen($enteredCode),
            'length_stored' => strlen($storedCode)
        ]);
        
        if ($enteredCode !== $storedCode) {
            \Log::warning('OTP verification failed - codes do not match');
            return redirect(url('auth/forgot-password?step=2'))->withErrors([
                'verifyCode' => 'The verification code you entered is incorrect. Please check and try again.'
            ]);
        }

        \Log::info('OTP verification successful - proceeding to step 3');
        // Mark OTP as verified
        session(['otp_verified' => true]);
        
        return redirect(url('auth/forgot-password?step=3'));
    }

    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'password' => 'required|min:8',
                'password_confirmation' => 'required|same:password',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect(url('auth/forgot-password?step=3'))->withErrors($e->errors());
        }

        $email = session('resetEmail');
        $otpVerified = session('otp_verified');

        if (!$email || !$otpVerified) {
            return redirect(url('auth/forgot-password'))->withErrors([
                'password' => 'Session expired or OTP not verified. Please start the reset process again.'
            ]);
        }

        $user = User::where('email', $email)->first();
        
        if (!$user) {
            return redirect(url('auth/forgot-password'))->withErrors([
                'password' => 'User not found.'
            ]);
        }

        // Update password
        $user->password = bcrypt($request->password);
        $user->save();

        // Clear all session data related to password reset
        session()->forget(['pwd_otp', 'resetEmail', 'otp_verified', 'otp_created_at']);

        return redirect(url('auth/forgot-password?step=success'))->with([
            'message' => 'Password reset successfully! You can now login with your new password.'
        ]);
    }

    public function logout(Request $request){
        \Log::info('Logout attempt started', [
            'user_id' => Auth::guard('user')->id(),
            'user_email' => Auth::guard('user')->user() ? Auth::guard('user')->user()->email : 'No user',
            'session_id' => $request->session()->getId()
        ]);

        if(Auth::guard('user')->check()){
            $user = Auth::guard('user')->user();
            \Log::info('Logging out user', [
                'user_id' => $user->id,
                'user_email' => $user->email
            ]);
            
            // Log the logout action
            \App\Models\Log::create([
                'admin_id' => $user->id,
                'action' => 'Logged out of the system'
            ]);
            
            Auth::guard('user')->logout();
        } else {
            \Log::warning('No authenticated user found during logout');
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        \Log::info('Logout completed, redirecting to home');

        return redirect(url('/'))->with('success', 'You have been successfully logged out.');
    }
}
