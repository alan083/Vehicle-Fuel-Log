@extends('layouts.app')

@section('title', 'Admin Panel — Vehicle Fuel Log')

@section('content')
<div class="space-y-8">
    {{-- Navy & Red Admin Hero Banner --}}
    <section class="rounded-[18px] bg-[#0B1F3A] text-white p-7 sm:p-9 border-b-4 border-[#DC2626] flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center rounded-md bg-[#DC2626] px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white">
                Administrator Control Panel
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">
                Welcome back, {{ $admin->name }}
            </h1>
            <p class="text-[14px] text-slate-300 leading-relaxed">
                Signed in as <span class="font-semibold text-white">{{ $admin->username }}</span> ({{ $admin->email }}). Manage vehicles, fuel logs, obsolete cleanups, and your login credentials.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.settings') }}"
               class="nwr-btn bg-white text-[#0B1F3A] hover:bg-slate-100 border border-white">
                Change ID &amp; Password
            </a>
            <a href="{{ route('fuel-logs.create') }}" class="nwr-btn nwr-btn-red">
                + Log Fuel Entry
            </a>
        </div>
    </section>

    {{-- 4 KPI Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="nwr-card p-5 border-t-4 border-t-[#0B1F3A]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Fleet Vehicles</p>
            <p class="mt-2 text-3xl font-bold text-[#0B1F3A]">{{ number_format($stats['total_vehicles']) }}</p>
            <p class="mt-1 text-[13px] text-slate-600">{{ $stats['active_vehicles'] }} active • {{ $stats['maintenance_vehicles'] }} maintenance</p>
        </div>

        <div class="nwr-card p-5 border-t-4 border-t-[#DC2626]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Total Fuel Spend</p>
            <p class="mt-2 text-3xl font-bold text-[#0B1F3A]">₹{{ number_format($stats['total_spent'], 2) }}</p>
            <p class="mt-1 text-[13px] text-slate-600">{{ number_format($stats['total_fuel'], 2) }} L across {{ $stats['total_logs'] }} logs</p>
        </div>

        <div class="nwr-card p-5 border-t-4 border-t-[#0B1F3A]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Avg Efficiency</p>
            <p class="mt-2 text-3xl font-bold text-[#0B1F3A]">
                {{ $stats['avg_efficiency'] ? number_format($stats['avg_efficiency'], 2) . ' km/L' : '—' }}
            </p>
            <p class="mt-1 text-[13px] text-slate-600">Fleet average fuel economy</p>
        </div>

        <div class="nwr-card p-5 border-t-4 border-t-[#DC2626] bg-red-50/40">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-[#DC2626]">Obsolete (&gt;90 Days)</p>
            <p class="mt-2 text-3xl font-bold text-[#DC2626]">{{ number_format($stats['obsolete_logs']) }}</p>
            <a href="{{ route('fuel-logs.index', ['obsolete_days' => 90]) }}#ledger-section" class="mt-1 inline-block text-[13px] font-semibold text-[#0B1F3A] hover:text-[#DC2626]">
                Review &amp; purge logs →
            </a>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Recent Fuel Entries --}}
        <div class="lg:col-span-8 nwr-card overflow-hidden">
            <div class="px-6 py-4 bg-[#0B1F3A] text-white flex items-center justify-between">
                <h2 class="text-[16px] font-bold">Recent Fuel Log Activity</h2>
                <a href="{{ route('fuel-logs.index') }}" class="text-[13px] font-semibold text-red-300 hover:text-white">
                    View All →
                </a>
            </div>

            @if ($recentLogs->isEmpty())
                <div class="p-8 text-center text-[14px] text-slate-500">No fuel logs recorded yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-[14px]">
                        <thead class="bg-slate-50 text-left text-[12px] font-semibold uppercase tracking-wider text-[#0B1F3A]">
                            <tr>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Vehicle</th>
                                <th class="px-5 py-3">Quantity</th>
                                <th class="px-5 py-3">Cost</th>
                                <th class="px-5 py-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach ($recentLogs as $log)
                                <tr class="hover:bg-slate-50">
                                    <td class="px-5 py-3.5 font-medium text-[#0B1F3A] whitespace-nowrap">{{ $log->log_date->format('d M Y') }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="font-semibold text-[#0B1F3A]">{{ $log->vehicle->registration_number }}</span>
                                        <div class="text-[12px] text-slate-500">{{ $log->vehicle->make }} {{ $log->vehicle->model }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">{{ number_format((float) $log->fuel_quantity, 2) }} L</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap font-semibold text-[#DC2626]">₹{{ number_format((float) $log->total_cost, 2) }}</td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <a href="{{ route('fuel-logs.edit', $log) }}" class="text-[13px] font-semibold text-[#0B1F3A] hover:text-[#DC2626]">
                                            Edit
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Admin Quick Controls & Top Vehicles --}}
        <div class="lg:col-span-4 space-y-6">
            <div class="nwr-card p-6 space-y-4">
                <h2 class="text-[16px] font-bold text-[#0B1F3A]">Admin Quick Actions</h2>
                <div class="grid grid-cols-1 gap-2.5">
                    <a href="{{ route('fuel-logs.create') }}" class="nwr-btn nwr-btn-red justify-start">
                        + Record New Fuel Entry
                    </a>
                    <a href="{{ route('vehicles.create') }}" class="nwr-btn nwr-btn-navy justify-start">
                        + Register New Vehicle
                    </a>
                    <a href="{{ route('admin.settings') }}" class="nwr-btn nwr-btn-white justify-start">
                        Change Admin ID &amp; Password
                    </a>
                </div>
            </div>

            <div class="nwr-card p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-[16px] font-bold text-[#0B1F3A]">Top Fleet Spend</h2>
                    <a href="{{ route('vehicles.index') }}" class="text-[12px] font-semibold text-[#DC2626] hover:underline">All Vehicles</a>
                </div>
                <div class="space-y-3">
                    @foreach ($vehicles as $vehicle)
                        <div class="flex items-center justify-between border-b border-slate-100 pb-2.5 last:border-b-0 last:pb-0">
                            <div>
                                <a href="{{ route('vehicles.show', $vehicle) }}" class="font-semibold text-[14px] text-[#0B1F3A] hover:text-[#DC2626]">
                                    {{ $vehicle->registration_number }}
                                </a>
                                <div class="text-[12px] text-slate-500">{{ $vehicle->make }} {{ $vehicle->model }}</div>
                            </div>
                            <span class="font-semibold text-[14px] text-[#0B1F3A]">
                                ₹{{ number_format((float) ($vehicle->fuel_logs_sum_total_cost ?? 0), 0) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
