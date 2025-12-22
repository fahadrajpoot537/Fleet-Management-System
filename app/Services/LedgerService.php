<?php

namespace App\Services;

use App\Models\DriverLedger;
use App\Models\Booking;
use App\Models\Driver;
use Carbon\Carbon;

class LedgerService
{
    /**
     * Handle partial payment - calculate balance with late fee and update security deposit
     * FIXED: Now properly handles waived penalties and prevents double deductions
     */
    public function handlePartialPayment(\App\Models\DriverInvoice $invoice, \App\Models\DriverPayment $payment, float $paidAmount): array
    {
        // Use recalculated total (excludes waived penalties)
        $effectiveTotal = $this->getEffectiveInvoiceTotal($invoice);
        $invoiceBalance = $effectiveTotal - (float) $paidAmount;
        
        $result = [
            'invoice_id' => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'paid_amount' => $paidAmount,
            'total_invoice_amount' => $effectiveTotal,
            'balance_remaining' => max(0, $invoiceBalance),
            'balance_for_ledger' => max(0, $invoiceBalance),
            'security_deposit_deduction' => 0,
            'waived_penalties' => $this->getWaivedPenaltiesTotal($invoice),
        ];

        // If partially paid and overdue, calculate late fee
        if ($invoiceBalance > 0 && $invoice->due_date) {
            $dueDate = $invoice->due_date instanceof Carbon
                ? $invoice->due_date->startOfDay()
                : Carbon::parse($invoice->due_date)->startOfDay();

            $paymentDate = $payment->payment_date instanceof Carbon
                ? $payment->payment_date->startOfDay()
                : Carbon::parse($payment->payment_date)->startOfDay();

            if ($paymentDate->greaterThan($dueDate)) {
                $lateDays = (int) $dueDate->diffInDays($paymentDate);
                $lateFee = $lateDays * 15; // £15 per day

                $result['is_overdue'] = true;
                $result['overdue_days'] = $lateDays;
                $result['late_fee_amount'] = $lateFee;
                $result['balance_for_ledger'] = max(0, $invoiceBalance + $lateFee);
            }
        }

        // If invoice is partially paid and unpaid status, deduct from security deposit
        // IMPORTANT: Only deduct effective balance (waived penalties excluded)
        if ($invoiceBalance > 0 && in_array($invoice->status, ['sent', 'overdue', 'unpaid'])) {
            $result['security_deposit_deduction'] = $result['balance_for_ledger'];
        }

        return $result;
    }

    /**
     * Get effective invoice total (excludes waived penalties)
     */
    public function getEffectiveInvoiceTotal(\App\Models\DriverInvoice $invoice): float
    {
        $activePenalties = $invoice->penalties()
            ->where('is_waived', false)
            ->get()
            ->sum(function ($p) {
                return max(0, (float)$p->amount - (float)($p->right_off_amount ?? 0));
            });

        return (float)$invoice->subtotal 
            + (float)($invoice->tax ?? 0) 
            + $activePenalties 
            - (float)($invoice->discount ?? 0);
    }

    /**
     * Get total waived penalties for an invoice
     */
    public function getWaivedPenaltiesTotal(\App\Models\DriverInvoice $invoice): float
    {
        return $invoice->penalties()
            ->where('is_waived', true)
            ->sum('amount');
    }

    /**
     * Get or create a single consolidated ledger entry for a booking.
     * All transactions for this booking will be maintained in this one ledger entry.
     */
    public function getOrCreateBookingLedger(Booking $booking): DriverLedger
    {
        // Check if ledger entry already exists for this booking
        // Har booking ka sirf 1 ledger entry (unique constraint ensures this)
        $ledgerEntry = DriverLedger::where('booking_id', $booking->id)
            ->where('driver_id', $booking->driver_id)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        if (!$ledgerEntry) {
            // Get previous balance from driver's last ledger entry (from any booking)
            $lastEntry = DriverLedger::where('driver_id', $booking->driver_id)
                ->where('booking_id', '!=', $booking->id)
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->first();

            $previousBalance = $lastEntry ? $lastEntry->balance : 0;

            // Create new consolidated ledger entry for this booking
            $ledgerEntry = DriverLedger::create([
                'driver_id' => $booking->driver_id,
                'booking_id' => $booking->id,
                'entry_type' => 'charge',
                'category' => 'security_deposit',
                'period_type' => $booking->charge_type,
                'period_start_date' => $booking->start_date,
                'period_end_date' => $booking->start_date,
                'description' => 'Booking ' . $booking->booking_number . ' - Ledger',
                'debit' => 0,
                'credit' => 0,
                'balance' => $previousBalance,
                'reference_number' => $booking->booking_number,
                'notes' => 'Consolidated ledger for all transactions',
            ]);
        }

        return $ledgerEntry;
    }

