<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Show user login form
     */
    public function showLogin()
    {
        // Redirect if already logged in
        if (Auth::check()) {
            return redirect()->route('home');
        }
        
        return view('auth.login');
    }

    /**
     * Handle user login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember');

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();
            
            // Check if account is active
            if (!$user->is_active) {
                Auth::logout();
                return back()->withErrors(['Your account has been deactivated.']);
            }
            
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return back()->withErrors(['Invalid login credentials.'])->withInput($request->only('email'));
    }

    /**
     * Show user registration form
     */
    public function showRegister()
    {
        // Redirect if already logged in
        if (Auth::check()) {
            return redirect()->route('home');
        }
        
        return view('auth.register');
    }

    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        try {
            // Create new user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'user', // Default role
                'is_active' => true, // Active by default
            ]);

            // Log the user in
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('home')->with('success', 'Welcome! Your account has been created successfully.');
        } catch (\Exception $e) {
            return back()->withErrors(['An error occurred during registration. Please try again.'])->withInput($request->except('password', 'password_confirmation'));
        }
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('home')->with('success', 'You have been logged out successfully.');
    }
}