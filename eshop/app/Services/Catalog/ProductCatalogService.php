<?php

namespace App\Services\Catalog;

use App\Models\Admin;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ProductCatalogService
{
    public function __construct(private ProductRepositoryInterface $products)
    {
    }

    public function listForAdmin(Admin $admin, int $perPage = 20): LengthAwarePaginator
    {
        return $this->products->paginatedForAdmin($admin, $perPage);
    }

    public function save(array $data, ?int $id = null): Product
    {
        return DB::transaction(function () use ($data, $id) {
            return $this->products->save($data, $id);
        });
    }
}