    /**
     * Sync booking ledger - recalculate all transactions and update the consolidated entry.
     * FIXED: Now properly handles waived penalties and prevents double deductions.
     * Security deposit se sirf ACTIVE (non-waived) unpaid invoice amounts cut hongi.
     */
    public function syncBookingLedger(Booking $booking): void
    {
        // Increase execution time limit for this heavy operation
        // This prevents "Maximum execution time exceeded" errors
        set_time_limit(300); // 5 minutes
        
        $ledgerEntry = $this->getOrCreateBookingLedger($booking);

        // Get all invoices for this booking
        $invoices = \App\Models\DriverInvoice::where('booking_id', $booking->id)
            ->where('driver_id', $booking->driver_id)
            ->orderBy('invoice_date', 'asc')
            ->get();

        // Automatically mark invoices as overdue if due date has passed and not paid
        // Also automatically mark as paid if fully paid
        foreach ($invoices as $invoice) {
            // Get effective total (excludes waived penalties)
            $effectiveTotal = $this->getEffectiveInvoiceTotal($invoice);
            
            // First check if invoice is fully paid
            $totalPaidForInvoice = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
                ->where('status', 'paid')
                ->sum('total_amount');

            if ($totalPaidForInvoice >= $effectiveTotal && $invoice->status !== 'paid') {
                // Fully paid - mark as paid
                $invoice->update([
                    'status' => 'paid',
                    'paid_date' => $invoice->paid_date ?? now(),
                ]);
            } elseif ($invoice->status !== 'paid' && !$invoice->paid_date && $invoice->due_date) {
                // Not paid - check if overdue
                $dueDate = \Carbon\Carbon::parse($invoice->due_date)->startOfDay();
                $today = now()->startOfDay();

                if ($today->greaterThan($dueDate)) {
                    // Calculate penalty: £15 per week overdue
                    $weeksOverdue = ceil($dueDate->diffInDays($today) / 7);
                    $penaltyAmount = $weeksOverdue * 15;

                    // Update invoice status (but recalculate total using active penalties only)
                    $invoice->update([
                        'status' => 'overdue',
                        'penalty_calculated_until' => $today,
                    ]);

                    // Recalculate total amount using active penalties only
                    $invoice->recalculateTotal();
                }
            }
        }

        // Refresh invoices after status updates
        $invoices = $invoices->fresh();

        // Get all payments/receipts for this booking
        $payments = \App\Models\DriverPayment::where('booking_id', $booking->id)
            ->where('driver_id', $booking->driver_id)
            ->where('status', 'paid')
            ->orderBy('payment_date', 'asc')
            ->get();

        // Calculate total invoices and unpaid/sent/overdue invoices (not paid ones)
        // FIXED: Now uses effective totals (excludes waived penalties)
        $totalInvoices = 0;
        $totalUnpaidInvoices = 0; // Unpaid/Sent/Overdue invoices that deduct from security deposit
        $invoiceList = [];
        $unpaidInvoiceList = [];
        $totalWaivedPenalties = 0;

        foreach ($invoices as $invoice) {
            // Use effective total (excludes waived penalties)
            $effectiveTotal = $this->getEffectiveInvoiceTotal($invoice);
            $waivedAmount = $this->getWaivedPenaltiesTotal($invoice);
            
            $totalInvoices += $effectiveTotal;
            $totalWaivedPenalties += $waivedAmount;
            
            $statusNote = ucfirst($invoice->status);
            if ($waivedAmount > 0) {
                $statusNote .= ' (Waived: £' . number_format($waivedAmount, 2) . ')';
            }
            $invoiceList[] = 'Invoice ' . $invoice->invoice_number . ' (£' . number_format($effectiveTotal, 2) . ') - Status: ' . $statusNote;

            // Calculate unpaid amount using EFFECTIVE total (excludes waived penalties)
            // This prevents waived penalties from affecting security deposit
            // IMPORTANT: Right-off amounts are also considered as "paid/forgiven"
            $totalPaidForInvoice = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
                ->where('status', 'paid')
                ->sum('total_amount');
            
            // Add right-off amounts (forgiven amounts should not count as unpaid)
            $totalRightOffForInvoice = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
                ->sum('right_off_amount');
            
            // Also consider invoice-level right-off
            $invoiceRightOff = (float)($invoice->right_off_amount ?? 0);
            
            // Total "settled" amount = paid + right_off (all sources)
            $totalSettled = $totalPaidForInvoice + $totalRightOffForInvoice + $invoiceRightOff;

            $unpaidAmount = max(0, $effectiveTotal - $totalSettled);
            if ($unpaidAmount > 0) {
                $totalUnpaidInvoices += $unpaidAmount;
                $unpaidInvoiceList[] = 'Invoice ' . $invoice->invoice_number . ' (Unpaid: £' . number_format($unpaidAmount, 2) . ')';
            }
        }

        // Calculate repair expenses
        $repairExpenses = 0;
        $repairList = [];
        if ($booking->car) {
            $query = $booking->car->expenses()
                ->where('expense_type', 'repair')
                ->where('expense_date', '>=', $booking->start_date);

            if ($booking->end_date) {
                $query->where('expense_date', '<=', $booking->end_date);
            }

            $repairs = $query->get();
            foreach ($repairs as $repair) {
                $repairExpenses += $repair->amount;
                $repairList[] = 'Repair: ' . ($repair->description ?? $booking->car->make_model) . ' (Rs. ' . number_format($repair->amount, 2) . ')';
            }
        }

        // Calculate extra mileage charges
        $extraMileageCharges = 0;
        $mileageList = [];
        $mileageReports = $booking->mileageReports;
        if ($booking->weekly_mileage_limit && $booking->weekly_mileage_limit > 0) {
            foreach ($mileageReports as $report) {
                // IMPORTANT: Mileage is stored in miles, penalty is calculated per mile
                // Example: Weekly limit 800 miles, driver drove 1200 miles = 400 extra miles
                // Penalty: 400 miles × £0.25 = £100
                $extraMiles = max(0, $report->weekly_mileage - $booking->weekly_mileage_limit);
                if ($extraMiles > 0) {
                    $charge = $extraMiles * 0.25; // £0.25 per mile // £0.25 per mile
                    $extraMileageCharges += $charge;
                    $mileageList[] = 'Week ' . $report->week_start_date->format('M d') . ': ' . $extraMiles . ' extra miles × £0.25 = Rs. ' . number_format($charge, 2);
                }
            }
        }

        // Calculate PCN charges from payments
        $pcnCharges = 0;
        $pcnList = [];
        foreach ($payments as $payment) {
            if ($payment->challan_amount > 0) {
                $pcnCharges += $payment->challan_amount;
                $pcnList[] = 'PCN: ' . ($payment->challan_details ?? 'PCN Charge') . ' (Rs. ' . number_format($payment->challan_amount, 2) . ')';
            }
        }

        // Calculate late payment penalties
        $latePenalties = 0;
        $penaltyList = [];
        foreach ($payments as $payment) {
            if ($payment->penalty_amount > 0) {
                $latePenalties += $payment->penalty_amount;
                $penaltyList[] = 'Late Payment Penalty: ' . ($payment->penalty_reason ?? 'Overdue payment') . ' (Rs. ' . number_format($payment->penalty_amount, 2) . ')';
            }
        }

        // Total debits = invoices + repairs + extra mileage + PCN + late penalties
        $totalDebit = $totalInvoices + $repairExpenses + $extraMileageCharges + $pcnCharges + $latePenalties;

        // Security deposit
        $securityDeposit = $booking->security_deposit ?? 0;

        // Calculate total payments
        $totalPayments = 0;
        $paymentList = [];
        foreach ($payments as $payment) {
            $totalPayments += $payment->total_amount;
            $paymentList[] = 'Payment ' . $payment->payment_number . ' (Rs. ' . number_format($payment->total_amount, 2) . ')';
        }

        // Credit calculation: Security Deposit - UNPAID/SENT/OVERDUE Unpaid Invoices + Payments
        // Paid invoices security deposit se cut nahi hongi (they have separate entry)
        $effectiveSecurityDeposit = max(0, $securityDeposit - $totalUnpaidInvoices);
        $totalCredit = $effectiveSecurityDeposit + $totalPayments;

        // Update ledger entry
        $ledgerEntry->debit = $totalDebit;
        $ledgerEntry->credit = $totalCredit;

        // Build concise description with summary
        $descriptionParts = ['Booking ' . $booking->booking_number];

        // Add Security Deposit summary
        if ($securityDeposit > 0) {
            $descriptionParts[] = 'Security Deposit: £' . number_format($securityDeposit, 2);
        }

        // Add summary counts
        if (!empty($invoiceList)) {
            $descriptionParts[] = count($invoiceList) . ' Invoice(s)';
        }
        if (!empty($paymentList)) {
            $descriptionParts[] = count($paymentList) . ' Payment(s)';
        }
        if (!empty($repairList)) {
            $descriptionParts[] = count($repairList) . ' Repair(s)';
        }
        if (!empty($mileageList)) {
            $descriptionParts[] = count($mileageList) . ' Extra Mileage';
        }
        if (!empty($pcnList)) {
            $descriptionParts[] = count($pcnList) . ' PCN(s)';
        }

        $ledgerEntry->description = implode(' | ', $descriptionParts);

        // Build detailed notes with all transactions in chronological order
        $notesParts = [];

        // 1. Security Deposit (First entry)
        if ($securityDeposit > 0) {
            $notesParts[] = '=== SECURITY DEPOSIT ===';
            $notesParts[] = 'Date: ' . $booking->start_date->format('d-m-Y');
            $notesParts[] = 'Description: Security Deposit Received';
            $notesParts[] = 'Car: ' . ($booking->car ? $booking->car->make_model . ' - ' . $booking->car->registration_number : 'N/A');
            $notesParts[] = 'Period: ' . ucfirst($booking->charge_type);
            $notesParts[] = 'Period Dates: ' . $booking->start_date->format('d-m-Y') . ' to ' . ($booking->end_date ? $booking->end_date->format('d-m-Y') : 'Ongoing');
            $notesParts[] = 'Amount: -£' . number_format($securityDeposit, 2) . ' (Credit)';
            if ($totalUnpaidInvoices > 0) {
                $notesParts[] = '';
                $notesParts[] = 'Unpaid Invoices (Deducted): £' . number_format($totalUnpaidInvoices, 2);
                $notesParts[] = 'Available Deposit: £' . number_format($effectiveSecurityDeposit, 2);
            } else {
                $notesParts[] = '';
                $notesParts[] = 'Available Deposit: £' . number_format($securityDeposit, 2) . ' (No unpaid invoices)';
            }
        }

        // 2. Invoices (Second entry)
        if (!empty($invoiceList)) {
            $notesParts[] = '';
            $notesParts[] = '=== INVOICES ===';
            foreach ($invoices as $invoice) {
                $notesParts[] = '';
                $notesParts[] = 'Date: ' . $invoice->invoice_date->format('d-m-Y');
                $notesParts[] = 'Description: Invoice ' . $invoice->invoice_number;
                $notesParts[] = 'Period: ' . ($invoice->period_type ? ucfirst($invoice->period_type) : 'N/A');
                $notesParts[] = 'Period Dates: ' . ($invoice->period_start_date ? $invoice->period_start_date->format('d-m-Y') : 'N/A') . ' to ' . ($invoice->period_end_date ? $invoice->period_end_date->format('d-m-Y') : 'N/A');
                $notesParts[] = 'Amount: £' . number_format($invoice->total_amount, 2) . ' (Debit)';
                $notesParts[] = 'Status: ' . ucfirst($invoice->status);
                if ($invoice->penalty_amount > 0) {
                    $notesParts[] = 'Penalty: £' . number_format($invoice->penalty_amount, 2);
                }
            }
            if (!empty($overdueInvoiceList)) {
                $notesParts[] = '';
                $notesParts[] = 'Overdue Unpaid Invoices (Deducted from Security Deposit):';
                foreach ($overdueInvoiceList as $overdue) {
                    $notesParts[] = $overdue;
                }
            }
        }

        // 3. Payments with Penalties (Third entry)
        if (!empty($paymentList)) {
            $notesParts[] = '';
            $notesParts[] = '=== RECEIPTS/PAYMENTS ===';
            foreach ($payments as $payment) {
                $notesParts[] = '';
                $notesParts[] = 'Date: ' . $payment->payment_date->format('d-m-Y');
                $notesParts[] = 'Description: Payment ' . $payment->payment_number;
                if ($payment->invoice_id) {
                    $invoice = \App\Models\DriverInvoice::find($payment->invoice_id);
                    if ($invoice) {
                        $notesParts[] = 'For Invoice: ' . $invoice->invoice_number;
                    }
                }
                $notesParts[] = 'Base Amount: £' . number_format($payment->base_amount, 2);
                if ($payment->penalty_amount > 0) {
                    $notesParts[] = 'Penalty: £' . number_format($payment->penalty_amount, 2);
                    if ($payment->penalty_reason) {
                        $notesParts[] = 'Penalty Reason: ' . $payment->penalty_reason;
                    }
                }
                if ($payment->challan_amount > 0) {
                    $notesParts[] = 'PCN Charge: £' . number_format($payment->challan_amount, 2);
                    if ($payment->challan_details) {
                        $notesParts[] = 'PCN Details: ' . $payment->challan_details;
                    }
                }
                $notesParts[] = 'Total Amount: -£' . number_format($payment->total_amount, 2) . ' (Credit)';
            }
        }

        // 4. Repairs
        if (!empty($repairList)) {
            $notesParts[] = '';
            $notesParts[] = '=== REPAIR EXPENSES ===';
            foreach ($repairList as $rep) {
                $notesParts[] = $rep;
            }
        }

        // 5. Extra Mileage
        if (!empty($mileageList)) {
            $notesParts[] = '';
            $notesParts[] = '=== EXTRA MILEAGE CHARGES ===';
            foreach ($mileageList as $mile) {
                $notesParts[] = $mile;
            }
        }

        // 6. PCN (already in payments, but list separately if needed)
        if (!empty($pcnList)) {
            $notesParts[] = '';
            $notesParts[] = '=== PCN CHARGES ===';
            foreach ($pcnList as $pcn) {
                $notesParts[] = $pcn;
            }
        }

        // 7. Late Penalties (already in payments, but list separately if needed)
        if (!empty($penaltyList)) {
            $notesParts[] = '';
            $notesParts[] = '=== LATE PAYMENT PENALTIES ===';
            foreach ($penaltyList as $pen) {
                $notesParts[] = $pen;
            }
        }

        $ledgerEntry->notes = !empty($notesParts) ? implode("\n", $notesParts) : 'No transactions yet';

        $ledgerEntry->save();

        // Recalculate balances
        $this->recalculateDriverBalances($booking->driver_id);
    }

