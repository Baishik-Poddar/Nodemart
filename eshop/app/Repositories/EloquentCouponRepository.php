<?php

namespace App\Repositories;

use App\Models\Coupon;
use App\Repositories\Contracts\CouponRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentCouponRepository implements CouponRepositoryInterface
{
    public function findActiveByCode(string $code): ?Coupon
    {
        return Coupon::query()
            ->where('coupon_code', $code)
            ->where('status', 1)
            ->where(function ($query) {
                $query->whereNull('expiry_date')->orWhereDate('expiry_date', '>=', now()->toDateString());
            })
            ->first();
    }

    public function paginate(?int $vendorId = null, int $perPage = 20): LengthAwarePaginator
    {
        return Coupon::query()
            ->when($vendorId !== null, fn ($q) => $q->where('vendor_id', $vendorId))
            ->latest()
            ->paginate($perPage);
    }

    public function find(int $id): ?Coupon
    {
        return Coupon::query()->whereKey($id)->first();
    }

    public function save(array $data, ?int $id = null): Coupon
    {
        $coupon = $id ? Coupon::findOrFail($id) : new Coupon();
        $coupon->fill($data);
        $coupon->save();
        return $coupon;
    }

    public function delete(int $id): void
    {
        Coupon::query()->whereKey($id)->delete();
    }
}
