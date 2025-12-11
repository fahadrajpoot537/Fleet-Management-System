<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DriverPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'booking_id',
        'invoice_id',
        'payment_number',
        'payment_type',
        'payment_date',
        'due_date',
        'paid_date',
        'base_amount',
        'penalty_amount',
        'late_fee_amount',
        'fine_amount',
        'challan_amount',
        'right_off_amount',
        'total_amount',
        'unpaid_balance',
        'is_partial_payment',
        'status',
        'status_reason',
        'penalty_reason',
        'right_off_reason',
        'challan_details',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'due_date' => 'date',
        'paid_date' => 'date',
        'base_amount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'late_fee_amount' => 'decimal:2',
        'fine_amount' => 'decimal:2',
        'challan_amount' => 'decimal:2',
        'right_off_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'unpaid_balance' => 'decimal:2',
        'is_partial_payment' => 'boolean',
    ];

    /**
     * Get the driver for this payment.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the booking for this payment.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the invoice for this payment.
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(DriverInvoice::class, 'invoice_id');
    }

    /**
     * Generate a unique payment number.
     */
    public static function generatePaymentNumber(): string
    {
        $prefix = 'PAY-';
        $year = date('Y');
        $month = date('m');
        
        $lastPayment = self::where('payment_number', 'like', $prefix . $year . $month . '%')
            ->orderBy('payment_number', 'desc')
            ->first();
        
        if ($lastPayment) {
            $lastNumber = intval(substr($lastPayment->payment_number, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate total amount based on all components.
     */
    public function calculateTotal(): float
    {
        $total = $this->base_amount 
                + $this->penalty_amount 
                + $this->fine_amount 
                + $this->challan_amount 
                - $this->right_off_amount;
        
        return max(0, $total); // Ensure total is not negative
    }
}
