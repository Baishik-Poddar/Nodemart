<?php

namespace App\Services\Admin;

use App\Models\Banner;
use App\Repositories\Contracts\BannerRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class BannerService
{
    public function __construct(private BannerRepositoryInterface $banners)
    {
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->banners->paginate($perPage);
    }

    public function find(int $id): ?Banner
    {
        return $this->banners->find($id);
    }

    public function save(array $data, ?int $id = null): Banner
    {
        $payload = $data;

        if (($data['banner_image'] ?? null) instanceof UploadedFile) {
            $payload['banner_image'] = $this->storeFile($data['banner_image'], 'front/images/banners');
        } else {
            unset($payload['banner_image']);
        }

        $payload['status'] = (int) ($data['status'] ?? 1);
        $payload['banner_type'] = $data['banner_type'] ?? 'Slider';

        return $this->banners->save($payload, $id);
    }

    public function delete(int $id): void
    {
        $this->banners->delete($id);
    }

    private function storeFile(UploadedFile $file, string $relativeDir): string
    {
        $directory = public_path($relativeDir);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $file->move($directory, $filename);
        return $filename;
    }
}

