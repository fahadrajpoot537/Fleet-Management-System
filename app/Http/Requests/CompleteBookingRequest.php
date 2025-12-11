<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteBookingRequest extends FormRequest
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
        $booking = $this->route('booking') ?? \App\Models\Booking::find($this->route('id'));
        
        return [
            'end_date' => ['required', 'date', 'after_or_equal:' . ($booking ? $booking->start_date : 'today')],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'end_date.after_or_equal' => 'End date must be on or after the booking start date.',
        ];
    }
}

