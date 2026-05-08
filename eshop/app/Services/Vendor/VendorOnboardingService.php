<?php

namespace App\Services\Vendor;

use App\Models\Admin;
use App\Repositories\Contracts\VendorRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class VendorOnboardingService
{
    public function __construct(private VendorRepositoryInterface $vendors)
    {
    }

    public function submitApplication(array $data)
    {
        return $this->vendors->createApplication([
            'name' => $data['name'],
            'email' => $data['email'],
            'mobile' => $data['mobile'],
            'password' => Hash::make($data['password']),
            'shop_name' => $data['shop_name'] ?? null,
            'shop_contact' => $data['shop_contact'] ?? null,
            'shop_address' => $data['shop_address'] ?? null,
            'gst_number' => $data['gst_number'],
            'pan_number' => $data['pan_number'],
            'status' => 0,
        ]);
    }

    public function completeRegistration(array $accountData, array $profileData): Admin
    {
        return DB::transaction(function () use ($accountData, $profileData) {
            $vendor = $this->vendors->createVendorAccount([
                'name' => $accountData['name'],
                'role' => 'vendor',
                'vendor_id' => $accountData['vendor_id'] ?? null,
                'mobile' => $accountData['mobile'],
                'email' => $accountData['email'],
                'password' => Hash::make($accountData['password']),
                'status' => 0,
            ]);

            if (!$vendor->vendor_id) {
                $vendor->vendor_id = $vendor->id;
                $vendor->save();
            }

            $this->vendors->upsertVendorProfile($vendor->id, $profileData + ['status' => 0]);

            return $vendor;
        });
    }

    public function approveVendor(Admin $vendor): Admin
    {
        $vendor->status = 1;
        $vendor->save();

        $this->vendors->upsertVendorProfile($vendor->id, ['status' => 1]);

        return $vendor;
    }

    public function suspendVendor(Admin $vendor): Admin
    {
        $vendor->status = 0;
        $vendor->save();

        $this->vendors->upsertVendorProfile($vendor->id, ['status' => 0]);

        return $vendor;
    }
}
