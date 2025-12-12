<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeHeroSetting extends Model
{
    protected $fillable = [
        'background_image',
        'slogan_en',
        'slogan_ar',
        'sub_slogan_en',
        'sub_slogan_ar',
        'button_text_en',
        'button_text_ar',
        'button_link',
    ];
}
