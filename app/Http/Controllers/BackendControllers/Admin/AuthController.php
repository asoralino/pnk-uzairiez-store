<?php

namespace App\Http\Controllers\BackendControllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('backend.auth.login', ['title' => 'Admin Login']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ✅ Auth::attempt() handles session automatically in Laravel 12
        if (Auth::guard('admin')->attempt($credentials, $request->boolean('remember'))) {

            $admin = Auth::guard('admin')->user();

            // Check if admin account is active
            if ($admin && !$admin->is_active) {
                Auth::guard('admin')->logout();
                return back()->withErrors(['email' => 'Your account is inactive. Please contact administrator.'])->onlyInput('email');
            }

            $welcomeMessage = $admin ? 'Welcome back, ' . $admin->name : 'Welcome back!';
            return redirect()->route('admin.dashboard')->with('success', $welcomeMessage);
        }

        return back()->withErrors(['email' => 'The provided credentials do not match our records.'])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('backend.auth.register', ['title' => 'Admin Register']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:admins',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $admin = Admin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
            'is_active' => 1,
        ]);

        Auth::guard('admin')->login($admin);

        return redirect()->route('admin.dashboard')->with('success', 'Account created successfully!');
    }

    public function logout(Request $request)
    {
        // ✅ CRITICAL FIX: ONLY logout from 'admin' guard
        // DO NOT call $request->session()->invalidate() - it logs out ALL guards!
        Auth::guard('admin')->logout();

        // ✅ Only regenerate token, don't invalidate entire session
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Logged out successfully!');
    }
}
