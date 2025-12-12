<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeLocationSetting extends Model
{
    protected $fillable = [
        'address_en',
        'address_ar',
        'phone',
        'email',
        'map_latitude',
        'map_longitude',
        'google_maps_link',
    ];
}
