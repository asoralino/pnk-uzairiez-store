<?php

namespace App\Http\Controllers\BackendControllers;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    public function index()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $totalRevenue = Order::whereIn('status', ['delivered', 'shipped', 'processing'])
            ->where('payment_status', 'paid')
            ->sum('total_amount');
        $pendingRevenue = Order::where('status', 'pending')->sum('total_amount');

        $totalCustomers = User::count();

        $orders = Order::with(['user', 'items'])
            ->withCount('items')
            ->latest()
            ->paginate(15);

        $recentPendingOrders = Order::with('user')
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        return view('backend.general.orders.list', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'processingOrders',
            'shippedOrders',
            'deliveredOrders',
            'cancelledOrders',
            'totalRevenue',
            'pendingRevenue',
            'totalCustomers',
            'recentPendingOrders'
        ));
    }

    public function details($id)
    {
        $order = Order::with(['user', 'items.product', 'coupon'])
            ->findOrFail($id);

        return view('backend.general.orders.details', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully!',
            'new_status' => $order->status
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return response()->json($order);
    }

    public function destroy(Order $order)
    {
        try {
            $order->items()->delete();
            $order->delete();

            return response()->json([
                'success' => true,
                'message' => 'Order deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get invoice data for modal/print
     */
    public function getInvoice($id)
    {
        $order = Order::with(['user', 'items.product', 'coupon'])
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }
}
