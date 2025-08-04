<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // Get featured products with proper stock check
            $featuredProducts = Product::where('featured', true)
                ->where('stock_quantity', '>', 0)
                ->with('category')
                ->take(8)
                ->get();

            // Get new arrivals with proper stock check
            $newArrivals = Product::where('stock_quantity', '>', 0)
                ->with('category')
                ->orderBy('created_at', 'desc')
                ->take(6)
                ->get();

            // Get categories with their products
            $categories = Category::with(['products' => function($query) {
                $query->where('stock_quantity', '>', 0)->take(4);
            }])->take(6)->get();

            return view('home', compact('featuredProducts', 'newArrivals', 'categories'));
        } catch (\Exception $e) {
            // If there's any error, return with empty collections
            return view('home', [
                'featuredProducts' => collect([]),
                'newArrivals' => collect([]),
                'categories' => collect([])
            ]);
        }
    }
}
