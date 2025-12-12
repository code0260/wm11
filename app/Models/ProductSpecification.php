<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSpecification extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'product_type',      // <-- NEW: Added product_type
        'capacity_kg',
        'num_people',        // <-- NEW: Added num_people
        'max_speed_mps',
        'max_travel_m',
        // 'max_stops',           // <-- REMOVED: No longer in use
        'motor_type',
        'pit_depth_mm',
        'headroom_mm',
        'room_size',         // <-- NEW: Added room_size
        // 'inclination_deg',     // <-- REMOVED: No longer in use
        // 'step_width_mm',       // <-- REMOVED: No longer in use
        // 'design_options_json', // <-- REMOVED: No longer in use
        // 'safety_compliance_json',// <-- REMOVED: No longer in use
        'notes_json',        // <-- NEW: Added notes_json
    ];

    protected $casts = [
        'notes_json' => 'array', // <-- NEW: Cast notes_json to array for automatic JSON handling
        // 'design_options_json' => 'array', // <-- REMOVED: No longer in use
        // 'safety_compliance_json' => 'array', // <-- REMOVED: No longer in use
    ];

    /**
     * Get the product that owns the specification.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}