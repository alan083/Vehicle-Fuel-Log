@extends('layouts.app')

@section('title', 'Vehicles — Vehicle Fuel Log')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#DC2626]">Fleet Directory</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#0B1F3A] mt-1">Registered Vehicles</h1>
            <p class="text-[14px] text-slate-600 mt-1">Manage your fleet vehicles, view fuel history, or remove obsolete vehicles.</p>
        </div>
        <a href="{{ route('vehicles.create') }}" class="nwr-btn nwr-btn-red">
            + Add Vehicle
        </a>
    </div>

    <div class="nwr-card p-5">
        <form method="GET" action="{{ route('vehicles.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3.5 items-end">
            <div>
                <label for="search" class="block text-[12px] font-semibold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="Reg no., make, model..."
                       class="nwr-input">
            </div>
            <div>
                <label for="fuel_type" class="block text-[12px] font-semibold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Fuel Type</label>
                <select name="fuel_type" id="fuel_type" class="nwr-input">
                    <option value="">All Fuel Types</option>
                    @foreach ($fuelTypes as $type)
                        <option value="{{ $type }}" @selected(request('fuel_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-[12px] font-semibold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Status</label>
                <select name="status" id="status" class="nwr-input">
                    <option value="">All Statuses</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="nwr-btn nwr-btn-navy flex-1">Filter</button>
                <a href="{{ route('vehicles.index') }}" class="nwr-btn nwr-btn-white px-3.5">Reset</a>
            </div>
        </form>
    </div>

    <div class="nwr-card overflow-hidden">
        @if ($vehicles->isEmpty())
            <div class="p-12 text-center space-y-3">
                <h2 class="text-lg font-bold text-[#0B1F3A]">No vehicles registered yet</h2>
                <p class="text-[14px] text-slate-500">Add a vehicle first before recording fuel logs.</p>
                <div class="pt-2">
                    <a href="{{ route('vehicles.create') }}" class="nwr-btn nwr-btn-red">+ Add Vehicle</a>
                </div>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-[14px]">
                    <thead class="bg-[#0B1F3A] text-left text-[12px] font-semibold uppercase tracking-wider text-white">
                        <tr>
                            <th class="px-5 py-3.5">Registration</th>
                            <th class="px-5 py-3.5">Vehicle</th>
                            <th class="px-5 py-3.5">Fuel / Tank</th>
                            <th class="px-5 py-3.5">Latest Odometer</th>
                            <th class="px-5 py-3.5">Logs / Total Spend</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($vehicles as $vehicle)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-4 font-bold whitespace-nowrap">
                                    <a href="{{ route('vehicles.show', $vehicle) }}" class="text-[#0B1F3A] hover:text-[#DC2626]">
                                        {{ $vehicle->registration_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-[#0B1F3A]">{{ $vehicle->year }} {{ $vehicle->make }} {{ $vehicle->model }}</div>
                                    <div class="text-[12px] text-slate-500">{{ $vehicle->vehicle_type }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-medium text-[#0B1F3A]">{{ $vehicle->fuel_type }}</div>
                                    <div class="text-[12px] text-slate-500">{{ $vehicle->tank_capacity ? $vehicle->tank_capacity . ' L cap.' : '—' }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap font-semibold text-[#0B1F3A]">
                                    {{ $vehicle->fuel_logs_max_odometer_reading ? number_format($vehicle->fuel_logs_max_odometer_reading) . ' km' : '—' }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-semibold text-[#0B1F3A]">{{ $vehicle->fuel_logs_count }} log(s)</div>
                                    <div class="text-[12px] font-semibold text-[#DC2626]">₹{{ number_format((float) ($vehicle->fuel_logs_sum_total_cost ?? 0), 2) }}</div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[12px] font-semibold {{ $vehicle->status === 'Active' ? 'bg-[#0B1F3A] text-white' : 'bg-red-50 text-[#DC2626] border border-red-200' }}">
                                        {{ $vehicle->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('fuel-logs.create', ['vehicle_id' => $vehicle->id]) }}"
                                           class="rounded-md bg-[#DC2626] px-2.5 py-1 text-[12px] font-semibold text-white hover:bg-[#B91C1C]">
                                            + Fuel
                                        </a>
                                        <a href="{{ route('vehicles.show', $vehicle) }}"
                                           class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-[12px] font-semibold text-[#0B1F3A] hover:bg-slate-100">
                                            View
                                        </a>
                                        <a href="{{ route('vehicles.edit', $vehicle) }}"
                                           class="rounded-md bg-[#0B1F3A] px-2.5 py-1 text-[12px] font-semibold text-white hover:bg-[#163561]">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('vehicles.destroy', $vehicle) }}"
                                              onsubmit="return confirm('Delete vehicle {{ $vehicle->registration_number }} and all its fuel logs?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-[12px] font-semibold text-[#DC2626] hover:bg-red-100">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($vehicles->hasPages())
                <div class="px-6 py-4 border-t border-slate-200">
                    {{ $vehicles->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
