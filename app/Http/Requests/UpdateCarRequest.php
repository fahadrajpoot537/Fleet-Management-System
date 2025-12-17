<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCarRequest extends FormRequest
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
        $carId = $this->route('id') ?? $this->route('car');
        
        return [
            'make_model' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[a-zA-Z0-9\s\-\.]+$/'],
            'registration_number' => ['required', 'string', 'min:3', 'max:50', Rule::unique('cars', 'registration_number')->ignore($carId), 'regex:/^[A-Z0-9\s\-]+$/i'],
            'vin' => ['required', 'string', 'min:17', 'max:17', Rule::unique('cars', 'vin')->ignore($carId), 'regex:/^[A-HJ-NPR-Z0-9]{17}$/i'],
            'chassis_number' => ['required', 'string', 'min:5', 'max:50', Rule::unique('cars', 'chassis_number')->ignore($carId), 'regex:/^[A-Z0-9\-]+$/i'],
            'manufacturing_year' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'plate' => ['required', 'string', 'min:2', 'max:50', Rule::unique('cars', 'plate')->ignore($carId), 'regex:/^[A-Z0-9\s\-]+$/i'],
            'mot' => ['nullable', 'date', 'after_or_equal:today'],
            'phv' => ['nullable', 'date', 'after_or_equal:today'],
            'road_tax' => ['nullable', 'date', 'after_or_equal:today'],
            'fuel_type' => ['required', 'string', 'in:petrol,diesel,electric,hybrid,cng,lpg'],
            'seating_capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'color' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[a-zA-Z\s\-]+$/'],
            'status' => ['nullable', 'string', 'in:available,rented,repair,sold,rent_to_buy'],
            'rent_price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'rent_to_buy_price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'charge_type' => ['nullable', 'string', 'in:weekly,monthly'],
            'websites' => ['nullable', 'array'],
            'websites.*' => ['string', 'in:mottocars,arrowcarhire'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120', 'dimensions:min_width=100,min_height=100,max_width=5000,max_height=5000'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer', 'exists:car_images,id'],
            'video' => ['nullable', 'mimes:mp4,avi,mov,wmv,flv,webm', 'max:51200'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'make_model.regex' => 'Make/Model can only contain letters, numbers, spaces, hyphens, and dots.',
            'registration_number.regex' => 'Registration number format is invalid.',
            'vin.regex' => 'VIN must be exactly 17 characters and contain only letters and numbers (excluding I, O, Q).',
            'chassis_number.regex' => 'Chassis number format is invalid.',
            'plate.regex' => 'Plate number format is invalid.',
            'color.regex' => 'Color can only contain letters, spaces, and hyphens.',
            'images.*.dimensions' => 'Each image must be between 100x100 and 5000x5000 pixels.',
            'images.*.max' => 'Each image must not be larger than 5MB.',
            'video.max' => 'Video must not be larger than 50MB.',
            'mot.after_or_equal' => 'MOT date must be today or in the future.',
            'phv.after_or_equal' => 'PHV date must be today or in the future.',
            'road_tax.after_or_equal' => 'Road tax date must be today or in the future.',
        ];
    }
}

