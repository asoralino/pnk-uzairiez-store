<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Order;
use App\Models\Product;
use App\Models\Wishlist;

class ProfileController extends Controller
{
    public function dashboard()
    {
        try {
            $user = Auth::user();

            $totalOrders = Order::where('user_id', $user->id)->count();
            $wishlistCount = Wishlist::where('user_id', $user->id)->count();

            $recentOrders = Order::where('user_id', $user->id)
                ->with(['items.product', 'items.product.category'])
                ->orderBy('created_at', 'desc')
                ->take(3)
                ->get();

            $totalSpent = Order::where('user_id', $user->id)
                ->where('status', '!=', 'cancelled')
                ->sum('total_amount');

            return view('profile.dashboard', compact('totalOrders', 'wishlistCount', 'recentOrders', 'totalSpent'));
        } catch (\Exception $e) {
            \Log::error('Profile dashboard error: ' . $e->getMessage());

            // Fallback with default values
            return view('profile.dashboard', [
                'totalOrders' => 0,
                'wishlistCount' => 0,
                'recentOrders' => collect([]),
                'totalSpent' => 0
            ]);
        }
    }

    public function orders()
    {
        try {
            $orders = Order::where('user_id', Auth::id())
                ->with(['items.product', 'items.product.category'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('profile.orders', compact('orders'));
        } catch (\Exception $e) {
            \Log::error('Profile orders error: ' . $e->getMessage());

            return view('profile.orders', [
                'orders' => collect()->paginate(10)
            ]);
        }
    }

    public function address()
    {
        $user = Auth::user();
        return view('profile.address', compact('user'));
    }

    public function updateAddress(Request $request)
    {
        $request->validate([
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'phone' => 'required|string'
        ]);

        $user = Auth::user();
        $user->update([
            'address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'phone' => $request->phone
        ]);

        return redirect()->route('profile.address')->with('success', 'Address updated successfully!');
    }

    public function account()
    {
        $user = Auth::user();
        return view('profile.account', compact('user'));
    }

    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect']);
            }
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->filled('password') ? Hash::make($request->password) : $user->password,
        ]);

        return redirect()->route('profile.account')->with('success', 'Account updated successfully!');
    }

    public function wishlist()
    {
        try {
            $wishlistItems = Wishlist::where('user_id', Auth::id())
                ->with(['product.category'])
                ->get();

            return view('profile.wishlist', compact('wishlistItems'));
        } catch (\Exception $e) {
            \Log::error('Profile wishlist error: ' . $e->getMessage());

            return view('profile.wishlist', [
                'wishlistItems' => collect([])
            ]);
        }
    }

    public function addToWishlist(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $exists = Wishlist::where('user_id', Auth::id())
            ->where('product_id', $request->product_id)
            ->exists();

        if (!$exists) {
            Wishlist::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id
            ]);

            return response()->json(['success' => true, 'message' => 'Added to wishlist!']);
        }

        return response()->json(['success' => false, 'message' => 'Already in wishlist!']);
    }

    public function removeFromWishlist($id)
    {
        Wishlist::where('user_id', Auth::id())
            ->where('product_id', $id)
            ->delete();

        return redirect()->route('profile.wishlist')->with('success', 'Removed from wishlist!');
    }
}
