<?php

namespace App\Models;

use App\Models\Scopes\PublishedProductScope;
use App\Models\Scopes\VendorScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope(new VendorScope());
        static::addGlobalScope(new PublishedProductScope());
    }

    protected $table = 'products';

    protected $fillable = [
        'vendor_id',
        'admin_id',
        'admin_type',
        'rejection_reason',
        'cat_id',
        'brand',
        'name',
        'model',
        'highlights',
        'long_description',
        'manufacturer_info',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'brand_id',
        'pname',
        'pcode',
        'pcolor',
        'pprice',
        'pdiscount',
        'pdescription',
        'pvideo',
        'pweight',
        'main_image',
        'purl',
        'is_featured',
        'status',
    ];

    protected $casts = [
        'highlights' => 'array',
        'pprice' => 'decimal:2',
        'pdiscount' => 'decimal:2',
        'is_featured' => 'boolean',
        'status' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'cat_id', 'cat_id');
    }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function specifications()
    {
        return $this->hasMany(ProductSpecification::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id')
            ->withDefault(['shop_name' => 'Nodemart Official']);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }

    public function scopeForVendor($query, ?int $vendorId)
    {
        if ($vendorId) {
            $query->where('vendor_id', $vendorId);
        }

        return $query;
    }
}