    /**
     * Recalculate all ledger balances for a driver.
     */
    public function recalculateDriverBalances(string $driverId): void
    {
        // Increase execution time limit
        set_time_limit(300);
        
        $entries = DriverLedger::where('driver_id', $driverId)
            ->orderBy('created_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $balance = 0;

        foreach ($entries as $entry) {
            $balance = $balance + $entry->debit - $entry->credit;
            $entry->update(['balance' => $balance]);
        }
    }

    /**
     * Get previous balance before a specific date.
     */
    private function getPreviousBalance(string $driverId, Carbon $date): float
    {
        $lastEntry = DriverLedger::where('driver_id', $driverId)
            ->where('created_at', '<', $date)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->first();

        return $lastEntry ? $lastEntry->balance : 0;
    }

    /**
     * Calculate weekly totals for a driver.
     */
    public function calculateWeeklyTotals(string $driverId, Carbon $weekStartDate, Carbon $weekEndDate): array
    {
        $entries = DriverLedger::where('driver_id', $driverId)
            ->whereBetween('created_at', [$weekStartDate, $weekEndDate])
            ->get();

        return [
            'security_deposit' => $entries->where('category', 'security_deposit')->sum('credit'),
            'weekly_rent' => $entries->where('category', 'weekly_rent')->sum('debit'),
            'late_payment_penalty' => $entries->where('category', 'late_payment_penalty')->sum('debit'),
            'extra_mileage' => $entries->where('category', 'extra_mileage')->sum('debit'),
            'pcn_charges' => $entries->where('category', 'pcn_charges')->sum('debit'),
            'repairs_maintenance' => $entries->where('category', 'repairs_maintenance')->sum('debit'),
            'payments' => $entries->where('category', 'payment')->sum('credit'),
            'total_debit' => $entries->sum('debit'),
            'total_credit' => $entries->sum('credit'),
            'closing_balance' => $entries->last() ? $entries->last()->balance : 0,
        ];
    }

    /**
     * Calculate monthly totals for a driver.
     */
    public function calculateMonthlyTotals(string $driverId, Carbon $monthStartDate, Carbon $monthEndDate): array
    {
        $entries = DriverLedger::where('driver_id', $driverId)
            ->whereBetween('created_at', [$monthStartDate, $monthEndDate])
            ->get();

        return [
            'security_deposit' => $entries->where('category', 'security_deposit')->sum('credit'),
            'weekly_rent' => $entries->where('category', 'weekly_rent')->sum('debit'),
            'late_payment_penalty' => $entries->where('category', 'late_payment_penalty')->sum('debit'),
            'extra_mileage' => $entries->where('category', 'extra_mileage')->sum('debit'),
            'pcn_charges' => $entries->where('category', 'pcn_charges')->sum('debit'),
            'repairs_maintenance' => $entries->where('category', 'repairs_maintenance')->sum('debit'),
            'payments' => $entries->where('category', 'payment')->sum('credit'),
            'total_debit' => $entries->sum('debit'),
            'total_credit' => $entries->sum('credit'),
            'closing_balance' => $entries->last() ? $entries->last()->balance : 0,
        ];
    }

    /**
     * Get ledger summary for a driver.
     */
    public function getLedgerSummary(string $driverId): array
    {
        $entries = DriverLedger::where('driver_id', $driverId)->get();

        return [
            'total_security_deposit' => $entries->where('category', 'security_deposit')->sum('credit'),
            'total_weekly_rent' => $entries->where('category', 'weekly_rent')->sum('debit'),
            'total_late_payment_penalty' => $entries->where('category', 'late_payment_penalty')->sum('debit'),
            'total_extra_mileage' => $entries->where('category', 'extra_mileage')->sum('debit'),
            'total_pcn_charges' => $entries->where('category', 'pcn_charges')->sum('debit'),
            'total_repairs_maintenance' => $entries->where('category', 'repairs_maintenance')->sum('debit'),
            'total_payments' => $entries->where('category', 'payment')->sum('credit'),
            'total_payable' => $entries->sum('debit'),
            'total_paid' => $entries->sum('credit'),
            'closing_balance' => $entries->last() ? $entries->last()->balance : 0,
        ];
    }

    /**
     * Get transaction rows for a booking ledger entry (for sheet display).
     * Returns individual transaction entries with running totals.
     * OPTIMIZED: Pre-load all related data to avoid N+1 queries.
     */
    public function getTransactionRows(Booking $booking): array
    {
        // Increase execution time limit for this heavy operation
        set_time_limit(120); // 2 minutes (reduced from 5)
        
        $rows = [];
        $runningSecurityDeposit = 0;
        $runningPaidAmount = 0;
        $runningUnpaidAmount = 0;
        $runningBalance = 0;

        // Get previous balance from other bookings
        $previousEntry = DriverLedger::where('driver_id', $booking->driver_id)
            ->where('booking_id', '!=', $booking->id)
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->first();
        $runningBalance = $previousEntry ? $previousEntry->balance : 0;

        // 1. Security Deposit Entry
        $securityDeposit = $booking->security_deposit ?? 0;
        $originalSecurityDeposit = $securityDeposit; // Store original security deposit
        if ($securityDeposit > 0) {
            $runningSecurityDeposit = $securityDeposit;
            // Balance = Security Deposit (payment ke baad sirf security deposit show hoga)
            $runningBalance = $runningSecurityDeposit;

            $rows[] = [
                'date' => $booking->start_date,
                'description' => 'Security Deposit Received',
                'category' => 'Security Deposit',
                'car_info' => $booking->car ? $booking->car->make_model . ' - ' . $booking->car->registration_number : 'N/A',
                'period' => ucfirst($booking->charge_type),
                'period_dates' => $booking->start_date->format('d-m-Y') . ' to ' . ($booking->end_date ? $booking->end_date->format('d-m-Y') : 'Ongoing'),
                'amount' => $securityDeposit,
                'debit' => 0,
                'credit' => $securityDeposit,
                'security_deposit' => $runningSecurityDeposit,
                'paid_amount' => $runningPaidAmount,
                'unpaid_amount' => $runningUnpaidAmount,
                'balance' => $runningBalance,
            ];
        }

        // 2. Invoice Entries - OPTIMIZED: Eager load penalties
        $invoices = \App\Models\DriverInvoice::where('booking_id', $booking->id)
            ->where('driver_id', $booking->driver_id)
            ->with(['penalties']) // Eager load penalties to avoid N+1
            ->orderBy('invoice_date', 'asc')
            ->get();
        
        // OPTIMIZED: Pre-fetch all payment totals for invoices in a single query
        $invoiceIds = $invoices->pluck('id')->toArray();
        $cashPaidTotals = [];
        $rightOffTotals = [];

        if (!empty($invoiceIds)) {
            // IMPORTANT: Use base_amount + fine_amount + challan_amount for CASH PAID
            // Do NOT use total_amount because it subtracts right_off_amount
            // Cash Paid = base_amount + fine_amount + challan_amount (actual cash received)
            $cashPaidTotals = \App\Models\DriverPayment::whereIn('invoice_id', $invoiceIds)
                ->where('status', 'paid')
                ->selectRaw('invoice_id, SUM(COALESCE(base_amount, 0) + COALESCE(fine_amount, 0) + COALESCE(challan_amount, 0)) as total_cash_paid')
                ->groupBy('invoice_id')
                ->pluck('total_cash_paid', 'invoice_id')
                ->toArray();

            // Right-off amounts are stored separately
            $rightOffTotals = \App\Models\DriverPayment::whereIn('invoice_id', $invoiceIds)
                ->where('status', 'paid')
                ->selectRaw('invoice_id, SUM(COALESCE(right_off_amount, 0)) as total_right_off')
                ->groupBy('invoice_id')
                ->pluck('total_right_off', 'invoice_id')
                ->toArray();
        }

        // IMPORTANT: Mileage report ki penalty agar pay nahi hui ya kisi invoice me nahi hai,
        // to wo last unpaid invoice me automatically add ho jayegi
        // IMPORTANT: Har week ki sirf ek mileage report process hogi (duplicate check)
        $allMileageReports = $booking->mileageReports()->orderBy('week_start_date', 'asc')->orderBy('id', 'asc')->get();

        // Group by week to ensure only one report per week is processed
        $mileageReports = $allMileageReports->unique(function ($report) {
            return $report->week_start_date->format('Y-W'); // Year-Week format
        });

        $unpaidMileageCharges = [];

        if ($booking->weekly_mileage_limit && $booking->weekly_mileage_limit > 0) {
            foreach ($mileageReports as $report) {
                // IMPORTANT: Mileage is stored in miles, penalty is calculated per mile
                // Example: Weekly limit 800 miles, driver drove 1200 miles = 400 extra miles
                // Penalty: 400 miles × £0.25 = £100
                $extraMiles = max(0, $report->weekly_mileage - $booking->weekly_mileage_limit);
                if ($extraMiles > 0) {
                    $charge = $extraMiles * 0.25; // £0.25 per mile

                    // Check if this mileage charge is already in any PAID invoice
                    // IMPORTANT: Sirf unpaid mileage reports ko add karo
                    $mileageChargeInPaidInvoice = false;
                    foreach ($invoices as $inv) {
                        // Check if invoice is paid
                        $totalPaid = \App\Models\DriverPayment::where('invoice_id', $inv->id)
                            ->where('status', 'paid')
                            ->sum('total_amount');

                        // Only check paid invoices
                        if ($inv->status === 'paid' || $totalPaid >= $inv->total_amount) {
                            // Check if invoice has this mileage charge in penalty records
                            $invoicePenalties = $inv->penalties()->get();
                            foreach ($invoicePenalties as $penalty) {
                                $reason = $penalty->reason ?? '';
                                // Check if penalty reason contains "Extra Mileage" and matches the week exactly
                                if (stripos($reason, 'Extra Mileage') !== false) {
                                    // Check if week dates match exactly
                                    $weekStartStr = $report->week_start_date->format('d M');
                                    $weekEndStr = $report->week_end_date->format('d M');
                                    if (stripos($reason, $weekStartStr) !== false && stripos($reason, $weekEndStr) !== false) {
                                        $mileageChargeInPaidInvoice = true;
                                        break 2;
                                    }
                                }
                            }
                        }
                    }

                    // If mileage charge is not in any paid invoice, add to unpaid charges
                    if (!$mileageChargeInPaidInvoice) {
                        $unpaidMileageCharges[] = [
                            'report' => $report,
                            'charge' => $charge,
                            'extraMiles' => $extraMiles,
                        ];
                    }
                }
            }
        }

        // Fetch payments early so we can check for them when processing invoices
        $payments = \App\Models\DriverPayment::where('booking_id', $booking->id)
            ->where('driver_id', $booking->driver_id)
            ->where('status', 'paid')
            ->orderBy('payment_date', 'asc')
            ->get();

        // Get last unpaid invoice to add mileage charges
        $lastUnpaidInvoice = null;
        if (!empty($unpaidMileageCharges)) {
            $lastUnpaidInvoice = $invoices
                ->filter(function ($inv) {
                    $totalPaid = \App\Models\DriverPayment::where('invoice_id', $inv->id)
                        ->where('status', 'paid')
                        ->sum('total_amount');
                    return in_array($inv->status, ['unpaid', 'sent', 'overdue']) &&
                        ($totalPaid < $inv->total_amount);
                })
                ->sortByDesc('invoice_date')
                ->first();
        }

        foreach ($invoices as $invoice) {
            // OPTIMIZED: Don't refresh - use eager loaded data
            // IMPORTANT: Get ALL penalties (including waived) for invoice total calculation
            // Waived penalties should still be included in invoice total, but their right-off is tracked separately
            $allPenalties = $invoice->penalties;
            
            // Calculate TOTAL penalty amount (ALL penalties, original amounts, including waived)
            // This is used for invoice total calculation
            $allPenaltyTotal = $allPenalties->sum(function ($p) {
                return (float)$p->amount;
            });
            
            // Calculate TOTAL penalty right-off (from all penalties, including waived)
            $allPenaltyRightOff = $allPenalties->sum(function ($p) {
                return (float)($p->right_off_amount ?? 0);
            });
            
            // Active penalties (non-waived) for unpaid calculation only
            $activePenalties = $invoice->penalties->where('is_waived', false);
            $activePenaltyTotal = $activePenalties->sum(function ($p) {
                return (float)$p->amount;
            });
            $activePenaltyRightOff = $activePenalties->sum(function ($p) {
                return (float)($p->right_off_amount ?? 0);
            });
            
            // Build penalty details list with type, original amount, and right-off
            // Include ALL penalties (both active and waived) for display
            $penaltyDetails = [];
            foreach ($allPenalties as $penalty) {
                $penaltyType = $penalty->penalty_type ?? 'manual';
                $penaltyLabel = match($penaltyType) {
                    'mileage' => 'Mileage Penalty',
                    'late_fee' => 'Late Fee Penalty',
                    default => 'Penalty',
                };
                // Also check reason for mileage keyword
                if (stripos($penalty->reason ?? '', 'mileage') !== false || stripos($penalty->reason ?? '', 'extra mile') !== false) {
                    $penaltyLabel = 'Mileage Penalty';
                }
                // Check reason for late fee keyword
                if (stripos($penalty->reason ?? '', 'late fee') !== false || stripos($penalty->reason ?? '', 'overdue') !== false) {
                    $penaltyLabel = 'Late Fee Penalty';
                }
                $penaltyDetails[] = [
                    'type' => $penaltyType,
                    'label' => $penaltyLabel,
                    'amount' => (float)$penalty->amount, // Show ORIGINAL amount
                    'right_off' => (float)($penalty->right_off_amount ?? 0),
                    'effective' => max(0, (float)$penalty->amount - (float)($penalty->right_off_amount ?? 0)),
                    'reason' => $penalty->reason,
                    'is_waived' => (bool)$penalty->is_waived,
                ];
            }
            
            // IMPORTANT: Invoice total = subtotal + tax + ALL penalties (including waived) - discount
            // This is the FULL amount that was originally owed
            $expectedTotal = (float)$invoice->subtotal 
                + (float)($invoice->tax ?? 0) 
                + $allPenaltyTotal 
                - (float)($invoice->discount ?? 0);
            
            // Use the higher of stored total or calculated total (to ensure penalties are included)
            $invoiceTotal = max((float)$invoice->total_amount, $expectedTotal);
            
            // OPTIMIZED: Use pre-fetched payment totals instead of querying
            // This is the ACTUAL CASH received for this invoice (base + fine + challan)
            $cashPaidForInvoice = $cashPaidTotals[$invoice->id] ?? 0;
            
            // OPTIMIZED: Use pre-fetched right-off totals from payments
            // This is the RIGHT-OFF amount applied during payment
            $paymentRightOff = $rightOffTotals[$invoice->id] ?? 0;
            
            // IMPORTANT: Right-off is stored in multiple places but should only be counted ONCE
            // Priority: Use payment right-off as the source of truth
            // If no payment right-off, fall back to penalty right-offs or invoice right-off
            $invoiceLevelRightOff = (float)($invoice->right_off_amount ?? 0);
            
            // Use the MAXIMUM of different right-off sources to avoid double counting
            // Right-off is typically applied via payment, which updates both penalty and invoice records
            $totalRightOff = max($paymentRightOff, $allPenaltyRightOff, $invoiceLevelRightOff);
            
            // Total settled = cash paid + right-off
            $totalSettled = $cashPaidForInvoice + $totalRightOff;

            // Calculate unpaid amount = invoice_total - total_settled
            $unpaidForInvoice = max(0, $invoiceTotal - $totalSettled);
            
            // Calculate unpaid penalty portion (only for active/non-waived penalties)
            $invoiceSubtotal = (float)($invoice->subtotal ?? 0) + (float)($invoice->tax ?? 0) - (float)($invoice->discount ?? 0);
            $unpaidPenalty = 0;
            
            if ($activePenaltyTotal > 0) {
                // If total settled is less than subtotal, entire active penalty is unpaid
                if ($totalSettled <= $invoiceSubtotal) {
                    $unpaidPenalty = max(0, $activePenaltyTotal - $activePenaltyRightOff);
                } else {
                    // Settled amount covers part or all of penalty
                    $settledTowardsPenalty = $totalSettled - $invoiceSubtotal;
                    $remainingPenalty = max(0, $activePenaltyTotal - $activePenaltyRightOff);
                    $unpaidPenalty = max(0, $remainingPenalty - $settledTowardsPenalty);
                }
            }

            // IMPORTANT: Agar koi payment hai is invoice ke liye, to wo invoice row me hi show hogi
            // Alag se payment row create nahi karenge
            // Just show the invoice with remaining balance

            // IMPORTANT: Unpaid/Sent/Overdue invoices deduct from security deposit
            // Agar invoice ki payment nahi ki, to security deposit se minus hoga
            // Paid invoices do NOT deduct from security deposit (they have separate entry)

            // IMPORTANT: Unpaid invoices deduct from security deposit regardless of status label
            // If there is a mathematical unpaid balance, it must be deduced from security deposit
            // IMPORTANT: Deduct from Security Deposit logic
            // We calculate how much of the unpaid amount is covered by the security deposit
            $coveredBySD = 0;
            if ($runningSecurityDeposit > 0 && $unpaidForInvoice > 0) {
                $coveredBySD = min($runningSecurityDeposit, $unpaidForInvoice);
                $runningSecurityDeposit -= $coveredBySD;
            }

            // Only the REMAINING unpaid amount (not covered by SD) is added to the Unpaid Column
            // This prevents "Double Counting" (Reduced SD + High Unpaid)
            $remainingUnpaid = max(0, $unpaidForInvoice - $coveredBySD);
            if ($remainingUnpaid > 0) {
                $runningUnpaidAmount += $remainingUnpaid;
            }

            // IMPORTANT: Balance = Security Deposit (after deducting unpaid invoices)
            // Unpaid amount already security deposit se minus ho chuki hai, to balance sirf security deposit hai
            // Example: Security Deposit £500, Unpaid Invoice £200
            // runningSecurityDeposit = 500 - 200 = 300
            // Balance = 300 (not 300 - 200 = 100)
            $runningBalance = $runningSecurityDeposit;

            // Calculate week for invoice - show which week this invoice is for
            $invoiceWeek = 'N/A';
            $periodDisplay = 'N/A';

            if ($invoice->period_start_date && $invoice->period_end_date) {
                // Use period dates if available
                $invoiceWeek = $invoice->period_start_date->format('d-m-Y') . ' to ' . $invoice->period_end_date->format('d-m-Y');
                $periodDisplay = $invoiceWeek;
            } elseif ($invoice->invoice_date) {
                // Calculate week from invoice date
                $invoiceDate = \Carbon\Carbon::parse($invoice->invoice_date);
                $weekStart = $invoiceDate->copy()->startOfWeek();
                $weekEnd = $invoiceDate->copy()->endOfWeek();
                $invoiceWeek = $weekStart->format('d-m-Y') . ' to ' . $weekEnd->format('d-m-Y');
                $periodDisplay = $invoiceWeek;
            }

            // Period type with week dates
            $periodType = $invoice->period_type ? ucfirst($invoice->period_type) : 'Weekly';

            // Description only shows invoice info
            $description = 'Invoice ' . $invoice->invoice_number;
            $rowCredit = 0;
            $rowDate = $invoice->invoice_date;

            // Cash paid for this invoice (actual cash received, not including right-off)
            // This is what should be shown in the "Paid" column
            // FIXED: If invoice is fully settled (unpaid = 0), calculate: paid = total - right_off
            // This ensures correct display even if cashPaidForInvoice has issues
            // Use floating point comparison with small tolerance
            $isFullyPaid = abs($unpaidForInvoice) < 0.01;
            $displayPaidAmount = $isFullyPaid 
                ? max(0, $invoiceTotal - $totalRightOff) 
                : $cashPaidForInvoice;
            
            $rows[] = [
                'date' => $rowDate,
                'description' => $description,
                'category' => 'Weekly Rent',
                'car_info' => $booking->car ? $booking->car->make_model . ' - ' . $booking->car->registration_number : 'N/A',
                'period' => $periodType,
                'period_dates' => $periodDisplay,
                'amount' => $invoiceTotal,
                'debit' => $invoiceTotal,
                'credit' => $rowCredit,
                'security_deposit' => $runningSecurityDeposit,
                'paid_amount' => $runningPaidAmount,
                'unpaid_amount' => $runningUnpaidAmount,
                'balance' => $runningBalance,
                'invoice_status' => $invoice->status,
                'penalty' => $allPenaltyTotal,
                'penalty_details' => $penaltyDetails,
                'unpaid_penalty' => $unpaidPenalty,
                'unpaid_for_invoice' => $unpaidForInvoice,
                'cash_paid_for_invoice' => $cashPaidForInvoice,
                'display_paid_for_invoice' => $displayPaidAmount,
                'right_off_for_invoice' => $totalRightOff,
                'total_settled_for_invoice' => $totalSettled,
                'invoice_subtotal' => (float)$invoice->subtotal,
                'invoice_total' => $invoiceTotal,
            ];
        }

        // 3. Payment Entries
        // NOTE: Payments tied to invoices are already shown in invoice rows above
        // Only show separate payment rows for payments NOT tied to invoices
        // (payments collection already fetched above)

        foreach ($payments as $payment) {
            // Show all payments as separate rows, even if they are linked to an invoice
            // Use actual cash paid (base + fine + challan), NOT total_amount which subtracts right_off
            $paymentCashAmount = (float)($payment->base_amount ?? 0) 
                + (float)($payment->fine_amount ?? 0) 
                + (float)($payment->challan_amount ?? 0);
            $runningPaidAmount += $paymentCashAmount;

            // IMPORTANT: Security Deposit should NOT increase by payment amount
            // Payment goes towards invoice, NOT to security deposit pool
            // Start with original security deposit
            $runningSecurityDeposit = $originalSecurityDeposit;

            // Recalculate unpaid amount after this payment
            $runningUnpaidAmount = 0;

            // OPTIMIZED: Calculate unpaid for ALL invoices using pre-fetched data
            // Unpaid amount (regardless of invoice status) should be deducted from Security Deposit
            // IMPORTANT: Right-off amounts are treated as "settled" and do NOT count as unpaid
            foreach ($invoices as $inv) {
                // Get ALL penalties (including waived) for invoice total calculation
                $allPenaltiesForInv = $inv->penalties;
                
                // Calculate ALL penalty total (including waived)
                $allPenaltyForInv = $allPenaltiesForInv->sum(function ($p) {
                    return (float)$p->amount;
                });
                
                // Calculate ALL penalty right-off
                $allPenaltyRightOffForInv = $allPenaltiesForInv->sum(function ($p) {
                    return (float)($p->right_off_amount ?? 0);
                });
                
                // Invoice total = subtotal + tax + ALL penalties (including waived) - discount
                $invTotal = max((float)$inv->total_amount, 
                    (float)$inv->subtotal + (float)($inv->tax ?? 0) + $allPenaltyForInv - (float)($inv->discount ?? 0));
                
                // OPTIMIZED: Use pre-fetched cash paid totals (base + fine + challan)
                $cashPaidForInv = $cashPaidTotals[$inv->id] ?? 0;
                
                // OPTIMIZED: Use pre-fetched right-off totals from payments
                $paymentRightOffForInv = $rightOffTotals[$inv->id] ?? 0;
                $invLevelRightOff = (float)($inv->right_off_amount ?? 0);
                
                // Total right-off = max of penalty right-offs or payment right-offs (avoid double counting)
                $totalRightOffForInv = max($allPenaltyRightOffForInv, $paymentRightOffForInv, $invLevelRightOff);
                
                // Total settled = cash paid + right-offs
                $totalSettledForInv = $cashPaidForInv + $totalRightOffForInv;
                
                $unpaidForInv = max(0, $invTotal - $totalSettledForInv);

                // ANY unpaid amount deducts from security deposit (regardless of invoice status label)
                // But right-off amounts are NOT counted as unpaid
                $coveredBySD = 0;
                if ($runningSecurityDeposit > 0 && $unpaidForInv > 0) {
                    $coveredBySD = min($runningSecurityDeposit, $unpaidForInv);
                    $runningSecurityDeposit -= $coveredBySD;
                }

                // Remaining unpaid (not covered by SD) goes to Unpaid column
                $remainingUnpaid = max(0, $unpaidForInv - $coveredBySD);
                if ($remainingUnpaid > 0) {
                    $runningUnpaidAmount += $remainingUnpaid;
                }
            }

            // IMPORTANT: Balance = Security Deposit after deducting unpaid amounts
            // Example: SD £500, Unpaid Penalty £30 -> Balance = £470
            $runningBalance = $runningSecurityDeposit;

            // Calculate week for payment - show which week this payment is for
            $paymentWeek = 'N/A';
            $periodDisplay = 'N/A';

            // Try to get week from associated invoice first
            if ($payment->invoice_id) {
                $paymentInvoice = \App\Models\DriverInvoice::find($payment->invoice_id);
                if ($paymentInvoice) {
                    if ($paymentInvoice->period_start_date && $paymentInvoice->period_end_date) {
                        // Use invoice period dates
                        $paymentWeek = $paymentInvoice->period_start_date->format('d-m-Y') . ' to ' . $paymentInvoice->period_end_date->format('d-m-Y');
                        $periodDisplay = $paymentWeek;
                    } elseif ($paymentInvoice->invoice_date) {
                        // Calculate week from invoice date
                        $invoiceDate = \Carbon\Carbon::parse($paymentInvoice->invoice_date);
                        $weekStart = $invoiceDate->copy()->startOfWeek();
                        $weekEnd = $invoiceDate->copy()->endOfWeek();
                        $paymentWeek = $weekStart->format('d-m-Y') . ' to ' . $weekEnd->format('d-m-Y');
                        $periodDisplay = $paymentWeek;
                    }
                }
            }

            // If no invoice, calculate week from payment date
            if ($periodDisplay === 'N/A' && $payment->payment_date) {
                $paymentDate = \Carbon\Carbon::parse($payment->payment_date);
                $weekStart = $paymentDate->copy()->startOfWeek();
                $weekEnd = $paymentDate->copy()->endOfWeek();
                $paymentWeek = $weekStart->format('d-m-Y') . ' to ' . $weekEnd->format('d-m-Y');
                $periodDisplay = $paymentWeek;
            }

            // Calculate ACTUAL cash paid (base + fine + challan, NOT total_amount which subtracts right_off)
            $actualCashPaid = (float)($payment->base_amount ?? 0) 
                + (float)($payment->fine_amount ?? 0) 
                + (float)($payment->challan_amount ?? 0);
            
            // Right-off amount
            $paymentRightOff = (float)($payment->right_off_amount ?? 0);
            
            $rows[] = [
                'date' => $payment->payment_date,
                'description' => 'Payment ' . $payment->payment_number,
                'category' => 'Payment',
                'car_info' => $booking->car ? $booking->car->make_model . ' - ' . $booking->car->registration_number : 'N/A',
                'period' => 'Payment',
                'period_dates' => $periodDisplay,
                'amount' => $actualCashPaid,  // Show actual cash paid (£150), NOT total_amount (£100)
                'debit' => 0,
                'credit' => $actualCashPaid,
                'base_amount' => $payment->base_amount,
                'cash_paid' => $actualCashPaid,
                'penalty_amount' => $payment->penalty_amount ?? 0,
                'right_off_amount' => $paymentRightOff,
                'right_off_reason' => $payment->right_off_reason ?? null,
                'total_applied' => $actualCashPaid + $paymentRightOff,  // Total applied to invoice (£200)
                'security_deposit' => $runningSecurityDeposit,
                'paid_amount' => $runningPaidAmount,
                'unpaid_amount' => $runningUnpaidAmount,
                'balance' => $runningBalance,
                'invoice_number' => $payment->invoice_id ? (\App\Models\DriverInvoice::find($payment->invoice_id)?->invoice_number ?? 'N/A') : 'N/A',
            ];
        }

        // 4. Repair Entries
        if ($booking->car) {
            $repairs = $booking->car->expenses()
                ->where('expense_type', 'repair')
                ->where('expense_date', '>=', $booking->start_date)
                ->when($booking->end_date, function ($q) use ($booking) {
                    return $q->where('expense_date', '<=', $booking->end_date);
                })
                ->orderBy('expense_date', 'asc')
                ->get();

            foreach ($repairs as $repair) {
                // Repair amount security deposit se deduct hoga (if unpaid)
                // Balance = Security Deposit - Unpaid Amount
                // Repair unpaid hai, to security deposit se deduct hoga
                $runningSecurityDeposit = max(0, $runningSecurityDeposit - $repair->amount);
                $runningBalance = $runningSecurityDeposit - $runningUnpaidAmount;

                $rows[] = [
                    'date' => $repair->expense_date,
                    'description' => $repair->description ?? 'Repair/Maintenance',
                    'category' => 'Repairs & Maintenance',
                    'car_info' => $booking->car->make_model . ' - ' . $booking->car->registration_number,
                    'period' => 'N/A',
                    'period_dates' => 'N/A',
                    'amount' => $repair->amount,
                    'debit' => $repair->amount,
                    'credit' => 0,
                    'security_deposit' => $runningSecurityDeposit,
                    'paid_amount' => $runningPaidAmount,
                    'unpaid_amount' => $runningUnpaidAmount,
                    'balance' => $runningBalance,
                ];
            }
        }

        // 5. Extra Mileage Entries
        // IMPORTANT: Sirf un mileage charges ko show karo jo kisi invoice me nahi hain
        // Jo mileage charges invoice me add ho chuki hain, wo yahan show nahi hongi
        // IMPORTANT: Har week ki sirf ek mileage report process hogi (duplicate check)
        $mileageReportsForDisplay = $booking->mileageReports()
            ->orderBy('week_start_date', 'asc')
            ->orderBy('id', 'asc')
            ->get()
            ->unique(function ($report) {
                return $report->week_start_date->format('Y-W'); // Year-Week format
            });

        if ($booking->weekly_mileage_limit && $booking->weekly_mileage_limit > 0) {
            foreach ($mileageReportsForDisplay as $report) {
                // IMPORTANT: Mileage is stored in miles, penalty is calculated per mile
                // Example: Weekly limit 800 miles, driver drove 1200 miles = 400 extra miles
                // Penalty: 400 miles × £0.25 = £100
                $extraMiles = max(0, $report->weekly_mileage - $booking->weekly_mileage_limit);
                if ($extraMiles > 0) {
                    $charge = $extraMiles * 0.25; // £0.25 per mile

                    // Check if this mileage charge is already in any invoice
                    // IMPORTANT: Har week ki sirf ek mileage report process hogi
                    $mileageChargeInInvoice = false;
                    foreach ($invoices as $inv) {
                        // Check if invoice has this mileage charge in penalty records
                        $invoicePenalties = $inv->penalties()->get();
                        foreach ($invoicePenalties as $penalty) {
                            $reason = $penalty->reason ?? '';
                            // Check if penalty reason contains "Extra Mileage" and matches the week
                            if (stripos($reason, 'Extra Mileage') !== false) {
                                // Check if week dates match
                                $weekStartStr = $report->week_start_date->format('d M');
                                $weekEndStr = $report->week_end_date->format('d M');
                                if (stripos($reason, $weekStartStr) !== false && stripos($reason, $weekEndStr) !== false) {
                                    $mileageChargeInInvoice = true;
                                    break 2;
                                }
                            }
                        }
                    }

                    // Sirf un mileage charges ko show karo jo invoice me nahi hain
                    if (!$mileageChargeInInvoice) {
                        // Extra mileage charge security deposit se deduct hoga (if unpaid)
                        // Balance = Security Deposit - Unpaid Amount
                        $runningSecurityDeposit = max(0, $runningSecurityDeposit - $charge);
                        $runningBalance = $runningSecurityDeposit - $runningUnpaidAmount;

                        // Mileage is in miles, calculate extra miles
                        $extraMilesForDisplay = max(0, $report->weekly_mileage - $booking->weekly_mileage_limit);

                        $rows[] = [
                            'date' => $report->week_end_date,
                            'description' => 'Excess Mileage (' . number_format($extraMilesForDisplay, 0) . ' miles × £0.25)',
                            'category' => 'Extra Mileage',
                            'car_info' => $booking->car ? $booking->car->make_model . ' - ' . $booking->car->registration_number : 'N/A',
                            'period' => 'Weekly',
                            'period_dates' => $report->week_start_date->format('d-m-Y') . ' to ' . $report->week_end_date->format('d-m-Y'),
                            'amount' => $charge,
                            'debit' => $charge,
                            'credit' => 0,
                            'security_deposit' => $runningSecurityDeposit,
                            'paid_amount' => $runningPaidAmount,
                            'unpaid_amount' => $runningUnpaidAmount,
                            'balance' => $runningBalance,
                        ];
                    }
                }
            }
        }

        return $rows;
    }
}
