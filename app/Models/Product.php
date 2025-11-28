<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'stock_quantity',
        'category_id',
        'image',
        'featured',
        'sizes',
        'colors'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
        'sizes' => 'array',
        'colors' => 'array'
    ];

    // Add this to appends so it's always available
    protected $appends = ['image_url'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }

    public function isInStock()
    {
        return $this->stock_quantity > 0;
    }

    public function scopeInStock($query)
    {
        return $query->where('stock_quantity', '>', 0);
    }
    /**
     * Check if product is nearly out of stock
     * Returns true if stock is 10 or below
     */
    public function isNearlyOutOfStock()
    {
        return $this->stock_quantity > 0 && $this->stock_quantity <= 10;
    }

    /**
     * Check if product is out of stock
     */
    public function isOutOfStock()
    {
        return $this->stock_quantity == 0;
    }

    /**
     * Get stock status color
     */
    public function getStockStatusColor()
    {
        if ($this->stock_quantity == 0) {
            return 'danger'; // Red for out of stock
        } elseif ($this->stock_quantity <= 10) {
            return 'warning'; // Orange for low stock
        } elseif ($this->stock_quantity <= 50) {
            return 'info'; // Blue for medium stock
        } else {
            return 'success'; // Green for good stock
        }
    }

    /**
     * Get stock status text
     */
    public function getStockStatusText()
    {
        if ($this->stock_quantity == 0) {
            return 'Out of Stock';
        } elseif ($this->stock_quantity <= 10) {
            return 'Nearly Out of Stock';
        } elseif ($this->stock_quantity <= 50) {
            return 'Low Stock';
        } else {
            return 'In Stock';
        }
    }

    /**
     * Scope for low stock products
     */
    public function scopeLowStock($query, $threshold = 10)
    {
        return $query->where('stock_quantity', '>', 0)
            ->where('stock_quantity', '<=', $threshold);
    }

    /**
     * Scope for out of stock products
     */
    public function scopeOutOfStock($query)
    {
        return $query->where('stock_quantity', 0);
    }

    /**
     * UPDATED: Use image_url accessor for consistent path handling
     * Now works with public/uploads/ directory
     */
    public function getImageUrlAttribute()
    {
        $value = $this->attributes['image'] ?? null;

        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        if ($value && !str_starts_with($value, 'http')) {
            return asset($value);
        }

        return 'https://via.placeholder.com/400';
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function getAllImagesAttribute()
    {
        $images = [];

        // Add primary image from product_images table if exists
        if ($this->primaryImage) {
            $images[] = $this->primaryImage->full_image_url;
        }

        // Add other images from product_images table
        foreach ($this->images->where('is_primary', false) as $image) {
            $images[] = $image->full_image_url;
        }

        // If no images in product_images table, use the main image field
        if (empty($images) && $this->attributes['image']) {
            $images[] = $this->image_url;
        }

        return $images;
    }
}
