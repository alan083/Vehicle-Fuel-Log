<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vehicle extends Model
{
    use HasFactory;

    public const VEHICLE_TYPES = ['Car', 'SUV', 'Hatchback', 'Sedan', 'Truck', 'Van', 'Bus', 'Motorcycle'];
    public const FUEL_TYPES = ['Petrol', 'Diesel', 'CNG', 'Electric', 'Hybrid'];
    public const STATUSES = ['Active', 'Maintenance', 'Inactive'];

    protected $fillable = [
        'registration_number',
        'make',
        'model',
        'year',
        'vehicle_type',
        'fuel_type',
        'tank_capacity',
        'status',
        'notes',
    ];

    protected $casts = [
        'year' => 'integer',
        'tank_capacity' => 'decimal:2',
    ];

    public function fuelLogs(): HasMany
    {
        return $this->hasMany(FuelLog::class)->orderByDesc('log_date')->orderByDesc('odometer_reading');
    }

    public function latestFuelLog(): HasOne
    {
        return $this->hasOne(FuelLog::class)->latestOfMany('odometer_reading');
    }

    public function getDisplayNameAttribute(): string
    {
        $year = $this->year ? "{$this->year} " : '';
        return "{$year}{$this->make} {$this->model} ({$this->registration_number})";
    }
}
