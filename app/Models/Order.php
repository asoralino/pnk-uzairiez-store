<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'order_number',
        'customer_name',        // ADDED
        'customer_email',       // ADDED
        'customer_phone',       // ADDED
        'city',                 // ADDED
        'postal_code',          // ADDED
        'total_amount',
        'status',
        'payment_method',
        'payment_status',
        'transaction_id',
        'payment_gateway_response',
        'shipping_address',
        'billing_address',
        'card_last4',
        'card_brand',
        'coupon_id',
        'discount_amount',
        // KHQR fields
        'khqr_transaction_id',
        'khqr_qr_code',
        'khqr_md5',
        'khqr_expires_at',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_address' => 'array',
        'billing_address' => 'array',
        'khqr_expires_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'PNK-' . strtoupper(Str::random(8)) . '-' . date('ymd');
            }
        });
    }

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'processing' => 'info',
            'shipped' => 'primary',
            'delivered' => 'success',
            'cancelled' => 'danger'
        ];
        return $colors[$this->status] ?? 'secondary';
    }

    public function getPaymentStatusBadgeAttribute()
    {
        $colors = [
            'pending' => 'warning',
            'paid' => 'success',
            'failed' => 'danger',
            'refunded' => 'info',
            'expired' => 'secondary'
        ];
        return $colors[$this->payment_status] ?? 'secondary';
    }

    public function getPaymentMethodIconAttribute()
    {
        $icons = [
            'stripe' => 'bx-credit-card',
            'paypal' => 'bxl-paypal',
            'khqr' => 'bx-qr',
            'cod' => 'bx-money'
        ];
        return $icons[$this->payment_method] ?? 'bx-credit-card';
    }

    public function getPaymentMethodNameAttribute()
    {
        $names = [
            'stripe' => 'Credit Card (Stripe)',
            'paypal' => 'PayPal',
            'khqr' => 'KHQR Bakong',
            'cod' => 'Cash on Delivery'
        ];
        return $names[$this->payment_method] ?? 'Unknown';
    }

    // Helper Methods
    public function isKHQRExpired()
    {
        if (!$this->khqr_expires_at) {
            return false;
        }
        return Carbon::now()->isAfter($this->khqr_expires_at);
    }

    public function getKHQRTimeRemaining()
    {
        if (!$this->khqr_expires_at || $this->isKHQRExpired()) {
            return null;
        }
        return Carbon::now()->diffInSeconds($this->khqr_expires_at);
    }
}
