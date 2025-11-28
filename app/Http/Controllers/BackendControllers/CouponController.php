<?php

namespace App\Http\Controllers\BackendControllers;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CouponController extends Controller
{
    /**
     * Display coupon list
     */
    public function index()
    {
        $coupons = Coupon::latest()->paginate(15);

        $stats = [
            'total' => Coupon::count(),
            'active' => Coupon::where('is_active', true)->count(),
            'inactive' => Coupon::where('is_active', false)->count(),
            'expired' => Coupon::where('expires_at', '<', now())->count(),
        ];

        return view('backend.other.coupons-list', compact('coupons', 'stats'));
    }

    /**
     * Store new coupon
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date|after:today',
            'is_active' => 'boolean',
        ]);

        // Convert code to uppercase
        $validated['code'] = strtoupper($validated['code']);
        $validated['minimum_amount'] = $validated['minimum_amount'] ?? 0;
        $validated['used_count'] = 0;

        $coupon = Coupon::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Coupon created successfully!',
            'coupon' => $coupon
        ]);
    }

    /**
     * Update coupon
     */
    public function update(Request $request, Coupon $coupon)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:coupons,code,' . $coupon->id . '|max:255',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'minimum_amount' => 'nullable|numeric|min:0',
            'usage_limit' => 'nullable|integer|min:1',
            'expires_at' => 'nullable|date',
            'is_active' => 'boolean',
        ]);

        $validated['code'] = strtoupper($validated['code']);
        $validated['minimum_amount'] = $validated['minimum_amount'] ?? 0;

        $coupon->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Coupon updated successfully!',
            'coupon' => $coupon
        ]);
    }

    /**
     * Delete coupon
     */
    public function destroy(Coupon $coupon)
    {
        // Check if coupon is being used
        if ($coupon->orders()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete coupon that has been used in orders!'
            ], 422);
        }

        $coupon->delete();

        return response()->json([
            'success' => true,
            'message' => 'Coupon deleted successfully!'
        ]);
    }

    /**
     * Toggle coupon status
     */
    public function toggleStatus(Coupon $coupon)
    {
        $coupon->update([
            'is_active' => !$coupon->is_active
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Coupon status updated!',
            'is_active' => $coupon->is_active
        ]);
    }

    /**
     * Generate random coupon code
     */
    public function generateCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (Coupon::where('code', $code)->exists());

        return response()->json([
            'success' => true,
            'code' => $code
        ]);
    }
    /**
     * Get coupon for editing
     */
    public function edit(Coupon $coupon)
    {
        return response()->json([
            'success' => true,
            'coupon' => $coupon
        ]);
    }

}
