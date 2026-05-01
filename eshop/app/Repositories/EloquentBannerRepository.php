<?php

namespace App\Repositories;

use App\Models\Banner;
use App\Repositories\Contracts\BannerRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentBannerRepository implements BannerRepositoryInterface
{
    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return Banner::query()->latest()->paginate($perPage);
    }

    public function find(int $id): ?Banner
    {
        return Banner::query()->whereKey($id)->first();
    }

    public function save(array $data, ?int $id = null): Banner
    {
        $banner = $id ? Banner::findOrFail($id) : new Banner();
        $banner->fill($data);
        $banner->save();
        return $banner;
    }

    public function delete(int $id): void
    {
        Banner::query()->whereKey($id)->delete();
    }
}

