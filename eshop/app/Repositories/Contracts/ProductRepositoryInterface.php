<?php

namespace App\Repositories\Contracts;

use App\Models\Admin;
use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function paginatedForAdmin(Admin $admin, int $perPage = 20): LengthAwarePaginator;

    public function findForAdmin(int $productId, Admin $admin): ?Product;

    public function save(array $data, ?int $id = null): Product;
}
