<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\ProductImage;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Eager load images for better performance
            $query = Product::with(['category', 'primaryImage', 'images'])
                ->where('stock_quantity', '>', 0);

            // Search functionality
            if ($request->has('search') && !empty($request->search)) {
                $searchTerm = $request->search;
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'like', '%' . $searchTerm . '%')
                        ->orWhere('description', 'like', '%' . $searchTerm . '%');
                });
            }

            // Filter by category
            if ($request->has('category') && $request->category != '') {
                $query->where('category_id', $request->category);
            }

            // Price range filters
            if ($request->has('min_price') && $request->min_price != '') {
                $query->where('price', '>=', $request->min_price);
            }

            if ($request->has('max_price') && $request->max_price != '') {
                $query->where('price', '<=', $request->max_price);
            }

            // Sorting
            if ($request->has('sort')) {
                switch ($request->sort) {
                    case 'price_low':
                        $query->orderBy('price', 'asc');
                        break;
                    case 'price_high':
                        $query->orderBy('price', 'desc');
                        break;
                    case 'newest':
                        $query->orderBy('created_at', 'desc');
                        break;
                    case 'oldest':
                        $query->orderBy('created_at', 'asc');
                        break;
                    case 'name_asc':
                        $query->orderBy('name', 'asc');
                        break;
                    case 'name_desc':
                        $query->orderBy('name', 'desc');
                        break;
                    default:
                        $query->orderBy('featured', 'desc')->orderBy('name', 'asc');
                }
            } else {
                $query->orderBy('featured', 'desc')->orderBy('name', 'asc');
            }

            $products = $query->paginate(12);
            $categories = Category::withCount('products')->get();

            // Get price range for filters
            $priceRange = Product::selectRaw('MIN(price) as min_price, MAX(price) as max_price')->first();

            return view('shop', compact('products', 'categories', 'priceRange'));

        } catch (\Exception $e) {
            \Log::error('Shop index error: ' . $e->getMessage());

            return view('shop', [
                'products' => collect()->paginate(12),
                'categories' => collect([]),
                'priceRange' => (object)['min_price' => 0, 'max_price' => 0]
            ]);
        }
    }

    public function show($id)
    {
        try {
            // Load product with all its images and category
            $product = Product::with(['category', 'images' => function($query) {
                $query->orderBy('is_primary', 'desc')->orderBy('id', 'asc');
            }])->findOrFail($id);

            // Get related products with their primary images
            $relatedProducts = Product::where('category_id', $product->category_id)
                ->where('id', '!=', $id)
                ->where('stock_quantity', '>', 0)
                ->with(['category', 'primaryImage', 'images'])
                ->take(4)
                ->get();

            return view('product-detail', compact('product', 'relatedProducts'));

        } catch (\Exception $e) {
            \Log::error('Product show error: ' . $e->getMessage(), ['product_id' => $id]);
            abort(404, 'Product not found');
        }
    }

    public function quickView($id)
    {
        try {
            $product = Product::with(['category', 'images'])->findOrFail($id);

            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'price' => $product->price,
                    'image' => $product->primaryImage ? $product->primaryImage->image_url : $product->image,
                    'images' => $product->getAllImagesAttribute(),
                    'category' => $product->category ? $product->category->name : 'Uncategorized',
                    'featured' => $product->featured,
                    'stock_quantity' => $product->stock_quantity,
                    'sizes' => $product->sizes,
                    'colors' => $product->colors
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Quick view error: ' . $e->getMessage(), ['product_id' => $id]);

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }
    }
}
