<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaintenanceAppointment extends Model
{
    use HasFactory;

    // Your existing $fillable array...
    protected $fillable = [
        'contract_id',
        'appointment_date',
        'technician_name',
        'status',
        'problem_description',
        'admin_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'appointment_date' => 'datetime',
    ];


    /**
     * Get the contract that the appointment belongs to.
     */
    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}