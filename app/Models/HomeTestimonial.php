<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeTestimonial extends Model
{
    protected $fillable = [
        'logo_image',
        'quote_en',
        'quote_ar',
        'author_name_en',
        'author_name_ar',
        'author_title_en',
        'author_title_ar',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
