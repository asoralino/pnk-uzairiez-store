<?php

namespace App\Http\Controllers\BackendControllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        // Get statistics
        $totalProducts = Product::count();
        $inStockProducts = Product::inStock()->count();
        $lowStockProducts = Product::lowStock(10)->count();
        $outOfStockProducts = Product::outOfStock()->count();
        $totalStockValue = Product::sum(\DB::raw('price * stock_quantity'));
        $totalCustomers = User::count();

        // Get products with stock status
        $products = Product::with('category')
            ->orderBy('stock_quantity', 'asc')
            ->paginate(15);

        // Get low stock products for widget
        $lowStockItems = Product::with('category')
            ->lowStock(10)
            ->orderBy('stock_quantity', 'asc')
            ->limit(5)
            ->get();

        return view('backend.general.inventory.stocks', compact(
            'totalProducts',
            'inStockProducts',
            'lowStockProducts',
            'outOfStockProducts',
            'totalStockValue',
            'totalCustomers',
            'products',
            'lowStockItems'
        ));
    }

    /**
     * Update stock quantity
     */
    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'action' => 'required|in:add,set'
        ]);

        if ($request->action === 'add') {
            $product->stock_quantity += $request->quantity;
        } else {
            $product->stock_quantity = $request->quantity;
        }

        $product->save();

        return response()->json([
            'success' => true,
            'message' => 'Stock updated successfully!',
            'new_quantity' => $product->stock_quantity
        ]);
    }
}
