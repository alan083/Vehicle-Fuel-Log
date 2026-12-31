<?php

namespace App\Http\Controllers;

use App\Models\FuelLog;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $allLogs = FuelLog::with('vehicle')->get();
        $efficiencies = $allLogs->map->fuel_efficiency->filter();

        $stats = [
            'total_vehicles' => Vehicle::count(),
            'active_vehicles' => Vehicle::where('status', 'Active')->count(),
            'maintenance_vehicles' => Vehicle::where('status', 'Maintenance')->count(),
            'total_logs' => $allLogs->count(),
            'total_fuel' => (float) $allLogs->sum('fuel_quantity'),
            'total_spent' => (float) $allLogs->sum('total_cost'),
            'avg_efficiency' => $efficiencies->isNotEmpty() ? round($efficiencies->avg(), 2) : null,
            'obsolete_logs' => FuelLog::whereDate('log_date', '<', Carbon::today()->subDays(90))->count(),
        ];

        $recentLogs = FuelLog::with('vehicle')
            ->orderByDesc('log_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $vehicles = Vehicle::withCount('fuelLogs')
            ->withSum('fuelLogs', 'total_cost')
            ->orderByDesc('fuel_logs_sum_total_cost')
            ->limit(4)
            ->get();

        return view('admin.dashboard', [
            'admin' => Auth::user(),
            'stats' => $stats,
            'recentLogs' => $recentLogs,
            'vehicles' => $vehicles,
        ]);
    }

    public function settings(): View
    {
        return view('admin.settings', [
            'admin' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:60',
                'regex:/^[A-Za-z0-9._@-]+$/',
                Rule::unique('users', 'username')->ignore($admin->id),
            ],
            'email' => [
                'required',
                'email',
                'max:120',
                Rule::unique('users', 'email')->ignore($admin->id),
            ],
            'current_password' => ['required', 'current_password'],
        ]);

        $admin->update([
            'name' => trim($validated['name']),
            'username' => trim($validated['username']),
            'email' => strtolower(trim($validated['email'])),
        ]);

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Admin ID and profile details updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $admin = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $admin->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Admin password updated successfully.');
    }
}
