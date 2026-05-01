<?php

namespace App\Services\Admin;

use App\Models\Coupon;
use App\Repositories\Contracts\CouponRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CouponManagementService
{
    public function __construct(private CouponRepositoryInterface $coupons)
    {
    }

    public function paginate(?int $vendorId = null, int $perPage = 20): LengthAwarePaginator
    {
        return $this->coupons->paginate($vendorId, $perPage);
    }

    public function find(int $id): ?Coupon
    {
        return $this->coupons->find($id);
    }

    public function save(array $data, ?int $id = null): Coupon
    {
        $payload = $data;
        $payload['vendor_id'] = (int) ($data['vendor_id'] ?? 0);
        $payload['status'] = (int) ($data['status'] ?? 1);

        // Normalize JSON fields for casts.
        $payload['categories'] = array_values(array_filter((array) ($data['categories'] ?? [])));
        $payload['users'] = array_values(array_filter((array) ($data['users'] ?? [])));

        return $this->coupons->save($payload, $id);
    }

    public function delete(int $id): void
    {
        $this->coupons->delete($id);
    }
}

