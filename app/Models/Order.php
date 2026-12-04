<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'customer_name', 'customer_email', 'customer_phone',
        'address', 'city', 'state_region', 'country', 'notes',
        'subtotal', 'shipping_fee', 'total', 'currency',
        'paystack_reference', 'payment_status', 'status', 'tracking_number',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopePaid($q)
    {
        return $q->where('payment_status', 'paid');
    }
}
