<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);

        $cartItems = [];
        $total = 0;

        foreach ($cart as $cartKey => $details) {
            // ✅ Load product with images relationships
            $product = Product::with(['category', 'images', 'primaryImage'])->find($details['product_id']);

            if ($product && $product->stock_quantity > 0) {
                $subtotal = $product->price * $details['quantity'];

                $cartItems[] = [
                    'cart_key' => $cartKey,
                    'id' => $details['product_id'],
                    'product' => $product,
                    'quantity' => $details['quantity'],
                    'size' => $details['size'] ?? 'M',
                    'color' => $details['color'] ?? 'Default',
                    'subtotal' => $subtotal
                ];

                $total += $subtotal;
            } else {
                // Remove out of stock items from cart
                unset($cart[$cartKey]);
            }
        }

        // Update cart session if items were removed
        session()->put('cart', $cart);

        // Calculate tax and grand total
        $shipping = 0;
        $tax = $total * 0.01;
        $grandTotal = $total + $tax + $shipping;

        return view('cart', compact('cartItems', 'total', 'tax', 'shipping', 'grandTotal'));
    }

    // ✅ ADDED: Normalize color value to ensure consistent cart_key
    private function normalizeColor($color)
    {
        if (empty($color)) {
            return 'Default';
        }

        // Remove any whitespace
        $color = trim($color);

        // If it's a hex code, ensure it has # prefix
        if (preg_match('/^[0-9A-Fa-f]{6}$/', $color)) {
            return '#' . strtoupper($color);
        }

        // If it already has #, make it uppercase
        if (preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
            return strtoupper($color);
        }

        // Otherwise return as-is (color name)
        return ucfirst(strtolower($color));
    }

    public function add(Request $request)
    {
        try {
            Log::info('Cart add request:', $request->all());

            $request->validate([
                'product_id' => 'required|exists:products,id',
                'quantity' => 'required|integer|min:1',
                'size' => 'nullable|string',
                'color' => 'nullable|string'
            ]);

            $productId = $request->product_id;
            $quantity = $request->quantity;
            $size = $request->size ?? 'M';

            // ✅ FIXED: Normalize color before creating cart key
            $color = $this->normalizeColor($request->color ?? 'Default');

            $product = Product::findOrFail($productId);

            // Check if product is in stock
            if ($product->stock_quantity < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is out of stock or insufficient quantity available'
                ]);
            }

            $cart = session()->get('cart', []);

            // ✅ FIXED: Generate consistent cart key
            $cartKey = $productId . '_' . $size . '_' . $color;

            Log::info('Generated cart key:', ['key' => $cartKey, 'color' => $color]);

            if (isset($cart[$cartKey])) {
                $newQuantity = $cart[$cartKey]['quantity'] + $quantity;

                if ($newQuantity > $product->stock_quantity) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Not enough stock available'
                    ]);
                }

                $cart[$cartKey]['quantity'] = $newQuantity;
            } else {
                $cart[$cartKey] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'size' => $size,
                    'color' => $color
                ];
            }

            session()->put('cart', $cart);
            Log::info('Updated cart:', $cart);

            $cartCount = array_sum(array_column($cart, 'quantity'));

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart!',
                'cart_count' => $cartCount
            ]);

        } catch (\Exception $e) {
            Log::error('Cart add error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to add item to cart: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            $request->validate([
                'cart_key' => 'required',
                'quantity' => 'required|integer|min:1'
            ]);

            $cart = session()->get('cart', []);

            if (isset($cart[$request->cart_key])) {
                $product = Product::find($cart[$request->cart_key]['product_id']);

                if ($product && $request->quantity <= $product->stock_quantity) {
                    $cart[$request->cart_key]['quantity'] = $request->quantity;
                    session()->put('cart', $cart);

                    // Calculate new subtotal and total
                    $subtotal = $product->price * $request->quantity;
                    $total = 0;

                    foreach ($cart as $item) {
                        $prod = Product::find($item['product_id']);
                        if ($prod) {
                            $total += $prod->price * $item['quantity'];
                        }
                    }

                    $cartCount = array_sum(array_column($cart, 'quantity'));
                    $tax = $total * 0.01;
                    $shipping = 0;
                    $grandTotal = $total + $tax + $shipping;

                    return response()->json([
                        'success' => true,
                        'message' => 'Cart updated successfully!',
                        'subtotal' => number_format($subtotal, 2),
                        'total' => number_format($total, 2),
                        'tax' => number_format($tax, 2),
                        'grand_total' => number_format($grandTotal, 2),
                        'cart_count' => $cartCount
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Not enough stock available!'
                    ]);
                }
            }

            return response()->json([
                'success' => false,
                'message' => 'Item not found in cart!'
            ]);

        } catch (\Exception $e) {
            Log::error('Cart update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update cart'
            ], 500);
        }
    }

    public function remove($cartKey)
    {
        try {
            // ✅ ADDED: Decode the cart key if it's URL encoded
            $cartKey = urldecode($cartKey);

            Log::info('Attempting to remove cart item:', ['cart_key' => $cartKey]);

            $cart = Session::get('cart', []);

            Log::info('Current cart keys:', ['keys' => array_keys($cart)]);

            if (!isset($cart[$cartKey])) {
                Log::warning('Cart key not found:', ['cart_key' => $cartKey, 'available_keys' => array_keys($cart)]);
                return response()->json([
                    'success' => false,
                    'message' => 'Item not found in cart'
                ], 404);
            }

            // Remove item from cart
            unset($cart[$cartKey]);
            Session::put('cart', $cart);

            Log::info('Item removed successfully:', ['remaining_items' => count($cart)]);

            // Recalculate totals
            $total = 0;
            foreach ($cart as $item) {
                $product = Product::find($item['product_id']);
                if ($product) {
                    $total += $product->price * $item['quantity'];
                }
            }

            $tax = $total * 0.01;
            $shipping = 0;
            $grandTotal = $total + $tax + $shipping;

            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart',
                'cart_count' => count($cart),
                'total' => number_format($total, 2),
                'tax' => number_format($tax, 2),
                'grand_total' => number_format($grandTotal, 2),
                'is_empty' => empty($cart)
            ]);

        } catch (\Exception $e) {
            Log::error('Cart removal error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove item from cart'
            ], 500);
        }
    }

    public function getCartCount()
    {
        try {
            $cart = session()->get('cart', []);
            $count = array_sum(array_column($cart, 'quantity'));
            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            Log::error('Cart count error: ' . $e->getMessage());
            return response()->json(['count' => 0]);
        }
    }
}
