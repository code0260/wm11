<?php

namespace App\Services;

use App\Constants\CacheKeys;
use App\Models\Brand;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class BrandService
{
    public function __construct(
        private ImageService $imageService
    ) {}

    /**
     * Get all brands with pagination
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 10)
    {
        // Optimize: Use withCount to avoid N+1 queries when counting products
        return Brand::withCount('products')
            ->orderBy('id', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get all brands
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return Brand::orderBy('id', 'desc')->get();
    }

    /**
     * Get brand by ID
     */
    public function findById(int $id): ?Brand
    {
        return Brand::find($id);
    }

    /**
     * Create a new brand
     */
    public function create(array $data): Brand
    {
        $brand = new Brand;
        $brand->name_en = $data['name_en'];
        $brand->name_ar = $data['name_ar'] ?? '';
        $brand->slug = $data['slug'];

        // Set 'name' field if column exists (for backward compatibility)
        if (Schema::hasColumn('brands', 'name')) {
            $brand->name = $data['name_en'];
        }

        // Handle image upload - preserve original aspect ratio, only resize if too large
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $imageName = $this->imageService->generateImageName($data['image']);
            // Use generateOptimizedImage which preserves aspect ratio and only resizes if needed
            $this->imageService->generateOptimizedImage(
                $data['image'],
                $imageName,
                'brands',
                \App\Constants\Config::IMAGE_MAX_WIDTH_BRAND,
                \App\Constants\Config::IMAGE_QUALITY_HIGH
            );
            $brand->image = $imageName;
        }

        $brand->save();

        // Clear cache
        $this->clearCache();

        return $brand;
    }

    /**
     * Update brand
     */
    public function update(Brand $brand, array $data): Brand
    {
        $brand->name_en = $data['name_en'];
        $brand->name_ar = $data['name_ar'] ?? '';
        $brand->slug = $data['slug'];

        // Set 'name' field if column exists (for backward compatibility)
        if (Schema::hasColumn('brands', 'name')) {
            $brand->name = $data['name_en'];
        }

        // Handle image update - preserve original aspect ratio, only resize if too large
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            // Delete old image
            if ($brand->image) {
                $this->imageService->deleteImage("brands/{$brand->image}");
            }

            // Upload new image preserving aspect ratio
            $imageName = $this->imageService->generateImageName($data['image']);
            // Use generateOptimizedImage which preserves aspect ratio and only resizes if needed
            $this->imageService->generateOptimizedImage(
                $data['image'],
                $imageName,
                'brands',
                \App\Constants\Config::IMAGE_MAX_WIDTH_BRAND,
                \App\Constants\Config::IMAGE_QUALITY_HIGH
            );
            $brand->image = $imageName;
        }

        $brand->save();

        // Clear cache
        $this->clearCache();

        return $brand;
    }

    /**
     * Delete brand
     */
    public function delete(Brand $brand): bool
    {
        // Delete image
        if ($brand->image) {
            $this->imageService->deleteImage("brands/{$brand->image}");
        }

        $deleted = $brand->delete();

        // Clear cache
        if ($deleted) {
            $this->clearCache();
        }

        return $deleted;
    }

    /**
     * Clear brand cache
     */
    private function clearCache(): void
    {
        Cache::forget(CacheKeys::BRANDS_EN);
        Cache::forget(CacheKeys::BRANDS_AR);
    }
}
