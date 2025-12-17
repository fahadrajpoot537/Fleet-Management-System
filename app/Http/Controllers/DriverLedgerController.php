<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverLedger;
use App\Models\Booking;
use Illuminate\Http\Request;

class DriverLedgerController extends Controller
{
    /**
     * Display ledger and invoices for a driver (with tabs).
     * OPTIMIZED: Removed heavy getTransactionRows loop - transaction rows are now loaded only in show/print views.
     */
    public function index(string $driverId)
    {
        $driver = Driver::with(['activeBooking'])->findOrFail($driverId);
        
        // Get consolidated ledger entries (one per booking)
        $ledgerEntries = DriverLedger::where('driver_id', $driverId)
            ->with(['booking.car'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->unique('booking_id')
            ->values();
        
        // Get ledger summary using LedgerService
        $ledgerService = new \App\Services\LedgerService();
        $ledgerSummary = $ledgerService->getLedgerSummary($driverId);
        
        // OPTIMIZED: Don't load transaction rows on index page - too heavy for listing
        // Transaction rows are loaded on-demand in show() and print() views
        $transactionRows = [];
        
        // Get invoices for reference with eager loading
        $invoices = \App\Models\DriverInvoice::where('driver_id', $driverId)
            ->with(['booking', 'payments', 'penalties'])
            ->orderBy('invoice_date', 'desc')
            ->get();
        
        // Calculate totals by category
        $categoryTotals = [
            'security_deposit' => $ledgerEntries->where('category', 'security_deposit')->sum('credit'),
            'weekly_rent' => $ledgerEntries->where('category', 'weekly_rent')->sum('debit'),
            'late_payment_penalty' => $ledgerEntries->where('category', 'late_payment_penalty')->sum('debit'),
            'extra_mileage' => $ledgerEntries->where('category', 'extra_mileage')->sum('debit'),
            'pcn_charges' => $ledgerEntries->where('category', 'pcn_charges')->sum('debit'),
            'repairs_maintenance' => $ledgerEntries->where('category', 'repairs_maintenance')->sum('debit'),
            'payment' => $ledgerEntries->where('category', 'payment')->sum('credit'),
        ];
        
        // Current balance is the last entry's balance
        $currentBalance = $ledgerEntries->last() ? $ledgerEntries->last()->balance : 0;
        
        // OPTIMIZED: Pre-fetch all payment totals for invoices in a single query
        $invoiceIds = $invoices->pluck('id')->toArray();
        $paymentTotals = [];
        if (!empty($invoiceIds)) {
            $paymentTotals = \App\Models\DriverPayment::whereIn('invoice_id', $invoiceIds)
                ->where('status', 'paid')
                ->selectRaw('invoice_id, SUM(total_amount) as total_paid')
                ->groupBy('invoice_id')
                ->pluck('total_paid', 'invoice_id')
                ->toArray();
        }
        
        // Calculate invoice-based summary for the invoices tab
        $totalInvoiceDebits = $invoices->sum('total_amount');
        $totalInvoiceCredits = 0;
        $invoiceBreakdown = [];
        
        foreach ($invoices as $invoice) {
            // OPTIMIZED: Use pre-fetched payment totals
            $invoicePayments = $paymentTotals[$invoice->id] ?? 0;
            
            $totalInvoiceCredits += $invoicePayments;
            
            $invoiceBreakdown[] = [
                'invoice' => $invoice,
                'debit' => $invoice->total_amount,
                'credit' => $invoicePayments,
                'balance' => $invoice->total_amount - $invoicePayments,
            ];
        }
        
        $invoiceBasedBalance = $totalInvoiceDebits - $totalInvoiceCredits;
        
        // Calculate balance summary from ledger
        $totalBalance = $ledgerSummary['total_payable'] ?? $ledgerEntries->sum('debit');
        $paidBalance = $ledgerSummary['total_paid'] ?? $ledgerEntries->sum('credit');
        $totalInvoiceAmount = $ledgerSummary['total_weekly_rent'] ?? $invoices->sum('total_amount');
        $remainingBalance = $currentBalance;
        
        return view('admin.drivers.ledger.index', compact(
            'driver', 
            'ledgerEntries', 
            'currentBalance', 
            'invoices', 
            'ledgerSummary',
            'categoryTotals',
            'totalBalance',
            'paidBalance',
            'totalInvoiceAmount',
            'remainingBalance',
            'totalInvoiceDebits',
            'totalInvoiceCredits',
            'invoiceBasedBalance',
            'invoiceBreakdown',
            'transactionRows'
        ));
    }

    /**
     * Show the form for creating a new ledger entry.
     */
    public function create(string $driverId)
    {
        $driver = Driver::with(['activeBooking', 'bookings'])->findOrFail($driverId);
        $activeBooking = $driver->activeBooking;
        // Get all bookings for this driver (for dropdown if no active booking)
        $bookings = $driver->bookings()->orderBy('created_at', 'desc')->get();
        
        return view('admin.drivers.ledger.create', compact('driver', 'activeBooking', 'bookings'));
    }

    /**
     * Store a newly created ledger entry.
     */
    public function store(Request $request, string $driverId)
    {
        $driver = Driver::findOrFail($driverId);
        
        $validated = $request->validate([
            'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'entry_type' => ['required', 'string', 'in:charge,payment,adjustment'],
            'period_type' => ['required', 'string', 'in:weekly,monthly'],
            'period_start_date' => ['required', 'date'],
            'period_end_date' => ['required', 'date', 'after_or_equal:period_start_date'],
            'description' => ['required', 'string', 'min:3', 'max:255', 'regex:/^[a-zA-Z0-9\s\-\'\.\,\:\;]+$/'],
            'debit' => ['required_without:credit', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'credit' => ['required_without:debit', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'reference_number' => ['nullable', 'string', 'max:100', 'regex:/^[A-Z0-9\-\/]+$/i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'booking_id.exists' => 'Selected booking does not exist.',
            'description.regex' => 'Description can only contain letters, numbers, spaces, and common punctuation.',
            'description.min' => 'Description must be at least 3 characters.',
            'debit.regex' => 'Debit amount can have maximum 2 decimal places.',
            'debit.max' => 'Debit amount cannot exceed 999,999.99.',
            'credit.regex' => 'Credit amount can have maximum 2 decimal places.',
            'credit.max' => 'Credit amount cannot exceed 999,999.99.',
            'period_end_date.after_or_equal' => 'End date must be on or after the start date.',
            'reference_number.regex' => 'Reference number can only contain letters, numbers, hyphens, and forward slashes.',
        ]);

        $debit = $validated['debit'] ?? 0;
        $credit = $validated['credit'] ?? 0;

        // If booking_id is provided, get existing ledger entry (no sync to prevent timeouts)
        if ($validated['booking_id']) {
            $booking = Booking::find($validated['booking_id']);
            if ($booking) {
                $ledgerEntry = DriverLedger::where('booking_id', $booking->id)
                    ->where('driver_id', $driverId)
                    ->first();
                    
                // Create ledger entry if not exists
                if (!$ledgerEntry) {
                    $lastEntry = DriverLedger::where('driver_id', $driverId)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    $previousBalance = $lastEntry ? $lastEntry->balance : 0;
                    
                    $ledgerEntry = DriverLedger::create([
                        'driver_id' => $driverId,
                        'booking_id' => $booking->id,
                        'entry_type' => $validated['entry_type'],
                        'period_type' => $validated['period_type'],
                        'period_start_date' => $validated['period_start_date'],
                        'period_end_date' => $validated['period_end_date'],
                        'description' => $validated['description'],
                        'debit' => $debit,
                        'credit' => $credit,
                        'balance' => $previousBalance + $debit - $credit,
                        'reference_number' => $validated['reference_number'] ?? null,
                        'notes' => $validated['notes'] ?? null,
                    ]);
                }
            } else {
                return back()->withErrors(['booking_id' => 'Selected booking does not exist.'])->withInput();
            }
        } else {
            // If no booking_id, create a standalone ledger entry (for adjustments, etc.)
        $lastEntry = DriverLedger::where('driver_id', $driverId)
            ->orderBy('created_at', 'desc')
            ->first();
        
        $previousBalance = $lastEntry ? $lastEntry->balance : 0;
        $newBalance = $previousBalance + $debit - $credit;

        $ledgerEntry = DriverLedger::create([
            'driver_id' => $driverId,
                'booking_id' => null,
            'entry_type' => $validated['entry_type'],
            'period_type' => $validated['period_type'],
            'period_start_date' => $validated['period_start_date'],
            'period_end_date' => $validated['period_end_date'],
            'description' => $validated['description'],
            'debit' => $debit,
            'credit' => $credit,
            'balance' => $newBalance,
            'reference_number' => $validated['reference_number'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Recalculate balances for all subsequent entries
        $this->recalculateBalances($driverId);
        }

        // Log activity
        \App\Models\ActivityLog::log('created', "Added ledger entry for driver: {$driver->name} - {$validated['description']}", $ledgerEntry);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.ledger.index' : ($user->isManager() ? 'manager.drivers.ledger.index' : 'employee.drivers.ledger.index');
        
        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Ledger entry added successfully!');
    }

    /**
     * Show the form for editing a ledger entry.
     */
    public function edit(string $driverId, string $id)
    {
        $driver = Driver::with(['activeBooking', 'bookings'])->findOrFail($driverId);
        $ledgerEntry = DriverLedger::where('driver_id', $driverId)->findOrFail($id);
        $activeBooking = $driver->activeBooking;
        // Get all bookings for this driver (for dropdown if no active booking)
        $bookings = $driver->bookings()->orderBy('created_at', 'desc')->get();
        
        return view('admin.drivers.ledger.edit', compact('driver', 'ledgerEntry', 'activeBooking', 'bookings'));
    }

    /**
     * Update a ledger entry.
     */
    public function update(Request $request, string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $ledgerEntry = DriverLedger::where('driver_id', $driverId)->findOrFail($id);
        
        $validated = $request->validate([
            'booking_id' => ['nullable', 'integer', 'exists:bookings,id'],
            'entry_type' => ['required', 'string', 'in:charge,payment,adjustment'],
            'period_type' => ['required', 'string', 'in:weekly,monthly'],
            'period_start_date' => ['required', 'date'],
            'period_end_date' => ['required', 'date', 'after_or_equal:period_start_date'],
            'description' => ['required', 'string', 'min:3', 'max:255', 'regex:/^[a-zA-Z0-9\s\-\'\.\,\:\;]+$/'],
            'debit' => ['required_without:credit', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'credit' => ['required_without:debit', 'numeric', 'min:0', 'max:999999.99', 'regex:/^\d+(\.\d{1,2})?$/'],
            'reference_number' => ['nullable', 'string', 'max:100', 'regex:/^[A-Z0-9\-\/]+$/i'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'booking_id.exists' => 'Selected booking does not exist.',
            'description.regex' => 'Description can only contain letters, numbers, spaces, and common punctuation.',
            'description.min' => 'Description must be at least 3 characters.',
            'debit.regex' => 'Debit amount can have maximum 2 decimal places.',
            'debit.max' => 'Debit amount cannot exceed 999,999.99.',
            'credit.regex' => 'Credit amount can have maximum 2 decimal places.',
            'credit.max' => 'Credit amount cannot exceed 999,999.99.',
            'period_end_date.after_or_equal' => 'End date must be on or after the start date.',
            'reference_number.regex' => 'Reference number can only contain letters, numbers, hyphens, and forward slashes.',
        ]);

        // Recalculate balance for all entries after this one
        $debit = $validated['debit'] ?? 0;
        $credit = $validated['credit'] ?? 0;
        
        // Get previous balance
        $previousEntry = DriverLedger::where('driver_id', $driverId)
            ->where('id', '<', $id)
            ->orderBy('created_at', 'desc')
            ->first();
        
        $previousBalance = $previousEntry ? $previousEntry->balance : 0;
        $newBalance = $previousBalance + $debit - $credit;

        // Update ledger entry
        $ledgerEntry->update([
            'booking_id' => $validated['booking_id'] ?? null,
            'entry_type' => $validated['entry_type'],
            'period_type' => $validated['period_type'],
            'period_start_date' => $validated['period_start_date'],
            'period_end_date' => $validated['period_end_date'],
            'description' => $validated['description'],
            'debit' => $debit,
            'credit' => $credit,
            'balance' => $newBalance,
            'reference_number' => $validated['reference_number'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Recalculate balances for all subsequent entries
        $this->recalculateBalances($driverId, $id);

        // Log activity
        \App\Models\ActivityLog::log('updated', "Updated ledger entry for driver: {$driver->name} - {$validated['description']}", $ledgerEntry);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.ledger.index' : ($user->isManager() ? 'manager.drivers.ledger.index' : 'employee.drivers.ledger.index');
        
        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Ledger entry updated successfully!');
    }

    /**
     * Remove a ledger entry.
     */
    public function destroy(string $driverId, string $id)
    {
        $ledgerEntry = DriverLedger::where('driver_id', $driverId)->findOrFail($id);
        $driver = Driver::find($driverId);
        $description = $ledgerEntry->description;
        $ledgerEntry->delete();

        // Recalculate balances for all subsequent entries
        $this->recalculateBalances($driverId);

        // Log activity
        \App\Models\ActivityLog::log('deleted', "Deleted ledger entry for driver: {$driver->name} - {$description}", null);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.ledger.index' : ($user->isManager() ? 'manager.drivers.ledger.index' : 'employee.drivers.ledger.index');
        
        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Ledger entry deleted successfully!');
    }

    /**
     * Recalculate balances for all ledger entries.
     */
    private function recalculateBalances(string $driverId, ?string $afterId = null)
    {
        $query = DriverLedger::where('driver_id', $driverId)
            ->orderBy('created_at', 'asc');
        
        if ($afterId) {
            $query->where('id', '>=', $afterId);
        }
        
        $entries = $query->get();
        $balance = 0;
        
        // Get balance before the first entry to recalculate
        if ($afterId) {
            $previousEntry = DriverLedger::where('driver_id', $driverId)
                ->where('id', '<', $afterId)
                ->orderBy('created_at', 'desc')
                ->first();
            
            if ($previousEntry) {
                $balance = $previousEntry->balance;
            }
        }
        
        foreach ($entries as $entry) {
            $balance = $balance + $entry->debit - $entry->credit;
            $entry->update(['balance' => $balance]);
        }
    }

    /**
     * Show auto-generate ledger form (select multiple invoices).
     */
    public function autoGenerate(string $driverId)
    {
        $driver = Driver::with(['activeBooking', 'bookings'])->findOrFail($driverId);
        
        // Get all unpaid invoices for this driver
        $invoices = \App\Models\DriverInvoice::where('driver_id', $driverId)
            ->where('status', '!=', 'paid')
            ->whereNull('paid_date')
            ->with(['booking.car'])
            ->orderBy('invoice_date', 'desc')
            ->get();
        
        return view('admin.drivers.ledger.auto-generate', compact('driver', 'invoices'));
    }

    /**
     * Store auto-generated ledger entry from multiple invoices.
     */
    public function storeAutoGenerate(Request $request, string $driverId)
    {
        $driver = Driver::findOrFail($driverId);
        
        $validated = $request->validate([
            'invoice_ids' => ['required', 'array', 'min:1'],
            'invoice_ids.*' => ['required', 'integer', 'exists:driver_invoices,id'],
            'entry_type' => ['required', 'string', 'in:charge,payment,adjustment'],
            'period_type' => ['required', 'string', 'in:weekly,monthly'],
            'period_start_date' => ['required', 'date'],
            'period_end_date' => ['required', 'date', 'after_or_equal:period_start_date'],
            'description' => ['nullable', 'string', 'max:255'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        // Get selected invoices
        $invoices = \App\Models\DriverInvoice::whereIn('id', $validated['invoice_ids'])
            ->where('driver_id', $driverId)
            ->get();

        if ($invoices->isEmpty()) {
            return back()->withErrors(['invoice_ids' => 'No valid invoices selected.'])->withInput();
        }

        // Calculate total amount from invoices
        $totalAmount = $invoices->sum('total_amount');
        
        // Generate description if not provided
        $description = $validated['description'] ?? 'Ledger entry for invoices: ' . $invoices->pluck('invoice_number')->implode(', ');

        // Get booking from first invoice
        $firstInvoice = $invoices->first();
        $ledgerEntry = null;
        if ($firstInvoice->booking_id) {
            $booking = Booking::find($firstInvoice->booking_id);
            if ($booking) {
                // Get or create ledger entry (no sync to prevent timeouts)
                $ledgerEntry = DriverLedger::where('booking_id', $booking->id)
                    ->where('driver_id', $driverId)
                    ->first();
                    
                if (!$ledgerEntry) {
                    $lastEntry = DriverLedger::where('driver_id', $driverId)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    $previousBalance = $lastEntry ? $lastEntry->balance : 0;
                    $debit = $validated['entry_type'] === 'charge' ? $totalAmount : 0;
                    $credit = $validated['entry_type'] === 'payment' ? $totalAmount : 0;
                    
                    $ledgerEntry = DriverLedger::create([
                        'driver_id' => $driverId,
                        'booking_id' => $booking->id,
                        'entry_type' => $validated['entry_type'],
                        'period_type' => 'weekly',
                        'period_start_date' => now(),
                        'period_end_date' => now(),
                        'description' => $description,
                        'debit' => $debit,
                        'credit' => $credit,
                        'balance' => $previousBalance + $debit - $credit,
                        'notes' => $validated['notes'] ?? null,
                    ]);
                }
            } else {
                return back()->withErrors(['invoice_ids' => 'Booking not found for selected invoices.'])->withInput();
            }
        } else {
            return back()->withErrors(['invoice_ids' => 'Selected invoices do not have associated bookings.'])->withInput();
        }

        // Log activity
        \App\Models\ActivityLog::log('created', "Auto-generated ledger entry for driver: {$driver->name} from {$invoices->count()} invoices", $ledgerEntry);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.ledger.index' : ($user->isManager() ? 'manager.drivers.ledger.index' : 'employee.drivers.ledger.index');
        
        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Ledger entry created successfully from ' . $invoices->count() . ' invoice(s)!');
    }

    /**
     * Display the specified ledger entry (detailed view).
     */
    public function show(string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $ledgerEntry = DriverLedger::where('driver_id', $driverId)
            ->with(['booking.car'])
            ->findOrFail($id);
        
        // Get transaction rows for this booking
        $transactionRows = [];
        if ($ledgerEntry->booking) {
            $ledgerService = new \App\Services\LedgerService();
            $transactionRows = $ledgerService->getTransactionRows($ledgerEntry->booking);
        }
        
        return view('admin.drivers.ledger.show', compact('driver', 'ledgerEntry', 'transactionRows'));
    }

    /**
     * Print ledger entry.
     */
    public function print(string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $ledgerEntry = DriverLedger::where('driver_id', $driverId)
            ->with(['booking.car'])
            ->findOrFail($id);
        
        // Get transaction rows for this booking
        $transactionRows = [];
        if ($ledgerEntry->booking) {
            $ledgerService = new \App\Services\LedgerService();
            $transactionRows = $ledgerService->getTransactionRows($ledgerEntry->booking);
        }
        
        return view('admin.drivers.ledger.print', compact('driver', 'ledgerEntry', 'transactionRows'));
    }
}
