<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    protected $fillable = [
        'tagline_en', 'tagline_ar',
        'title_en', 'title_ar',
        'subtitle_en', 'subtitle_ar',
        'link', 'image', 'status',
    ];
    
    // Accessor for tagline in current locale
    public function getTaglineAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar') {
            return $this->attributes['tagline_ar'] ?? $this->attributes['tagline_en'] ?? '';
        }
        return $this->attributes['tagline_en'] ?? '';
    }
    
    // Accessor for title in current locale
    public function getTitleAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar') {
            return $this->attributes['title_ar'] ?? $this->attributes['title_en'] ?? '';
        }
        return $this->attributes['title_en'] ?? '';
    }
    
    // Accessor for subtitle in current locale
    public function getSubtitleAttribute()
    {
        $locale = app()->getLocale();
        if ($locale === 'ar') {
            return $this->attributes['subtitle_ar'] ?? $this->attributes['subtitle_en'] ?? '';
        }
        return $this->attributes['subtitle_en'] ?? '';
    }
}
