<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // Ensure Carbon is imported

class Contract extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'contract_type',
        'external_product_name',
        'contract_number',
        'motor_type',
        'control_panel',
        'elevator_condition',
        'warranty_start_date',
        'warranty_end_date',
        'warranty_type',
        'number_of_scheduled_maintenances',
        'maintenance_frequency_value',
        'maintenance_frequency_unit',
        'last_maintenance_date',
        'notification_threshold_days',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'warranty_start_date' => 'date',
        'warranty_end_date' => 'date',
        'last_maintenance_date' => 'date', // Convert to date object
        'next_maintenance_date' => 'date', // Convert to date object
        'maintenance_frequency_value' => 'integer', // Maintenance frequency value
    ];

    // Define the relationship with User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Define the relationship with Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get all of the reports for the Contract.
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    // Define the relationship with MaintenanceAppointments
    public function maintenanceAppointments()
    {
        return $this->hasMany(MaintenanceAppointment::class);
    }

    // Function to calculate the count of completed scheduled maintenance visits
    public function getCompletedScheduledMaintenancesCount()
    {
        // Assume completed scheduled maintenance has specific status
        // You may need a 'type' column in the maintenance_appointments table to better distinguish
        return $this->maintenanceAppointments()
            ->whereIn('status', ['Completed', 'Scheduled']) // You can modify these statuses
            ->count();
    }

    /**
     * Helper function to calculate the next scheduled maintenance date based on frequency
     * and last maintenance date. Can be used to set next_maintenance_date.
     */
    public function calculateNextMaintenanceDateFromFrequency($fromLastMaintenance = true)
    {
        $baseDate = $fromLastMaintenance && $this->last_maintenance_date
            ? Carbon::parse($this->last_maintenance_date)
            : Carbon::parse($this->warranty_start_date); // Or any other logical start date

        if (! $this->maintenance_frequency_unit || ! $this->maintenance_frequency_value) {
            return null;
        }

        switch ($this->maintenance_frequency_unit) {
            case 'day':
                return $baseDate->addDays($this->maintenance_frequency_value);
            case 'week':
                return $baseDate->addWeeks($this->maintenance_frequency_value);
            case 'month':
                return $baseDate->addMonths($this->maintenance_frequency_value);
            case 'quarter': // Every 3 months
                return $baseDate->addMonths($this->maintenance_frequency_value * 3);
            case 'year':
                return $baseDate->addYears($this->maintenance_frequency_value);
            default:
                return null;
        }
    }

    /**
     * Before saving, calculate or update next_maintenance_date
     * This is a Laravel "mutator" but acts more like an event listener here.
     * You might prefer to do this in the controller for more control.
     * For simplicity, let's keep it here for now.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($contract) {
            // If frequency values or last maintenance date change, recalculate next_maintenance_date
            if ($contract->isDirty(['maintenance_frequency_unit', 'maintenance_frequency_value', 'last_maintenance_date', 'warranty_start_date']) || is_null($contract->next_maintenance_date)) {
                $contract->next_maintenance_date = $contract->calculateNextMaintenanceDateFromFrequency();
            }
        });
    }
}
