<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeWhyChooseItem extends Model
{
    protected $fillable = [
        'icon',
        'title_en',
        'title_ar',
        'description_en',
        'description_ar',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
