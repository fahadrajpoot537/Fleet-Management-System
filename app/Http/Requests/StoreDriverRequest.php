<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDriverRequest extends FormRequest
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
            'name' => ['required', 'string', 'min:2', 'max:255', 'regex:/^[a-zA-Z\s\-\'\.]+$/'],
            'phone' => ['required', 'string', 'min:10', 'max:20', 'unique:drivers,phone', 'regex:/^[\+]?[0-9\s\-\(\)]+$/'],
            'email' => ['required', 'email', 'max:255', 'unique:drivers,email'],
            'insurance_number' => ['required', 'string', 'min:5', 'max:100', 'unique:drivers,insurance_number', 'regex:/^[A-Z0-9\-]+$/i'],
            'images' => ['required', 'array', 'min:1', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120', 'dimensions:min_width=100,min_height=100,max_width=5000,max_height=5000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.regex' => 'Name can only contain letters, spaces, hyphens, apostrophes, and dots.',
            'phone.regex' => 'Phone number format is invalid. Use numbers, spaces, hyphens, parentheses, or + for international format.',
            'phone.min' => 'Phone number must be at least 10 characters.',
            'email.email' => 'Please enter a valid email address.',
            'insurance_number.regex' => 'Insurance number can only contain letters, numbers, and hyphens.',
            'images.*.dimensions' => 'Each image must be between 100x100 and 5000x5000 pixels.',
            'images.*.max' => 'Each image must not be larger than 5MB.',
        ];
    }
}

