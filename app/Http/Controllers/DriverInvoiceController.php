<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverInvoice;
use App\Models\Booking;
use App\Models\Car;
use App\Models\InvoicePenalty;
use App\Services\InvoiceGenerationService;
use Illuminate\Http\Request;
use App\Notifications\InvoiceCreatedNotification;

use Illuminate\Support\Facades\DB;

class DriverInvoiceController extends Controller
{
    /**
     * Display a listing of all invoices.
     */
    public function index(Request $request)
    {
        $query = DriverInvoice::with(['driver', 'car', 'booking']);

        // Filter by status
        if ($request->has('status')) {
            $status = $request->status;
            if ($status === 'pending') {
                $query->whereIn('status', ['sent', 'overdue']);
            } elseif ($status === 'paid') {
                $query->where('status', 'paid');
            } elseif (in_array($status, ['draft', 'sent', 'overdue'])) {
                $query->where('status', $status);
            }
        }

        // Search by invoice number or driver name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhereHas('driver', function ($dq) use ($search) {
                        $dq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(20);

        // Statistics
        $totalPending = DriverInvoice::whereIn('status', ['sent', 'overdue'])->sum('total_amount');
        $totalPaid = DriverInvoice::where('status', 'paid')->sum('total_amount');
        $pendingCount = DriverInvoice::whereIn('status', ['sent', 'overdue'])->count();
        $paidCount = DriverInvoice::where('status', 'paid')->count();

        return view('admin.invoices.index', compact('invoices', 'totalPending', 'totalPaid', 'pendingCount', 'paidCount'));
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create(string $driverId)
    {
        $driver = Driver::with(['activeBooking', 'bookings'])->findOrFail($driverId);
        $activeBooking = $driver->activeBooking;
        $bookings = $driver->bookings()->orderBy('created_at', 'desc')->get();
        $cars = Car::orderBy('make_model')->get();
        $parentInvoice = null;
        $drivers = Driver::orderBy('name')->get();

        return view('admin.drivers.invoices.create', compact('driver', 'activeBooking', 'bookings', 'cars', 'parentInvoice', 'drivers'));
    }

    /**
     * Get booking info for AJAX request (for weekly mileage limit).
     */
    public function getBookingInfo(Request $request, string $driverId)
    {
        $carId = $request->get('car_id');

        $booking = Booking::where('driver_id', $driverId)
            ->where('status', 'active')
            ->when($carId, function ($query) use ($carId) {
                return $query->where('car_id', $carId);
            })
            ->with('car')
            ->first();

        if ($booking) {
            return response()->json([
                'booking' => [
                    'id' => $booking->id,
                    'car_id' => $booking->car_id,
                    'charge_amount' => $booking->charge_amount,
                    'charge_type' => $booking->charge_type,
                    'weekly_mileage_limit' => $booking->weekly_mileage_limit,
                    'car' => $booking->car ? [
                        'id' => $booking->car->id,
                        'make_model' => $booking->car->make_model,
                        'registration_number' => $booking->car->registration_number,
                    ] : null,
                ]
            ]);
        }

        return response()->json(['booking' => null]);
    }

    /**
     * Store a newly created invoice.
     */
    public function store(Request $request, string $driverId)
    {
        // Handle case where driverId is 0 (for non-driver invoices from modal)
        // In this case, get driver from request if available
        if ($driverId == '0' && $request->has('driver_id') && $request->input('driver_id')) {
            $driverId = $request->input('driver_id');
        }
        
        // For non-driver invoice types, driver is optional
        $driver = null;
        $activeBooking = null;
        
        if ($driverId && $driverId != '0') {
            $driver = Driver::find($driverId);
            $activeBooking = $driver ? $driver->activeBooking : null;
        }

        $validated = $request->validate([
            'invoice_type' => ['required', 'string', 'in:driver,maintenance,insurance_company'],
            'invoice_date' => ['required', 'date'], // Allow past dates for back-dated invoices
            'driver_id' => ['required_if:invoice_type,driver', 'integer', 'exists:drivers,id'],
            'car_id' => ['nullable', 'integer', 'exists:cars,id'],
            'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'parent_invoice_id' => ['nullable', 'integer', 'exists:driver_invoices,id'],
            'period_type' => ['nullable', 'string', 'in:weekly,monthly'],
            'period_start_date' => ['nullable', 'date'],
            'period_end_date' => ['nullable', 'date', 'after_or_equal:period_start_date'],
            'subtotal' => ['required', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'vat_percentage' => ['nullable', 'numeric', 'min:0', 'max:100', 'regex:/^\d+(\.\d{1,2})?$/'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'challan_number' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:draft,sent,paid,overdue'],
            'due_date' => ['required', 'date'], // Allow any due date (past or future)
            'notes' => ['nullable', 'string', 'max:1000'],
            'weekly_mileage' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'penalties' => ['nullable', 'array'],
            'penalties.*.amount' => ['required_with:penalties', 'numeric', 'min:0', 'max:999999.99'],
            'penalties.*.reason' => ['nullable', 'string', 'max:500'],
        ], [
            'driver_id.required_if' => 'Driver is required for driver invoices.',
            'subtotal.regex' => 'Subtotal can have maximum 2 decimal places.',
            'tax.regex' => 'Tax can have maximum 2 decimal places.',
            'discount.regex' => 'Discount can have maximum 2 decimal places.',
            'period_end_date.after_or_equal' => 'End date must be on or after the start date.',
        ]);

        // Use the driver_id from request if invoice_type is driver, otherwise use the route parameter
        $finalDriverId = $validated['invoice_type'] === 'driver' && isset($validated['driver_id'])
            ? $validated['driver_id']
            : $driverId;

        // Calculate total penalties
        $totalPenaltyAmount = 0;
        if ($request->has('penalties') && is_array($request->penalties)) {
            foreach ($request->penalties as $penalty) {
                if (isset($penalty['amount']) && $penalty['amount'] > 0) {
                    $totalPenaltyAmount += floatval($penalty['amount']);
                }
            }
        }

        // Calculate extra mileage charges directly from form input
        // IMPORTANT: Weekly mileage is now entered directly in invoice form, not from separate mileage reports
        $extraMileageCharges = 0;
        $mileagePenaltyReason = null;
        if ($validated['invoice_type'] === 'driver' && $finalDriverId && isset($validated['weekly_mileage']) && $validated['weekly_mileage'] > 0) {
            $booking = $activeBooking ?? \App\Models\Booking::where('driver_id', $finalDriverId)
                ->where('status', 'active')
                ->first();

            if ($booking && $booking->weekly_mileage_limit && $booking->weekly_mileage_limit > 0) {
                $weeklyMileage = intval($validated['weekly_mileage']);
                $weeklyLimit = $booking->weekly_mileage_limit;

                // Calculate extra miles and penalty
                // Example: Weekly limit 800 miles, driver drove 1200 miles = 400 extra miles
                // Penalty: 400 miles × £0.25 = £100
                $extraMiles = max(0, $weeklyMileage - $weeklyLimit);
                if ($extraMiles > 0) {
                    $charge = $extraMiles * 0.25; // £0.25 per mile
                    $extraMileageCharges = $charge;
                    $mileagePenaltyReason = 'Extra Mileage (' . number_format($extraMiles, 0) . ' miles × £0.25)';

                    // Add to penalty amount (if not already added via penalties array)
                    // Check if mileage penalty already exists in penalties array
                    $mileagePenaltyExists = false;
                    if ($request->has('penalties') && is_array($request->penalties)) {
                        foreach ($request->penalties as $penalty) {
                            if (isset($penalty['reason']) && stripos($penalty['reason'], 'Extra Mileage') !== false) {
                                $mileagePenaltyExists = true;
                                break;
                            }
                        }
                    }

                    // Only add if not already in penalties array (from form)
                    if (!$mileagePenaltyExists) {
                        $totalPenaltyAmount += $extraMileageCharges;
                    }
                }
            }
        }

        // Calculate total amount
        $discount = floatval($validated['discount'] ?? 0);
        $subtotal = floatval($validated['subtotal']);

        // Calculate VAT as percentage of amount if VAT checkbox was checked
        $tax = 0;
        if ($request->has('vat_checkbox') && $request->vat_checkbox) {
            $vatPercentage = floatval($validated['vat_percentage'] ?? 0);
            $tax = ($subtotal * $vatPercentage) / 100;
        } else {
            $tax = floatval($validated['tax'] ?? 0);
        }

        $totalAmount = $subtotal + $tax - $discount + $totalPenaltyAmount;

        // Determine booking
        $booking = null;
        if (isset($validated['booking_id']) && $validated['booking_id']) {
            $booking = Booking::find($validated['booking_id']);
        } elseif ($finalDriverId) {
            $booking = $activeBooking ?? Booking::where('driver_id', $finalDriverId)
                ->where('status', 'active')
                ->first();
        }

        // Create invoice
        $invoice = DriverInvoice::create([
            'driver_id' => $finalDriverId,
            'booking_id' => $booking ? $booking->id : null,
            'car_id' => $validated['car_id'] ?? ($booking ? $booking->car_id : null),
            'invoice_number' => DriverInvoice::generateInvoiceNumber(),
            'invoice_type' => $validated['invoice_type'],
            'invoice_date' => $validated['invoice_date'],
            'period_type' => $validated['period_type'] ?? 'weekly',
            'period_start_date' => $validated['period_start_date'] ?? null,
            'period_end_date' => $validated['period_end_date'] ?? null,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'penalty_amount' => $totalPenaltyAmount,
            'total_amount' => $totalAmount,
            'status' => $validated['status'],
            'due_date' => $validated['due_date'],
            'challan_number' => $validated['challan_number'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'parent_invoice_id' => $validated['parent_invoice_id'] ?? null,
        ]);
        
        // Send notification only if driver exists
        if ($driver) {
            $driver->notify(new InvoiceCreatedNotification($invoice));
        }
        // Create penalties
        if ($request->has('penalties') && is_array($request->penalties)) {
            foreach ($request->penalties as $penalty) {
                if (isset($penalty['amount']) && $penalty['amount'] > 0) {
                    InvoicePenalty::create([
                        'invoice_id' => $invoice->id,
                        'amount' => floatval($penalty['amount']),
                        'reason' => $penalty['reason'] ?? null,
                    ]);
                }
            }
        }

        // If mileage penalty was calculated but not in penalties array, add it
        if ($extraMileageCharges > 0 && !$mileagePenaltyExists) {
            InvoicePenalty::create([
                'invoice_id' => $invoice->id,
                'amount' => $extraMileageCharges,
                'reason' => $mileagePenaltyReason,
            ]);
        }

        // Ledger sync skipped to prevent timeouts - can be done manually from ledger page

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.invoices.show' : ($user->isManager() ? 'manager.drivers.invoices.show' : 'employee.drivers.invoices.show');

        return redirect()->route($redirectRoute, [$finalDriverId, $invoice->id])
            ->with('success', 'Invoice created successfully!');
    }

    /**
     * Display the specified invoice.
     */
    public function show(string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $invoice = DriverInvoice::with(['driver', 'car', 'booking', 'penalties', 'payments'])->findOrFail($id);

        // Calculate total paid amount
        $totalPaidAmount = \App\Models\DriverPayment::where('invoice_id', $invoice->id)
            ->where('status', 'paid')
            ->sum('total_amount');

        $remainingBalance = max(0, $invoice->total_amount - $totalPaidAmount);

        return view('admin.drivers.invoices.show', compact('driver', 'invoice', 'totalPaidAmount', 'remainingBalance'));
    }

    /**
     * Show the form for editing the specified invoice.
     */
    public function edit(string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $invoice = DriverInvoice::with(['driver', 'car', 'booking'])->findOrFail($id);
        $bookings = $driver->bookings()->orderBy('created_at', 'desc')->get();
        $cars = Car::orderBy('make_model')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('admin.drivers.invoices.edit', compact('driver', 'invoice', 'bookings', 'cars', 'drivers'));
    }

    /**
     * Update the specified invoice.
     */
    public function update(Request $request, string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $invoice = DriverInvoice::findOrFail($id);

        $validated = $request->validate([
            'invoice_type' => ['required', 'string', 'in:driver,maintenance,insurance_company'],
            'invoice_date' => ['required', 'date'],
            'driver_id' => ['required_if:invoice_type,driver', 'integer', 'exists:drivers,id'],
            'car_id' => ['nullable', 'integer', 'exists:cars,id'],
            'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'period_type' => ['nullable', 'string', 'in:weekly,monthly'],
            'period_start_date' => ['nullable', 'date'],
            'period_end_date' => ['nullable', 'date', 'after_or_equal:period_start_date'],
            'subtotal' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'tax' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'challan_number' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:draft,sent,paid,overdue'],
            'due_date' => ['required', 'date'], // Allow any due date (past or future) for back-dated invoices
            'notes' => ['nullable', 'string', 'max:1000'],
            'weekly_mileage' => ['nullable', 'integer', 'min:0', 'max:999999'],
            'penalties' => ['nullable', 'array'],
            'penalties.*.amount' => ['required_with:penalties', 'numeric', 'min:0'],
            'penalties.*.reason' => ['nullable', 'string', 'max:500'],
        ]);

        // Calculate penalties
        $totalPenaltyAmount = 0;
        if ($request->has('penalties') && is_array($request->penalties)) {
            foreach ($request->penalties as $penalty) {
                if (isset($penalty['amount']) && $penalty['amount'] > 0) {
                    $totalPenaltyAmount += floatval($penalty['amount']);
                }
            }
        }

        // Calculate mileage penalty if provided
        $extraMileageCharges = 0;
        $mileagePenaltyReason = null;
        if ($validated['invoice_type'] === 'driver' && isset($validated['weekly_mileage']) && $validated['weekly_mileage'] > 0) {
            $booking = $invoice->booking ?? Booking::where('driver_id', $driverId)->where('status', 'active')->first();
            if ($booking && $booking->weekly_mileage_limit && $booking->weekly_mileage_limit > 0) {
                $weeklyMileage = intval($validated['weekly_mileage']);
                $extraMiles = max(0, $weeklyMileage - $booking->weekly_mileage_limit);
                if ($extraMiles > 0) {
                    $extraMileageCharges = $extraMiles * 0.25;
                    $mileagePenaltyReason = 'Extra Mileage (' . number_format($extraMiles, 0) . ' miles × £0.25)';
                    $totalPenaltyAmount += $extraMileageCharges;
                }
            }
        }

        $subtotal = floatval($validated['subtotal']);
        $tax = floatval($validated['tax'] ?? 0);
        $discount = floatval($validated['discount'] ?? 0);
        $totalAmount = $subtotal + $tax - $discount + $totalPenaltyAmount;

        $invoice->update([
            'invoice_type' => $validated['invoice_type'],
            'invoice_date' => $validated['invoice_date'],
            'period_type' => $validated['period_type'] ?? 'weekly',
            'period_start_date' => $validated['period_start_date'] ?? null,
            'period_end_date' => $validated['period_end_date'] ?? null,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discount,
            'penalty_amount' => $totalPenaltyAmount,
            'total_amount' => $totalAmount,
            'status' => $validated['status'],
            'due_date' => $validated['due_date'],
            'challan_number' => $validated['challan_number'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Update penalties
        $invoice->penalties()->delete();
        if ($request->has('penalties') && is_array($request->penalties)) {
            foreach ($request->penalties as $penalty) {
                if (isset($penalty['amount']) && $penalty['amount'] > 0) {
                    InvoicePenalty::create([
                        'invoice_id' => $invoice->id,
                        'amount' => floatval($penalty['amount']),
                        'reason' => $penalty['reason'] ?? null,
                    ]);
                }
            }
        }
        if ($extraMileageCharges > 0) {
            InvoicePenalty::create([
                'invoice_id' => $invoice->id,
                'amount' => $extraMileageCharges,
                'reason' => $mileagePenaltyReason,
            ]);
        }

        // Ledger sync skipped to prevent timeouts

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.invoices.show' : ($user->isManager() ? 'manager.drivers.invoices.show' : 'employee.drivers.invoices.show');

        return redirect()->route($redirectRoute, [$driverId, $invoice->id])
            ->with('success', 'Invoice updated successfully!');
    }

    /**
     * Remove the specified invoice.
     */
    public function destroy(string $driverId, string $id)
    {
        $invoice = DriverInvoice::findOrFail($id);

        $invoice->delete();

        // Ledger sync skipped to prevent timeouts

        $user = auth()->user();
        // Redirect to ledger page (invoices are shown there)
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.ledger.index' : ($user->isManager() ? 'manager.drivers.ledger.index' : 'employee.drivers.ledger.index');

        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Invoice deleted successfully!');
    }

    /**
     * Print the specified invoice.
     */
    public function print(string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $invoice = DriverInvoice::with(['driver', 'car', 'booking', 'penalties', 'payments'])->findOrFail($id);

        return view('admin.drivers.invoices.print', compact('driver', 'invoice'));
    }

    /**
     * Create sub-invoice.
     */
    public function createSubInvoice(string $driverId, string $parentInvoiceId)
    {
        $driver = Driver::findOrFail($driverId);
        $parentInvoice = DriverInvoice::findOrFail($parentInvoiceId);
        $activeBooking = $driver->activeBooking;
        $bookings = $driver->bookings()->orderBy('created_at', 'desc')->get();
        $cars = Car::orderBy('make_model')->get();
        $drivers = Driver::orderBy('name')->get();

        return view('admin.drivers.invoices.create', compact('driver', 'activeBooking', 'bookings', 'cars', 'parentInvoice', 'drivers'));
    }

    /**
     * Update invoice status via AJAX (used by status dropdowns)
     */
    public function updateStatus(Request $request, string $driverId, string $id)
    {
        $invoice = DriverInvoice::where('driver_id', $driverId)->findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:draft,sent,paid,overdue'],
            'status_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $invoice->status = $validated['status'];
        if (isset($validated['status_reason'])) {
            $invoice->status_reason = $validated['status_reason'];
        }
        $invoice->save();

        \App\Models\ActivityLog::log('updated', "Updated invoice status: {$invoice->invoice_number}", $invoice);

        return response()->json([
            'success' => true,
            'message' => 'Invoice status updated.',
            'status' => $invoice->status,
            'status_reason' => $invoice->status_reason,
        ]);
    }

    /**
     * Auto-generate invoice for a driver.
     */
    public function autoGenerate(Request $request, string $driverId)
    {
        $driver = Driver::findOrFail($driverId);
        $service = new InvoiceGenerationService();
        $invoice = $service->generateInvoiceForDriver($driver);

        if ($invoice) {
            return redirect()->route('admin.drivers.invoices.show', [$driverId, $invoice->id])
                ->with('success', 'Invoice auto-generated successfully!');
        }

        return redirect()->back()->with('error', 'Unable to generate invoice. Please check driver booking and settings.');
    }

    /**
     * Apply right-off to invoice.
     */
    public function applyRightOff(Request $request, string $driverId, string $id)
    {
        $invoice = DriverInvoice::findOrFail($id);
        $invoice->update(['status' => 'paid']);

        // Ledger sync skipped to prevent timeouts

        return redirect()->back()->with('success', 'Right-off applied successfully!');
    }

    /**
     * Toggle penalty waive status via AJAX.
     * When penalty is waived:
     * - It's excluded from invoice total
     * - Security deposit is NOT affected
     * - Ledger is automatically updated
     */
    public function togglePenalty(Request $request, string $driverId, string $invoiceId, string $penaltyId)
    {
        $invoice = DriverInvoice::where('driver_id', $driverId)->findOrFail($invoiceId);
        $penalty = InvoicePenalty::where('invoice_id', $invoiceId)->findOrFail($penaltyId);

        // Toggle waive status
        $penalty->is_waived = !$penalty->is_waived;
        $penalty->waived_at = $penalty->is_waived ? now() : null;
        $penalty->save();

        // Recalculate invoice total (excludes waived penalties)
        $invoice->recalculateTotal();

        // Get updated totals
        $activePenalties = $invoice->activePenalties()->get();
        $waivedPenalties = $invoice->penalties()->where('is_waived', true)->get();

        return response()->json([
            'success' => true,
            'message' => $penalty->is_waived ? 'Penalty waived successfully!' : 'Penalty restored successfully!',
            'penalty' => [
                'id' => $penalty->id,
                'is_waived' => $penalty->is_waived,
                'amount' => $penalty->amount,
                'effective_amount' => $penalty->effective_amount,
            ],
            'invoice' => [
                'id' => $invoice->id,
                'subtotal' => $invoice->subtotal,
                'tax' => $invoice->tax ?? 0,
                'discount' => $invoice->discount ?? 0,
                'penalty_amount' => $invoice->penalty_amount,
                'total_amount' => $invoice->total_amount,
                'active_penalties_count' => $activePenalties->count(),
                'waived_penalties_count' => $waivedPenalties->count(),
                'active_penalties_total' => $activePenalties->sum('effective_amount'),
                'waived_penalties_total' => $waivedPenalties->sum('amount'),
            ],
        ]);
    }

    /**
     * Get invoice penalties with waive status via AJAX
     */
    public function getPenalties(Request $request, string $driverId, string $invoiceId)
    {
        $invoice = DriverInvoice::where('driver_id', $driverId)
            ->with('penalties')
            ->findOrFail($invoiceId);

        $penalties = $invoice->penalties->map(function ($penalty) {
            return [
                'id' => $penalty->id,
                'penalty_type' => $penalty->penalty_type ?? 'manual',
                'amount' => (float) $penalty->amount,
                'reason' => $penalty->reason,
                'is_waived' => (bool) $penalty->is_waived,
                'waived_at' => $penalty->waived_at?->format('Y-m-d H:i:s'),
                'right_off_amount' => (float) ($penalty->right_off_amount ?? 0),
                'effective_amount' => $penalty->effective_amount,
            ];
        });

        return response()->json([
            'success' => true,
            'penalties' => $penalties,
            'totals' => [
                'active' => $penalties->where('is_waived', false)->sum('effective_amount'),
                'waived' => $penalties->where('is_waived', true)->sum('amount'),
            ],
        ]);
    }

    /**
     * Auto-generate invoices for all drivers.
     */
    public function autoGenerateAll(Request $request)
    {
        $service = new InvoiceGenerationService();
        $count = $service->generateInvoicesForAllDrivers();

        return redirect()->back()->with('success', "Generated {$count} invoices successfully!");
    }
}