<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\DriverMileageReport;
use App\Models\Booking;
use Illuminate\Http\Request;

class DriverMileageReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $driverId)
    {
        $driver = Driver::with(['activeBooking', 'bookings'])->findOrFail($driverId);
        $activeBooking = $driver->activeBooking;
        
        // Get all reports for this driver (not just active booking)
        $reports = DriverMileageReport::where('driver_id', $driverId)
            ->with(['booking', 'car'])
            ->orderBy('week_start_date', 'desc')
            ->get();
        
        // Calculate statistics
        $totalMileage = $reports->sum('weekly_mileage');
        $totalWeeks = $reports->count();
        $averageWeeklyMileage = $totalWeeks > 0 ? round($totalMileage / $totalWeeks, 2) : 0;
        
        return view('admin.drivers.reports.index', compact('driver', 'reports', 'activeBooking', 'totalMileage', 'totalWeeks', 'averageWeeklyMileage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $driverId)
    {
        $driver = Driver::with(['activeBooking', 'bookings'])->findOrFail($driverId);
        $activeBooking = $driver->activeBooking;
        // Get all bookings for this driver (for dropdown if no active booking)
        $bookings = $driver->bookings()->orderBy('created_at', 'desc')->get();
        
        // Get all invoices for this driver (for invoice selection)
        $invoices = \App\Models\DriverInvoice::where('driver_id', $driverId)
            ->with('booking')
            ->orderBy('invoice_date', 'desc')
            ->get();
        
        return view('admin.drivers.reports.create', compact('driver', 'activeBooking', 'bookings', 'invoices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $driverId)
    {
        $driver = Driver::findOrFail($driverId);
        
        $validated = $request->validate([
            'booking_id' => ['required', 'integer', 'exists:bookings,id'],
            'invoice_id' => ['nullable', 'integer', 'exists:driver_invoices,id'],
            'week_start_date' => ['required', 'date'],
            'week_end_date' => ['required', 'date', 'after_or_equal:week_start_date', 'before_or_equal:' . now()->format('Y-m-d')],
            'weekly_mileage' => ['required', 'integer', 'min:0', 'max:999999'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'booking_id.exists' => 'Selected booking does not exist.',
            'invoice_id.exists' => 'Selected invoice does not exist.',
            'week_end_date.after_or_equal' => 'End date must be on or after the start date.',
            'week_end_date.before_or_equal' => 'End date cannot be in the future.',
            'weekly_mileage.max' => 'Weekly mileage cannot exceed 999,999.',
        ]);

        // Check if report already exists for this week
        $existingReport = DriverMileageReport::where('booking_id', $validated['booking_id'])
            ->where('week_start_date', $validated['week_start_date'])
            ->first();
        
        if ($existingReport) {
            return back()->withErrors(['week_start_date' => 'A report already exists for this week.'])->withInput();
        }

        // Get booking to get car_id
        $booking = Booking::findOrFail($validated['booking_id']);
        
        $mileageReport = DriverMileageReport::create([
            'booking_id' => $validated['booking_id'],
            'invoice_id' => $validated['invoice_id'] ?? null,
            'driver_id' => $driverId,
            'car_id' => $booking->car_id,
            'week_start_date' => $validated['week_start_date'],
            'week_end_date' => $validated['week_end_date'],
            'weekly_mileage' => $validated['weekly_mileage'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Sync consolidated ledger entry (will include extra mileage if applicable)
        $ledgerService = new \App\Services\LedgerService();
        $ledgerService->syncBookingLedger($booking);

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.reports.index' : ($user->isManager() ? 'manager.drivers.reports.index' : 'employee.drivers.reports.index');
        
        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Weekly mileage report added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $driverId, string $id)
    {
        $driver = Driver::findOrFail($driverId);
        $report = DriverMileageReport::with(['booking', 'car', 'invoice'])->findOrFail($id);
        
        // Get all invoices for this driver (for invoice selection)
        $invoices = \App\Models\DriverInvoice::where('driver_id', $driverId)
            ->with('booking')
            ->orderBy('invoice_date', 'desc')
            ->get();
        
        return view('admin.drivers.reports.edit', compact('driver', 'report', 'invoices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $driverId, string $id)
    {
        $report = DriverMileageReport::findOrFail($id);
        
        $validated = $request->validate([
            'invoice_id' => ['nullable', 'integer', 'exists:driver_invoices,id'],
            'week_start_date' => ['required', 'date'],
            'week_end_date' => ['required', 'date', 'after_or_equal:week_start_date'],
            'weekly_mileage' => ['required', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'invoice_id.exists' => 'Selected invoice does not exist.',
        ]);

        // Check if another report exists for this week (excluding current)
        $existingReport = DriverMileageReport::where('booking_id', $report->booking_id)
            ->where('week_start_date', $validated['week_start_date'])
            ->where('id', '!=', $id)
            ->first();
        
        if ($existingReport) {
            return back()->withErrors(['week_start_date' => 'A report already exists for this week.'])->withInput();
        }

        $report->update($validated);

        // Sync consolidated ledger entry (will recalculate extra mileage)
        $booking = $report->booking;
        if ($booking) {
            $ledgerService = new \App\Services\LedgerService();
            $ledgerService->syncBookingLedger($booking);
        }

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.reports.index' : ($user->isManager() ? 'manager.drivers.reports.index' : 'employee.drivers.reports.index');
        
        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Weekly mileage report updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $driverId, string $id)
    {
        $report = DriverMileageReport::findOrFail($id);
        $booking = $report->booking;
        
        $report->delete();
        
        // Sync consolidated ledger entry after mileage report deletion
        if ($booking) {
            $ledgerService = new \App\Services\LedgerService();
            $ledgerService->syncBookingLedger($booking);
        }

        $user = auth()->user();
        $redirectRoute = $user->isAdmin() ? 'admin.drivers.reports.index' : ($user->isManager() ? 'manager.drivers.reports.index' : 'employee.drivers.reports.index');
        
        return redirect()->route($redirectRoute, $driverId)
            ->with('success', 'Weekly mileage report deleted successfully!');
    }
}
