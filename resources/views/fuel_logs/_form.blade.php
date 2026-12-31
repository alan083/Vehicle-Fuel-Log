@php
    $isEdit = isset($fuelLog);
    $currentVehicleId = old('vehicle_id', $fuelLog->vehicle_id ?? ($selectedVehicleId ?? ''));
    $currentFuelType = old('fuel_type', $fuelLog->fuel_type ?? 'Petrol');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <label for="vehicle_id" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Vehicle <span class="text-[#DC2626]">*</span>
        </label>
        <select name="vehicle_id" id="vehicle_id" required class="nwr-input">
            <option value="">-- Select a vehicle --</option>
            @foreach ($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}"
                        data-fuel-type="{{ $vehicle->fuel_type }}"
                        data-latest-odometer="{{ $vehicle->fuel_logs_max_odometer_reading ?? '' }}"
                        @selected((string) $currentVehicleId === (string) $vehicle->id)>
                    {{ $vehicle->display_name }}
                </option>
            @endforeach
        </select>
        @if ($vehicles->isEmpty())
            <p class="mt-1.5 text-[12px] text-[#DC2626]">
                No vehicles found. <a href="{{ route('vehicles.create') }}" class="underline font-semibold">Add a vehicle first</a>.
            </p>
        @endif
    </div>

    <div>
        <label for="log_date" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Refuel Date <span class="text-[#DC2626]">*</span>
        </label>
        <input type="date" name="log_date" id="log_date" required
               value="{{ old('log_date', isset($fuelLog) ? $fuelLog->log_date->format('Y-m-d') : now()->format('Y-m-d')) }}"
               class="nwr-input">
    </div>

    <div>
        <label for="previous_odometer" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Previous Odometer (km)
        </label>
        <input type="number" name="previous_odometer" id="previous_odometer" min="0" step="1"
               value="{{ old('previous_odometer', $fuelLog->previous_odometer ?? '') }}"
               placeholder="Auto-filled from last log if blank"
               class="nwr-input">
        <p class="mt-1 text-[12px] text-slate-500">Used to calculate distance traveled and fuel efficiency (km/L).</p>
    </div>

    <div>
        <label for="odometer_reading" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Current Odometer (km) <span class="text-[#DC2626]">*</span>
        </label>
        <input type="number" name="odometer_reading" id="odometer_reading" min="0" step="1" required
               value="{{ old('odometer_reading', $fuelLog->odometer_reading ?? '') }}"
               placeholder="e.g. 43250"
               class="nwr-input">
    </div>

    <div>
        <label for="fuel_type" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Fuel Type <span class="text-[#DC2626]">*</span>
        </label>
        <select name="fuel_type" id="fuel_type" required class="nwr-input">
            @foreach ($fuelTypes as $type)
                <option value="{{ $type }}" @selected($currentFuelType === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="fuel_quantity" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Fuel Quantity (L / kWh) <span class="text-[#DC2626]">*</span>
        </label>
        <input type="number" name="fuel_quantity" id="fuel_quantity" min="0.01" step="0.01" required
               value="{{ old('fuel_quantity', $fuelLog->fuel_quantity ?? '') }}"
               placeholder="e.g. 35.50"
               class="nwr-input">
    </div>

    <div>
        <label for="price_per_unit" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Price Per Unit (₹) <span class="text-[#DC2626]">*</span>
        </label>
        <input type="number" name="price_per_unit" id="price_per_unit" min="0.01" step="0.01" required
               value="{{ old('price_per_unit', $fuelLog->price_per_unit ?? '') }}"
               placeholder="e.g. 106.50"
               class="nwr-input">
    </div>

    <div>
        <label for="total_cost" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Total Cost (₹)
        </label>
        <input type="number" name="total_cost" id="total_cost" min="0.01" step="0.01"
               value="{{ old('total_cost', $fuelLog->total_cost ?? '') }}"
               placeholder="Auto-calculated (Qty × Price)"
               class="nwr-input">
    </div>

    <div>
        <label for="fuel_station" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Fuel Station
        </label>
        <input type="text" name="fuel_station" id="fuel_station" maxlength="120"
               value="{{ old('fuel_station', $fuelLog->fuel_station ?? '') }}"
               placeholder="e.g. IndianOil Highway Pump"
               class="nwr-input">
    </div>

    <div>
        <label for="driver_name" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Driver Name
        </label>
        <input type="text" name="driver_name" id="driver_name" maxlength="100"
               value="{{ old('driver_name', $fuelLog->driver_name ?? '') }}"
               placeholder="e.g. Alan Thomas"
               class="nwr-input">
    </div>

    <div>
        <label for="receipt_number" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Receipt / Invoice Number
        </label>
        <input type="text" name="receipt_number" id="receipt_number" maxlength="60"
               value="{{ old('receipt_number', $fuelLog->receipt_number ?? '') }}"
               placeholder="e.g. IOC-2026-4410"
               class="nwr-input">
    </div>

    <div class="flex items-center pt-6">
        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
            <input type="checkbox" name="is_full_tank" value="1"
                   @checked(old('is_full_tank', $fuelLog->is_full_tank ?? true))
                   class="h-4 w-4 rounded border-slate-300 text-[#DC2626] focus:ring-[#DC2626]">
            <span class="text-[14px] font-medium text-[#0B1F3A]">Full Tank Refill</span>
        </label>
    </div>

    <div class="md:col-span-2">
        <label for="notes" class="block text-[13px] font-semibold text-[#0B1F3A] mb-1.5">
            Notes
        </label>
        <textarea name="notes" id="notes" rows="3" maxlength="1000"
                  placeholder="Optional remarks about route, traffic, or fuel quality..."
                  class="w-full rounded-[10px] border border-slate-300 bg-white px-3.5 py-2.5 text-[14px] text-[#0B1F3A] focus:border-[#DC2626] focus:outline-none">{{ old('notes', $fuelLog->notes ?? '') }}</textarea>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const vehicleSelect = document.getElementById('vehicle_id');
    const prevOdometerInput = document.getElementById('previous_odometer');
    const fuelTypeSelect = document.getElementById('fuel_type');
    const qtyInput = document.getElementById('fuel_quantity');
    const priceInput = document.getElementById('price_per_unit');
    const totalInput = document.getElementById('total_cost');
    const isEditMode = @json($isEdit);

    let totalManuallyEdited = isEditMode && totalInput.value !== '';

    totalInput.addEventListener('input', function () {
        totalManuallyEdited = this.value !== '';
    });

    function recalcTotal() {
        if (totalManuallyEdited) return;
        const qty = parseFloat(qtyInput.value);
        const price = parseFloat(priceInput.value);
        if (!isNaN(qty) && !isNaN(price) && qty > 0 && price > 0) {
            totalInput.value = (qty * price).toFixed(2);
        }
    }

    qtyInput.addEventListener('input', recalcTotal);
    priceInput.addEventListener('input', recalcTotal);

    function syncFromVehicle(forceDefaults) {
        const option = vehicleSelect.options[vehicleSelect.selectedIndex];
        if (!option || !option.value) return;

        const fuelType = option.getAttribute('data-fuel-type');
        const latestOdometer = option.getAttribute('data-latest-odometer');

        if (fuelType && (forceDefaults || !isEditMode)) {
            fuelTypeSelect.value = fuelType;
        }
        if (latestOdometer && (!isEditMode && (forceDefaults || prevOdometerInput.value === ''))) {
            prevOdometerInput.value = latestOdometer;
        }
    }

    vehicleSelect.addEventListener('change', function () {
        syncFromVehicle(true);
    });

    if (!isEditMode && vehicleSelect.value) {
        syncFromVehicle(false);
    }
});
</script>
@endpush
