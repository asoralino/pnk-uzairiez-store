<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        // ✅ Use 'web' guard explicitly
        if (Auth::guard('web')->check()) {
            return redirect('/');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // ✅ CRITICAL: Use 'web' guard explicitly
        if (Auth::guard('web')->attempt($credentials, $request->boolean('remember'))) {
            return redirect()->intended('/')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        // ✅ Use 'web' guard explicitly
        if (Auth::guard('web')->check()) {
            return redirect('/');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // ✅ CRITICAL: Use 'web' guard explicitly
        Auth::guard('web')->login($user);

        return redirect('/')->with('success', 'Account created successfully!');
    }

    public function logout(Request $request)
    {
        // ✅ CRITICAL FIX: ONLY logout from 'web' guard
        // DO NOT call $request->session()->invalidate() - it logs out ALL guards!
        Auth::guard('web')->logout();

        // ✅ Only regenerate token, don't invalidate entire session
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Logged out successfully!');
    }
}
