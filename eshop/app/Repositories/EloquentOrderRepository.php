<?php

namespace App\Repositories;

use App\Models\Admin;
use App\Models\OrderProduct;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentOrderRepository implements OrderRepositoryInterface
{
    public function itemsForAdmin(Admin $admin): Collection
    {
        $vendorOwnerId = (int) ($admin->vendor_id ?: $admin->id);

        return OrderProduct::query()
            ->when($admin->role === 'vendor', function ($query) use ($vendorOwnerId) {
                $query->where('vendor_id', $vendorOwnerId);
            })
            ->with(['order', 'product'])
            ->latest()
            ->get();
    }

    public function findItemForAdmin(int $itemId, Admin $admin): ?OrderProduct
    {
        $vendorOwnerId = (int) ($admin->vendor_id ?: $admin->id);

        return OrderProduct::query()
            ->when($admin->role === 'vendor', function ($query) use ($vendorOwnerId) {
                $query->where('vendor_id', $vendorOwnerId);
            })
            ->where('id', $itemId)
            ->first();
    }
}
