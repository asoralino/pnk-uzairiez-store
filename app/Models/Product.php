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
        'image',
        'category_id',
        'featured',
        'stock_quantity',
        'sizes',
        'colors'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'featured' => 'boolean',
        'sizes' => 'array',
        'colors' => 'array'
    ];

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
    // Get full image URL
    public function getImageAttribute($value)
    {
        // If it's already a full URL, return as is
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // If it's a relative path, make it absolute
        if ($value && !str_starts_with($value, 'http')) {
            return asset('storage/' . $value);
        }

        // Default placeholder image
        return 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=400&fit=crop&crop=center';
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
            $images[] = $this->primaryImage->image_url;
        }

        // Add other images from product_images table
        foreach ($this->images->where('is_primary', false) as $image) {
            $images[] = $image->image_url;
        }

        // If no images in product_images table, use the main image field
        if (empty($images) && $this->image) {
            $images[] = $this->image;
            // Add some duplicate images for gallery display
            $images[] = $this->image;
            $images[] = $this->image;
            $images[] = $this->image;
        }

        return $images;
    }
}
