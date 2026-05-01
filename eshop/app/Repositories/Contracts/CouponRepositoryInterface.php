<?php

namespace App\Repositories\Contracts;

use App\Models\Coupon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CouponRepositoryInterface
{
    public function findActiveByCode(string $code): ?Coupon;

    public function paginate(?int $vendorId = null, int $perPage = 20): LengthAwarePaginator;

    public function find(int $id): ?Coupon;

    public function save(array $data, ?int $id = null): Coupon;

    public function delete(int $id): void;
}
