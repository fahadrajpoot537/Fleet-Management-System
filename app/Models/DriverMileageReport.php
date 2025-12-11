<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverMileageReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'invoice_id',
        'driver_id',
        'car_id',
        'week_start_date',
        'week_end_date',
        'weekly_mileage',
        'notes',
    ];

    protected $casts = [
        'week_start_date' => 'date',
        'week_end_date' => 'date',
        'weekly_mileage' => 'integer',
    ];

    /**
     * Get the booking for this report.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the driver for this report.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the car for this report.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Get the invoice for this report.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(DriverInvoice::class);
    }
}
