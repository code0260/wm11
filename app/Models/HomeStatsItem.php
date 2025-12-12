<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeStatsItem extends Model
{
    protected $fillable = [
        'value',
        'suffix',
        'title_en',
        'title_ar',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
