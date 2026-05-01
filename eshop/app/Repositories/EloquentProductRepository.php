<?php

namespace App\Repositories;

use App\Models\Admin;
use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;

class EloquentProductRepository implements ProductRepositoryInterface
{
    public function paginatedForAdmin(Admin $admin, int $perPage = 20): LengthAwarePaginator
    {
        $vendorOwnerId = (int) ($admin->vendor_id ?: $admin->id);

        return Product::query()
            ->when($admin->role === 'vendor', function ($query) use ($vendorOwnerId) {
                $query->forVendor($vendorOwnerId);
            })
            ->with(['category', 'brand', 'attributes', 'vendor.vendorProfile', 'admin'])
            ->latest()
            ->paginate($perPage);
    }

    public function findForAdmin(int $productId, Admin $admin): ?Product
    {
        $vendorOwnerId = (int) ($admin->vendor_id ?: $admin->id);

        return Product::query()
            ->when($admin->role === 'vendor', function ($query) use ($vendorOwnerId) {
                $query->forVendor($vendorOwnerId);
            })
            ->where('id', $productId)
            ->with(['attributes', 'specifications', 'images'])
            ->first();
    }

    public function save(array $data, ?int $id = null): Product
    {
        $product = $id ? Product::findOrFail($id) : new Product();

        $product->fill($data);
        $product->pname = $data['pname'] ?? $product->pname ?? $data['name'] ?? null;
        $product->purl = $data['purl'] ?? Str::slug((string) ($product->pname ?? ('product-' . now()->timestamp)));
        $product->save();

        return $product;
    }
}
