<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DriverInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'booking_id',
        'invoice_number',
        'invoice_type',
        'parent_invoice_id',
        'car_id',
        'invoice_date',
        'period_type',
        'period_start_date',
        'period_end_date',
        'subtotal',
        'tax',
        'discount',
        'challan_number',
        'penalty_amount',
        'daily_penalty_rate',
        'penalty_calculated_until',
        'right_off_amount',
        'right_off_reason',
        'total_amount',
        'status',
        'status_reason',
        'due_date',
        'paid_date',
        'notes',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'period_start_date' => 'date',
        'period_end_date' => 'date',
        'due_date' => 'date',
        'paid_date' => 'date',
        'penalty_calculated_until' => 'date',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'discount' => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'daily_penalty_rate' => 'decimal:2',
        'right_off_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the driver for this invoice.
     */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }

    /**
     * Get the booking for this invoice.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Get the parent invoice (if this is a sub-invoice).
     */
    public function parentInvoice(): BelongsTo
    {
        return $this->belongsTo(DriverInvoice::class, 'parent_invoice_id');
    }

    /**
     * Get all sub-invoices for this invoice.
     */
    public function subInvoices(): HasMany
    {
        return $this->hasMany(DriverInvoice::class, 'parent_invoice_id')->orderBy('created_at', 'asc');
    }

    /**
     * Get the car for this invoice.
     */
    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Get all penalties for this invoice.
     */
    public function penalties(): HasMany
    {
        return $this->hasMany(InvoicePenalty::class, 'invoice_id')->orderBy('created_at', 'asc');
    }

    /**
     * Get all payments for this invoice.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(DriverPayment::class, 'invoice_id')->orderBy('payment_date', 'desc');
    }

    /**
     * Calculate total penalty amount (only active penalties, minus right-offs).
     * Waived penalties are NOT included.
     */
    public function getTotalPenaltyAmountAttribute(): float
    {
        return $this->penalties()
            ->where('is_waived', false)
            ->get()
            ->sum(function ($penalty) {
                return max(0, (float)$penalty->amount - (float)($penalty->right_off_amount ?? 0));
            });
    }

    /**
     * Get only active (non-waived) penalties
     */
    public function activePenalties()
    {
        return $this->penalties()->where('is_waived', false);
    }

    /**
     * Recalculate and update invoice total based on active penalties
     * Note: Ledger sync is disabled here to prevent timeout issues.
     * Ledger can be synced manually from the ledger page if needed.
     */
    public function recalculateTotal(): void
    {
        $activePenaltyTotal = $this->activePenalties()->get()->sum(function ($penalty) {
            return max(0, (float)$penalty->amount - (float)($penalty->right_off_amount ?? 0));
        });

        $this->penalty_amount = $activePenaltyTotal;
        $this->total_amount = (float)$this->subtotal 
            + (float)($this->tax ?? 0) 
            + $activePenaltyTotal 
            - (float)($this->discount ?? 0);
        
        $this->save();

        // DISABLED: Ledger sync causes timeout issues due to heavy processing
        // Ledger can be synced manually from ledger page if needed
        // if ($this->booking) {
        //     $ledgerService = new \App\Services\LedgerService();
        //     $ledgerService->syncBookingLedger($this->booking);
        // }
    }

    /**
     * Check if invoice is fully paid (including sub-invoices).
     */
    public function isFullyPaid(): bool
    {
        if ($this->status === 'paid' && $this->paid_date) {
            // Check if all sub-invoices are paid
            $subInvoices = $this->subInvoices;
            if ($subInvoices->count() > 0) {
                return $subInvoices->every(function ($subInvoice) {
                    return $subInvoice->status === 'paid' && $subInvoice->paid_date;
                });
            }
            return true;
        }
        return false;
    }

    /**
     * Calculate remaining balance (for parent invoices with sub-invoices).
     */
    public function getRemainingBalanceAttribute(): float
    {
        if ($this->parent_invoice_id) {
            // This is a sub-invoice, return its own balance
            return $this->status === 'paid' ? 0 : $this->total_amount;
        }
        
        // This is a parent invoice, calculate remaining from sub-invoices
        $subInvoices = $this->subInvoices;
        if ($subInvoices->count() > 0) {
            $paidAmount = $subInvoices->where('status', 'paid')->sum('total_amount');
            return max(0, $this->total_amount - $paidAmount);
        }
        
        return $this->status === 'paid' ? 0 : $this->total_amount;
    }

    /**
     * Generate a unique invoice number.
     */
    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV-';
        $year = date('Y');
        $month = date('m');
        
        $lastInvoice = self::where('invoice_number', 'like', $prefix . $year . $month . '%')
            ->orderBy('invoice_number', 'desc')
            ->first();
        
        if ($lastInvoice) {
            $lastNumber = intval(substr($lastInvoice->invoice_number, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return $prefix . $year . $month . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Calculate and update penalty for unpaid invoices
     */
    public function calculatePenalty(): void
    {
        // Only calculate penalty for unpaid invoices
        if ($this->status === 'paid' || $this->paid_date) {
            return;
        }

        $now = now();
        $dueDate = $this->due_date;
        $dailyRate = $this->daily_penalty_rate ?? 15; // Default 15$ per day
        
        // Calculate from due date or last calculated date
        $startDate = $this->penalty_calculated_until 
            ? \Carbon\Carbon::parse($this->penalty_calculated_until)->addDay()
            : $dueDate->copy()->addDay();
        
        // Only calculate if due date has passed
        if ($now->greaterThan($dueDate)) {
            $daysOverdue = $startDate->diffInDays($now);
            
            if ($daysOverdue > 0) {
                $newPenalty = $daysOverdue * $dailyRate;
                $this->penalty_amount = ($this->penalty_amount ?? 0) + $newPenalty;
                $this->penalty_calculated_until = $now;
                
                // Update total amount (include discount if exists)
                $this->total_amount = $this->subtotal 
                    + ($this->tax ?? 0) 
                    + $this->penalty_amount 
                    - ($this->discount ?? 0);
                
                // Update status to overdue if not already
                if ($this->status !== 'overdue') {
                    $this->status = 'overdue';
                }
                
                $this->save();
            }
        }
    }

    /**
     * Calculate penalty for all unpaid invoices
     */
    public static function calculatePenaltiesForAll(): int
    {
        $unpaidInvoices = self::where('status', '!=', 'paid')
            ->whereNull('paid_date')
            ->get();
        
        $updated = 0;
        foreach ($unpaidInvoices as $invoice) {
            $oldPenalty = $invoice->penalty_amount ?? 0;
            $invoice->calculatePenalty();
            if ($invoice->penalty_amount != $oldPenalty) {
                $updated++;
            }
        }
        
        return $updated;
    }
}
