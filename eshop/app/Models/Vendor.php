<?php

namespace App\Models;

class Vendor extends Admin
{
    protected $table = 'admins';

    protected static function booted(): void
    {
        static::addGlobalScope('vendor_role', function ($query) {
            $query->where('role', 'vendor');
        });
    }

    public function vendorProfile()
    {
        return $this->hasOne(VendorProfile::class, 'admin_id');
    }

    public function getShopNameAttribute(): string
    {
        return (string) ($this->vendorProfile?->shop_name ?: $this->name ?: 'Nodemart Official');
    }
}
