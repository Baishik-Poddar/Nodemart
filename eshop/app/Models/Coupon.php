<?php

namespace App\Models;

use App\Models\Scopes\VendorScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope(new VendorScope());
    }

    protected $fillable = [
        'vendor_id',
        'coupon_option',
        'coupon_code',
        'categories',
        'users',
        'coupon_type',
        'amount_type',
        'amount',
        'expiry_date',
        'status',
    ];

    protected $casts = [
        'categories' => 'array',
        'users' => 'array',
        'expiry_date' => 'date',
        'amount' => 'decimal:2',
        'status' => 'boolean',
    ];
}
