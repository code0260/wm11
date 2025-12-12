<?php

namespace App\Services;

use App\Constants\CacheKeys;
use App\Models\Slide;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SlideService
{
    public function __construct(
        private ImageService $imageService
    ) {}

    /**
     * Get all slides with pagination
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getAllPaginated(int $perPage = 12)
    {
        return Slide::orderBy('id', 'DESC')->paginate($perPage);
    }

    /**
     * Get active slides
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getActive(?int $limit = null)
    {
        $query = Slide::where('status', 1)
            ->orderBy('id', 'DESC');
        
        // Only apply limit if explicitly provided (for backward compatibility)
        if ($limit !== null) {
            $query->take($limit);
        }
        
        return $query->get();
    }

    /**
     * Get slide by ID
     */
    public function findById(int $id): ?Slide
    {
        return Slide::find($id);
    }

    /**
     * Create a new slide
     */
    public function create(array $data): Slide
    {
        $slide = new Slide;
        $slide->tagline_en = $data['tagline_en'] ?? '';
        $slide->tagline_ar = $data['tagline_ar'] ?? '';
        $slide->title_en = $data['title_en'];
        $slide->title_ar = $data['title_ar'] ?? '';
        $slide->subtitle_en = $data['subtitle_en'];
        $slide->subtitle_ar = $data['subtitle_ar'] ?? '';
        $slide->link = $data['link'];
        $slide->status = $data['status'];

        // Set old columns if they exist (for backward compatibility)
        if (Schema::hasColumn('slides', 'tagline')) {
            $slide->tagline = $data['tagline_en'] ?? '';
        }
        if (Schema::hasColumn('slides', 'title')) {
            $slide->title = $data['title_en'];
        }
        if (Schema::hasColumn('slides', 'subtitle')) {
            $slide->subtitle = $data['subtitle_en'];
        }

        // Handle image upload - preserve aspect ratio like brands and categories
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            $imageName = $this->imageService->generateImageName($data['image']);
            // Use generateOptimizedImage which preserves aspect ratio and only resizes if needed
            $this->imageService->generateOptimizedImage(
                $data['image'],
                $imageName,
                'slides',
                \App\Constants\Config::IMAGE_MAX_WIDTH_BRAND, // Use same max width as brands (1200px)
                \App\Constants\Config::IMAGE_QUALITY_HIGH
            );
            $slide->image = $imageName;
        }

        $slide->save();

        // Clear cache
        $this->clearCache();

        return $slide;
    }

    /**
     * Update slide
     */
    public function update(Slide $slide, array $data): Slide
    {
        $slide->tagline_en = $data['tagline_en'] ?? '';
        $slide->tagline_ar = $data['tagline_ar'] ?? '';
        $slide->title_en = $data['title_en'];
        $slide->title_ar = $data['title_ar'] ?? '';
        $slide->subtitle_en = $data['subtitle_en'];
        $slide->subtitle_ar = $data['subtitle_ar'] ?? '';
        $slide->link = $data['link'];
        $slide->status = $data['status'];

        // Set old columns if they exist (for backward compatibility)
        if (Schema::hasColumn('slides', 'tagline')) {
            $slide->tagline = $data['tagline_en'] ?? '';
        }
        if (Schema::hasColumn('slides', 'title')) {
            $slide->title = $data['title_en'];
        }
        if (Schema::hasColumn('slides', 'subtitle')) {
            $slide->subtitle = $data['subtitle_en'];
        }

        // Handle image update
        if (isset($data['image']) && $data['image'] instanceof \Illuminate\Http\UploadedFile) {
            // Delete old image
            if ($slide->image) {
                $this->imageService->deleteImage("slides/{$slide->image}");
            }

            // Upload new image - preserve aspect ratio like brands and categories
            $imageName = $this->imageService->generateImageName($data['image']);
            // Use generateOptimizedImage which preserves aspect ratio and only resizes if needed
            $this->imageService->generateOptimizedImage(
                $data['image'],
                $imageName,
                'slides',
                \App\Constants\Config::IMAGE_MAX_WIDTH_BRAND, // Use same max width as brands (1200px)
                \App\Constants\Config::IMAGE_QUALITY_HIGH
            );
            $slide->image = $imageName;
        }

        $slide->save();

        // Clear cache
        $this->clearCache();

        return $slide;
    }

    /**
     * Delete slide
     */
    public function delete(Slide $slide): bool
    {
        // Delete image
        if ($slide->image) {
            $this->imageService->deleteImage("slides/{$slide->image}");
        }

        $deleted = $slide->delete();

        // Clear cache
        if ($deleted) {
            $this->clearCache();
        }

        return $deleted;
    }

    /**
     * Clear slide cache
     */
    private function clearCache(): void
    {
        Cache::forget(CacheKeys::SLIDES_ACTIVE);
    }
}
