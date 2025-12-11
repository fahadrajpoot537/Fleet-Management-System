<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Driver extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'insurance_number',
    ];

    /**
     * Get all images for the driver.
     */
    public function images(): HasMany
    {
        return $this->hasMany(DriverImage::class)->orderBy('sort_order');
    }

    /**
     * Get the primary/first image for the driver.
     */
    public function primaryImage()
    {
        return $this->hasOne(DriverImage::class)->orderBy('sort_order')->oldest();
    }

    /**
     * Get all bookings for the driver.
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get the current active booking for the driver.
     */
    public function activeBooking()
    {
        return $this->hasOne(Booking::class)->where('status', 'active')->latest();
    }

    /**
     * Get all mileage reports for the driver.
     */
    public function mileageReports(): HasMany
    {
        return $this->hasMany(DriverMileageReport::class)->orderBy('week_start_date', 'desc');
    }

    /**
     * Get all ledger entries for the driver.
     */
    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(DriverLedger::class)->orderBy('period_start_date', 'desc');
    }

    /**
     * Get all invoices for the driver.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(DriverInvoice::class)->orderBy('invoice_date', 'desc');
    }

    /**
     * Get all payments for the driver.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(DriverPayment::class)->orderBy('payment_date', 'desc');
    }

    /**
     * Calculate total invoice amount (all unpaid invoices).
     */
    public function getTotalInvoiceAmount(): float
    {
        return $this->invoices()
            ->where('status', '!=', 'paid')
            ->sum('total_amount');
    }

    /**
     * Calculate total paid amount (all paid payments).
     */
    public function getTotalPaidAmount(): float
    {
        return $this->payments()
            ->where('status', 'paid')
            ->sum('total_amount');
    }

    /**
     * Calculate remaining balance (total invoices - total payments).
     */
    public function getRemainingBalance(): float
    {
        $totalInvoices = $this->invoices()->sum('total_amount');
        $totalPaid = $this->getTotalPaidAmount();
        return max(0, $totalInvoices - $totalPaid);
    }

    /**
     * Calculate current balance from ledger entries (sum of debit - credit).
     */
    public function getCurrentBalance(): float
    {
        return $this->ledgerEntries()->get()->sum(function($entry) {
            return $entry->debit - $entry->credit;
        });
    }

    /**
     * Calculate total invoice amount (all invoices including paid).
     */
    public function getAllInvoicesTotal(): float
    {
        return $this->invoices()->sum('total_amount');
    }

    /**
     * Calculate total penalty amount from invoices and payments.
     */
    public function getTotalPenaltyAmount(): float
    {
        // Get penalty from invoices (auto-calculated penalty_amount field)
        $invoicePenalties = $this->invoices()->sum('penalty_amount') ?? 0;
        
        // Get manual penalties from payments
        $paymentPenalties = 0;
        $payments = $this->payments()->get();
        
        foreach ($payments as $payment) {
            if ($payment->penalty_amount > 0 && $payment->invoice_id) {
                $invoice = $this->invoices()->find($payment->invoice_id);
                if ($invoice && $invoice->due_date) {
                    $paymentDate = \Carbon\Carbon::parse($payment->payment_date)->startOfDay();
                    $dueDate = \Carbon\Carbon::parse($invoice->due_date)->startOfDay();
                    $autoPenaltyInPayment = 0;
                    if ($paymentDate->greaterThan($dueDate)) {
                        $days = $dueDate->diffInDays($paymentDate);
                        $autoPenaltyInPayment = $days * 15;
                    }
                    $manualPenaltyInPayment = max(0, $payment->penalty_amount - $autoPenaltyInPayment);
                    $paymentPenalties += $manualPenaltyInPayment;
                } else {
                    // If no invoice, count all as manual penalty
                    $paymentPenalties += $payment->penalty_amount;
                }
            } elseif ($payment->penalty_amount > 0) {
                // Payment without invoice - count as manual penalty
                $paymentPenalties += $payment->penalty_amount;
            }
        }
        
        // Get penalties from invoice_penalties table
        $invoicePenaltyRecords = 0;
        $invoices = $this->invoices()->with('penalties')->get();
        foreach ($invoices as $invoice) {
            foreach ($invoice->penalties as $penalty) {
                $netPenalty = $penalty->amount - ($penalty->right_off_amount ?? 0);
                $invoicePenaltyRecords += $netPenalty;
            }
        }
        
        return $invoicePenalties + $paymentPenalties + $invoicePenaltyRecords;
    }

    /**
     * Get unpaid invoices with remaining balance.
     */
    public function getUnpaidInvoices()
    {
        return $this->invoices()
            ->where('status', '!=', 'paid')
            ->with('payments')
            ->get()
            ->map(function ($invoice) {
                $paidAmount = $invoice->payments()
                    ->where('status', 'paid')
                    ->sum('total_amount');
                $invoice->paid_amount = $paidAmount;
                $invoice->remaining_amount = max(0, $invoice->total_amount - $paidAmount);
                return $invoice;
            });
    }
}
