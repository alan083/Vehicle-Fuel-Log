<?php

namespace App\Http\Controllers;

use App\Http\Requests\FuelLogRequest;
use App\Models\FuelLog;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FuelLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = FuelLog::query()->with('vehicle');

        if ($request->filled('vehicle_id')) {
            $query->where('vehicle_id', $request->integer('vehicle_id'));
        }

        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->input('fuel_type'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('log_date', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('log_date', '<=', $request->input('date_to'));
        }

        if ($request->filled('obsolete_days')) {
            $cutoff = Carbon::today()->subDays(max(1, $request->integer('obsolete_days')));
            $query->whereDate('log_date', '<', $cutoff);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->input('search'));
            $query->where(function ($q) use ($term) {
                $q->where('fuel_station', 'like', "%{$term}%")
                    ->orWhere('driver_name', 'like', "%{$term}%")
                    ->orWhere('receipt_number', 'like', "%{$term}%")
                    ->orWhere('notes', 'like', "%{$term}%")
                    ->orWhereHas('vehicle', function ($vq) use ($term) {
                        $vq->where('registration_number', 'like', "%{$term}%")
                            ->orWhere('make', 'like', "%{$term}%")
                            ->orWhere('model', 'like', "%{$term}%");
                    });
            });
        }

        $matchingLogs = (clone $query)->get();
        $efficiencies = $matchingLogs->map->fuel_efficiency->filter();

        $summary = [
            'total_logs' => $matchingLogs->count(),
            'total_vehicles' => Vehicle::count(),
            'total_fuel' => (float) $matchingLogs->sum('fuel_quantity'),
            'total_cost' => (float) $matchingLogs->sum('total_cost'),
            'avg_efficiency' => $efficiencies->isNotEmpty() ? round($efficiencies->avg(), 2) : null,
            'obsolete_count' => FuelLog::whereDate('log_date', '<', Carbon::today()->subDays(90))->count(),
        ];

        $fuelLogs = $query
            ->orderByDesc('log_date')
            ->orderByDesc('odometer_reading')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $vehicles = Vehicle::orderBy('make')->orderBy('model')->get();

        return view('fuel_logs.index', [
            'fuelLogs' => $fuelLogs,
            'vehicles' => $vehicles,
            'fuelTypes' => FuelLog::FUEL_TYPES,
            'summary' => $summary,
        ]);
    }

    public function create(Request $request): View
    {
        $vehicles = Vehicle::withMax('fuelLogs', 'odometer_reading')
            ->orderBy('make')
            ->orderBy('model')
            ->get();

        return view('fuel_logs.create', [
            'vehicles' => $vehicles,
            'fuelTypes' => FuelLog::FUEL_TYPES,
            'selectedVehicleId' => $request->integer('vehicle_id') ?: null,
        ]);
    }

    public function store(FuelLogRequest $request): RedirectResponse
    {
        $data = $this->prepareFuelLogData($request->validated());
        $fuelLog = FuelLog::create($data);

        return redirect()
            ->route('fuel-logs.index')
            ->with('success', "Fuel log #{$fuelLog->id} recorded successfully.");
    }

    public function show(FuelLog $fuelLog): View
    {
        $fuelLog->load('vehicle');

        return view('fuel_logs.show', [
            'fuelLog' => $fuelLog,
        ]);
    }

    public function edit(FuelLog $fuelLog): View
    {
        $vehicles = Vehicle::withMax('fuelLogs', 'odometer_reading')
            ->orderBy('make')
            ->orderBy('model')
            ->get();

        return view('fuel_logs.edit', [
            'fuelLog' => $fuelLog,
            'vehicles' => $vehicles,
            'fuelTypes' => FuelLog::FUEL_TYPES,
        ]);
    }

    public function update(FuelLogRequest $request, FuelLog $fuelLog): RedirectResponse
    {
        $data = $this->prepareFuelLogData($request->validated(), $fuelLog->id);
        $fuelLog->update($data);

        return redirect()
            ->route('fuel-logs.show', $fuelLog)
            ->with('success', "Fuel log #{$fuelLog->id} updated successfully.");
    }

    public function destroy(FuelLog $fuelLog): RedirectResponse
    {
        $id = $fuelLog->id;
        $fuelLog->delete();

        return redirect()
            ->route('fuel-logs.index')
            ->with('success', "Obsolete fuel log #{$id} removed.");
    }

    public function purgeObsolete(Request $request): RedirectResponse
    {
        if ($request->filled('selected_ids')) {
            $validated = $request->validate([
                'selected_ids' => ['required', 'array', 'min:1'],
                'selected_ids.*' => ['integer', 'exists:fuel_logs,id'],
            ]);

            $deleted = FuelLog::whereIn('id', $validated['selected_ids'])->delete();

            return redirect()
                ->route('fuel-logs.index')
                ->with('success', "{$deleted} selected fuel log entry(s) removed.");
        }

        $validated = $request->validate([
            'older_than_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'vehicle_id' => ['nullable', 'integer', 'exists:vehicles,id'],
        ]);

        $cutoff = Carbon::today()->subDays((int) $validated['older_than_days']);
        $query = FuelLog::whereDate('log_date', '<', $cutoff);

        if (! empty($validated['vehicle_id'])) {
            $query->where('vehicle_id', (int) $validated['vehicle_id']);
        }

        $deleted = $query->delete();

        return redirect()
            ->route('fuel-logs.index')
            ->with('success', "{$deleted} obsolete fuel log(s) older than {$validated['older_than_days']} days removed.");
    }

    private function prepareFuelLogData(array $data, ?int $ignoreLogId = null): array
    {
        if (! array_key_exists('previous_odometer', $data) || $data['previous_odometer'] === null || $data['previous_odometer'] === '') {
            $previousReading = FuelLog::where('vehicle_id', $data['vehicle_id'])
                ->when($ignoreLogId, fn ($q) => $q->where('id', '!=', $ignoreLogId))
                ->where('odometer_reading', '<=', $data['odometer_reading'])
                ->max('odometer_reading');

            $data['previous_odometer'] = $previousReading;
        }

        if (! array_key_exists('total_cost', $data) || $data['total_cost'] === null || $data['total_cost'] === '') {
            $data['total_cost'] = round((float) $data['fuel_quantity'] * (float) $data['price_per_unit'], 2);
        }

        return $data;
    }
}
