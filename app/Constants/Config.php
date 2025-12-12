<?php

namespace App\Constants;

class Config
{
    // Pagination
    public const PRODUCTS_PER_PAGE = 12;

    public const ADMIN_ITEMS_PER_PAGE = 10;

    public const ADMIN_CONTRACTS_PER_PAGE = 15;

    public const USER_CONTRACTS_PER_PAGE = 5;

    public const REPORTS_PER_PAGE = 10;

    public const CONTACTS_PER_PAGE = 10;

    public const USERS_PER_PAGE = 15;

    // Featured Products
    public const FEATURED_PRODUCTS_COUNT = 6;

    public const HOME_PRODUCTS_COUNT = 6;

    public const HOME_PRODUCTS_MIN_DISPLAY = 3;

    public const RELATED_PRODUCTS_COUNT = 6;

    public const CATEGORIES_HOME_COUNT = 3;

    public const SLIDES_HOME_COUNT = 3;

    // Image Processing - Standard Dimensions (for card display)
    // Products: Portrait orientation (400x600) to match elevator cabin images
    public const IMAGE_WIDTH_PRODUCT = 400;

    public const IMAGE_HEIGHT_PRODUCT = 600;

    public const IMAGE_WIDTH_CATEGORY = 600;

    public const IMAGE_HEIGHT_CATEGORY = 400;

    public const IMAGE_WIDTH_BRAND = 400;

    public const IMAGE_HEIGHT_BRAND = 200;

    public const IMAGE_WIDTH_SLIDE = 1200;

    public const IMAGE_HEIGHT_SLIDE = 600;

    // Image Processing - Legacy (for backward compatibility)
    public const IMAGE_MAX_WIDTH_BRAND = 1200;

    public const IMAGE_MAX_WIDTH_CATEGORY = 1200;

    public const IMAGE_MAX_WIDTH_SLIDE = 1920;

    public const IMAGE_MAX_WIDTH_PRODUCT = 1200;

    // Image Quality Settings
    public const IMAGE_QUALITY_HIGH = 95;

    public const IMAGE_QUALITY_MEDIUM = 90;

    public const IMAGE_QUALITY_LOW = 85;

    public const THUMBNAIL_MAX_WIDTH = 600;

    // File Upload
    public const MAX_IMAGE_SIZE = 10240; // 10MB in KB

    public const MAX_DOCUMENT_SIZE = 10240; // 10MB in KB

    public const ALLOWED_IMAGE_TYPES = ['jpg', 'jpeg', 'png', 'webp'];

    public const ALLOWED_DOCUMENT_TYPES = ['pdf', 'dwg', 'rvt', 'zip', 'doc', 'docx'];

    // Search
    public const SEARCH_RESULTS_LIMIT = 8;

    // Maintenance
    public const MAINTENANCE_NOTIFICATION_THRESHOLD_DAYS = 60;

    public const UPCOMING_MAINTENANCE_DAYS = 30;

    public const NEW_QUOTE_REQUESTS_DAYS = 7;

    public const MAINTENANCE_SCHEDULE_WEEKS = 4;
}
