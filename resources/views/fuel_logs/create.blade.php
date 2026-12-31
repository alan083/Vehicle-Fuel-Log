@extends('layouts.app')

@section('title', 'Add Fuel Record — Vehicle Fuel Log')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-slate-200 pb-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#DC2626]">New Entry</span>
            <h1 class="text-2xl font-bold text-[#0B1F3A] mt-1">Add Fuel Record</h1>
        </div>
        <a href="{{ route('fuel-logs.index') }}" class="text-[14px] font-semibold text-[#0B1F3A] hover:text-[#DC2626]">
            ← Back to Fuel Logs
        </a>
    </div>

    <form method="POST" action="{{ route('fuel-logs.store') }}" class="nwr-card p-6 sm:p-8 space-y-6 border-t-4 border-t-[#DC2626]">
        @csrf

        @include('fuel_logs._form')

        <div class="flex flex-wrap items-center justify-end gap-3 pt-5 border-t border-slate-200">
            <a href="{{ route('fuel-logs.index') }}" class="nwr-btn nwr-btn-white">Cancel</a>
            <button type="submit" class="nwr-btn nwr-btn-red">Save Fuel Record</button>
        </div>
    </form>
</div>
@endsection
