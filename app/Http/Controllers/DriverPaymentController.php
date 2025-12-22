<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverPayment;
use App\Models\DriverInvoice;
use App\Models\Booking;
use Illuminate\Http\Request;

class DriverPaymentController extends Controller
{
    /**
     * Get invoice details with penalty calculation via AJAX
     * Returns full invoice details including penalties for receipt form auto-fill
     */
    public function getInvoiceDetails(Request $request, string $driverId)
    {
        // If get_all flag is set, return all unpaid invoices for dropdown
        if ($request->get('get_all')) {
            $invoices = DriverInvoice::where('driver_id', $driverId)
                ->where('status', '!=', 'paid')
                ->orderBy('invoice_date', 'desc')
                ->get();
            
            $result = [];
            foreach ($invoices as $inv) {
                $paidAmount = DriverPayment::where('invoice_id', $inv->id)
                    ->where('status', 'paid')
                    ->sum('total_amount') ?? 0;
                $remaining = max(0, (float)$inv->total_amount - (float)$paidAmount);
                
                if ($remaining > 0) {
                    $result[] = [
                        'id' => $inv->id,
                        'number' => $inv->invoice_number,
                        'total' => (float)$inv->total_amount,
                        'paid' => (float)$paidAmount,
                        'remaining' => $remaining,
                        'due_date' => $inv->due_date ? $inv->due_date->format('Y-m-d') : null,
                    ];
                }
            }
            
            return response()->json(['invoices' => $result]);
        }
        
        $invoiceId = $request->get('invoice_id');

        if (!$invoiceId) {
            return response()->json(['error' => 'Invoice ID required'], 400);
        }

        $invoice = DriverInvoice::where('id', $invoiceId)
            ->where('driver_id', $driverId)
            ->with(['penalties'])
            ->first();

        if (!$invoice) {
            return response()->json(['error' => 'Invoice not found'], 404);
        }

        // Calculate total penalties (including active penalties)
        $activePenalties = $invoice->penalties->where('is_waived', false);
        $activePenaltyTotal = $activePenalties->sum(function ($p) {
            return max(0, (float)$p->amount - (float)($p->right_off_amount ?? 0));
        });

        // Get paid amount for this invoice (cash paid + right off = total applied)
        $cashPaid = DriverPayment::where('invoice_id', $invoiceId)
            ->where('status', 'paid')
            ->selectRaw('SUM(COALESCE(base_amount, 0) + COALESCE(fine_amount, 0) + COALESCE(challan_amount, 0)) as total_cash')
            ->value('total_cash') ?? 0;
            
        $rightOffApplied = DriverPayment::where('invoice_id', $invoiceId)
            ->sum('right_off_amount') ?? 0;
            
        // Total applied = cash + right_off
        $totalApplied = (float)$cashPaid + (float)$rightOffApplied;

        // Calculate effective invoice total (including active penalties)
        $invoiceTotal = (float)$invoice->subtotal + (float)($invoice->tax ?? 0) + $activePenaltyTotal - (float)($invoice->discount ?? 0);
        $invoiceTotal = max($invoiceTotal, (float)$invoice->total_amount);

        // Remaining amount = total - applied
        $remainingAmount = max(0, $invoiceTotal - $totalApplied);

        $dueDateFormatted = $invoice->due_date instanceof \Carbon\Carbon
            ? $invoice->due_date->format('Y-m-d')
            : (\Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d'));

        return response()->json([
            'invoice_id' => $invoice->id,
            'invoice_number' => $invoice->invoice_number,
            'invoice_total' => round($invoiceTotal, 2),
            'paid_amount' => round((float)$cashPaid, 2),
            'right_off_amount' => round((float)$rightOffApplied, 2),
            'remaining_amount' => round($remainingAmount, 2),
            'due_date' => $dueDateFormatted,
            'subtotal' => round((float) $invoice->subtotal, 2),
            'tax' => round((float) ($invoice->tax ?? 0), 2),
            'penalty_amount' => round($activePenaltyTotal, 2),
            'is_overdue' => $invoice->due_date && now()->greaterThan($invoice->due_date),
        ]);
    }

    /**
     * Calculate late fee based on due date
     * Called when due date is entered in receipt form
     */
    public function calculateLateFee(Request $request)
    {
        $dueDateString = $request->get('due_date');

        if (!$dueDateString) {
            return response()->json(['error' => 'Due date required'], 400);
        }

        $dueDate = \Carbon\Carbon::parse($dueDateString)->startOfDay();
        $today = now()->startOfDay();

        // Calculate days overdue (negative if in future)
        $daysOverdue = 0;
        $lateFee = 0;

        if ($today->greaterThan($dueDate)) {
            // Due date is in the past
            $daysOverdue = $dueDate->diffInDays($today);
            $lateFee = $daysOverdue * 15; // £15 per day
        }

        return response()->json([
            'days_overdue' => $daysOverdue,
            'late_fee' => round($lateFee, 2),
            'is_overdue' => $today->greaterThan($dueDate),
        ]);
    }

    /**
     * Display a listing of payments for a driver.
     * OPTIMIZED: Added pagination for large datasets.
     */
    public function index(string $driverId)
    {
        $driver = Driver::with(['activeBooking'])->findOrFail($driverId);

        // OPTIMIZED: Use pagination instead of get() to limit memory usage
        $payments = DriverPayment::where('driver_id', $driverId)
            ->with(['booking', 'invoice'])
            ->orderBy('payment_date', 'desc')
            ->paginate(50); // Paginate with 50 items per page

        return view('admin.drivers.payments.index', compact('driver', 'payments'));
    }

    /**
     * Show the form for creating a new payment.
     * OPTIMIZED: Pre-fetch payment totals to avoid N+1 queries.
     */
    public function create(string $driverId)
    {
        $driver = Driver::with(['activeBooking', 'invoices'])->findOrFail($driverId);
        $activeBooking = $driver->activeBooking;
        
        // Get unpaid invoices with eager loading
        $invoices = DriverInvoice::where('driver_id', $driverId)
            ->where('status', '!=', 'paid')
            ->with(['booking.mileageReports'])
            ->get();
        
        // OPTIMIZED: Pre-fetch all payment totals in a single query
        $invoiceIds = $invoices->pluck('id')->toArray();
        $paymentTotals = [];
        if (!empty($invoiceIds)) {
            $paymentTotals = DriverPayment::whereIn('invoice_id', $invoiceIds)
                ->where('status', 'paid')
                ->selectRaw('invoice_id, SUM(total_amount) as total_paid')
                ->groupBy('invoice_id')
                ->pluck('total_paid', 'invoice_id')
                ->toArray();
        }
        
        // Process invoices with pre-fetched data
        $pendingInvoices = $invoices->map(function ($invoice) use ($paymentTotals) {
                // OPTIMIZED: Use pre-fetched payment totals
                $paidAmount = $paymentTotals[$invoice->id] ?? 0;
                $invoice->paid_amount = $paidAmount;
                $invoice->remaining_amount = max(0, $invoice->total_amount - $paidAmount);

                // Calculate extra mileage charges for this invoice's booking
                $extraMileageCharges = 0;
                if ($invoice->booking && $invoice->booking->weekly_mileage_limit && $invoice->booking->weekly_mileage_limit > 0) {
                    $mileageReports = $invoice->booking->mileageReports ?? collect();
                    foreach ($mileageReports as $report) {
                        $extraMiles = max(0, $report->weekly_mileage - $invoice->booking->weekly_mileage_limit);
                        if ($extraMiles > 0) {
                            $extraMileageCharges += $extraMiles * 0.25; // £0.25 per mile
                        }
                    }
                }
                $invoice->extra_mileage_charges = $extraMileageCharges;

                return $invoice;
            })
            ->filter(function ($invoice) {
                return $invoice->remaining_amount > 0; // Only show invoices with remaining balance
            })
            ->values(); // Re-index the collection

        return view('admin.drivers.payments.create', compact('driver', 'activeBooking', 'pendingInvoices'));
    }

    /**
     * Store a newly created payment.
     */
    public function store(Request $request, string $driverId)
    {
        $driver = Driver::findOrFail($driverId);

        $validated = $request->validate([
            'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'invoice_id' => ['nullable', 'integer', 'exists:driver_invoices,id'],
            'payment_type' => ['required', 'string', 'in:weekly,monthly'],
            'payment_date' => ['required', 'date'],
            'due_date' => ['required', 'date'],
            'base_amount' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'penalty_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'fine_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'challan_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'right_off_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'status' => ['required', 'string', 'in:pending,paid,overdue,right_off'],
            'penalty_reason' => ['nullable', 'string', 'max:500'],
            'right_off_reason' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'booking_id.exists' => 'Selected booking does not exist.',
            'invoice_id.exists' => 'Selected invoice does not exist.',
            'base_amount.required' => 'Base amount is required.',
            'base_amount.regex' => 'Base amount can have maximum 2 decimal places.',
            'base_amount.max' => 'Base amount cannot exceed 999,999.99.',
            'penalty_amount.regex' => 'Penalty amount can have maximum 2 decimal places.',
            'penalty_amount.max' => 'Penalty amount cannot exceed 999,999.99.',
            'fine_amount.regex' => 'Fine amount can have maximum 2 decimal places.',
            'fine_amount.max' => 'Fine amount cannot exceed 999,999.99.',
            'challan_amount.regex' => 'Challan amount can have maximum 2 decimal places.',
            'challan_amount.max' => 'Challan amount cannot exceed 999,999.99.',
            'right_off_amount.regex' => 'Right off amount can have maximum 2 decimal places.',
            'right_off_amount.max' => 'Right off amount cannot exceed 999,999.99.',
        ]);

        // Auto-calculate penalty if invoice is selected and payment date is after due date
        $autoPenaltyAmount = 0;
        $autoPenaltyDays = 0;

        if ($validated['invoice_id']) {
            $invoice = DriverInvoice::find($validated['invoice_id']);
            if ($invoice && $invoice->due_date) {
                $paymentDate = \Carbon\Carbon::parse($validated['payment_date'])->startOfDay();
                $dueDate = \Carbon\Carbon::parse($invoice->due_date)->startOfDay();

                if ($paymentDate->greaterThan($dueDate)) {
                    // Calculate late fee: £15 per day overdue
                    $autoPenaltyDays = $dueDate->diffInDays($paymentDate);
                    $autoPenaltyAmount = $autoPenaltyDays * 15;
                }
            }
        }

        // Manual penalty from user input
        $manualPenaltyAmount = floatval($validated['penalty_amount'] ?? 0);
        // Final penalty stored on payment is manual only (auto is stored on invoice)
        $finalPenaltyAmount = $manualPenaltyAmount;

        // Debug log
        \Log::info('Payment Penalty Calculation', [
            'auto_penalty' => $autoPenaltyAmount,
            'manual_penalty' => $manualPenaltyAmount,
            'final_penalty' => $finalPenaltyAmount,
            'penalty_amount_input' => $validated['penalty_amount'] ?? null,
        ]);

        // If a cash amount is entered in base_amount, treat this as paid now.
        // The user expectation: entering an amount and saving means the driver paid that cash now.
        if (!empty($validated['base_amount']) && floatval($validated['base_amount']) > 0) {
            $validated['status'] = 'paid';
        }

        // Calculate total amount (amount actually paid now).
        // NOTE: Penalty is stored separately in 'penalty_amount' and applied to invoice totals,
        // but should NOT be counted as part of the cash amount the driver paid now unless
        // the user explicitly includes it in the paid amount. This keeps ledger/payment tracking
        // consistent with the user's expectation (e.g. driver pays £100 now, penalty £60 is added
        // to invoice as outstanding but not counted as paid).
        $totalAmount = $validated['base_amount']
            + ($validated['fine_amount'] ?? 0)
            + ($validated['challan_amount'] ?? 0)
            - ($validated['right_off_amount'] ?? 0);

        $totalAmount = max(0, $totalAmount); // Ensure total is not negative

        // Check if payment is overdue (only applies when still pending)
        if (($validated['status'] ?? null) === 'pending' && now()->greaterThan($validated['due_date'])) {
            $validated['status'] = 'overdue';
        }

        // Create payment
        $payment = DriverPayment::create([
            'driver_id' => $driverId,
            'booking_id' => $validated['booking_id'] ?? $driver->activeBooking?->id,
            'invoice_id' => $validated['invoice_id'] ?? null,
            'payment_number' => DriverPayment::generatePaymentNumber(),
            'payment_type' => $validated['payment_type'],
            'payment_date' => $validated['payment_date'],
            'due_date' => $validated['due_date'],
            'base_amount' => $validated['base_amount'],
            'penalty_amount' => $finalPenaltyAmount,
            'penalty_reason' => $this->buildPenaltyReason($manualPenaltyAmount, $validated['penalty_reason'] ?? null),
            'fine_amount' => $validated['fine_amount'] ?? 0,
            'challan_amount' => $validated['challan_amount'] ?? 0,
            'challan_details' => $validated['challan_details'] ?? null,
            'right_off_amount' => $validated['right_off_amount'] ?? 0,
            'right_off_reason' => $validated['right_off_reason'] ?? null,
            'total_amount' => $totalAmount,
            'unpaid_balance' => 0,  // Will be calculated after invoice check
            'is_partial_payment' => false,  // Will be set if balance remains
            'status' => $validated['status'],
            'paid_date' => $validated['status'] === 'paid' ? now() : null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Auto-deduct from invoice and update status
        if ($payment->invoice_id) {
            $invoice = \App\Models\DriverInvoice::find($payment->invoice_id);
            if ($invoice) {
                // Ensure payment is linked to the invoice booking so ledger sync can run
                if (empty($payment->booking_id) && !empty($invoice->booking_id)) {
                    $payment->booking_id = $invoice->booking_id;
                    $payment->save();
                }

                    // Add auto late fee penalty to invoice if payment is overdue
                    // Create InvoicePenalty record for late fee so it shows properly in ledger
                    if ($autoPenaltyAmount > 0) {
                        $paymentDate = \Carbon\Carbon::parse($validated['payment_date'])->startOfDay();
                        
                        // Check if late fee penalty already exists for this invoice
                        $existingLateFee = \App\Models\InvoicePenalty::where('invoice_id', $invoice->id)
                            ->where('reason', 'LIKE', 'Late Fee:%')
                            ->first();
                        
                        if ($existingLateFee) {
                            // Update existing late fee to new amount (recalculated based on payment date)
                            $existingLateFee->update([
                                'amount' => $autoPenaltyAmount,
                                'reason' => "Late Fee: {$autoPenaltyDays} days overdue @ £15/day"
                            ]);
                        } else {
                            // Create new late fee penalty record
                            \App\Models\InvoicePenalty::create([
                                'invoice_id' => $invoice->id,
                                'amount' => $autoPenaltyAmount,
                                'reason' => "Late Fee: {$autoPenaltyDays} days overdue @ £15/day",
                                'is_waived' => false,
                            ]);
                        }
                        
                        $invoice->penalty_calculated_until = $paymentDate;
                    }
                    
                    // Apply right-off to invoice penalties if right_off_amount is provided
                    // This ensures the penalty is marked as written off and won't be charged again
                    $rightOffAmount = floatval($validated['right_off_amount'] ?? 0);
                    if ($rightOffAmount > 0) {
                        // Get all active (non-waived) penalties for this invoice
                        $activePenalties = \App\Models\InvoicePenalty::where('invoice_id', $invoice->id)
                            ->where('is_waived', false)
                            ->orderBy('created_at', 'desc') // Start with most recent (usually late fee)
                            ->get();
                        
                        $remainingRightOff = $rightOffAmount;
                        
                        foreach ($activePenalties as $penalty) {
                            if ($remainingRightOff <= 0) break;
                            
                            $penaltyEffective = (float)$penalty->amount - (float)($penalty->right_off_amount ?? 0);
                            
                            if ($penaltyEffective > 0) {
                                $applyRightOff = min($remainingRightOff, $penaltyEffective);
                                $newRightOffTotal = (float)($penalty->right_off_amount ?? 0) + $applyRightOff;
                                
                                // If right-off covers the entire penalty, mark as waived
                                if ($newRightOffTotal >= (float)$penalty->amount) {
                                    $penalty->update([
                                        'right_off_amount' => $penalty->amount,
                                        'right_off_reason' => $validated['right_off_reason'] ?? 'Written off via payment',
                                        'is_waived' => true,
                                        'waived_at' => now(),
                                    ]);
                                } else {
                                    // Partial right-off
                                    $penalty->update([
                                        'right_off_amount' => $newRightOffTotal,
                                        'right_off_reason' => $validated['right_off_reason'] ?? 'Partial write-off via payment',
                                    ]);
                                }
                                
                                $remainingRightOff -= $applyRightOff;
                            }
                        }
                        
                        // Also update invoice's right_off_amount for tracking
                        $invoice->right_off_amount = ($invoice->right_off_amount ?? 0) + $rightOffAmount;
                        $invoice->right_off_reason = $validated['right_off_reason'] ?? 'Written off via payment';
                    }

                // Recalculate invoice total using active penalties from invoice_penalties table
                $invoice->recalculateTotal();
                
                // Refresh invoice to get updated total_amount after recalculation
                $invoice->refresh();

                // Calculate total paid amount for this invoice
                $totalPaidForInvoice = DriverPayment::where('invoice_id', $invoice->id)
                    ->where('status', 'paid')
                    ->sum('total_amount');

                // NEW: Calculate unpaid balance with late fee (now includes penalty in total)
                $unpaidBalance = max(0, (float) $invoice->total_amount - (float) $totalPaidForInvoice);
                $isPartialPayment = $unpaidBalance > 0 && $payment->status === 'paid';

                // Update payment with unpaid balance and partial payment flag
                $payment->update([
                    'unpaid_balance' => $unpaidBalance,
                    'is_partial_payment' => $isPartialPayment,
                ]);

                // Check if invoice is fully paid - automatically mark as paid
                // IMPORTANT: Jab invoice paid ho jayegi, to uske saare mileage penalties bhi automatically paid mark ho jayengi
                // Mileage penalty ka status invoice ke status se determine hota hai
                if ($totalPaidForInvoice >= $invoice->total_amount) {
                    $invoice->update([
                        'status' => 'paid',
                        'paid_date' => $invoice->paid_date ?? now(),
                    ]);

                    // IMPORTANT: Invoice paid hone par mileage penalties bhi automatically paid mark ho jayengi
                    // Mileage penalties invoice ke sath linked hain, to invoice paid = mileage penalties paid
                } else {
                    // Partially paid - keep status as is (overdue remains overdue until fully paid)
                    // Don't change overdue to sent automatically
                }
            }
        } else {
            // If no invoice selected, try to auto-apply to oldest unpaid invoice
            $unpaidInvoice = DriverInvoice::where('driver_id', $driverId)
                ->where('status', '!=', 'paid')
                ->orderBy('invoice_date', 'asc')
                ->first();

            if ($unpaidInvoice) {
                $payment->update(['invoice_id' => $unpaidInvoice->id]);

                $totalPaidForInvoice = DriverPayment::where('invoice_id', $unpaidInvoice->id)
                    ->where('status', 'paid')
                    ->sum('total_amount');

                // NEW: Calculate unpaid balance and set partial payment flag
                $unpaidBalance = max(0, (float) $unpaidInvoice->total_amount - (float) $totalPaidForInvoice);
                $isPartialPayment = $unpaidBalance > 0 && $payment->status === 'paid';
                $payment->update([
                    'unpaid_balance' => $unpaidBalance,
                    'is_partial_payment' => $isPartialPayment,
                ]);

                if ($totalPaidForInvoice >= $unpaidInvoice->total_amount) {
                    $unpaidInvoice->update([
                        'status' => 'paid',
                        'paid_date' => now(),
                    ]);
                }
            }
        }

        // Update invoice statuses (quick operation, no ledger sync)
        // Ledger sync is skipped to prevent timeouts - can be done manually from ledger page
        try {
            $this->updateInvoiceStatuses($driverId);
        } catch (\Exception $e) {
            \Log::warning('Invoice status update failed: ' . $e->getMessage());
        }

        // Log activity
        \App\Models\ActivityLog::log('created', "Created payment {$payment->payment_number} for driver: {$driver->name}", $payment);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.payments.index' : ($user->isManager() ? 'manager.drivers.payments.index' : 'employee.drivers.payments.index');

        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Payment created successfully!');
    }

    /**
     * Update payment status via AJAX (used by status dropdowns)
     */
    public function updateStatus(Request $request, string $driverId, string $id)
    {
        $payment = DriverPayment::where('driver_id', $driverId)->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,paid,overdue,right_off'],
            'status_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $payment->status = $validated['status'];
        if (isset($validated['status_reason'])) {
            $payment->right_off_reason = $validated['status_reason'];
        }
        if ($validated['status'] === 'paid') {
            $payment->paid_date = $payment->paid_date ?? now();
        }

        $payment->save();

        \App\Models\ActivityLog::log('updated', "Updated payment status: {$payment->payment_number}", $payment);

        return response()->json([
            'success' => true,
            'message' => 'Payment status updated.',
            'status' => $payment->status,
            'status_reason' => $payment->right_off_reason ?? null,
        ]);
    }

    /**
     * Display the specified payment.
     */
    public function show(string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $payment = DriverPayment::where('driver_id', $driverId)
            ->with(['booking', 'invoice', 'driver'])
            ->findOrFail($id);

        return view('admin.drivers.payments.show', compact('driver', 'payment'));
    }

    /**
     * Show the form for editing the specified payment.
     * OPTIMIZED: Pre-fetch payment totals to avoid N+1 queries.
     */
    public function edit(string $driverId, string $id)
    {
        $driver = Driver::with(['activeBooking', 'invoices'])->findOrFail($driverId);
        $payment = DriverPayment::where('driver_id', $driverId)->findOrFail($id);

        // Get unpaid invoices with eager loading
        $invoices = DriverInvoice::where('driver_id', $driverId)
            ->where('status', '!=', 'paid')
            ->with(['booking.mileageReports'])
            ->get();
        
        // OPTIMIZED: Pre-fetch all payment totals in a single query
        $invoiceIds = $invoices->pluck('id')->toArray();
        $paymentTotals = [];
        if (!empty($invoiceIds)) {
            $paymentTotals = DriverPayment::whereIn('invoice_id', $invoiceIds)
                ->where('status', 'paid')
                ->selectRaw('invoice_id, SUM(total_amount) as total_paid')
                ->groupBy('invoice_id')
                ->pluck('total_paid', 'invoice_id')
                ->toArray();
        }

        // Process invoices with pre-fetched data
        $pendingInvoices = $invoices->map(function ($invoice) use ($paymentTotals) {
                // OPTIMIZED: Use pre-fetched payment totals
                $paidAmount = $paymentTotals[$invoice->id] ?? 0;
                $invoice->paid_amount = $paidAmount;
                $invoice->remaining_amount = max(0, $invoice->total_amount - $paidAmount);

                // Calculate extra mileage charges for this invoice's booking
                $extraMileageCharges = 0;
                if ($invoice->booking && $invoice->booking->weekly_mileage_limit && $invoice->booking->weekly_mileage_limit > 0) {
                    $mileageReports = $invoice->booking->mileageReports ?? collect();
                    foreach ($mileageReports as $report) {
                        $extraMiles = max(0, $report->weekly_mileage - $invoice->booking->weekly_mileage_limit);
                        if ($extraMiles > 0) {
                            $extraMileageCharges += $extraMiles * 0.25; // £0.25 per mile
                        }
                    }
                }
                $invoice->extra_mileage_charges = $extraMileageCharges;

                return $invoice;
            })
            ->filter(function ($invoice) {
                return $invoice->remaining_amount > 0; // Only show invoices with remaining balance
            })
            ->values();

        return view('admin.drivers.payments.edit', compact('driver', 'payment', 'pendingInvoices'));
    }

    /**
     * Update the specified payment.
     */
    public function update(Request $request, string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $payment = DriverPayment::where('driver_id', $driverId)->findOrFail($id);
        $oldStatus = $payment->status;

        $validated = $request->validate([
            'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'invoice_id' => ['nullable', 'integer', 'exists:driver_invoices,id'],
            'payment_type' => ['required', 'string', 'in:weekly,monthly'],
            'payment_date' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:payment_date'],
            'base_amount' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'penalty_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'penalty_reason' => ['nullable', 'string', 'max:500'],
            'fine_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'challan_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'challan_details' => ['nullable', 'string', 'max:1000'],
            'right_off_amount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'right_off_reason' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'string', 'in:pending,paid,overdue,right_off'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'booking_id.exists' => 'Selected booking does not exist.',
            'invoice_id.exists' => 'Selected invoice does not exist.',
            'base_amount.regex' => 'Base amount can have maximum 2 decimal places.',
            'base_amount.max' => 'Base amount cannot exceed 999,999.99.',
            'penalty_amount.regex' => 'Penalty amount can have maximum 2 decimal places.',
            'penalty_amount.max' => 'Penalty amount cannot exceed 999,999.99.',
            'fine_amount.regex' => 'Fine amount can have maximum 2 decimal places.',
            'fine_amount.max' => 'Fine amount cannot exceed 999,999.99.',
            'challan_amount.regex' => 'Challan amount can have maximum 2 decimal places.',
            'challan_amount.max' => 'Challan amount cannot exceed 999,999.99.',
            'right_off_amount.regex' => 'Right off amount can have maximum 2 decimal places.',
            'right_off_amount.max' => 'Right off amount cannot exceed 999,999.99.',
            'due_date.after_or_equal' => 'Due date must be on or after the payment date.',
        ]);

        // Calculate total amount
        $totalAmount = $validated['base_amount']
            + ($validated['penalty_amount'] ?? 0)
            + ($validated['fine_amount'] ?? 0)
            + ($validated['challan_amount'] ?? 0)
            - ($validated['right_off_amount'] ?? 0);

        $totalAmount = max(0, $totalAmount);

        // Check if payment is overdue
        if ($validated['status'] === 'pending' && now()->greaterThan($validated['due_date'])) {
            $validated['status'] = 'overdue';
        }

        // Update payment
        $payment->update([
            'booking_id' => $validated['booking_id'] ?? $payment->booking_id,
            'invoice_id' => $validated['invoice_id'] ?? $payment->invoice_id,
            'payment_type' => $validated['payment_type'],
            'payment_date' => $validated['payment_date'],
            'due_date' => $validated['due_date'],
            'base_amount' => $validated['base_amount'],
            'penalty_amount' => $validated['penalty_amount'] ?? 0,
            'penalty_reason' => $validated['penalty_reason'] ?? null,
            'fine_amount' => $validated['fine_amount'] ?? 0,
            'challan_amount' => $validated['challan_amount'] ?? 0,
            'challan_details' => $validated['challan_details'] ?? null,
            'right_off_amount' => $validated['right_off_amount'] ?? 0,
            'right_off_reason' => $validated['right_off_reason'] ?? null,
            'total_amount' => $totalAmount,
            'status' => $validated['status'],
            'paid_date' => $validated['status'] === 'paid' ? ($payment->paid_date ?? now()) : null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Update invoice status based on payment status change (quick operation, no ledger sync)
        try {
            // Handle status change to paid
            if ($validated['status'] === 'paid' && $oldStatus !== 'paid') {
                // Check if invoice is fully paid and mark as paid automatically
                if ($payment->invoice_id) {
                    $invoice = \App\Models\DriverInvoice::find($payment->invoice_id);
                    if ($invoice) {
                        $totalPaidForInvoice = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
                            ->where('status', 'paid')
                            ->sum('total_amount');

                        // Include right_off amounts as "paid" for calculation
                        $totalRightOff = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
                            ->sum('right_off_amount');

                        if (($totalPaidForInvoice + $totalRightOff) >= $invoice->total_amount) {
                            $invoice->update([
                                'status' => 'paid',
                                'paid_date' => $invoice->paid_date ?? now(),
                            ]);
                        }
                    }
                }

                $payment->update(['paid_date' => now()]);
            } elseif ($validated['status'] !== 'paid' && $oldStatus === 'paid') {
                // Recalculate invoice status if payment status changed from paid
                if ($payment->invoice_id) {
                    $invoice = \App\Models\DriverInvoice::find($payment->invoice_id);
                    if ($invoice) {
                        $totalPaidForInvoice = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
                            ->where('status', 'paid')
                            ->sum('total_amount');

                        $totalRightOff = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
                            ->sum('right_off_amount');

                        if (($totalPaidForInvoice + $totalRightOff) < $invoice->total_amount) {
                            // Not fully paid anymore - check if overdue
                            if ($invoice->due_date && now()->greaterThan($invoice->due_date)) {
                                $invoice->update([
                                    'status' => 'overdue',
                                    'paid_date' => null,
                                ]);
                            } else {
                                $invoice->update([
                                    'status' => 'sent',
                                    'paid_date' => null,
                                ]);
                            }
                        }
                    }
                }

                $payment->update(['paid_date' => null]);
            }
        } catch (\Exception $e) {
            \Log::warning('Invoice status update failed: ' . $e->getMessage());
        }

        // Log activity
        \App\Models\ActivityLog::log('updated', "Updated payment {$payment->payment_number} for driver: {$driver->name}", $payment);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.payments.index' : ($user->isManager() ? 'manager.drivers.payments.index' : 'employee.drivers.payments.index');

        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Payment updated successfully!');
    }

    /**
     * Remove the specified payment.
     */
    public function destroy(string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $payment = DriverPayment::where('driver_id', $driverId)->findOrFail($id);

        $paymentNumber = $payment->payment_number;

        $payment->delete();

        // Ledger sync skipped to prevent timeouts - can be done manually

        // Log activity
        \App\Models\ActivityLog::log('deleted', "Deleted payment {$paymentNumber} for driver: {$driver->name}", null);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.payments.index' : ($user->isManager() ? 'manager.drivers.payments.index' : 'employee.drivers.payments.index');

        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Payment deleted successfully!');
    }

    /**
     * Build penalty reason string.
     */
    private function buildPenaltyReason(float $manualPenaltyAmount, ?string $manualPenaltyReason): ?string
    {
        if ($manualPenaltyAmount > 0) {
            if ($manualPenaltyReason) {
                return "Manual Penalty: £{$manualPenaltyAmount} - {$manualPenaltyReason}";
            } else {
                return "Manual Penalty: £{$manualPenaltyAmount}";
            }
        }
        return null;
    }


    /**
     * Update invoice statuses based on payments.
     */
    private function updateInvoiceStatuses(string $driverId)
    {
        $invoices = DriverInvoice::where('driver_id', $driverId)->get();

        foreach ($invoices as $invoice) {
            $totalPaid = DriverPayment::where('invoice_id', $invoice->id)
                ->where('status', 'paid')
                ->sum('total_amount');

            $remaining = $invoice->total_amount - $totalPaid;

            if ($remaining <= 0) {
                // Fully paid
                if ($invoice->status !== 'paid') {
                    $invoice->update([
                        'status' => 'paid',
                        'paid_date' => $invoice->paid_date ?? now(),
                    ]);
                }
            } else {
                // Not fully paid - check if overdue
                if ($invoice->due_date && now()->greaterThan($invoice->due_date)) {
                    if ($invoice->status !== 'paid') {
                        $invoice->update(['status' => 'overdue']);
                    }
                } elseif ($invoice->status === 'overdue' && $totalPaid > 0) {
                    // Has payment but still not fully paid
                    $invoice->update(['status' => 'sent']);
                }
            }
        }
    }
}
