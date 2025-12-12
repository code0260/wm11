<?php

namespace Database\Seeders;

use App\Constants\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDocument;
use App\Models\ProductSpecification;
use App\Services\ImageService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Console\Output\ConsoleOutput;

class CatalogSeeder extends Seeder
{
    private ImageService $imageService;

    private $output;

    private array $stats = [
        'categories_created' => 0,
        'categories_updated' => 0,
        'brands_created' => 0,
        'brands_updated' => 0,
        'products_created' => 0,
        'products_updated' => 0,
        'products_failed' => 0,
        'errors' => [],
    ];

    public function __construct()
    {
        $this->imageService = app(ImageService::class);
        $this->output = new ConsoleOutput;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->output->writeln('<info>Starting catalog import...</info>');

        $jsonPath = database_path('seeders/data/catalog.json');

        if (! File::exists($jsonPath)) {
            $this->output->writeln("<error>Catalog file not found: {$jsonPath}</error>");
            $this->output->writeln('<info>Please create the catalog.json file in database/seeders/data/</info>');

            return;
        }

        $jsonContent = File::get($jsonPath);
        $data = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->output->writeln('<error>Invalid JSON file: '.json_last_error_msg().'</error>');

            return;
        }

        if (! isset($data['categories']) || ! isset($data['brands']) || ! isset($data['products'])) {
            $this->output->writeln('<error>Invalid catalog structure. Required keys: categories, brands, products</error>');

            return;
        }

        // Get command options (default to false if not available)
        $force = false;
        $update = true; // Default to update mode to allow re-running the seeder

        // Note: db:seed doesn't support custom options directly
        // To use --update or --force, you would need to create a custom Artisan command
        // For now, we'll default to update mode to allow re-running

        // Process categories first
        $this->output->writeln('<info>Processing categories...</info>');
        $this->processCategories($data['categories'], $update);

        // Process brands
        $this->output->writeln('<info>Processing brands...</info>');
        $this->processBrands($data['brands'], $update);

        // Process products
        $this->output->writeln('<info>Processing products...</info>');
        $this->processProducts($data['products'], $force, $update);

