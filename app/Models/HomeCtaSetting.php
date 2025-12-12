<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeCtaSetting extends Model
{
    protected $fillable = [
        'background_image',
        'title_en',
        'title_ar',
        'subtitle_en',
        'subtitle_ar',
        'button_text_en',
        'button_text_ar',
        'button_link',
    ];
}
