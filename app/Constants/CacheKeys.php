<?php

namespace App\Constants;

class CacheKeys
{
    // Product Cache Keys
    public const HOME_FEATURED_PRODUCTS = 'home_featured_products';

    public const RELATED_PRODUCTS = 'related_products_%s'; // %s for product slug

    // Category Cache Keys
    public const CATEGORIES_EN = 'categories_en';

    public const CATEGORIES_AR = 'categories_ar';

    public const CATEGORIES_LOCALE = 'categories_%s'; // %s for locale

    // Brand Cache Keys
    public const BRANDS_EN = 'brands_en';

    public const BRANDS_AR = 'brands_ar';

    public const BRANDS_LOCALE = 'brands_%s'; // %s for locale

    // Slide Cache Keys
    public const SLIDES_ACTIVE = 'slides_active';

    // Cache TTL (Time To Live) in seconds
    public const TTL_SHORT = 3600; // 1 hour

    public const TTL_MEDIUM = 7200; // 2 hours

    public const TTL_LONG = 86400; // 24 hours

    /**
     * Get cache key for locale-specific categories
     */
    public static function categoriesLocale(string $locale): string
    {
        return sprintf(self::CATEGORIES_LOCALE, $locale);
    }

    /**
     * Get cache key for locale-specific brands
     */
    public static function brandsLocale(string $locale): string
    {
        return sprintf(self::BRANDS_LOCALE, $locale);
    }

    /**
     * Get cache key for related products
     */
    public static function relatedProducts(string $productSlug): string
    {
        return sprintf(self::RELATED_PRODUCTS, $productSlug);
    }
}
