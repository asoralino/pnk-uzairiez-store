<?php

namespace App\Http\Controllers\BackendControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function index()
    {
        // ✅ Use 'admin' guard to get authenticated admin
        $admin = Auth::guard('admin')->user();

        return view('backend.users.pages-profile', [
            'title' => 'Profile',
            'admin' => $admin
        ]);
    }

    public function update(Request $request)
    {
        // ✅ Get authenticated admin
        $admin = Auth::guard('admin')->user();

        // Validate request
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $admin->id,
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            // Update basic info
            $admin->name = $validated['name'];
            $admin->email = $validated['email'];

            // Handle avatar upload
            if ($request->hasFile('avatar')) {
                // Delete old avatar if exists
                if ($admin->avatar && Storage::disk('public')->exists($admin->avatar)) {
                    Storage::disk('public')->delete($admin->avatar);
                }

                // Store new avatar
                $avatarPath = $request->file('avatar')->store('avatars', 'public');
                $admin->avatar = $avatarPath;
            }

            $admin->save();

            // ✅ Return JSON response for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully!',
                    'admin' => $admin
                ]);
            }

            return back()->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            // ✅ Return JSON error for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update profile: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Failed to update profile: ' . $e->getMessage());
        }
    }

    public function updatePassword(Request $request)
    {
        // ✅ Get authenticated admin
        $admin = Auth::guard('admin')->user();

        // Validate request
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => ['required', 'confirmed', Password::min(8)],
        ]);

        try {
            // Check if current password is correct
            if (!Hash::check($validated['current_password'], $admin->password)) {
                // ✅ Return JSON error for AJAX requests
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Current password is incorrect!'
                    ], 422);
                }

                return back()->with('error', 'Current password is incorrect!');
            }

            // Update password
            $admin->password = Hash::make($validated['new_password']);
            $admin->save();

            // ✅ Return JSON success for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password updated successfully!'
                ]);
            }

            return back()->with('success', 'Password updated successfully!');
        } catch (\Exception $e) {
            // ✅ Return JSON error for AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update password: ' . $e->getMessage()
                ], 500);
            }

            return back()->with('error', 'Failed to update password: ' . $e->getMessage());
        }
    }
}
