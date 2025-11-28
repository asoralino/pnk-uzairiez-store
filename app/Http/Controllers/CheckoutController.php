<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\OrderInvoiceMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\KHQRService;
use App\Services\PaymentService;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe;

class CheckoutController extends Controller
{
    protected $paymentService;
    protected $khqrService;

    public function __construct(PaymentService $paymentService, KHQRService $khqrService)
    {
        $this->paymentService = $paymentService;
        $this->khqrService = $khqrService;
    }

    // ✅ ADD THIS: List of 25 Cambodia cities
    public static function getCambodiaCities()
    {
        return [
            'Phnom Penh',
            'Siem Reap',
            'Battambang',
            'Sihanoukville',
            'Kampong Cham',
            'Kampong Thom',
            'Kampong Chhnang',
            'Kampong Speu',
            'Takeo',
            'Prey Veng',
            'Svay Rieng',
            'Kandal',
            'Pursat',
            'Banteay Meanchey',
            'Pailin',
            'Kep',
            'Preah Vihear',
            'Ratanakiri',
            'Mondulkiri',
            'Stung Treng',
            'Kratie',
            'Koh Kong',
            'Oddar Meanchey',
            'Preah Sihanouk',
            'Tbong Khmum'
        ];
    }

    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please login to checkout');
        }

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty');
        }

        $cartItems = [];
        $total = 0;
        foreach ($cart as $key => $item) {
            // ✅ Load images and primaryImage relationships
            $product = Product::with(['category', 'images', 'primaryImage'])->find($item['product_id']);

            if (!$product || $product->stock_quantity < 1) {
                continue;
            }

            $quantity = $item['quantity'] ?? 1;
            $subtotal = $product->price * $quantity;
            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'size' => $item['size'] ?? 'M',
                'color' => $item['color'] ?? 'Default',
                'subtotal' => $subtotal
            ];
            $total += $subtotal;
        }

        if (empty($cartItems)) {
            return redirect()->route('cart')->with('error', 'Your cart has invalid items. Please refresh.');
        }

        $user = Auth::user();
        $shipping = 0;
        $tax = $total * 0.01;
        $grandTotal = $total + $tax + $shipping;
        $cities = self::getCambodiaCities();

        return view('checkout', compact('cartItems', 'total', 'tax', 'shipping', 'grandTotal', 'user', 'cities'));
    }


    public function process(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'User not authenticated.'], 401);
        }

        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'required|string',
                'address' => 'required|string',
                'city' => 'required|string',
                'postal_code' => 'required|string',
                'payment_method' => 'required|in:stripe,khqr',
            ]);

            $cart = Session::get('cart', []);
            if (empty($cart)) {
                return response()->json(['error' => 'Your cart is empty'], 400);
            }

            $cartItems = [];
            $total = 0;

            foreach ($cart as $item) {
                $product = Product::find($item['product_id']);
                if (!$product || $product->stock_quantity < $item['quantity']) {
                    return response()->json(['error' => 'Some items in your cart are out of stock'], 400);
                }

                $quantity = $item['quantity'];
                $subtotal = $product->price * $quantity;

                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'size' => $item['size'] ?? 'M',
                    'color' => $item['color'] ?? 'Default',
                    'subtotal' => $subtotal
                ];

                $total += $subtotal;
            }

            $shipping = 0;
            $tax = $total * 0.01;
            $grandTotal = $total + $tax + $shipping;

            if ($validated['payment_method'] === 'khqr' && $grandTotal < 0.10) {
                return response()->json([
                    'error' => 'Minimum order amount for KHQR payment is $0.10 USD'
                ], 400);
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'PNK-' . strtoupper(\Illuminate\Support\Str::random(8)) . '-' . date('ymd'),
                'customer_name' => $validated['name'],
                'customer_email' => $validated['email'],
                'customer_phone' => $validated['phone'],
                'city' => $validated['city'],
                'postal_code' => $validated['postal_code'],
                'total_amount' => $grandTotal,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'shipping_address' => json_encode([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'city' => $validated['city'],
                    'postal_code' => $validated['postal_code'],
                ]),
                'billing_address' => json_encode([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'city' => $validated['city'],
                    'postal_code' => $validated['postal_code'],
                ]),
            ]);

            Log::info('Order created', ['order_id' => $order->id, 'payment_method' => $validated['payment_method']]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['product']->price,
                    'size' => $item['size'],
                    'color' => $item['color'],
                ]);
            }

            if ($validated['payment_method'] === 'khqr') {
                return $this->handleKHQRPayment($order, $grandTotal);
            } else {
                return $this->handleStripePayment($order, $cartItems);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout error: ' . $e->getMessage());
            return response()->json(['error' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    protected function handleKHQRPayment($order, $amount)
    {
        try {
            if ($amount < 0.10) {
                DB::rollBack();
                return response()->json([
                    'error' => 'Minimum order amount for KHQR payment is $0.10 USD'
                ], 400);
            }

            $result = $this->khqrService->generateMerchantQR(
                amount: $amount,
                orderId: $order->id,
                currency: 'USD',
                billNumber: $order->order_number,
                storeLabel: config('app.name')
            );

            if (!$result['success']) {
                DB::rollBack();
                return response()->json(['error' => $result['error']], 500);
            }

            // 3 minutes expiry
            $expiryMinutes = 3;

            $order->update([
                'khqr_transaction_id' => 'KHQR-' . strtoupper(\Illuminate\Support\Str::random(12)),
                'khqr_qr_code' => $result['qr'],
                'khqr_md5' => $result['md5'],
                'khqr_expires_at' => now()->addMinutes($expiryMinutes)
            ]);

            DB::commit();

            Log::info('KHQR generated successfully', [
                'order_id' => $order->id,
                'md5' => $result['md5'],
                'qr_length' => strlen($result['qr'])
            ]);

            return response()->json([
                'success' => true,
                'payment_method' => 'khqr',
                'khqr_data' => [
                    'qr_string' => $result['qr'],
                    'md5' => $result['md5'],
                    'order_id' => $order->id,
                    'expires_at' => $order->khqr_expires_at->toIso8601String(),
                    'time_remaining' => 180, // 3 minutes = 180 seconds
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('KHQR Payment Error: ' . $e->getMessage());
            return response()->json(['error' => 'KHQR payment initialization failed.'], 500);
        }
    }

    // ✅ NEW METHOD: Refresh KHQR using same order
    public function refreshKHQR(Request $request)
    {
        try {
            $validated = $request->validate([
                'order_id' => 'required|integer'
            ]);

            $order = Order::findOrFail($validated['order_id']);

            if ($order->user_id !== Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            if ($order->payment_status === 'paid') {
                return response()->json(['error' => 'Order already paid'], 400);
            }

            // ✅ Regenerate KHQR for the SAME order
            $result = $this->khqrService->generateMerchantQR(
                amount: $order->total_amount,
                orderId: $order->id,
                currency: 'USD',
                billNumber: $order->order_number,
                storeLabel: config('app.name')
            );

            if (!$result['success']) {
                return response()->json(['error' => $result['error']], 500);
            }

            // Update with new QR code and expiry
            $expiryMinutes = 3;
            $order->update([
                'khqr_qr_code' => $result['qr'],
                'khqr_md5' => $result['md5'],
                'khqr_expires_at' => now()->addMinutes($expiryMinutes),
                'status' => 'pending', // Reset status
                'payment_status' => 'pending'
            ]);

            Log::info('KHQR refreshed', ['order_id' => $order->id]);

            return response()->json([
                'success' => true,
                'khqr_data' => [
                    'qr_string' => $result['qr'],
                    'md5' => $result['md5'],
                    'order_id' => $order->id,
                    'expires_at' => $order->khqr_expires_at->toIso8601String(),
                    'time_remaining' => 180,
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Refresh KHQR error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to refresh QR code'], 500);
        }
    }

    protected function handleStripePayment($order, $cartItems)
    {
        try {
            Stripe::setApiKey(config('payment.stripe.secret'));

            $lineItems = [];
            foreach ($cartItems as $item) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'usd',
                        'product_data' => [
                            'name' => $item['product']->name,
                        ],
                        'unit_amount' => round($item['product']->price * 100),
                    ],
                    'quantity' => $item['quantity'],
                ];
            }

            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('invoice', ['id' => $order->id]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('checkout') . '?cancelled=1',
                'metadata' => [
                    'order_id' => $order->id,
                    'user_id' => Auth::id(),
                ]
            ]);

            $order->update(['transaction_id' => $session->id]);
            DB::commit();

            Log::info('Stripe session created', ['order_id' => $order->id, 'session_id' => $session->id]);

            return response()->json([
                'success' => true,
                'payment_method' => 'stripe',
                'redirect_url' => $session->url
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Stripe Payment Error: ' . $e->getMessage());
            return response()->json(['error' => 'Stripe payment initialization failed.'], 500);
        }
    }

    public function checkKHQRStatus(Request $request)
    {
        try {
            $validated = $request->validate([
                'md5' => 'required|string'
            ]);

            $order = Order::where('khqr_md5', $validated['md5'])->first();

            if (!$order) {
                return response()->json(['error' => 'Order not found'], 404);
            }

            if ($order->user_id !== Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            // Already paid
            if ($order->payment_status === 'paid') {
                return response()->json([
                    'success' => true,
                    'paid' => true,
                    'redirect_url' => route('invoice', ['id' => $order->id])
                ]);
            }

            // Check if expired (3 minutes)
            if ($order->khqr_expires_at && now()->isAfter($order->khqr_expires_at)) {
                // Mark as expired but DON'T cancel automatically
                return response()->json([
                    'success' => false,
                    'expired' => true,
                    'order_id' => $order->id,
                    'message' => 'KHQR has expired. Please refresh to generate a new QR code.'
                ]);
            }

            // Check payment status with KHQR API
            $result = $this->khqrService->checkTransactionByMD5($order->khqr_md5);

            Log::info('KHQR Status Check Result', [
                'order_id' => $order->id,
                'md5' => $order->khqr_md5,
                'result' => $result
            ]);

            if ($result['success'] && $result['paid']) {
                $this->processKHQRPayment($order);
                return response()->json([
                    'success' => true,
                    'paid' => true,
                    'redirect_url' => route('invoice', ['id' => $order->id])
                ]);
            }

            return response()->json([
                'success' => true,
                'paid' => false
            ]);

        } catch (\Exception $e) {
            Log::error('KHQR Status Check Error: ' . $e->getMessage());
            return response()->json(['error' => 'Status check failed'], 500);
        }
    }

    protected function processKHQRPayment($order)
    {
        DB::beginTransaction();

        try {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);

            Log::info('KHQR payment marked as paid', ['order_id' => $order->id]);

            // Update stock
            foreach ($order->orderItems as $orderItem) {
                $product = Product::find($orderItem->product_id);
                if ($product) {
                    $oldStock = $product->stock_quantity;
                    $newStock = max(0, $oldStock - $orderItem->quantity);
                    $product->update(['stock_quantity' => $newStock]);

                    Log::info('Stock updated', [
                        'product_id' => $product->id,
                        'old_stock' => $oldStock,
                        'new_stock' => $newStock
                    ]);
                }
            }

            // Clear cart
            Session::forget('cart');
            Log::info('Cart cleared for user', ['user_id' => $order->user_id]);

            // Send invoice email
            $this->sendInvoiceEmail($order);

            // Send Telegram notification
            $this->sendTelegramNotification($order);

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Process KHQR Payment Error: ' . $e->getMessage());
            throw $e;
        }
    }

    protected function sendInvoiceEmail($order)
    {
        try {
            Mail::to($order->customer_email)->send(new OrderInvoiceMail($order));
            Log::info('Invoice email sent', ['order_id' => $order->id, 'email' => $order->customer_email]);
        } catch (\Exception $e) {
            Log::error('Failed to send invoice email: ' . $e->getMessage());
        }
    }

    protected function sendTelegramNotification($order)
    {
        try {
            $telegramService = new TelegramService();
            $telegramService->sendOrderNotification($order);
        } catch (\Exception $e) {
            Log::error('Failed to send Telegram notification: ' . $e->getMessage());
        }
    }

    public function cancelOrder(Request $request)
    {
        try {
            $validated = $request->validate([
                'order_id' => 'required|integer'
            ]);

            $order = Order::findOrFail($validated['order_id']);

            if ($order->user_id !== Auth::id()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }

            if ($order->payment_status === 'paid') {
                return response()->json(['error' => 'Cannot cancel paid order'], 400);
            }

            DB::beginTransaction();

            try {
                $order->update([
                    'status' => 'cancelled',
                    'payment_status' => 'cancelled'
                ]);

                // Clear cart
                Session::forget('cart');

                DB::commit();

                Log::info('Order cancelled by user', ['order_id' => $order->id]);

                return response()->json(['success' => true, 'message' => 'Order cancelled successfully']);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Cancel order error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to cancel order'], 500);
        }
    }

    public function invoice($id)
    {
        $order = Order::with(['orderItems.product', 'user'])->findOrFail($id);

        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Handle Stripe payment confirmation
        if ($order->payment_method === 'stripe' && $order->payment_status === 'pending') {
            $sessionId = request()->get('session_id');

            if ($sessionId) {
                try {
                    Stripe::setApiKey(config('payment.stripe.secret'));
                    $session = \Stripe\Checkout\Session::retrieve($sessionId);

                    if ($session->payment_status === 'paid') {
                        DB::beginTransaction();

                        try {
                            $order->update([
                                'payment_status' => 'paid',
                                'status' => 'processing',
                            ]);

                            foreach ($order->orderItems as $orderItem) {
                                $product = Product::find($orderItem->product_id);
                                if ($product) {
                                    $newStock = max(0, $product->stock_quantity - $orderItem->quantity);
                                    $product->update(['stock_quantity' => $newStock]);
                                }
                            }

                            Session::forget('cart');

                            // Send invoice email for Stripe too
                            $this->sendInvoiceEmail($order);

                            // Send Telegram notification for Stripe too
                            $this->sendTelegramNotification($order);

                            DB::commit();

                            Log::info('Stripe payment confirmed', ['order_id' => $order->id]);

                        } catch (\Exception $e) {
                            DB::rollBack();
                            Log::error('Stripe payment confirmation error: ' . $e->getMessage());
                        }
                    }

                } catch (\Exception $e) {
                    Log::error('Stripe session retrieval failed: ' . $e->getMessage());
                }
            }
        }

        return view('invoice', compact('order'));
    }
}
