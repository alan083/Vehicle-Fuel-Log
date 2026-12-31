@extends('layouts.app')

@section('title', 'Fuel Record #' . $fuelLog->id . ' — Vehicle Fuel Log')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-5">
        <div>
            <a href="{{ route('fuel-logs.index') }}" class="text-[13px] font-semibold text-[#DC2626] hover:underline">
                ← Back to Fuel Logs
            </a>
            <h1 class="text-2xl font-bold text-[#0B1F3A] mt-1">Fuel Record #{{ $fuelLog->id }}</h1>
            <p class="text-[14px] text-slate-600">{{ $fuelLog->log_date->format('l, d M Y') }} • {{ $fuelLog->vehicle->display_name }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('fuel-logs.edit', $fuelLog) }}" class="nwr-btn nwr-btn-navy">Edit Record</a>
            <form method="POST" action="{{ route('fuel-logs.destroy', $fuelLog) }}"
                  onsubmit="return confirm('Delete this fuel log entry permanently?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="nwr-btn nwr-btn-red">Remove Entry</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="nwr-card p-5 border-t-4 border-t-[#DC2626]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Total Cost</p>
            <p class="text-3xl font-bold text-[#DC2626] mt-2">₹{{ number_format((float) $fuelLog->total_cost, 2) }}</p>
            <p class="text-[13px] text-slate-500 mt-1">₹{{ number_format((float) $fuelLog->price_per_unit, 2) }} per unit</p>
        </div>
        <div class="rounded-[14px] bg-[#0B1F3A] text-white p-5 border-t-4 border-t-[#DC2626]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-300">Fuel Quantity</p>
            <p class="text-3xl font-bold mt-2">{{ number_format((float) $fuelLog->fuel_quantity, 2) }} L</p>
            <p class="text-[13px] text-slate-300 mt-1">{{ $fuelLog->fuel_type }} • {{ $fuelLog->is_full_tank ? 'Full Tank' : 'Partial Fill' }}</p>
        </div>
        <div class="nwr-card p-5 border-t-4 border-t-[#0B1F3A]">
            <p class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Fuel Efficiency</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">
                {{ $fuelLog->fuel_efficiency !== null ? number_format($fuelLog->fuel_efficiency, 2) . ' km/L' : '—' }}
            </p>
            <p class="text-[13px] text-slate-500 mt-1">
                {{ $fuelLog->distance_traveled !== null ? number_format($fuelLog->distance_traveled) . ' km covered' : 'No previous reading' }}
            </p>
        </div>
    </div>

    <div class="nwr-card p-6 sm:p-8">
        <h2 class="text-[16px] font-bold text-[#0B1F3A] border-b border-slate-200 pb-3 mb-5">Entry Details</h2>
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-[14px]">
            <div>
                <dt class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Vehicle</dt>
                <dd class="font-semibold text-[#0B1F3A] mt-1">
                    <a href="{{ route('vehicles.show', $fuelLog->vehicle) }}" class="text-[#DC2626] hover:underline">
                        {{ $fuelLog->vehicle->display_name }}
                    </a>
                </dd>
            </div>
            <div>
                <dt class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Odometer Reading</dt>
                <dd class="font-semibold text-[#0B1F3A] mt-1">
                    {{ number_format($fuelLog->odometer_reading) }} km
                    @if ($fuelLog->previous_odometer !== null)
                        <span class="text-slate-500 font-normal text-[13px]">(Prev: {{ number_format($fuelLog->previous_odometer) }} km)</span>
                    @endif
                </dd>
            </div>
            <div>
                <dt class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Fuel Station</dt>
                <dd class="font-semibold text-[#0B1F3A] mt-1">{{ $fuelLog->fuel_station ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Driver Name</dt>
                <dd class="font-semibold text-[#0B1F3A] mt-1">{{ $fuelLog->driver_name ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Receipt Number</dt>
                <dd class="font-semibold text-[#0B1F3A] mt-1">{{ $fuelLog->receipt_number ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Recorded At</dt>
                <dd class="font-semibold text-[#0B1F3A] mt-1">{{ $fuelLog->created_at->format('d M Y, h:i A') }}</dd>
            </div>
            <div class="sm:col-span-2 pt-3 border-t border-slate-100">
                <dt class="text-[12px] font-semibold uppercase tracking-wider text-slate-500">Notes</dt>
                <dd class="text-[#0B1F3A] mt-1 whitespace-pre-line">{{ $fuelLog->notes ?: 'No additional notes.' }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
