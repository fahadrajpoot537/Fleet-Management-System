<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'car_id' => ['required', 'integer', 'exists:cars,id'],
            'driver_id' => ['required', 'integer', 'exists:drivers,id'],
            'assigned_mileage' => ['required', 'integer', 'min:0', 'max:999999'],
            'weekly_mileage_limit' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'charge_type' => ['required', 'string', 'in:weekly,monthly'],
            'charge_amount' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'security_deposit' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'start_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'car_id.exists' => 'Selected car does not exist.',
            'driver_id.exists' => 'Selected driver does not exist.',
            'assigned_mileage.max' => 'Assigned mileage cannot exceed 999,999.',
            'charge_amount.regex' => 'Charge amount can have maximum 2 decimal places.',
            'charge_amount.max' => 'Charge amount cannot exceed 999,999.99.',
            'security_deposit.regex' => 'Security deposit can have maximum 2 decimal places.',
            'security_deposit.max' => 'Security deposit cannot exceed 999,999.99.',
        ];
    }
}

