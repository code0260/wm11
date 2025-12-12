<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Define which fields can be mass-assigned
    protected $fillable = [
        'name',
        'name_en',
        'name_ar',
        'slug',
        'tagline_en',
        'tagline_ar',
        'overview', // Required field: base overview column
        'overview_en',
        'overview_ar',
        'key_benefits_json',
        'category_id',
        'brand_id',
        'main_image',
        'gallery_images',
        'is_featured',
        'status',
        'images_360',
    ];

    // Automatically cast JSON fields to arrays
    protected $casts = [
        'key_benefits_json' => 'array',
        'is_featured' => 'boolean',
        'gallery_images' => 'array',
        'images_360' => 'array', // <-- NEW: This line was added/confirmed
    ];

    // === DEFINE RELATIONSHIPS ===

    /**
     * Get the category that this product belongs to.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the brand (manufacturer) of this product.
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the specifications associated with the product. (One-to-One)
     */
    public function specifications()
    {
        return $this->hasOne(ProductSpecification::class);
    }

    /**
     * Get the documents for the product. (One-to-Many)
     */
    public function documents()
    {
        return $this->hasMany(ProductDocument::class);
    }

    // Accessor to get the name in the current locale
    public function getNameAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar') {
            return $this->attributes['name_ar'] ?? $this->attributes['name_en'] ?? $this->attributes['name'] ?? '';
        }

        return $this->attributes['name_en'] ?? $this->attributes['name'] ?? '';
    }

    // Accessor to get the tagline in the current locale
    public function getTaglineAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar') {
            return $this->attributes['tagline_ar'] ?? $this->attributes['tagline_en'] ?? $this->attributes['tagline'] ?? '';
        }

        return $this->attributes['tagline_en'] ?? $this->attributes['tagline'] ?? '';
    }

    // Accessor to get the overview in the current locale
    public function getOverviewAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar') {
            return $this->attributes['overview_ar'] ?? $this->attributes['overview_en'] ?? $this->attributes['overview'] ?? $this->attributes['description'] ?? '';
        }

        return $this->attributes['overview_en'] ?? $this->attributes['overview'] ?? $this->attributes['description'] ?? '';
    }
}
