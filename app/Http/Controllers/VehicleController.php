<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vehicle::query()
            ->withCount('fuelLogs')
            ->withSum('fuelLogs', 'total_cost')
            ->withSum('fuelLogs', 'fuel_quantity')
            ->withMax('fuelLogs', 'odometer_reading');

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('registration_number', 'like', "%{$term}%")
                    ->orWhere('make', 'like', "%{$term}%")
                    ->orWhere('model', 'like', "%{$term}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->input('fuel_type'));
        }

        $vehicles = $query->orderBy('make')->orderBy('model')->paginate(10)->withQueryString();

        return view('vehicles.index', [
            'vehicles' => $vehicles,
            'statuses' => Vehicle::STATUSES,
            'fuelTypes' => Vehicle::FUEL_TYPES,
        ]);
    }

    public function create(): View
    {
        return view('vehicles.create', [
            'vehicleTypes' => Vehicle::VEHICLE_TYPES,
            'fuelTypes' => Vehicle::FUEL_TYPES,
            'statuses' => Vehicle::STATUSES,
        ]);
    }

    public function store(VehicleRequest $request): RedirectResponse
    {
        $vehicle = Vehicle::create($request->validated());

        return redirect()
            ->route('vehicles.show', $vehicle)
            ->with('success', "Vehicle {$vehicle->registration_number} added successfully.");
    }

    public function show(Vehicle $vehicle): View
    {
        $fuelLogs = $vehicle->fuelLogs()->paginate(10);
        $allLogs = $vehicle->fuelLogs()->get();

        $totalSpent = (float) $allLogs->sum('total_cost');
        $totalLiters = (float) $allLogs->sum('fuel_quantity');
        $efficiencies = $allLogs->map->fuel_efficiency->filter();
        $avgEfficiency = $efficiencies->isNotEmpty() ? round($efficiencies->avg(), 2) : null;

        return view('vehicles.show', [
            'vehicle' => $vehicle,
            'fuelLogs' => $fuelLogs,
            'totalSpent' => $totalSpent,
            'totalLiters' => $totalLiters,
            'avgEfficiency' => $avgEfficiency,
            'latestOdometer' => $allLogs->max('odometer_reading'),
        ]);
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('vehicles.edit', [
            'vehicle' => $vehicle,
            'vehicleTypes' => Vehicle::VEHICLE_TYPES,
            'fuelTypes' => Vehicle::FUEL_TYPES,
            'statuses' => Vehicle::STATUSES,
        ]);
    }

    public function update(VehicleRequest $request, Vehicle $vehicle): RedirectResponse
    {
        $vehicle->update($request->validated());

        return redirect()
            ->route('vehicles.show', $vehicle)
            ->with('success', "Vehicle {$vehicle->registration_number} updated successfully.");
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $reg = $vehicle->registration_number;
        $vehicle->delete();

        return redirect()
            ->route('vehicles.index')
            ->with('success', "Vehicle {$reg} and its fuel logs were removed.");
    }
}
