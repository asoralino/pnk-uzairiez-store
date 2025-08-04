<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        $cartItems = [];
        $total = 0;

        foreach ($cart as $cartKey => $details) {
            $product = Product::find($details['product_id']);
            if ($product && $product->isInStock() && $product->stock_quantity >= $details['quantity']) {
                $cartItems[] = [
                    'cart_key' => $cartKey,
                    'id' => $details['product_id'],
                    'product' => $product,
                    'quantity' => $details['quantity'],
                    'size' => $details['size'] ?? 'M',
                    'color' => $details['color'] ?? 'Default',
                    'subtotal' => $product->price * $details['quantity']
                ];
                $total += $product->price * $details['quantity'];
            }
        }

        if (empty($cartItems)) {
            session()->forget('cart');
            return redirect()->route('cart')->with('error', 'Some items in your cart are no longer available!');
        }

        return view('checkout', compact('cartItems', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:255',
            'address' => 'required|string',
            'city' => 'required|string|max:255',
            'postal_code' => 'required|string|max:255',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty!');
        }

        $total = 0;
        $orderItems = [];

        // Validate cart items and calculate total
        foreach ($cart as $cartKey => $details) {
            $product = Product::find($details['product_id']);

            if (!$product || !$product->isInStock() || $product->stock_quantity < $details['quantity']) {
                return redirect()->route('cart')->with('error', 'Some items are no longer available in the requested quantity!');
            }

            $subtotal = $product->price * $details['quantity'];
            $total += $subtotal;

            $orderItems[] = [
                'product_id' => $details['product_id'],
                'quantity' => $details['quantity'],
                'price' => $product->price
            ];
        }

        // Create order
        $order = Order::create([
            'order_number' => 'PNK-' . time() . '-' . rand(1000, 9999),
            'customer_name' => $request->name,
            'customer_email' => $request->email,
            'customer_phone' => $request->phone,
            'shipping_address' => $request->address,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'total_amount' => $total,
            'status' => 'pending',
            'user_id' => Auth::id()
        ]);

        // Create order items and update stock
        foreach ($orderItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);

            // Update product stock
            $product = Product::find($item['product_id']);
            $product->decrement('stock_quantity', $item['quantity']);
        }

        // Clear cart
        session()->forget('cart');

        return redirect()->route('invoice', $order->id)->with('success', 'Order placed successfully!');
    }

    public function invoice($id)
    {
        $order = Order::with('items.product')->findOrFail($id);

        // Check if user owns this order (if authenticated)
        if (Auth::check() && $order->user_id && $order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this order.');
        }

        return view('invoice', compact('order'));
    }
}
