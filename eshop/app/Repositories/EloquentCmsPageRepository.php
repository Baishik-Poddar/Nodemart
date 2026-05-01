<?php

namespace App\Repositories;

use App\Models\CmsPage;
use App\Repositories\Contracts\CmsPageRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentCmsPageRepository implements CmsPageRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return CmsPage::query()->latest()->paginate($perPage);
    }

    public function find(int $id): ?CmsPage
    {
        return CmsPage::query()->whereKey($id)->first();
    }

    public function save(array $data, ?int $id = null): CmsPage
    {
        $page = $id ? CmsPage::findOrFail($id) : new CmsPage();
        $page->fill($data);
        $page->save();
        return $page;
    }

    public function delete(int $id): void
    {
        CmsPage::query()->whereKey($id)->delete();
    }
}

