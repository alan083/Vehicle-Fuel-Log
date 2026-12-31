<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('registration_number')) {
            $this->merge([
                'registration_number' => strtoupper(trim((string) $this->input('registration_number'))),
            ]);
        }
    }

    public function rules(): array
    {
        $vehicleId = $this->route('vehicle')?->id;

        return [
            'registration_number' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vehicles', 'registration_number')->ignore($vehicleId),
            ],
            'make' => ['required', 'string', 'max:80'],
            'model' => ['required', 'string', 'max:80'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:2100'],
            'vehicle_type' => ['required', Rule::in(Vehicle::VEHICLE_TYPES)],
            'fuel_type' => ['required', Rule::in(Vehicle::FUEL_TYPES)],
            'tank_capacity' => ['nullable', 'numeric', 'min:1', 'max:2000'],
            'status' => ['required', Rule::in(Vehicle::STATUSES)],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
