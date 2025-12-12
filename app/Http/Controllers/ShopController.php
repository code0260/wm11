<?php

namespace App\Http\Controllers;

use App\Constants\CacheKeys;
use App\Constants\Config;
use App\Constants\ProductStatus;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDocument;
use App\Traits\HasTranslatableColumns;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ShopController extends Controller
{
    use HasTranslatableColumns;

    public function index(Request $request)
    {
        // Get filter values from the request URL
        $f_brands = $request->query('brands');
        $f_categories = $request->query('categories');

        // Start building the product query
        // Eager load specifications to prevent N+1 issues
        $productsQuery = Product::with('specifications', 'category', 'brand')
            ->where('status', ProductStatus::PUBLISHED);

        // Apply the brand filter if it exists
        if ($f_brands) {
            // Security: Validate and sanitize brand IDs (must be numeric)
            $brandIds = array_filter(
                array_map('intval', explode(',', $f_brands)),
                fn ($id) => $id > 0
            );
            if (! empty($brandIds)) {
                $productsQuery->whereIn('brand_id', $brandIds);
            }
        }

        // Apply the category filter if it exists
        if ($f_categories) {
            // Security: Validate and sanitize category IDs (must be numeric)
            $categoryIds = array_filter(
                array_map('intval', explode(',', $f_categories)),
                fn ($id) => $id > 0
            );
            if (! empty($categoryIds)) {
                $productsQuery->whereIn('category_id', $categoryIds);
            }
        }

        // Get the filtered products, ordered by the latest first, and paginate
        $products = $productsQuery->latest()->paginate(Config::PRODUCTS_PER_PAGE);

        // Get all brands and categories to display in the sidebar
        $locale = app()->getLocale();

        // Safely determine the name column - use fallback if columns don't exist yet
        $nameColumn = $this->getTranslatableColumn('categories', $locale);

        // Cache brands
        $brandNameColumn = $this->getTranslatableColumn('brands', $locale);
        $brands = Cache::remember(
            CacheKeys::brandsLocale($locale),
            CacheKeys::TTL_SHORT,
            function () use ($brandNameColumn) {
                return Brand::orderBy($brandNameColumn, 'ASC')->get();
            }
        );

        // Cache categories
        $categories = Cache::remember(
            CacheKeys::categoriesLocale($locale),
            CacheKeys::TTL_SHORT,
            function () use ($nameColumn) {
                return Category::orderBy($nameColumn, 'ASC')->get();
            }
        );

        // Pass all the necessary data to the view
        return view('shop', compact('products', 'brands', 'f_brands', 'categories', 'f_categories'));
    }

    public function product_details($locale, $product_slug)
    {
        // Eager load all relationships for efficiency
        $product = Product::with(['specifications', 'documents', 'category', 'brand'])
            ->where('slug', $product_slug)
            ->firstOrFail();

        // Get related products (only similar products - same category first, then same brand)
        $relatedProducts = Cache::remember(
            CacheKeys::relatedProducts($product_slug),
            CacheKeys::TTL_SHORT,
            function () use ($product, $product_slug) {
                $related = collect();

                // First priority: Same category
                if ($product->category_id) {
                    $sameCategory = Product::with(['category', 'brand', 'specifications'])
                        ->where('slug', '!=', $product_slug)
                        ->where('status', ProductStatus::PUBLISHED)
                        ->where('category_id', $product->category_id)
                        ->latest()
                        ->take(Config::RELATED_PRODUCTS_COUNT)
                        ->get();

                    $related = $related->merge($sameCategory);
                }

                // Second priority: Same brand (if we don't have enough)
                if ($related->count() < Config::RELATED_PRODUCTS_COUNT && $product->brand_id) {
                    $sameBrand = Product::with(['category', 'brand', 'specifications'])
                        ->where('slug', '!=', $product_slug)
                        ->where('status', ProductStatus::PUBLISHED)
                        ->where('brand_id', $product->brand_id)
                        ->whereNotIn('id', $related->pluck('id'))
                        ->latest()
                        ->take(Config::RELATED_PRODUCTS_COUNT - $related->count())
                        ->get();

                    $related = $related->merge($sameBrand);
                }

                // Only return similar products (no random fill)
                return $related->take(Config::RELATED_PRODUCTS_COUNT);
            }
        );

        return view('details', compact('product', 'relatedProducts'));
    }

    public function downloadDocument($locale, $document)
    {
        $document_record = ProductDocument::findOrFail($document);

        // Verify the product is published (public access control)
        if ($document_record->product->status !== ProductStatus::PUBLISHED) {
            abort(403, 'This document is not publicly available.');
        }

        if (! Storage::disk('public')->exists($document_record->file_path)) {
            abort(404, 'File not found on server.');
        }

        return Storage::disk('public')->download($document_record->file_path);
    }
}
