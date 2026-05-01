<?php

namespace App\Repositories\Contracts;

use App\Models\Brand;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BrandRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator;

    public function find(int $id): ?Brand;

    public function save(array $data, ?int $id = null): Brand;

    public function delete(int $id): void;
}

