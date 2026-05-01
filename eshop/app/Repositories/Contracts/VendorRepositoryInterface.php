<?php

namespace App\Repositories\Contracts;

use App\Models\Admin;
use App\Models\VendorApplication;
use App\Models\VendorProfile;

interface VendorRepositoryInterface
{
    public function createApplication(array $data): VendorApplication;

    public function createVendorAccount(array $data): Admin;

    public function upsertVendorProfile(int $adminId, array $data): VendorProfile;
}
