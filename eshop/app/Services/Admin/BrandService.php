<?php

namespace App\Services\Admin;

use App\Models\Brand;
use App\Repositories\Contracts\BrandRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class BrandService
{
    public function __construct(private BrandRepositoryInterface $brands)
    {
    }

    public function paginate(int $perPage = 20): LengthAwarePaginator
    {
        return $this->brands->paginate($perPage);
    }

    public function find(int $id): ?Brand
    {
        return $this->brands->find($id);
    }

    public function save(array $data, ?int $id = null): Brand
    {
        $payload = $data;

        if (($data['brand_image'] ?? null) instanceof UploadedFile) {
            $payload['brand_image'] = $this->storeFile($data['brand_image'], 'front/images/brands');
        } else {
            unset($payload['brand_image']);
        }

        if (($data['brand_logo'] ?? null) instanceof UploadedFile) {
            $payload['brand_logo'] = $this->storeFile($data['brand_logo'], 'front/images/brands');
        } else {
            unset($payload['brand_logo']);
        }

        $payload['status'] = (int) ($data['status'] ?? 1);

        return $this->brands->save($payload, $id);
    }

    public function delete(int $id): void
    {
        $this->brands->delete($id);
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

