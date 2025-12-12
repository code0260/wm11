<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'name_en', 'name_ar', 'slug', 'image', 'is_featured_home', 'home_display_order'];
    
    public function products(){
        return $this->hasMany(Product::class);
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
}
