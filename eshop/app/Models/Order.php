<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_status',
        'payment_method',
        'payment_gateway',
        'payment_status',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'grand_total',
        'shipping_charges',
        'coupon_code',
        'coupon_amount',
        'billing_name',
        'billing_email',
        'billing_mobile',
        'billing_address',
        'billing_city',
        'billing_state',
        'billing_country',
        'billing_pincode',
        'paid_at',
        'order_placed_email_sent_at',
        'payment_received_email_sent_at',
    ];

    protected $casts = [
        'grand_total' => 'decimal:2',
        'shipping_charges' => 'decimal:2',
        'coupon_amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'order_placed_email_sent_at' => 'datetime',
        'payment_received_email_sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderProduct::class);
    }

    public function qualifiesForOrderedTag(): bool
    {
        if ($this->payment_status === 'paid') {
            return true;
        }

        if (in_array($this->payment_method, ['cod', 'pay_later'], true)) {
            return !in_array(strtolower((string) $this->order_status), ['cancelled', 'returned', 'payment failed'], true);
        }

        return false;
    }
}
