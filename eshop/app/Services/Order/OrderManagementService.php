<?php

namespace App\Services\Order;

use App\Models\Admin;
use App\Models\OrderProduct;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class OrderManagementService
{
    public function __construct(private OrderRepositoryInterface $orders)
    {
    }

    public function listOrderItems(Admin $admin): Collection
    {
        return $this->orders->itemsForAdmin($admin);
    }

    public function updateItemStatus(Admin $admin, int $itemId, string $status): OrderProduct
    {
        return DB::transaction(function () use ($admin, $itemId, $status) {
            $item = $this->orders->findItemForAdmin($itemId, $admin);
            abort_if(!$item, 404, 'Order item not found.');

            $item->item_status = $status;
            $item->save();

            return $item;
        });
    }
}
