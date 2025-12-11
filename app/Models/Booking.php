<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'car_id',
        'driver_id',
        'assigned_mileage',
        'weekly_mileage_limit',
        'charge_type',
        'charge_amount',
        'security_deposit',
        'status',
        'start_date',
        'end_date',
        'notes',
    ];

    protected $casts = [
        'assigned_mileage' => 'integer',
        'weekly_mileage_limit' => 'integer',
        'charge_amount' => 'decimal:2',
        'security_deposit' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get the car for this booking.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Get the driver for this booking.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get all mileage reports for this booking.
     */
    public function mileageReports()
    {
        return $this->hasMany(DriverMileageReport::class)->orderBy('week_start_date', 'desc');
    }

    /**
     * Generate a unique booking number in format #BK00001
     */
    public static function generateBookingNumber(): string
    {
        $prefix = 'BK';
        
        $lastBooking = self::whereNotNull('booking_number')
            ->where('booking_number', 'like', '#BK%')
            ->orderByRaw('CAST(SUBSTRING(booking_number, 4) AS UNSIGNED) DESC')
            ->first();
        
        if ($lastBooking) {
            $lastNumber = intval(substr($lastBooking->booking_number, 3));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return '#' . $prefix . str_pad($newNumber, 5, '0', STR_PAD_LEFT);
    }
}
