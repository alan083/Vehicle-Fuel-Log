@php
    $currentType = old('vehicle_type', $vehicle->vehicle_type ?? 'Car');
    $currentFuel = old('fuel_type', $vehicle->fuel_type ?? 'Petrol');
    $currentStatus = old('status', $vehicle->status ?? 'Active');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="registration_number" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Registration Number <span class="text-[#DC2626]">*</span>
        </label>
        <input type="text" name="registration_number" id="registration_number" required maxlength="30"
               value="{{ old('registration_number', $vehicle->registration_number ?? '') }}"
               placeholder="e.g. GJ-07-CD-4821"
               class="nwr-input uppercase">
    </div>

    <div>
        <label for="status" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Status <span class="text-[#DC2626]">*</span>
        </label>
        <select name="status" id="status" required class="nwr-input">
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected($currentStatus === $status)>{{ $status }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="make" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Make / Brand <span class="text-[#DC2626]">*</span>
        </label>
        <input type="text" name="make" id="make" required maxlength="80"
               value="{{ old('make', $vehicle->make ?? '') }}"
               placeholder="e.g. Toyota"
               class="nwr-input">
    </div>

    <div>
        <label for="model" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Model <span class="text-[#DC2626]">*</span>
        </label>
        <input type="text" name="model" id="model" required maxlength="80"
               value="{{ old('model', $vehicle->model ?? '') }}"
               placeholder="e.g. Innova Crysta"
               class="nwr-input">
    </div>

    <div>
        <label for="year" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Year
        </label>
        <input type="number" name="year" id="year" min="1950" max="2100"
               value="{{ old('year', $vehicle->year ?? '') }}"
               placeholder="e.g. 2024"
               class="nwr-input">
    </div>

    <div>
        <label for="vehicle_type" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Vehicle Type <span class="text-[#DC2626]">*</span>
        </label>
        <select name="vehicle_type" id="vehicle_type" required class="nwr-input">
            @foreach ($vehicleTypes as $type)
                <option value="{{ $type }}" @selected($currentType === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="fuel_type" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Primary Fuel Type <span class="text-[#DC2626]">*</span>
        </label>
        <select name="fuel_type" id="fuel_type" required class="nwr-input">
            @foreach ($fuelTypes as $type)
                <option value="{{ $type }}" @selected($currentFuel === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="tank_capacity" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Tank Capacity (L / kWh)
        </label>
        <input type="number" name="tank_capacity" id="tank_capacity" min="1" max="2000" step="0.01"
               value="{{ old('tank_capacity', $vehicle->tank_capacity ?? '') }}"
               placeholder="e.g. 55.00"
               class="nwr-input">
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Notes
        </label>
        <textarea name="notes" id="notes" rows="3" maxlength="1000"
                  placeholder="Optional vehicle notes..."
                  class="w-full rounded-[10px] border border-slate-300 bg-white px-3.5 py-2.5 text-[14px] text-[#0B1F3A] focus:border-[#DC2626] focus:outline-none">{{ old('notes', $vehicle->notes ?? '') }}</textarea>
    </div>
</div>
