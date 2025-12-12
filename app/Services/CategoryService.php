<?php

namespace App\Services;

use App\Constants\CacheKeys;
use App\Models\Category;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class CategoryService
{
    public function __construct(
        private ImageService $imageService
    ) {}

    /**
     * Get all categories with pagination
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 10)
    {
        // Optimize: Use withCount to avoid N+1 queries when counting products
        return Category::withCount('products')
            ->orderBy('id', 'DESC')
            ->paginate($perPage);
    }

    /**
     * Get all categories
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAll()
    {
        return Category::orderBy('id', 'DESC')->get();
    }

    /**
     * Get category by ID
     */
    public function findById(int $id): ?Category
    {
        return Category::find($id);
    }

    /**
     * Create a new category
     */
    public function create(array $data): Category
    {
        $category = new Category;
        $category->name_en = $data['name_en'];
        $category->name_ar = $data['name_ar'] ?? '';
        $category->slug = $data['slug'];

        // Set 'name' field if column exists (for backward compatibility)
        if (Schema::hasColumn('categories', 'name')) {
            $category->name = $data['name_en'];
        }

        // Handle image upload - preserve aspect ratio like brands
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $imageName = $this->imageService->generateImageName($data['image']);
            // Use generateOptimizedImage which preserves aspect ratio and only resizes if needed
            $this->imageService->generateOptimizedImage(
                $data['image'],
                $imageName,
                'categories',
                \App\Constants\Config::IMAGE_MAX_WIDTH_BRAND, // Use same max width as brands (1200px)
                \App\Constants\Config::IMAGE_QUALITY_HIGH
            );
            $category->image = $imageName;
        }

        $category->save();

        // Clear cache
        $this->clearCache();

        return $category;
    }

    /**
     * Update category
     */
    public function update(Category $category, array $data): Category
    {
        $category->name_en = $data['name_en'];
        $category->name_ar = $data['name_ar'] ?? '';
        $category->slug = $data['slug'];

        // Set 'name' field if column exists (for backward compatibility)
        if (Schema::hasColumn('categories', 'name')) {
            $category->name = $data['name_en'];
        }

        // Handle image update
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            // Delete old image
            if ($category->image) {
                $this->imageService->deleteImage("categories/{$category->image}");
            }

            // Upload new image - preserve aspect ratio like brands
            $imageName = $this->imageService->generateImageName($data['image']);
            // Use generateOptimizedImage which preserves aspect ratio and only resizes if needed
            $this->imageService->generateOptimizedImage(
                $data['image'],
                $imageName,
                'categories',
                \App\Constants\Config::IMAGE_MAX_WIDTH_BRAND, // Use same max width as brands (1200px)
                \App\Constants\Config::IMAGE_QUALITY_HIGH
            );
            $category->image = $imageName;
        }

        $category->save();

        // Clear cache
        $this->clearCache();

        return $category;
    }

    /**
     * Delete category
     */
    public function delete(Category $category): bool
    {
        // Delete image
        if ($category->image) {
            $this->imageService->deleteImage("categories/{$category->image}");
        }

        $deleted = $category->delete();

        // Clear cache
        if ($deleted) {
            $this->clearCache();
        }

        return $deleted;
    }

    /**
     * Clear category cache
     */
    private function clearCache(): void
    {
        Cache::forget(CacheKeys::CATEGORIES_EN);
        Cache::forget(CacheKeys::CATEGORIES_AR);
    }
}
