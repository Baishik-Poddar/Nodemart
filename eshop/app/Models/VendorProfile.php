<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VendorProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'admin_id',
        'address',
        'city',
        'state',
        'country',
        'pincode',
        'shop_name',
        'shop_address',
        'shop_contact',
        'shop_website',
        'business_license_number',
        'gst_number',
        'pan_number',
        'account_holder_name',
        'bank_name',
        'account_number',
        'ifsc_code',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
