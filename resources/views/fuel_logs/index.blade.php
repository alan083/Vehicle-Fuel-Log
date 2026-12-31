@extends('layouts.app')

@section('title', 'Vehicle Fuel Logs — Navy, White & Red Fleet Tracker')

@section('content')
<div class="space-y-8">
    {{-- Navy + Red Executive Hero Banner --}}
    <section class="rounded-[18px] bg-[#0B1F3A] text-white p-7 sm:p-10 border-b-4 border-[#DC2626] grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
            <span class="inline-flex items-center rounded-md bg-[#DC2626] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white">
                Fleet Fuel &amp; Mileage Ledger
            </span>
            <h1 class="text-3xl sm:text-4xl font-bold leading-tight tracking-tight">
                Vehicle Fuel Logs
            </h1>
            <p class="text-[15px] text-slate-300 leading-relaxed max-w-xl">
                Add refuel records, monitor real-time fuel economy (`km/L`), edit historical entries, and remove obsolete logs from one secured admin console.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-2">
                <a href="{{ route('fuel-logs.create') }}" class="nwr-btn nwr-btn-red">
                    + Add Fuel Record
                </a>
                <a href="{{ route('vehicles.index') }}" class="nwr-btn bg-white text-[#0B1F3A] hover:bg-slate-100 border border-white">
                    Manage Vehicles ({{ $summary['total_vehicles'] }})
                </a>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-[14px] bg-white text-[#0B1F3A] p-6 border-t-4 border-t-[#DC2626] space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <span class="text-[12px] font-bold uppercase tracking-wider text-[#DC2626]">Fleet Telemetry</span>
                    <span class="rounded-full bg-[#0B1F3A] px-3 py-0.5 text-[12px] font-semibold text-white">{{ $summary['total_vehicles'] }} Vehicles</span>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-[12px] text-slate-500 font-medium">Total Volume</p>
                        <p class="text-2xl font-bold text-[#0B1F3A]">{{ number_format($summary['total_fuel'], 1) }} L</p>
                    </div>
                    <div>
                        <p class="text-[12px] text-slate-500 font-medium">Avg Mileage</p>
                        <p class="text-2xl font-bold text-[#DC2626]">{{ $summary['avg_efficiency'] ? number_format($summary['avg_efficiency'], 2) . ' km/L' : '—' }}</p>
                    </div>
                </div>
                <div class="rounded-lg bg-slate-100 px-4 py-3 flex items-center justify-between">
                    <span class="text-[13px] font-medium text-slate-600">Total Fuel Spend</span>
                    <span class="text-lg font-bold text-[#0B1F3A]">₹{{ number_format($summary['total_cost'], 2) }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 KPI Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="nwr-card p-5 border-t-4 border-t-[#0B1F3A]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Matching Logs</p>
            <p class="mt-1.5 text-3xl font-bold text-[#0B1F3A]">{{ number_format($summary['total_logs']) }}</p>
        </div>
        <div class="nwr-card p-5 border-t-4 border-t-[#DC2626]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Total Fuel</p>
            <p class="mt-1.5 text-3xl font-bold text-[#0B1F3A]">{{ number_format($summary['total_fuel'], 2) }} <span class="text-sm font-medium text-slate-500">L</span></p>
        </div>
        <div class="nwr-card p-5 border-t-4 border-t-[#0B1F3A]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Total Spent</p>
            <p class="mt-1.5 text-3xl font-bold text-[#DC2626]">₹{{ number_format($summary['total_cost'], 2) }}</p>
        </div>
        <div class="nwr-card p-5 border-t-4 border-t-[#DC2626]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Avg Efficiency</p>
            <p class="mt-1.5 text-3xl font-bold text-[#0B1F3A]">{{ $summary['avg_efficiency'] ? number_format($summary['avg_efficiency'], 2) . ' km/L' : '—' }}</p>
        </div>
    </section>

    {{-- Filters & Obsolete Cleanup --}}
    <section id="ledger-section" class="nwr-card p-5 sm:p-6 space-y-5">
        <form method="GET" action="{{ route('fuel-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3.5 items-end">
            <div class="lg:col-span-2">
                <label for="search" class="block text-[12px] font-semibold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="Vehicle, station, driver, receipt..."
                       class="nwr-input">
            </div>

            <div>
                <label for="vehicle_id" class="block text-[12px] font-semibold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Vehicle</label>
                <select name="vehicle_id" id="vehicle_id" class="nwr-input">
                    <option value="">All Vehicles</option>
                    @foreach ($vehicles as $vehicle)
                        <option value="{{ $vehicle->id }}" @selected(request('vehicle_id') == $vehicle->id)>
                            {{ $vehicle->registration_number }} — {{ $vehicle->model }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="fuel_type" class="block text-[12px] font-semibold uppercase tracking-wider text-[#0B1F3A] mb-1.5">Fuel Type</label>
                <select name="fuel_type" id="fuel_type" class="nwr-input">
                    <option value="">All Types</option>
                    @foreach ($fuelTypes as $type)
                        <option value="{{ $type }}" @selected(request('fuel_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="date_from" class="block text-[12px] font-semibold uppercase tracking-wider text-[#0B1F3A] mb-1.5">From Date</label>
                <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}" class="nwr-input">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="nwr-btn nwr-btn-navy flex-1">Filter</button>
                <a href="{{ route('fuel-logs.index') }}" class="nwr-btn nwr-btn-white px-3.5">Reset</a>
            </div>
        </form>

        <div class="pt-4 border-t border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3 text-[13px]">
                <span class="rounded-md bg-red-50 border border-red-200 px-3 py-1 font-semibold text-[#DC2626]">
                    {{ $summary['obsolete_count'] }} obsolete log(s) (&gt;90 days)
                </span>
                <a href="{{ route('fuel-logs.index', ['obsolete_days' => 90]) }}#ledger-section" class="font-semibold text-[#0B1F3A] hover:text-[#DC2626] underline">
                    View obsolete entries
                </a>
            </div>

            <form method="POST" action="{{ route('fuel-logs.purge') }}"
                  onsubmit="return confirm('Remove all obsolete fuel log entries older than the selected age?');"
                  class="flex flex-wrap items-center gap-2.5">
                @csrf
                @method('DELETE')
                <label for="older_than_days" class="text-[13px] font-semibold text-[#0B1F3A]">Remove older than:</label>
                <select name="older_than_days" id="older_than_days"
                        class="min-h-[40px] rounded-[10px] border border-slate-300 bg-white px-3 text-[13px] text-[#0B1F3A] focus:border-[#DC2626] focus:outline-none">
                    <option value="90">90 days</option>
                    <option value="180">180 days</option>
                    <option value="365">365 days</option>
                </select>
                <button type="submit" class="nwr-btn nwr-btn-red min-h-[40px] px-4 text-[13px]">
                    Purge Obsolete
                </button>
            </form>
        </div>
    </section>

    {{-- Fuel Logs Table --}}
    <section class="nwr-card overflow-hidden">
        @if ($fuelLogs->isEmpty())
            <div class="p-12 text-center space-y-3">
                <h2 class="text-lg font-bold text-[#0B1F3A]">No fuel log records found</h2>
                <p class="text-[14px] text-slate-500">Adjust your filters or add a new fuel entry.</p>
                <div class="pt-2">
                    <a href="{{ route('fuel-logs.create') }}" class="nwr-btn nwr-btn-red">+ Add First Fuel Log</a>
                </div>
            </div>
        @else
            <form id="bulk-delete-form" method="POST" action="{{ route('fuel-logs.purge') }}"
                  onsubmit="return confirm('Remove all selected fuel log entries?');">
                @csrf
                @method('DELETE')
            </form>

            <div class="px-6 py-3.5 bg-[#0B1F3A] text-white flex flex-wrap items-center justify-between gap-3 text-[13px]">
                <span>Showing <strong>{{ $fuelLogs->firstItem() }}–{{ $fuelLogs->lastItem() }}</strong> of <strong>{{ $fuelLogs->total() }}</strong> records</span>
                <button type="submit" form="bulk-delete-form" id="bulk-delete-btn" disabled
                        class="min-h-[34px] rounded-lg bg-[#DC2626] px-3.5 text-[12px] font-semibold text-white hover:bg-[#B91C1C] disabled:opacity-40 disabled:cursor-not-allowed transition">
                    Remove Selected
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-[14px]">
                    <thead class="bg-slate-50 text-left text-[12px] font-bold uppercase tracking-wider text-[#0B1F3A]">
                        <tr>
                            <th class="px-4 py-3.5 w-10">
                                <input type="checkbox" id="select-all-logs" class="h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
                            </th>
                            <th class="px-4 py-3.5">Date</th>
                            <th class="px-4 py-3.5">Vehicle</th>
                            <th class="px-4 py-3.5">Odometer</th>
                            <th class="px-4 py-3.5">Fuel &amp; Qty</th>
                            <th class="px-4 py-3.5">Total Cost</th>
                            <th class="px-4 py-3.5">Efficiency</th>
                            <th class="px-4 py-3.5">Station / Driver</th>
                            <th class="px-4 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach ($fuelLogs as $log)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-4 align-top">
                                    <input type="checkbox" form="bulk-delete-form" name="selected_ids[]" value="{{ $log->id }}"
                                           class="log-checkbox h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
                                </td>
                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <div class="font-semibold text-[#0B1F3A]">{{ $log->log_date->format('d M Y') }}</div>
                                    @if ($log->log_date->lt(now()->subDays(90)))
                                        <span class="inline-block mt-1 rounded bg-red-50 border border-red-200 px-2 py-0.5 text-[11px] font-semibold text-[#DC2626]">
                                            Obsolete (&gt;90d)
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 align-top">
                                    <a href="{{ route('vehicles.show', $log->vehicle) }}" class="font-bold text-[#0B1F3A] hover:text-[#DC2626]">
                                        {{ $log->vehicle->registration_number }}
                                    </a>
                                    <div class="text-[12px] text-slate-500">{{ $log->vehicle->make }} {{ $log->vehicle->model }}</div>
                                </td>
                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <div class="font-semibold text-[#0B1F3A]">{{ number_format($log->odometer_reading) }} km</div>
                                    @if ($log->distance_traveled !== null)
                                        <div class="text-[12px] text-slate-500">+{{ number_format($log->distance_traveled) }} km</div>
                                    @endif
                                </td>
                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <div class="font-semibold text-[#0B1F3A]">{{ number_format((float) $log->fuel_quantity, 2) }} L</div>
                                    <div class="text-[12px] text-slate-500">{{ $log->fuel_type }} @if($log->is_full_tank) • Full @endif</div>
                                </td>
                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    <div class="font-bold text-[#DC2626]">₹{{ number_format((float) $log->total_cost, 2) }}</div>
                                    <div class="text-[12px] text-slate-500">₹{{ number_format((float) $log->price_per_unit, 2) }}/unit</div>
                                </td>
                                <td class="px-4 py-4 align-top whitespace-nowrap">
                                    @if ($log->fuel_efficiency !== null)
                                        <span class="inline-flex items-center rounded-full bg-[#0B1F3A] px-2.5 py-0.5 text-[12px] font-semibold text-white">
                                            {{ number_format($log->fuel_efficiency, 2) }} km/L
                                        </span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 align-top">
                                    <div class="font-medium text-[#0B1F3A]">{{ $log->fuel_station ?: '—' }}</div>
                                    <div class="text-[12px] text-slate-500">
                                        {{ $log->driver_name ?: 'No driver' }}
                                        @if ($log->receipt_number) • #{{ $log->receipt_number }} @endif
                                    </div>
                                </td>
                                <td class="px-4 py-4 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('fuel-logs.show', $log) }}"
                                           class="rounded-md border border-slate-300 bg-white px-2.5 py-1 text-[12px] font-semibold text-[#0B1F3A] hover:bg-slate-100">
                                            View
                                        </a>
                                        <a href="{{ route('fuel-logs.edit', $log) }}"
                                           class="rounded-md border border-[#0B1F3A] bg-[#0B1F3A] px-2.5 py-1 text-[12px] font-semibold text-white hover:bg-[#163561]">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('fuel-logs.destroy', $log) }}"
                                              onsubmit="return confirm('Delete this fuel log entry?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="rounded-md border border-[#DC2626] bg-[#DC2626] px-2.5 py-1 text-[12px] font-semibold text-white hover:bg-[#B91C1C]">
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

            @if ($fuelLogs->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-white">
                    {{ $fuelLogs->links() }}
                </div>
            @endif
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select-all-logs');
    const checkboxes = document.querySelectorAll('.log-checkbox');
    const bulkBtn = document.getElementById('bulk-delete-btn');

    if (!selectAll || !bulkBtn) return;

    function refreshBulkState() {
        const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
        bulkBtn.disabled = checkedCount === 0;
        bulkBtn.textContent = checkedCount > 0 ? `Remove Selected (${checkedCount})` : 'Remove Selected';
    }

    selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        refreshBulkState();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', refreshBulkState));
});
</script>
@endpush
