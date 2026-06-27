<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show register form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Handle register submission
    public function register(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6',
        ]);

        User::create([
            'full_name'     => $validated['full_name'],
            'email'         => $validated['email'],
            'password_hash' => Hash::make($validated['password']),
            'role'          => 'jobseeker',
        ]);

        return redirect()->route('login')->with('success', 'Account created. Please log in.');
    }

    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Handle login submission (with role-based redirect)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password_hash)) {
            return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
        }

        // Block pending recruiters
        if ($user->role === 'recruiter' && $user->status === 'pending') {
            return back()->withErrors([
                'email' => 'Your recruiter account is awaiting admin approval. You will be notified once approved.'
            ])->withInput();
        }

        // Block rejected users
        if ($user->status === 'rejected') {
            return back()->withErrors([
                'email' => 'Your account has been rejected. Please contact support.'
            ])->withInput();
        }

        Auth::login($user);

        // Role-based redirect
        return match ($user->role) {
            'admin'     => redirect()->route('admin.dashboard'),
            'recruiter' => redirect()->route('recruiter.dashboard'),
            default     => redirect()->route('dashboard'),
        };
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }
}