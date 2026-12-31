@extends('layouts.app')

@section('title', 'Edit ' . $vehicle->registration_number . ' — Vehicle Fuel Log')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#DC2626]">Update Vehicle</span>
            <h1 class="text-2xl font-bold text-[#0B1F3A] mt-1">Edit {{ $vehicle->registration_number }}</h1>
        </div>
        <a href="{{ route('vehicles.show', $vehicle) }}" class="text-[14px] font-semibold text-[#0B1F3A] hover:text-[#DC2626]">
            ← Back to Vehicle
        </a>
    </div>

    <form method="POST" action="{{ route('vehicles.update', $vehicle) }}" class="nwr-card p-6 sm:p-8 space-y-6 border-t-4 border-t-[#0B1F3A]">
        @csrf
        @method('PUT')

        @include('vehicles._form')

        <div class="flex flex-wrap items-center justify-end gap-3 pt-5 border-t border-slate-200">
            <a href="{{ route('vehicles.index') }}" class="nwr-btn nwr-btn-white">Cancel</a>
            <button type="submit" class="nwr-btn nwr-btn-red">Update Vehicle</button>
        </div>
    </form>
</div>
@endsection
