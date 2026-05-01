<?php

namespace App\Services\Coupon;

use App\Models\User;
use App\Repositories\Contracts\CouponRepositoryInterface;

class CouponService
{
    public function __construct(private CouponRepositoryInterface $coupons)
    {
    }

    public function validateAndCalculate(
        string $couponCode,
        float $subTotal,
        array $categoryIds = [],
        ?User $user = null,
        ?int $vendorId = null
    ): array {
        $coupon = $this->coupons->findActiveByCode($couponCode);

        if (!$coupon) {
            return ['valid' => false, 'message' => 'Invalid or expired coupon.', 'discount' => 0];
        }

        if ((int) $coupon->vendor_id !== 0 && $vendorId !== null && (int) $coupon->vendor_id !== $vendorId) {
            return ['valid' => false, 'message' => 'Coupon not applicable for this vendor.', 'discount' => 0];
        }

        $eligibleCategories = $coupon->categories ?? [];
        if (!empty($eligibleCategories) && empty(array_intersect($eligibleCategories, $categoryIds))) {
            return ['valid' => false, 'message' => 'Coupon not applicable to selected categories.', 'discount' => 0];
        }

        $eligibleUsers = $coupon->users ?? [];
        if (!empty($eligibleUsers) && $user && !in_array((string) $user->id, array_map('strval', $eligibleUsers), true)) {
            return ['valid' => false, 'message' => 'Coupon not assigned to this user.', 'discount' => 0];
        }

        $discount = $coupon->amount_type === 'Percentage'
            ? ($subTotal * ((float) $coupon->amount / 100))
            : (float) $coupon->amount;

        $discount = min($discount, $subTotal);

        return [
            'valid' => true,
            'message' => 'Coupon applied successfully.',
            'discount' => round($discount, 2),
        ];
    }
}
