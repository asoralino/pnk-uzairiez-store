<?php

namespace App\Http\Controllers\BackendControllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Intervention\Image\Laravel\Facades\Image;
use Spatie\ImageOptimizer\OptimizerChainFactory;

class ProductController extends Controller
{
    /**
     * Display a listing of products with pagination (10 per page)
     */
    public function index()
    {
        try {
            $products = Product::with('category')
                ->latest()
                ->paginate(10);

            $categories = Category::all();

            return view('backend.general.products.list', compact('products', 'categories'));
        } catch (\Exception $e) {
            Log::error('Product index error: ' . $e->getMessage());
            return back()->with('error', 'Failed to load products: ' . $e->getMessage());
        }
    }

    /**
     * Store a newly created product with image optimization
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock_quantity' => 'required|integer|min:0',
                'category_id' => 'required|exists:categories,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'sizes' => 'nullable|string',
                'colors' => 'nullable|string',
                'featured' => 'nullable|boolean'
            ]);

            // Handle image upload with optimization
            if ($request->hasFile('image')) {
                $validated['image'] = $this->handleImageUpload($request->file('image'));
            }

            // Convert sizes and colors to array for JSON storage
            $validated['sizes'] = $this->convertToArray($request->sizes);
            $validated['colors'] = $this->convertToArray($request->colors);

            // Handle featured checkbox
            $validated['featured'] = $request->has('featured') ? 1 : 0;

            Product::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Product store error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create product: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified product
     */
    public function show(Product $product)
    {
        try {
            $product->load('category');
            return response()->json($product);
        } catch (\Exception $e) {
            Log::error('Product show error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load product'
            ], 500);
        }
    }

    /**
     * Update the specified product with image optimization
     */
    public function update(Request $request, Product $product)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'stock_quantity' => 'required|integer|min:0',
                'category_id' => 'required|exists:categories,id',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'sizes' => 'nullable|string',
                'colors' => 'nullable|string',
                'featured' => 'nullable|boolean'
            ]);

            // Handle image upload with optimization
            if ($request->hasFile('image')) {
                // Delete old image from public/uploads
                if ($product->image) {
                    $oldImagePath = public_path($product->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                $validated['image'] = $this->handleImageUpload($request->file('image'));
            }

            // Convert sizes and colors to array for JSON storage
            $validated['sizes'] = $this->convertToArray($request->sizes);
            $validated['colors'] = $this->convertToArray($request->colors);

            // Handle featured checkbox
            $validated['featured'] = $request->has('featured') ? 1 : 0;

            $product->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Product update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update product: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified product
     */
    public function destroy(Product $product)
    {
        try {
            // Delete main image if exists from public/uploads
            if ($product->image) {
                $imagePath = public_path($product->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }

            // Delete all additional product images
            foreach ($product->images as $productImage) {
                $imagePath = public_path($productImage->image_url);
                if (file_exists($imagePath) && !filter_var($productImage->image_url, FILTER_VALIDATE_URL)) {
                    unlink($imagePath);
                }
                $productImage->delete();
            }

            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Product delete error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete product'
            ], 500);
        }
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(Product $product)
    {
        try {
            $product->update([
                'featured' => !$product->featured
            ]);

            return response()->json([
                'success' => true,
                'featured' => $product->featured
            ]);
        } catch (\Exception $e) {
            Log::error('Toggle featured error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle featured status'
            ], 500);
        }
    }

    /**
     * Show product detail page with additional images
     */
    public function detail($id)
    {
        try {
            $product = Product::with(['category', 'images'])->findOrFail($id);

            return view('backend.general.products.detail', compact('product'));
        } catch (\Exception $e) {
            Log::error('Product detail error: ' . $e->getMessage());
            return back()->with('error', 'Failed to load product details: ' . $e->getMessage());
        }
    }

    /**
     * Upload additional images for a product
     */
    public function uploadAdditionalImages(Request $request, Product $product)
    {
        try {
            $request->validate([
                'images' => 'required|array|max:10',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048'
            ]);

            $uploadedImages = [];

            foreach ($request->file('images') as $image) {
                $imagePath = $this->handleImageUpload($image);

                $productImage = ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $imagePath,
                    'is_primary' => false
                ]);

                $uploadedImages[] = $productImage;
            }

            return response()->json([
                'success' => true,
                'message' => count($uploadedImages) . ' image(s) uploaded successfully!',
                'images' => $uploadedImages
            ]);
        } catch (\Exception $e) {
            Log::error('Upload additional images error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload images: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Set image as primary
     */
    public function setPrimaryImage(Request $request, Product $product)
    {
        try {
            $request->validate([
                'image_id' => 'required|exists:product_images,id'
            ]);

            // Verify the image belongs to this product
            $productImage = ProductImage::where('id', $request->image_id)
                ->where('product_id', $product->id)
                ->firstOrFail();

            // Remove primary status from all images of this product
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);

            // Set new primary image
            $productImage->update(['is_primary' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Primary image updated successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Set primary image error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to set primary image'
            ], 500);
        }
    }

    /**
     * Delete a product image
     */
    public function deleteProductImage($imageId)
    {
        try {
            $productImage = ProductImage::findOrFail($imageId);

            // Delete image file if it exists locally
            $imagePath = public_path($productImage->image_url);
            if (file_exists($imagePath) && !filter_var($productImage->image_url, FILTER_VALIDATE_URL)) {
                unlink($imagePath);
            }

            $productImage->delete();

            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully!'
            ]);
        } catch (\Exception $e) {
            Log::error('Delete product image error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete image'
            ], 500);
        }
    }

    /**
     * Handle image upload with Intervention Image and Spatie Optimizer
     * Saves to public/uploads/products/ directory
     *
     * @param \Illuminate\Http\UploadedFile $image
     * @return string
     */
    private function handleImageUpload($image)
    {
        // Generate unique filename
        $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $path = 'uploads/products/' . $filename;

        // Full path for optimization (saves to public/uploads/products/)
        $fullPath = public_path($path);

        // Ensure directory exists
        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        // Resize and optimize image using Intervention Image
        $img = Image::read($image);

        // Resize maintaining aspect ratio (max width: 1200px, max height: 1200px)
        $img->scale(width: 1200, height: 1200);

        // Encode with quality 85%
        $img->save($fullPath, 85);

        // Further optimize with Spatie Image Optimizer
        try {
            $optimizerChain = OptimizerChainFactory::create();
            $optimizerChain->optimize($fullPath);
        } catch (\Exception $e) {
            // Log error but don't fail if optimizer is not available
            Log::warning('Image optimization failed: ' . $e->getMessage());
        }

        return $path; // Returns 'uploads/products/filename.jpg'
    }

    /**
     * Convert comma-separated string to array for JSON storage
     *
     * @param string|null $value
     * @return array|null
     */
    private function convertToArray($value)
    {
        if (empty($value)) {
            return null;
        }

        // Split by comma and trim whitespace
        $array = array_map('trim', explode(',', $value));

        // Remove empty values
        $array = array_filter($array);

        return array_values($array);
    }
}
