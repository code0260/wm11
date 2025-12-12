<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        private ImageService $imageService
    ) {}

    /**
     * Get all products with pagination
     */
    public function getAllPaginated(int $perPage = 10)
    {
        // Eager load relationships to prevent N+1 queries
        return Product::with(['category', 'brand'])
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage);
    }

    /**
     * Get product by ID
     */
    public function findById(int $id): ?Product
    {
        return Product::with(['specifications', 'documents'])->find($id);
    }

    /**
     * Get product by ID or fail
     */
    public function findOrFail(int $id): Product
    {
        // Optimize: Eager load category and brand to prevent N+1 queries in edit form
        return Product::with(['specifications', 'documents', 'category', 'brand'])
            ->findOrFail($id);
    }

    /**
     * Get categories and brands for product form
     */
    public function getFormData(): array
    {
        $locale = app()->getLocale();
        $nameColumn = $this->getTranslatableColumn('categories', $locale);

        $categoryColumns = Schema::hasColumn('categories', 'name_en')
            ? ['id', 'name_en', 'name_ar']
            : ['id', 'name'];
        $brandColumns = Schema::hasColumn('brands', 'name_en')
            ? ['id', 'name_en', 'name_ar']
            : ['id', 'name'];

        $categories = Category::select($categoryColumns)->orderBy($nameColumn)->get();
        $brands = Brand::select($brandColumns)->orderBy($nameColumn)->get();

        return [
            'categories' => $categories,
            'brands' => $brands,
        ];
    }

    /**
     * Create a new product
     */
    public function create(array $data, Request $request): Product
    {
        $product = new Product;
        $product->name_en = $data['name_en'];
        $product->name_ar = $data['name_ar'] ?? '';

        // Set 'name' field if column exists (for backward compatibility)
        if (Schema::hasColumn('products', 'name')) {
            $product->name = $data['name_en'];
        }

        $product->slug = $data['slug'];
        $product->tagline_en = $data['tagline_en'] ?? '';
        $product->tagline_ar = $data['tagline_ar'] ?? '';
        $product->overview_en = $data['overview_en'] ?? '';
        $product->overview_ar = $data['overview_ar'] ?? '';

        // Set old columns if they exist (for backward compatibility)
        if (Schema::hasColumn('products', 'tagline')) {
            $product->tagline = $data['tagline_en'] ?? '';
        }
        if (Schema::hasColumn('products', 'overview')) {
            $product->overview = $data['overview_en'] ?? '';
        }
        if (Schema::hasColumn('products', 'description')) {
            $product->description = $data['overview_en'] ?? '';
        }

        $product->key_benefits_json = isset($data['key_benefits']) ? array_filter($data['key_benefits']) : null;
        $product->category_id = $data['category_id'];
        $product->brand_id = $data['brand_id'];
        $product->is_featured = $data['is_featured'] ?? false;
        $product->status = $data['status'];

        // Handle main image
        if ($request->filled('main_image')) {
            $product->main_image = $this->imageService->processImageFromTemp($request->input('main_image'), true);
        }

        // Handle gallery images
        if ($request->has('gallery_images')) {
            $product->gallery_images = collect($request->input('gallery_images'))
                ->map(fn ($path) => $this->imageService->processImageFromTemp($path, false))
                ->filter()
                ->values()
                ->toArray();
        }

        // Handle 360 images
        $images360Data = [];
        if ($request->has('images_360')) {
            $all360Inputs = $request->input('images_360');
            $all360Files = $request->file('images_360', []);

            foreach ($all360Inputs as $index => $viewData) {
                if (isset($all360Files[$index]['file']) && $all360Files[$index]['file']->isValid()) {
                    $file = $all360Files[$index]['file'];
                    $filename = time().'_'.Str::random(10).'.'.$file->getClientOriginalExtension();
                    $file->move(public_path('uploads/products/360'), $filename);

                    $images360Data[] = [
                        'filename' => $filename,
                        'cabin_name' => $viewData['cabin_name'] ?? null,
                        'model_number' => $viewData['model_number'] ?? null,
                    ];
                }
            }
        }
        $product->images_360 = $images360Data;

        $product->save();

        // Create specifications
        $this->createSpecifications($product, $request);

        // Handle document uploads
        $this->handleDocumentUploads($product, $request);

        // Clean up temp directory
        Storage::disk('public')->deleteDirectory('products/temp/'.session()->getId());

        return $product;
    }

    /**
     * Update product
     */
    public function update(Product $product, array $data, Request $request): Product
    {
        $product->name_en = $data['name_en'];
        $product->name_ar = $data['name_ar'] ?? '';
        $product->slug = $data['slug'];
        $product->tagline_en = $data['tagline_en'] ?? '';
        $product->tagline_ar = $data['tagline_ar'] ?? '';
        $product->overview_en = $data['overview_en'] ?? '';
        $product->overview_ar = $data['overview_ar'] ?? '';

        // Set 'name' field if column exists (for backward compatibility)
        if (Schema::hasColumn('products', 'name')) {
            $product->name = $data['name_en'];
        }

        // Set old columns if they exist (for backward compatibility)
        if (Schema::hasColumn('products', 'tagline')) {
            $product->tagline = $data['tagline_en'] ?? '';
        }
        if (Schema::hasColumn('products', 'overview')) {
            $product->overview = $data['overview_en'] ?? '';
        }
        if (Schema::hasColumn('products', 'description')) {
            $product->description = $data['overview_en'] ?? '';
        }

        $product->is_featured = $data['is_featured'] ?? false;
        $product->key_benefits_json = isset($data['key_benefits']) ? array_values(array_filter($data['key_benefits'])) : [];
        $product->category_id = $data['category_id'];
        $product->brand_id = $data['brand_id'];
        $product->status = $data['status'];

        // Handle images
        $this->updateImages($product, $request);

        // Handle 360 images
        $this->update360Images($product, $request);

        $product->save();

        // Update specifications
        $this->updateSpecifications($product, $request);

        // Handle documents
        $this->handleDocumentUpdates($product, $request);

        // Clean up temp directory
        Storage::disk('public')->deleteDirectory('products/temp/'.session()->getId());

        return $product;
    }

    /**
     * Delete product
     */
    public function delete(Product $product): bool
    {
        // Delete main image and thumbnail
        if ($product->main_image) {
            File::delete(public_path('uploads/products/'.$product->main_image));
            File::delete(public_path('uploads/products/thumbnails/'.$product->main_image));
        }

        // Delete gallery images
        $galleryImagesToDelete = is_array($product->gallery_images)
            ? $product->gallery_images
            : (is_string($product->gallery_images) && ! empty($product->gallery_images)
                ? json_decode($product->gallery_images, true)
                : []);
        if (! empty($galleryImagesToDelete)) {
            foreach ($galleryImagesToDelete as $image) {
                File::delete(public_path('uploads/products/'.$image));
            }
        }

        // Delete 360 images
        $images360ToDelete = is_array($product->images_360)
            ? $product->images_360
            : (is_string($product->images_360) && ! empty($product->images_360)
                ? json_decode($product->images_360, true)
                : []);
        if (! empty($images360ToDelete)) {
            foreach ($images360ToDelete as $image360) {
                $filenameToDelete = is_array($image360) && isset($image360['filename']) ? $image360['filename'] : (is_string($image360) ? $image360 : null);
                if ($filenameToDelete) {
                    File::delete(public_path('uploads/products/360/'.$filenameToDelete));
                }
            }
        }

        // Delete documents
        foreach ($product->documents as $document) {
            Storage::disk('public')->delete($document->file_path);
        }

        // Delete product (specifications and documents will be deleted automatically via cascade)
        return $product->delete();
    }

    /**
     * Update product images
     */
    private function updateImages(Product $product, Request $request): void
    {
        $finalMainImage = $request->input('main_image');
        $finalGalleryImages = $request->input('gallery_images', []);

        $updateImageCollection = function ($oldImages, $finalImages, $subfolder = null, $isMain = false) {
            $oldImages = $oldImages ?? [];
            if (! is_array($oldImages)) {
                $oldImages = [$oldImages];
            }

            // Filter out null and empty values before comparison
            $oldImages = array_filter($oldImages, function($img) {
                return !empty($img) && is_string($img);
            });
            $finalImages = array_filter($finalImages ?? [], function($img) {
                return !empty($img) && is_string($img);
            });

            $imagesToDelete = array_diff($oldImages, $finalImages);
            foreach ($imagesToDelete as $img) {
                if (!empty($img) && is_string($img) && $img !== 'null') {
                    $this->imageService->deleteProductImage($img, $subfolder);
                }
            }

            return collect($finalImages)->map(function ($img) use ($subfolder, $isMain) {
                if (Str::startsWith($img, 'products/temp')) {
                    return $subfolder === '360'
                        ? $this->imageService->moveFileFromTemp($img, '360')
                        : $this->imageService->processImageFromTemp($img, $isMain);
                }

                return basename($img);
            })->filter()->values()->toArray();
        };

        $newMainImageArray = $updateImageCollection([$product->main_image], $finalMainImage ? [$finalMainImage] : [], null, true);
        $product->main_image = $newMainImageArray[0] ?? null;

        $product->gallery_images = $updateImageCollection($product->gallery_images, $finalGalleryImages);
    }

    /**
     * Update 360 images
     */
    private function update360Images(Product $product, Request $request): void
    {
        $final360Views = [];
        $current360Views = $product->images_360 ?? [];
        $viewsToDelete = $request->input('delete_360', []);
        $existingViewsData = $request->input('existing_360', []);

        if (! is_array($current360Views)) {
            $current360Views = [];
        }

        foreach ($current360Views as $view) {
            $filename = is_array($view) && isset($view['filename']) ? $view['filename'] : $view;

            if (in_array($filename, $viewsToDelete)) {
                if (File::exists(public_path('uploads/products/360/'.$filename))) {
                    File::delete(public_path('uploads/products/360/'.$filename));
                }

                continue;
            }

            if (is_array($view) && isset($existingViewsData[$filename])) {
                $view['cabin_name'] = $existingViewsData[$filename]['cabin_name'] ?? $view['cabin_name'];
                $view['model_number'] = $existingViewsData[$filename]['model_number'] ?? $view['model_number'];
                $final360Views[] = $view;
            } elseif (is_string($view)) {
                $final360Views[] = $view;
            }
        }

        if ($request->has('new_images_360')) {
            $new360Inputs = $request->input('new_images_360');

            foreach ($request->file('new_images_360') as $index => $fileData) {
                if (isset($fileData['file']) && $fileData['file']->isValid()) {
                    $file = $fileData['file'];
                    $newFilename = time().'_'.Str::random(10).'.'.$file->getClientOriginalExtension();
                    $file->move(public_path('uploads/products/360'), $newFilename);

                    $final360Views[] = [
                        'filename' => $newFilename,
                        'cabin_name' => $new360Inputs[$index]['cabin_name'] ?? null,
                        'model_number' => $new360Inputs[$index]['model_number'] ?? null,
                    ];
                }
            }
        }

        $product->images_360 = $final360Views;
    }

    /**
     * Create product specifications
     */
    private function createSpecifications(Product $product, Request $request): void
    {
        $specsData = $request->only([
            'product_type', 'num_people', 'capacity_kg', 'motor_type',
            'max_speed_mps', 'max_travel_m', 'pit_depth_mm', 'headroom_mm',
            'room_size',
        ]);

        $notes = [];
        $noteFields = [
            'product_type', 'num_people', 'capacity_kg', 'motor_type',
            'max_speed_mps', 'max_travel_m', 'pit_depth_mm', 'headroom_mm',
            'room_size',
        ];

        foreach ($noteFields as $field) {
            if ($request->has($field.'_note')) {
                $notes[$field] = $request->input($field.'_note');
            }
        }

        $notes = array_filter($notes);
        $specsData['notes_json'] = ! empty($notes) ? json_encode($notes) : null;

        $product->specifications()->create($specsData);
    }

    /**
     * Update product specifications
     */
    private function updateSpecifications(Product $product, Request $request): void
    {
        $specsData = $request->only([
            'product_type', 'num_people', 'capacity_kg', 'motor_type',
            'max_speed_mps', 'max_travel_m', 'pit_depth_mm', 'headroom_mm',
            'room_size',
        ]);

        $notes = [];
        $noteFields = [
            'product_type', 'num_people', 'capacity_kg', 'motor_type',
            'max_speed_mps', 'max_travel_m', 'pit_depth_mm', 'headroom_mm',
            'room_size',
        ];

        foreach ($noteFields as $field) {
            if ($request->has($field.'_note')) {
                $notes[$field] = $request->input($field.'_note');
            }
        }

        $notes = array_filter($notes);
        $specsData['notes_json'] = ! empty($notes) ? json_encode($notes) : null;

        $product->specifications()->updateOrCreate(
            ['product_id' => $product->id],
            $specsData
        );
    }

    /**
     * Handle document uploads on create
     */
    private function handleDocumentUploads(Product $product, Request $request): void
    {
        if ($request->hasFile('document_files')) {
            $titles = $request->input('document_titles', []);
            foreach ($request->file('document_files') as $index => $file) {
                if ($file->isValid()) {
                    $fileSize = round($file->getSize() / 1024, 2).' KB';
                    $path = $file->store('products/documents', 'public');
                    $product->documents()->create([
                        'title' => $titles[$index] ?? 'Untitled Document',
                        'file_path' => $path,
                        'file_type' => $file->getClientOriginalExtension(),
                        'file_size' => $fileSize,
                    ]);
                }
            }
        }
    }

    /**
     * Handle document updates on update
     */
    private function handleDocumentUpdates(Product $product, Request $request): void
    {
        // Delete documents
        if ($request->has('delete_documents')) {
            ProductDocument::whereIn('id', $request->input('delete_documents'))->get()->each(function ($doc) {
                Storage::disk('public')->delete($doc->file_path);
                $doc->delete();
            });
        }

        // Update existing documents
        if ($request->has('existing_documents')) {
            foreach ($request->input('existing_documents') as $id => $docData) {
                $doc = ProductDocument::find($id);
                if ($doc) {
                    $doc->title = $docData['title'];
                    if ($request->hasFile("existing_documents.$id.file")) {
                        $file = $request->file("existing_documents.$id.file");
                        Storage::disk('public')->delete($doc->file_path);
                        $path = $file->store('products/documents', 'public');
                        $doc->file_path = $path;
                        $doc->file_type = $file->getClientOriginalExtension();
                        $doc->file_size = round($file->getSize() / 1024, 2).' KB';
                    }
                    $doc->save();
                }
            }
        }

        // Add new documents
        if ($request->has('new_documents')) {
            foreach ($request->input('new_documents') as $index => $docData) {
                if ($request->hasFile("new_documents.$index.file")) {
                    $file = $request->file("new_documents.$index.file");
                    $fileSize = round($file->getSize() / 1024, 2).' KB';
                    $path = $file->store('products/documents', 'public');
                    $product->documents()->create([
                        'title' => $docData['title'] ?? 'Untitled Document',
                        'file_path' => $path,
                        'file_type' => $file->getClientOriginalExtension(),
                        'file_size' => $fileSize,
                    ]);
                }
            }
        }
    }

    /**
     * Get translatable column name
     */
    private function getTranslatableColumn(string $table, string $locale): string
    {
        $desiredColumn = $locale === 'ar' ? 'name_ar' : 'name_en';

        if (Schema::hasColumn($table, $desiredColumn)) {
            return $desiredColumn;
        }

        if (Schema::hasColumn($table, 'name')) {
            return 'name';
        }

        return 'id';
    }
}
