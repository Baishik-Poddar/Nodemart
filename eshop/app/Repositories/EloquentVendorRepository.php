<?php

namespace App\Repositories;

use App\Models\Admin;
use App\Models\VendorApplication;
use App\Models\VendorProfile;
use App\Repositories\Contracts\VendorRepositoryInterface;

class EloquentVendorRepository implements VendorRepositoryInterface
{
    public function createApplication(array $data): VendorApplication
    {
        return VendorApplication::create($data);
    }

    public function createVendorAccount(array $data): Admin
    {
        return Admin::create($data);
    }

    public function upsertVendorProfile(int $adminId, array $data): VendorProfile
    {
        return VendorProfile::updateOrCreate(
            ['admin_id' => $adminId],
            $data
        );
    }
}
