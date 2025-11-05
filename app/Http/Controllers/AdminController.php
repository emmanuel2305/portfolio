<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Show admin login form
     */
    public function login() 
    {
        // Redirect if already logged in as admin
        if (Auth::check() && Auth::user()->hasAdminAccess()) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login');
    }

    /**
     * Handle admin login
     */
    public function handleLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $user = Auth::user();
            
            // Check if user has admin access
            if ($user->hasAdminAccess()) {
                // Check if account is active
                if (!$user->is_active) {
                    Auth::logout();
                    return back()->withErrors(['Your account has been deactivated.']);
                }
                
                $request->session()->regenerate();
                return redirect()->route('admin.dashboard');
            }
            
            // Not an admin, logout
            Auth::logout();
            return back()->withErrors(['You do not have admin access.']);
        }

        return back()->withErrors(['Invalid login credentials.']);
    }

    /**
     * Show admin dashboard with real statistics
     */
    public function dashboard() 
    {
        $user = Auth::user();
        
        // Get statistics
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_messages' => Contact::count(),
            'unread_messages' => Contact::whereDate('created_at', '>=', Carbon::now()->subDays(7))->count(),
            'users_this_month' => User::whereMonth('created_at', Carbon::now()->month)->count(),
            'messages_this_month' => Contact::whereMonth('created_at', Carbon::now()->month)->count(),
        ];
        
        // Get recent contacts
        $recentContacts = Contact::orderBy('created_at', 'desc')->take(5)->get();
        
        // Get recent users
        $recentUsers = User::orderBy('created_at', 'desc')->take(5)->get();
        
        return view('admin.dashboard', compact('user', 'stats', 'recentContacts', 'recentUsers'));
    }

    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('admin.login');
    }
}