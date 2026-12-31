<?php

namespace App\Http\Requests;

use App\Models\FuelLog;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FuelLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_full_tank' => $this->boolean('is_full_tank'),
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'log_date' => ['required', 'date'],
            'previous_odometer' => ['nullable', 'integer', 'min:0', 'max:9999999'],
            'odometer_reading' => ['required', 'integer', 'min:0', 'max:9999999'],
            'fuel_quantity' => ['required', 'numeric', 'min:0.01', 'max:5000'],
            'price_per_unit' => ['required', 'numeric', 'min:0.01', 'max:10000'],
            'total_cost' => ['nullable', 'numeric', 'min:0.01', 'max:1000000'],
            'fuel_type' => ['required', Rule::in(FuelLog::FUEL_TYPES)],
            'fuel_station' => ['nullable', 'string', 'max:120'],
            'is_full_tank' => ['boolean'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'receipt_number' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];

        if ($this->filled('previous_odometer')) {
            $rules['odometer_reading'][] = 'gte:previous_odometer';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'odometer_reading.gte' => 'The current odometer reading must be greater than or equal to the previous odometer reading.',
        ];
    }
}
