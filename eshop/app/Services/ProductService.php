<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductService
{
    public function saveProduct(array $data, $id = null): Product
    {
        DB::beginTransaction();

        try {
            $product = $id ? Product::with(['attributes', 'specifications'])->findOrFail($id) : new Product();

            $slugBase = Str::slug((string) ($data['name'] ?? 'product'));
            $slug = $this->generateUniqueSlug($slugBase, $id);

            $highlights = $this->normalizeHighlights($data['highlights'] ?? []);

            $product->fill([
                'vendor_id' => (int) ($data['vendor_id'] ?? 0),
                'admin_id' => $data['admin_id'] ?? null,
                'admin_type' => $data['admin_type'] ?? null,
                'cat_id' => $data['cat_id'],
                'brand' => $data['brand'] ?? null,
                'name' => $data['name'],
                'model' => $data['model'] ?? null,
                'purl' => $slug,
                'highlights' => $highlights,
                'long_description' => $data['long_description'] ?? null,
                'manufacturer_info' => $data['manufacturer_info'] ?? null,
                'meta_title' => $data['meta_title'] ?? null,
                'meta_description' => $data['meta_description'] ?? null,
                'meta_keywords' => $data['meta_keywords'] ?? null,
                'status' => (int) ($data['status'] ?? 1),
                'rejection_reason' => $data['rejection_reason'] ?? null,
            ]);
            $product->save();

            $existingImageById = $product->attributes()->pluck('variant_image', 'id')->all();

            $product->attributes()->delete();
            $product->specifications()->delete();

            $variants = $data['variants'] ?? [];
            foreach ($variants as $index => $variant) {
                if ($this->isEmptyVariant($variant)) {
                    continue;
                }

                $variantImage = $this->resolveVariantImage($data, $variant, $index, $existingImageById);

                $product->attributes()->create([
                    'sku' => $variant['sku'] ?? null,
                    'color' => $variant['color'] ?? null,
                    'variant_name' => $variant['variant_name'] ?? ('Variant ' . ($index + 1)),
                    'variant_image' => $variantImage,
                    'mrp' => $variant['mrp'] ?? 0,
                    'selling_price' => $variant['selling_price'] ?? 0,
                    'stock' => $variant['stock'] ?? 0,
                    'status' => (int) ($variant['status'] ?? 1),
                ]);
            }

            $specifications = $data['specifications'] ?? [];
            foreach ($specifications as $specification) {
                if (empty($specification['spec_key']) && empty($specification['spec_value'])) {
                    continue;
                }

                $product->specifications()->create([
                    'spec_key' => $specification['spec_key'] ?? '',
                    'spec_value' => $specification['spec_value'] ?? null,
                    'spec_group' => $specification['spec_group'] ?? null,
                ]);
            }

            DB::commit();
            return $product;
        } catch (\Throwable $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    private function generateUniqueSlug(string $slugBase, $ignoreId = null): string
    {
        $slug = $slugBase !== '' ? $slugBase : 'product';
        $original = $slug;
        $counter = 1;

        while (
            Product::query()
                ->where('purl', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function normalizeHighlights($highlights): array
    {
        if (is_string($highlights)) {
            $highlights = preg_split('/\r\n|\r|\n/', $highlights) ?: [];
        }

        if (!is_array($highlights)) {
            return [];
        }

        return array_values(array_filter(array_map(static fn ($item) => trim((string) $item), $highlights)));
    }

    private function isEmptyVariant(array $variant): bool
    {
        return empty($variant['sku']) && empty($variant['variant_name']) && empty($variant['selling_price']) && empty($variant['mrp']);
    }

    private function resolveVariantImage(array $data, array $variant, int $index, array $existingImageById): ?string
    {
        $uploaded = Arr::get($data, "variant_images.$index");
        if ($uploaded && method_exists($uploaded, 'isValid') && $uploaded->isValid()) {
            $directory = public_path('front/images/products');
            if (!is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $filename = time() . '_' . $index . '_' . Str::random(6) . '.' . $uploaded->getClientOriginalExtension();
            $uploaded->move($directory, $filename);
            return $filename;
        }

        $variantId = $variant['id'] ?? null;
        if ($variantId && isset($existingImageById[$variantId])) {
            return $existingImageById[$variantId];
        }

        return null;
    }
}
