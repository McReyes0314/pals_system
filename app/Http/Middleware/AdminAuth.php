<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated using the 'user' guard
        if (!Auth::guard('user')->check()) {
            return redirect()->route('login')->with('error', 'Please login to access this page.');
        }

        // Check if user is an admin (role_id 1 or 2)
        $user = Auth::guard('user')->user();
        if (!in_array($user->role_id, [1, 2])) {
            Auth::guard('user')->logout();
            return redirect()->route('login')->with('error', 'Access denied. Admin privileges required.');
        }

        // Check if user account is active
        if ($user->is_active !== 1) {
            Auth::guard('user')->logout();
            return redirect()->route('login')->with('error', 'Your account has been deactivated.');
        }

        return $next($request);
    }
}
