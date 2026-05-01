<?php

namespace App\Repositories\Contracts;

use App\Models\CmsPage;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CmsPageRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator;

    public function find(int $id): ?CmsPage;

    public function save(array $data, ?int $id = null): CmsPage;

    public function delete(int $id): void;
}

