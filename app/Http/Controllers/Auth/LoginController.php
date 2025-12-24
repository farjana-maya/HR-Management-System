<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Default redirect path (not used, because we override authenticated()).
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * After login, redirect user based on role.
     */
    protected function authenticated(Request $request, $user)
    {
        // check active status
        if ($user->status !== 'active') {
            Auth::logout();
            return redirect()->route('login')
                ->with('error', 'Your account is inactive. Please contact administrator.');
        }

        // role based redirect
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Welcome back, Admin!');
            
            case 'hr_manager':
                return redirect()->route('hr.dashboard')
                    ->with('success', 'Welcome back, HR Manager!');
            
            case 'employee':
                return redirect()->route('employee.dashboard')
                    ->with('success', 'Welcome back, Employee!');
            
            default:
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Invalid user role. Please contact administrator.');
        }
    }

    /**
     * Logout the user.
     */
    public function logout(Request $request)
    {
        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'You have been logged out successfully.');
    }
}
