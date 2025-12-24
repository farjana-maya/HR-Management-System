<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @param  string  $role
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user has the required role
        if ($user->role !== $role) {
            // Redirect based on user's actual role
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard')->with('error', 'Access denied.');
                case 'hr_manager':
                    return redirect()->route('hr.dashboard')->with('error', 'Access denied.');
                case 'manager':
                    return redirect()->route('manager.dashboard')->with('error', 'Access denied.');
                case 'employee':
                    return redirect()->route('employee.dashboard')->with('error', 'Access denied.');
                default:
                    Auth::logout();
                    return redirect()->route('login')->with('error', 'Invalid user role.');
            }
        }

        return $next($request);
    }
}