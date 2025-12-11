<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverLedger extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'booking_id',
        'entry_type',
        'category',
        'period_type',
        'period_start_date',
        'period_end_date',
        'description',
        'debit',
        'credit',
        'balance',
        'reference_number',
        'notes',
    ];

    protected $casts = [
        'period_start_date' => 'date',
        'period_end_date' => 'date',
        'debit' => 'decimal:2',
        'credit' => 'decimal:2',
        'balance' => 'decimal:2',
    ];

    /**
     * Get the driver for this ledger entry.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the booking for this ledger entry.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
