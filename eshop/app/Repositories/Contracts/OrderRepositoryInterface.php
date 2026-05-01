<?php

namespace App\Repositories\Contracts;

use App\Models\Admin;
use App\Models\OrderProduct;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function itemsForAdmin(Admin $admin): Collection;

    public function findItemForAdmin(int $itemId, Admin $admin): ?OrderProduct;
}
