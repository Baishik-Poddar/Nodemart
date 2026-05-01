<?php

namespace App\Services\Admin;

use App\Models\CmsPage;
use App\Repositories\Contracts\CmsPageRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CmsPageService
{
    public function __construct(private CmsPageRepositoryInterface $pages)
    {
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->pages->paginate($perPage);
    }

    public function find(int $id): ?CmsPage
    {
        return $this->pages->find($id);
    }

    public function save(array $data, ?int $id = null): CmsPage
    {
        $payload = $data;
        $payload['status'] = (int) ($data['status'] ?? 1);
        return $this->pages->save($payload, $id);
    }

    public function delete(int $id): void
    {
        $this->pages->delete($id);
    }
}

