<?php

namespace App\Repositories\Contracts;

use App\Models\Banner;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BannerRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator;

    public function find(int $id): ?Banner;

    public function save(array $data, ?int $id = null): Banner;

    public function delete(int $id): void;
}

