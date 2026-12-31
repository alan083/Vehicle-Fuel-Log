@extends('layouts.app')

@section('title', 'Edit Fuel Record #' . $fuelLog->id . ' — Vehicle Fuel Log')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#DC2626]">Update Entry</span>
            <h1 class="text-2xl font-bold text-[#0B1F3A] mt-1">Edit Fuel Record #{{ $fuelLog->id }}</h1>
            <p class="text-[13px] text-slate-500 mt-0.5">{{ $fuelLog->vehicle->display_name }}</p>
        </div>
        <a href="{{ route('fuel-logs.show', $fuelLog) }}" class="text-[14px] font-semibold text-[#0B1F3A] hover:text-[#DC2626]">
            ← Back to Record
        </a>
    </div>

    <form method="POST" action="{{ route('fuel-logs.update', $fuelLog) }}" class="nwr-card p-6 sm:p-8 space-y-6 border-t-4 border-t-[#0B1F3A]">
        @csrf
        @method('PUT')

        @include('fuel_logs._form')

        <div class="flex flex-wrap items-center justify-end gap-3 pt-5 border-t border-slate-200">
            <a href="{{ route('fuel-logs.index') }}" class="nwr-btn nwr-btn-white">Cancel</a>
            <button type="submit" class="nwr-btn nwr-btn-red">Update Fuel Record</button>
        </div>
    </form>
</div>
@endsection
