<?php

namespace Database\Seeders;

use App\Models\FuelLog;
use App\Models\User;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'alan@fuellog.local'],
            [
                'name' => 'Alan Thomas',
                'username' => 'Alan@marwadi',
                'password' => 'Alan@7331',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $vehicles = [
            [
                'registration_number' => 'GJ-07-CD-4821',
                'make' => 'Toyota',
                'model' => 'Innova Crysta',
                'year' => 2023,
                'vehicle_type' => 'SUV',
                'fuel_type' => 'Diesel',
                'tank_capacity' => 55.00,
                'status' => 'Active',
                'notes' => 'Primary highway & family tourer',
            ],
            [
                'registration_number' => 'GJ-01-EF-9012',
                'make' => 'Honda',
                'model' => 'City ZX',
                'year' => 2022,
                'vehicle_type' => 'Sedan',
                'fuel_type' => 'Petrol',
                'tank_capacity' => 40.00,
                'status' => 'Active',
                'notes' => 'Daily office commute vehicle',
            ],
            [
                'registration_number' => 'GJ-08-AB-3310',
                'make' => 'Tata',
                'model' => 'Ace Gold',
                'year' => 2021,
                'vehicle_type' => 'Truck',
                'fuel_type' => 'Diesel',
                'tank_capacity' => 30.00,
                'status' => 'Maintenance',
                'notes' => 'Local cargo delivery unit',
            ],
            [
                'registration_number' => 'GJ-07-GH-7755',
                'make' => 'Royal Enfield',
                'model' => 'Classic 350',
                'year' => 2024,
                'vehicle_type' => 'Motorcycle',
                'fuel_type' => 'Petrol',
                'tank_capacity' => 13.00,
                'status' => 'Active',
                'notes' => 'City errands and weekend rides',
            ],
        ];

        $createdVehicles = [];
        foreach ($vehicles as $data) {
            $createdVehicles[$data['registration_number']] = Vehicle::create($data);
        }

        $today = Carbon::today();

        $logs = [
            // Obsolete older logs (> 120 days ago) for cleanup demonstration
            [
                'vehicle' => 'GJ-07-CD-4821',
                'log_date' => $today->copy()->subDays(160),
                'previous_odometer' => 41200,
                'odometer_reading' => 41810,
                'fuel_quantity' => 46.50,
                'price_per_unit' => 94.20,
                'fuel_type' => 'Diesel',
                'fuel_station' => 'IndianOil Kochi Bypass',
                'is_full_tank' => true,
                'driver_name' => 'Alan Thomas',
                'receipt_number' => 'IOC-2026-0112',
                'notes' => 'Old quarterly archive log',
            ],
            [
                'vehicle' => 'GJ-01-EF-9012',
                'log_date' => $today->copy()->subDays(135),
                'previous_odometer' => 21450,
                'odometer_reading' => 21960,
                'fuel_quantity' => 33.80,
                'price_per_unit' => 106.40,
                'fuel_type' => 'Petrol',
                'fuel_station' => 'BPCL Edappally',
                'is_full_tank' => true,
                'driver_name' => 'Alan Thomas',
                'receipt_number' => 'BP-2026-0289',
                'notes' => 'Old city commute refill',
            ],
            // Recent active logs
            [
                'vehicle' => 'GJ-07-CD-4821',
                'log_date' => $today->copy()->subDays(28),
                'previous_odometer' => 41810,
                'odometer_reading' => 42450,
                'fuel_quantity' => 48.00,
                'price_per_unit' => 95.10,
                'fuel_type' => 'Diesel',
                'fuel_station' => 'Shell NH-66 Thrissur',
                'is_full_tank' => true,
                'driver_name' => 'Alan Thomas',
                'receipt_number' => 'SHL-8841',
                'notes' => 'Full tank before interstate trip',
            ],
            [
                'vehicle' => 'GJ-07-CD-4821',
                'log_date' => $today->copy()->subDays(10),
                'previous_odometer' => 42450,
                'odometer_reading' => 43095,
                'fuel_quantity' => 47.20,
                'price_per_unit' => 95.45,
                'fuel_type' => 'Diesel',
                'fuel_station' => 'HPCL Aluva Highway',
                'is_full_tank' => true,
                'driver_name' => 'Alan Thomas',
                'receipt_number' => 'HP-5520',
                'notes' => 'Return highway refill, smooth mileage',
            ],
            [
                'vehicle' => 'GJ-01-EF-9012',
                'log_date' => $today->copy()->subDays(21),
                'previous_odometer' => 21960,
                'odometer_reading' => 22490,
                'fuel_quantity' => 34.50,
                'price_per_unit' => 107.20,
                'fuel_type' => 'Petrol',
                'fuel_station' => 'IndianOil Kakkanad',
                'is_full_tank' => true,
                'driver_name' => 'Alan Thomas',
                'receipt_number' => 'IOC-7740',
                'notes' => 'Regular city traffic',
            ],
            [
                'vehicle' => 'GJ-01-EF-9012',
                'log_date' => $today->copy()->subDays(5),
                'previous_odometer' => 22490,
                'odometer_reading' => 23015,
                'fuel_quantity' => 33.10,
                'price_per_unit' => 107.60,
                'fuel_type' => 'Petrol',
                'fuel_station' => 'Nayara Energy Infopark Rd',
                'is_full_tank' => true,
                'driver_name' => 'Alan Thomas',
                'receipt_number' => 'NYR-3019',
                'notes' => 'AC on 100% of the time',
            ],
            [
                'vehicle' => 'GJ-08-AB-3310',
                'log_date' => $today->copy()->subDays(18),
                'previous_odometer' => 64100,
                'odometer_reading' => 64490,
                'fuel_quantity' => 25.00,
                'price_per_unit' => 94.80,
                'fuel_type' => 'Diesel',
                'fuel_station' => 'BPCL Angamaly',
                'is_full_tank' => true,
                'driver_name' => 'Ramesh Nair',
                'receipt_number' => 'BP-9914',
                'notes' => 'Loaded cargo route',
            ],
            [
                'vehicle' => 'GJ-07-GH-7755',
                'log_date' => $today->copy()->subDays(3),
                'previous_odometer' => 5420,
                'odometer_reading' => 5810,
                'fuel_quantity' => 10.80,
                'price_per_unit' => 107.50,
                'fuel_type' => 'Petrol',
                'fuel_station' => 'IndianOil Vyttila',
                'is_full_tank' => true,
                'driver_name' => 'Alan Thomas',
                'receipt_number' => 'IOC-9045',
                'notes' => 'Weekend coastal ride',
            ],
        ];

        foreach ($logs as $entry) {
            $vehicle = $createdVehicles[$entry['vehicle']];
            $totalCost = round($entry['fuel_quantity'] * $entry['price_per_unit'], 2);

            FuelLog::create([
                'vehicle_id' => $vehicle->id,
                'log_date' => $entry['log_date']->format('Y-m-d'),
                'previous_odometer' => $entry['previous_odometer'],
                'odometer_reading' => $entry['odometer_reading'],
                'fuel_quantity' => $entry['fuel_quantity'],
                'price_per_unit' => $entry['price_per_unit'],
                'total_cost' => $totalCost,
                'fuel_type' => $entry['fuel_type'],
                'fuel_station' => $entry['fuel_station'],
                'is_full_tank' => $entry['is_full_tank'],
                'driver_name' => $entry['driver_name'],
                'receipt_number' => $entry['receipt_number'],
                'notes' => $entry['notes'],
            ]);
        }
    }
}
