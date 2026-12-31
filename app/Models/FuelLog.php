<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelLog extends Model
{
    use HasFactory;

    public const FUEL_TYPES = ['Petrol', 'Diesel', 'CNG', 'Electric', 'Hybrid'];

    protected $fillable = [
        'vehicle_id',
        'log_date',
        'odometer_reading',
        'previous_odometer',
        'fuel_quantity',
        'price_per_unit',
        'total_cost',
        'fuel_type',
        'fuel_station',
        'is_full_tank',
        'driver_name',
        'receipt_number',
        'notes',
    ];

    protected $casts = [
        'log_date' => 'date',
        'odometer_reading' => 'integer',
        'previous_odometer' => 'integer',
        'fuel_quantity' => 'decimal:2',
        'price_per_unit' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'is_full_tank' => 'boolean',
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function getDistanceTraveledAttribute(): ?int
    {
        if ($this->previous_odometer === null || $this->odometer_reading <= $this->previous_odometer) {
            return null;
        }

        return $this->odometer_reading - $this->previous_odometer;
    }

    public function getFuelEfficiencyAttribute(): ?float
    {
        $distance = $this->distance_traveled;
        $quantity = (float) $this->fuel_quantity;

        if ($distance === null || $quantity <= 0) {
            return null;
        }

        return round($distance / $quantity, 2);
    }
}
