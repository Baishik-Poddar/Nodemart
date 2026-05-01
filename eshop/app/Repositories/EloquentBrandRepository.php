<?php

namespace App\Repositories;

use App\Models\Brand;
use App\Repositories\Contracts\BrandRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentBrandRepository implements BrandRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Brand::query()->latest()->paginate($perPage);
    }

    public function find(int $id): ?Brand
    {
        return Brand::query()->whereKey($id)->first();
    }

    public function save(array $data, ?int $id = null): Brand
    {
        $brand = $id ? Brand::findOrFail($id) : new Brand();
        $brand->fill($data);
        $brand->save();
        return $brand;
    }

    public function delete(int $id): void
    {
        Brand::query()->whereKey($id)->delete();
    }
}

