@extends('layouts.app')

@section('title', $vehicle->registration_number . ' — Vehicle Fuel Log')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <a href="{{ route('vehicles.index') }}" class="text-[13px] font-semibold text-[#DC2626] hover:underline">
                ← Back to Vehicles
            </a>
            <h1 class="text-2xl font-bold text-[#0B1F3A] mt-1">{{ $vehicle->display_name }}</h1>
            <p class="text-[14px] text-slate-600 mt-0.5">{{ $vehicle->vehicle_type }} • {{ $vehicle->fuel_type }} • Status: {{ $vehicle->status }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('fuel-logs.create', ['vehicle_id' => $vehicle->id]) }}" class="nwr-btn nwr-btn-red">+ Log Fuel Entry</a>
            <a href="{{ route('vehicles.edit', $vehicle) }}" class="nwr-btn nwr-btn-navy">Edit Vehicle</a>
            <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}"
                  onsubmit="return confirm('Delete {{ $vehicle->registration_number }} and all associated fuel logs?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="nwr-btn nwr-btn-white">Remove Vehicle</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="nwr-card p-5 border-t-4 border-t-[#0B1F3A]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Latest Odometer</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ $latestOdometer ? number_format($latestOdometer) . ' km' : '—' }}</p>
            <p class="text-[13px] text-slate-500 mt-1">Total Fuel Used: {{ number_format($totalLiters, 2) }} L</p>
        </div>
        <div class="rounded-[14px] bg-[#0B1F3A] text-white p-5 border-t-4 border-t-[#DC2626]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-300">Total Fuel Spend</p>
            <p class="text-3xl font-bold mt-2">₹{{ number_format($totalSpent, 2) }}</p>
            <p class="text-[13px] text-slate-300 mt-1">Across {{ $fuelLogs->total() }} recorded log(s)</p>
        </div>
        <div class="nwr-card p-5 border-t-4 border-t-[#DC2626]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Average Efficiency</p>
            <p class="text-3xl font-bold text-[#DC2626] mt-2">{{ $avgEfficiency ? number_format($avgEfficiency, 2) . ' km/L' : '—' }}</p>
            <p class="text-[13px] text-slate-500 mt-1">Computed from odometer readings</p>
        </div>
    </div>

    @if ($vehicle->notes)
        <div class="nwr-card p-5 text-[14px] text-[#0B1F3A] border-l-4 border-l-[#DC2626]">
            <span class="font-bold">Notes:</span> {{ $vehicle->notes }}
        </div>
    @endif

    <div class="nwr-card overflow-hidden">
        <div class="px-6 py-4 bg-[#0B1F3A] text-white flex items-center justify-between">
            <h2 class="text-[16px] font-bold">Fuel Log History</h2>
            <span class="text-[13px] text-slate-300">{{ $fuelLogs->total() }} entry(s)</span>
        </div>

        @if ($fuelLogs->isEmpty())
            <div class="p-10 text-center text-[14px] text-slate-500">No fuel logs recorded for this vehicle yet.</div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-[14px]">
                    <thead class="bg-slate-50 text-left text-[12px] font-bold uppercase tracking-wider text-[#0B1F3A]">
                        <tr>
                            <th class="px-5 py-3.5">Date</th>
                            <th class="px-5 py-3.5">Odometer</th>
                            <th class="px-5 py-3.5">Quantity</th>
                            <th class="px-5 py-3.5">Total Cost</th>
                            <th class="px-5 py-3.5">Efficiency</th>
                            <th class="px-5 py-3.5">Station</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($fuelLogs as $log)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3.5 whitespace-nowrap font-semibold text-[#0B1F3A]">{{ $log->log_date->format('d M Y') }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    {{ number_format($log->odometer_reading) }} km
                                    @if ($log->distance_traveled !== null)
                                        <span class="text-[12px] text-slate-500">(+{{ number_format($log->distance_traveled) }} km)</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">{{ number_format((float) $log->fuel_quantity, 2) }} L</td>
                                <td class="px-5 py-3.5 whitespace-nowrap font-bold text-[#DC2626]">₹{{ number_format((float) $log->total_cost, 2) }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap font-semibold text-[#0B1F3A]">
                                    {{ $log->fuel_efficiency !== null ? number_format($log->fuel_efficiency, 2) . ' km/L' : '—' }}
                                </td>
                                <td class="px-5 py-3.5">{{ $log->fuel_station ?: '—' }}</td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('fuel-logs.show', $log) }}" class="rounded-md border border-slate-300 px-2.5 py-1 text-[12px] font-semibold text-[#0B1F3A] hover:bg-slate-100">View</a>
                                        <a href="{{ route('fuel-logs.edit', $log) }}" class="rounded-md bg-[#0B1F3A] px-2.5 py-1 text-[12px] font-semibold text-white hover:bg-[#163561]">Edit</a>
                                        <form method="POST" action="{{ route('fuel-logs.destroy', $log) }}" onsubmit="return confirm('Delete this fuel log entry?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-md bg-[#DC2626] px-2.5 py-1 text-[12px] font-semibold text-white hover:bg-[#B91C1C]">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($fuelLogs->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">{{ $fuelLogs->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
