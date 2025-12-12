<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeNewsItem extends Model
{
    protected $fillable = [
        'image',
        'category_en',
        'category_ar',
        'date',
        'title_en',
        'title_ar',
        'excerpt_en',
        'excerpt_ar',
        'link',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'date' => 'date',
        'is_active' => 'boolean',
    ];
}
