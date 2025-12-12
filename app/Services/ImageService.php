<?php

namespace App\Services;

use App\Constants\Config;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    /**
     * Generate optimized image for brands, categories, slides
     */
    public function generateOptimizedImage(
        UploadedFile $image,
        string $imageName,
        string $folder,
        int $maxWidth = Config::IMAGE_MAX_WIDTH_BRAND,
        int $quality = Config::IMAGE_QUALITY_HIGH
    ): string {
        $destinationPath = public_path("uploads/{$folder}");

        if (! File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $img = Image::read($image->path());
        $originalWidth = $img->width();
        $originalHeight = $img->height();

        // Only resize if image is larger than maxWidth, otherwise keep original size
        // This preserves the original aspect ratio and prevents unnecessary resizing
        if ($originalWidth > $maxWidth) {
            $img->resize($maxWidth, null, function ($constraint) {
                $constraint->aspectRatio(); // Preserve aspect ratio
                $constraint->upsize(); // Don't upsize smaller images
            });
        }
        // If image is smaller or equal to maxWidth, save it as-is without resizing

        $img->save($destinationPath.'/'.$imageName, $quality);

        return $imageName;
    }

    /**
     * Generate product thumbnail image with exact dimensions
     *
     * @param  string|UploadedFile  $image
     */
    public function generateProductThumbnailImage($image, bool $createThumbnail = true): string
    {
        $imagePath = is_string($image) ? $image : $image->getRealPath();
        $extension = is_string($image) ? pathinfo($image, PATHINFO_EXTENSION) : $image->extension();
        $imageName = time().'_'.Str::random(10).'.'.$extension;

        // Process and save the main image (full size for product detail page)
        $destinationPath = public_path('uploads/products');
        if (! File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $img = Image::read($imagePath);
        $img->resize(Config::IMAGE_MAX_WIDTH_PRODUCT, null, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $img->save($destinationPath.'/'.$imageName, Config::IMAGE_QUALITY_MEDIUM);

        // Process and save the thumbnail with exact dimensions for card display
        if ($createThumbnail) {
            $this->resizeToExactDimensions(
                $imagePath,
                $imageName,
                'products/thumbnails',
                Config::IMAGE_WIDTH_PRODUCT,
                Config::IMAGE_HEIGHT_PRODUCT,
                Config::IMAGE_QUALITY_MEDIUM
            );
        }

        return $imageName;
    }

    /**
     * Process image from temp storage
     */
    public function processImageFromTemp(string $tempPath, bool $createThumbnail): ?string
    {
        if (! $tempPath || ! Storage::disk('public')->exists($tempPath)) {
            return null;
        }

        return $this->generateProductThumbnailImage(
            Storage::disk('public')->path($tempPath),
            $createThumbnail
        );
    }

    /**
     * Delete product image
     */
    public function deleteProductImage(string $filename, ?string $subfolder = null): void
    {
        if (! $filename) {
            return;
        }

        Storage::disk('public')->delete(
            ($subfolder ? "products/{$subfolder}/" : 'products/').$filename
        );

        if (! $subfolder) {
            Storage::disk('public')->delete("products/thumbnails/{$filename}");
        }
    }

    /**
     * Move file from temp to final location
     */
    public function moveFileFromTemp(string $tempPath, string $subfolder): ?string
    {
        if (! $tempPath || ! Storage::disk('public')->exists($tempPath)) {
            return null;
        }

        $sourcePath = Storage::disk('public')->path($tempPath);
        $filename = basename($sourcePath);

        $destinationDir = public_path("uploads/products/{$subfolder}");
        if (! File::isDirectory($destinationDir)) {
            File::makeDirectory($destinationDir, 0755, true, true);
        }

        File::move($sourcePath, $destinationDir.'/'.$filename);

        return $filename;
    }

    /**
     * Delete image from public/uploads directory
     */
    public function deleteImage(string $imagePath): bool
    {
        $fullPath = public_path('uploads/'.$imagePath);

        if (File::exists($fullPath)) {
            return File::delete($fullPath);
        }

        return false;
    }

    /**
     * Generate unique image name
     */
    public function generateImageName(UploadedFile $image): string
    {
        return time().'_'.Str::random(8).'.'.$image->extension();
    }

    /**
     * Resize image to exact dimensions with smart crop (cover)
     * Ensures all images have the same dimensions for consistent display
     * Optimized for portrait images (e.g., elevator cabin photos)
     *
     * @param  UploadedFile|string  $image  Path to image or UploadedFile
     * @param  string  $imageName  Output filename
     * @param  string  $folder  Destination folder
     * @param  int  $width  Target width
     * @param  int  $height  Target height
     * @param  int  $quality  Image quality (1-100)
     * @return string Image filename
     */
    public function resizeToExactDimensions(
        $image,
        string $imageName,
        string $folder,
        int $width,
        int $height,
        int $quality = Config::IMAGE_QUALITY_HIGH
    ): string {
        $destinationPath = public_path("uploads/{$folder}");

        if (! File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        $imagePath = is_string($image) ? $image : $image->getRealPath();
        $img = Image::read($imagePath);

        // Get original dimensions
        $originalWidth = $img->width();
        $originalHeight = $img->height();

        // Determine if original image is portrait or landscape
        $isPortrait = $originalHeight > $originalWidth;
        $targetIsPortrait = $height > $width;

        // Calculate scaling factor to cover the entire target area
        $scaleX = $width / $originalWidth;
        $scaleY = $height / $originalHeight;
        $scale = max($scaleX, $scaleY); // Use the larger scale to ensure coverage

        // Calculate new dimensions after scaling
        $newWidth = (int) ($originalWidth * $scale);
        $newHeight = (int) ($originalHeight * $scale);

        // Resize to cover dimensions (maintains aspect ratio)
        $img->resize($newWidth, $newHeight, function ($constraint) {
            $constraint->aspectRatio();
        });

        // Crop to exact dimensions from center
        // For portrait images, prioritize vertical centering
        $cropX = max(0, ($newWidth - $width) / 2);
        $cropY = max(0, ($newHeight - $height) / 2);

        $img->crop($width, $height, (int) $cropX, (int) $cropY);

        // Save the image
        $img->save($destinationPath.'/'.$imageName, $quality);

        return $imageName;
    }

    /**
     * Copy product images from source folder to destination
     * Handles main image, gallery images, and 360 images
     *
     * @param  string  $sourceFolder  Source folder path (relative to public/uploads/products/)
     * @param  string  $productSlug  Product slug for destination folder
     * @param  bool  $force  Overwrite existing images
     * @return array Array with 'main_image', 'gallery_images', 'images_360' keys
     */
    public function copyProductImages(string $sourceFolder, string $productSlug, bool $force = false): array
    {
        $sourcePath = public_path("uploads/products/{$sourceFolder}");
        $destinationPath = public_path("uploads/products/{$productSlug}");

        $result = [
            'main_image' => null,
            'gallery_images' => [],
            'images_360' => [],
        ];

        if (! File::isDirectory($sourcePath)) {
            return $result;
        }

        // Create destination directory if it doesn't exist
        if (! File::isDirectory($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true, true);
        }

        // Copy main image (look for common main image names)
        $mainImageNames = ['main.jpg', 'main.png', 'main.webp', 'main_image.jpg', 'main_image.png'];
        foreach ($mainImageNames as $mainImageName) {
            $sourceMainPath = $sourcePath.'/'.$mainImageName;
            if (File::exists($sourceMainPath)) {
                $destinationMainPath = $destinationPath.'/'.$mainImageName;
                if ($force || ! File::exists($destinationMainPath)) {
                    File::copy($sourceMainPath, $destinationMainPath);
                    $result['main_image'] = $mainImageName;
                    break;
                } else {
                    $result['main_image'] = $mainImageName;
                    break;
                }
            }
        }

        // Copy gallery images
        $galleryPath = $sourcePath.'/gallery';
        if (File::isDirectory($galleryPath)) {
            $galleryFiles = File::files($galleryPath);
            foreach ($galleryFiles as $file) {
                $extension = strtolower($file->getExtension());
                if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $filename = $file->getFilename();
                    $destinationGalleryPath = $destinationPath.'/gallery';
                    if (! File::isDirectory($destinationGalleryPath)) {
                        File::makeDirectory($destinationGalleryPath, 0755, true, true);
                    }
                    $destinationFile = $destinationGalleryPath.'/'.$filename;
                    if ($force || ! File::exists($destinationFile)) {
                        File::copy($file->getPathname(), $destinationFile);
                    }
                    $result['gallery_images'][] = "gallery/{$filename}";
                }
            }
        }

        // Copy 360 images
        $images360Path = $sourcePath.'/360';
        if (File::isDirectory($images360Path)) {
            $images360Files = File::files($images360Path);
            foreach ($images360Files as $file) {
                $extension = strtolower($file->getExtension());
                if (in_array($extension, ['jpg', 'jpeg', 'png', 'webp'])) {
                    $filename = $file->getFilename();
                    $destination360Path = $destinationPath.'/360';
                    if (! File::isDirectory($destination360Path)) {
                        File::makeDirectory($destination360Path, 0755, true, true);
                    }
                    $destinationFile = $destination360Path.'/'.$filename;
                    if ($force || ! File::exists($destinationFile)) {
                        File::copy($file->getPathname(), $destinationFile);
                    }
                    $result['images_360'][] = "360/{$filename}";
                }
            }
        }

        return $result;
    }

    /**
     * Check if product images folder exists
     *
     * @param  string  $folderName  Folder name
     */
    public function productImagesFolderExists(string $folderName): bool
    {
        $folderPath = public_path("uploads/products/{$folderName}");

        return File::isDirectory($folderPath);
    }
}
