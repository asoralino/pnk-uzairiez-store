<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $total = 0;

        foreach ($cart as $cartKey => $details) {
            $product = Product::with('category')->find($details['product_id']);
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

        return view('cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        try {
            // Log the incoming request for debugging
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
            $color = $request->color ?? 'Default';

            $product = Product::findOrFail($productId);
            Log::info('Product found:', ['product' => $product->toArray()]);

            // Check if product is in stock
            if ($product->stock_quantity < $quantity) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is out of stock or insufficient quantity available'
                ]);
            }

            $cart = session()->get('cart', []);
            $cartKey = $productId . '_' . $size . '_' . $color;
            Log::info('Current cart:', $cart);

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
            Log::info('Cart count:', ['count' => $cartCount]);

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

                    return response()->json([
                        'success' => true,
                        'message' => 'Cart updated successfully!'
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
            $cart = session()->get('cart', []);

            if (isset($cart[$cartKey])) {
                unset($cart[$cartKey]);
                session()->put('cart', $cart);

                return response()->json([
                    'success' => true,
                    'message' => 'Item removed from cart!'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Item not found in cart!'
            ]);
        } catch (\Exception $e) {
            Log::error('Cart remove error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to remove item'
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