        // Display summary
        $this->displaySummary();
    }

    /**
     * Process categories
     */
    private function processCategories(array $categories, bool $update): void
    {
        foreach ($categories as $categoryData) {
            try {
                $slug = $categoryData['slug'] ?? Str::slug($categoryData['name_en'] ?? '');

                if (empty($slug)) {
                    $this->stats['errors'][] = 'Category missing slug and name_en: '.json_encode($categoryData);

                    continue;
                }

                $category = Category::where('slug', $slug)->first();

                $categoryDataToSave = [
                    'name' => $categoryData['name_en'] ?? '', // Use name_en as default for name field
                    'name_en' => $categoryData['name_en'] ?? '',
                    'name_ar' => $categoryData['name_ar'] ?? '',
                    'slug' => $slug,
                    'image' => $categoryData['image'] ?? null,
                ];

                if ($category) {
                    if ($update) {
                        $category->update($categoryDataToSave);
                        $this->stats['categories_updated']++;
                        $this->output->writeln("  <info>Updated category: {$slug}</info>");
                    } else {
                        $this->output->writeln("  <comment>Category already exists: {$slug} (use --update to update)</comment>");
                    }
                } else {
                    Category::create($categoryDataToSave);
                    $this->stats['categories_created']++;
                    $this->output->writeln("  <info>Created category: {$slug}</info>");
                }
            } catch (\Exception $e) {
                $errorMsg = 'Error processing category: '.$e->getMessage();
                $this->stats['errors'][] = $errorMsg;
                $this->output->writeln("  <error>{$errorMsg}</error>");
                Log::error($errorMsg, ['category_data' => $categoryData]);
            }
        }
    }

    /**
     * Process brands
     */
    private function processBrands(array $brands, bool $update): void
    {
        foreach ($brands as $brandData) {
            try {
                $slug = $brandData['slug'] ?? Str::slug($brandData['name_en'] ?? '');

                if (empty($slug)) {
                    $this->stats['errors'][] = 'Brand missing slug and name_en: '.json_encode($brandData);

                    continue;
                }

                $brand = Brand::where('slug', $slug)->first();

                $brandDataToSave = [
                    'name' => $brandData['name_en'] ?? '', // Use name_en as default for name field
                    'name_en' => $brandData['name_en'] ?? '',
                    'name_ar' => $brandData['name_ar'] ?? '',
                    'slug' => $slug,
                    'image' => $brandData['image'] ?? null,
                ];

                if ($brand) {
                    if ($update) {
                        $brand->update($brandDataToSave);
                        $this->stats['brands_updated']++;
                        $this->output->writeln("  <info>Updated brand: {$slug}</info>");
                    } else {
                        $this->output->writeln("  <comment>Brand already exists: {$slug} (use --update to update)</comment>");
                    }
                } else {
                    Brand::create($brandDataToSave);
                    $this->stats['brands_created']++;
                    $this->output->writeln("  <info>Created brand: {$slug}</info>");
                }
            } catch (\Exception $e) {
                $errorMsg = 'Error processing brand: '.$e->getMessage();
                $this->stats['errors'][] = $errorMsg;
                $this->output->writeln("  <error>{$errorMsg}</error>");
                Log::error($errorMsg, ['brand_data' => $brandData]);
            }
        }
    }

    /**
     * Process products
     */
    private function processProducts(array $products, bool $force, bool $update): void
    {
        foreach ($products as $productData) {
            try {
                $slug = $productData['slug'] ?? Str::slug($productData['name_en'] ?? '');

                if (empty($slug)) {
                    $this->stats['products_failed']++;
                    $this->stats['errors'][] = 'Product missing slug and name_en: '.json_encode($productData);

                    continue;
                }

                // Validate category and brand
                $categorySlug = $productData['category_slug'] ?? null;
                $brandSlug = $productData['brand_slug'] ?? null;

                $category = $categorySlug ? Category::where('slug', $categorySlug)->first() : null;
                $brand = $brandSlug ? Brand::where('slug', $brandSlug)->first() : null;

                if ($categorySlug && ! $category) {
                    $this->stats['products_failed']++;
                    $this->stats['errors'][] = "Product {$slug}: Category '{$categorySlug}' not found";

                    continue;
                }

                if ($brandSlug && ! $brand) {
                    $this->stats['products_failed']++;
                    $this->stats['errors'][] = "Product {$slug}: Brand '{$brandSlug}' not found";

                    continue;
                }

                // Copy images if images_folder is provided
                $imagesFolder = $productData['images_folder'] ?? null;
                $mainImage = null;
                $galleryImages = [];
                $images360 = [];

                if ($imagesFolder) {
                    if ($this->imageService->productImagesFolderExists($imagesFolder)) {
                        $imageResult = $this->imageService->copyProductImages($imagesFolder, $slug, $force);
                        $mainImage = $imageResult['main_image'];
                        $galleryImages = $imageResult['gallery_images'];
                        $images360 = $imageResult['images_360'];
                    } else {
                        // Images folder not found - continue without images (this is not a fatal error)
                        // Log as info instead of warning to reduce clutter
                        Log::info("Images folder not found for product {$slug}: {$imagesFolder}");
                    }
                }

                $product = Product::where('slug', $slug)->first();

                // Convert key_benefits from simple array to array of objects if needed
                $keyBenefits = $productData['key_benefits'] ?? [];
                $keyBenefitsFormatted = [];
                if (! empty($keyBenefits)) {
                    foreach ($keyBenefits as $benefit) {
                        // If it's already an object/array with title/text, use it as is
                        if (is_array($benefit) && (isset($benefit['title']) || isset($benefit['text']))) {
                            $keyBenefitsFormatted[] = $benefit;
                        } else {
                            // If it's a simple string, convert it to object format
                            $keyBenefitsFormatted[] = [
                                'title' => is_string($benefit) ? $benefit : '',
                                'text' => '',
                                'icon' => '',
                            ];
                        }
                    }
                }

                $productDataToSave = [
                    'name' => $productData['name_en'] ?? '', // Use name_en as default for name field
                    'name_en' => $productData['name_en'] ?? '',
                    'name_ar' => $productData['name_ar'] ?? '',
                    'slug' => $slug,
                    'tagline_en' => $productData['tagline_en'] ?? null,
                    'tagline_ar' => $productData['tagline_ar'] ?? null,
                    'overview' => $productData['overview_en'] ?? '', // Required field: use overview_en as fallback
                    'overview_en' => $productData['overview_en'] ?? null,
                    'overview_ar' => $productData['overview_ar'] ?? null,
                    'key_benefits_json' => $keyBenefitsFormatted,
                    'category_id' => $category?->id,
                    'brand_id' => $brand?->id,
                    'main_image' => $mainImage,
                    'gallery_images' => $galleryImages,
                    'images_360' => $images360,
                    'is_featured' => $productData['is_featured'] ?? false,
                    'status' => $productData['status'] ?? ProductStatus::PUBLISHED,
                ];

                if ($product) {
                    if ($update) {
                        $product->update($productDataToSave);
                        $this->stats['products_updated']++;
                        $this->output->writeln("  <info>Updated product: {$slug}</info>");

                        // Update specifications
                        $this->processSpecifications($product, $productData['specifications'] ?? null);

                        // Update documents
                        $this->processDocuments($product, $productData['documents'] ?? [], $update);
                    } else {
                        $this->output->writeln("  <comment>Product already exists: {$slug} (use --update to update)</comment>");
                    }
                } else {
                    $product = Product::create($productDataToSave);
                    $this->stats['products_created']++;
                    $this->output->writeln("  <info>Created product: {$slug}</info>");

                    // Create specifications
                    $this->processSpecifications($product, $productData['specifications'] ?? null);

                    // Create documents
                    $this->processDocuments($product, $productData['documents'] ?? [], false);
                }
            } catch (\Exception $e) {
                $this->stats['products_failed']++;
                $productSlug = $slug ?? 'unknown';
                $errorMsg = "Error processing product {$productSlug}: ".$e->getMessage();
                $this->stats['errors'][] = $errorMsg;
                $this->output->writeln("  <error>{$errorMsg}</error>");
                Log::error($errorMsg, ['product_data' => $productData ?? []]);
            }
        }
    }

    /**
     * Process product specifications
     */
    private function processSpecifications(Product $product, ?array $specifications): void
    {
        if (! $specifications) {
            return;
        }

        $specData = [
            'product_id' => $product->id,
            'product_type' => $specifications['product_type'] ?? null,
            'capacity_kg' => $specifications['capacity_kg'] ?? null,
            'num_people' => $specifications['num_people'] ?? null,
            'max_speed_mps' => $specifications['max_speed_mps'] ?? null,
            'max_travel_m' => $specifications['max_travel_m'] ?? null,
            'motor_type' => $specifications['motor_type'] ?? null,
            'pit_depth_mm' => $specifications['pit_depth_mm'] ?? null,
            'headroom_mm' => $specifications['headroom_mm'] ?? null,
            'room_size' => $specifications['room_size'] ?? null,
            'notes_json' => $specifications['notes'] ?? null,
        ];

        $spec = $product->specifications;
        if ($spec) {
            $spec->update($specData);
        } else {
            ProductSpecification::create($specData);
        }
    }

    /**
     * Process product documents
     */
    private function processDocuments(Product $product, array $documents, bool $update): void
    {
        if ($update) {
            // Delete existing documents if updating
            $product->documents()->delete();
        }

        foreach ($documents as $documentData) {
            ProductDocument::create([
                'product_id' => $product->id,
                'title' => $documentData['title'] ?? 'Document',
                'file_path' => $documentData['file_path'] ?? null,
                'file_type' => $documentData['file_type'] ?? 'pdf',
                'file_size' => $documentData['file_size'] ?? null,
            ]);
        }
    }

    /**
     * Display summary
     */
    private function displaySummary(): void
    {
        $this->output->writeln('');
        $this->output->writeln('<info>=== Import Summary ===</info>');
        $this->output->writeln("<info>Categories created: {$this->stats['categories_created']}</info>");
        $this->output->writeln("<info>Categories updated: {$this->stats['categories_updated']}</info>");
        $this->output->writeln("<info>Brands created: {$this->stats['brands_created']}</info>");
        $this->output->writeln("<info>Brands updated: {$this->stats['brands_updated']}</info>");
        $this->output->writeln("<info>Products created: {$this->stats['products_created']}</info>");
        $this->output->writeln("<info>Products updated: {$this->stats['products_updated']}</info>");
        $this->output->writeln("<error>Products failed: {$this->stats['products_failed']}</error>");

        if (! empty($this->stats['errors'])) {
            $this->output->writeln('');
            $this->output->writeln('<error>=== Errors ===</error>');
            foreach ($this->stats['errors'] as $error) {
                $this->output->writeln("  <error>- {$error}</error>");
            }
        }

        $this->output->writeln('');
        $this->output->writeln('<info>Catalog import completed!</info>');
    }
}
