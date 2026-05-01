<?php

namespace App\Models;

use App\Models\ProductAttribute;
use App\Models\Scopes\VendorScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope(new VendorScope());
    }

    protected $table = 'order_products';

    protected $fillable = [
        'order_id',
        'vendor_id',
        'product_id',
        'product_attribute_id',
        'product_name',
        'product_code',
        'product_color',
        'product_size',
        'product_price',
        'product_qty',
        'item_status',
    ];

    protected $casts = [
        'product_price' => 'decimal:2',
        'product_qty' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function attribute()
    {
        return $this->belongsTo(ProductAttribute::class, 'product_attribute_id');
    }
}
