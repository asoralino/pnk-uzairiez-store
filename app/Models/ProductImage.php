<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = ['product_id', 'image_url', 'is_primary'];

    protected $appends = ['full_image_url'];

    protected $casts = [
        'is_primary' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getFullImageUrlAttribute()
    {
        $value = $this->attributes['image_url'] ?? null;

        // If it's already a full URL, return as is
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // If it's a relative path, make it absolute using asset()
        if ($value && !str_starts_with($value, 'http')) {
            return asset($value);
        }

        return 'https://via.placeholder.com/400';
    }
}
