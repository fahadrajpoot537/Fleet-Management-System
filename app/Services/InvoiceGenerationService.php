<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\DriverInvoice;
use App\Models\Booking;
use Carbon\Carbon;

class InvoiceGenerationService
{
    /**
     * Generate invoices for all drivers with active bookings
     */
    public function generateInvoicesForAllDrivers(): array
    {
        $results = [
            'generated' => 0,
            'skipped' => 0,
            'errors' => []
        ];

        // Get all drivers with active bookings
        $drivers = Driver::whereHas('bookings', function($query) {
            $query->where('status', 'active');
        })->with(['activeBooking'])->get();

        foreach ($drivers as $driver) {
            $activeBooking = $driver->activeBooking;
            
            if (!$activeBooking || !$activeBooking->charge_amount) {
                $results['skipped']++;
                continue;
            }

            try {
                $invoice = $this->generateInvoiceForDriver($driver, $activeBooking);
                if ($invoice) {
                    $results['generated']++;
                } else {
                    $results['skipped']++;
                }
            } catch (\Exception $e) {
                $results['errors'][] = "Driver {$driver->name}: " . $e->getMessage();
            }
        }

        return $results;
    }

    /**
     * Generate invoice for a specific driver
     */
    public function generateInvoiceForDriver(Driver $driver, ?Booking $booking = null): ?DriverInvoice
    {
        if (!$booking) {
            $booking = $driver->activeBooking;
        }

        if (!$booking || !$booking->charge_amount) {
            return null;
        }

        $chargeType = $booking->charge_type; // weekly or monthly
        $chargeAmount = $booking->charge_amount;

        // Calculate period dates based on charge type
        $periodDates = $this->calculatePeriodDates($chargeType, $booking);

        if (!$periodDates) {
            return null; // No period to generate invoice for
        }

        // Check if invoice already exists for this period (check for overlapping periods)
        $existingInvoice = DriverInvoice::where('driver_id', $driver->id)
            ->where('booking_id', $booking->id)
            ->where('period_type', $chargeType)
            ->where(function($query) use ($periodDates) {
                // Check if any invoice overlaps with this period
                $query->where(function($q) use ($periodDates) {
                    // Period start is within an existing invoice period
                    $q->where('period_start_date', '<=', $periodDates['start'])
                      ->where('period_end_date', '>=', $periodDates['start']);
                })->orWhere(function($q) use ($periodDates) {
                    // Period end is within an existing invoice period
                    $q->where('period_start_date', '<=', $periodDates['end'])
                      ->where('period_end_date', '>=', $periodDates['end']);
                })->orWhere(function($q) use ($periodDates) {
                    // Exact match
                    $q->where('period_start_date', $periodDates['start'])
                      ->where('period_end_date', $periodDates['end']);
                });
            })
            ->first();

        if ($existingInvoice) {
            return null; // Invoice already exists for this period
        }

        // Calculate due date (7 days from invoice date for weekly, 15 days for monthly)
        $dueDate = $chargeType === 'weekly' 
            ? now()->addDays(7) 
            : now()->addDays(15);

        // Calculate extra mileage charges for the invoice period
        // Automatically add mileage penalty for reports that match the invoice week/period
        $extraMileageCharges = 0;
        $mileagePenaltyReason = null;
        if ($booking->weekly_mileage_limit && $booking->weekly_mileage_limit > 0) {
            // Find mileage reports that match the invoice period
            // This ensures mileage penalty is automatically added to matching invoices
            $mileageReports = \App\Models\DriverMileageReport::where('booking_id', $booking->id)
                ->where('driver_id', $driver->id)
                ->where(function($query) use ($periodDates) {
                    // Reports that start or end within the invoice period
                    $query->whereBetween('week_start_date', [$periodDates['start'], $periodDates['end']])
                          ->orWhereBetween('week_end_date', [$periodDates['start'], $periodDates['end']])
                          // Reports that completely contain the invoice period
                          ->orWhere(function($q) use ($periodDates) {
                              $q->where('week_start_date', '<=', $periodDates['start'])
                                ->where('week_end_date', '>=', $periodDates['end']);
                          })
                          // Reports that are completely within the invoice period
                          ->orWhere(function($q) use ($periodDates) {
                              $q->where('week_start_date', '>=', $periodDates['start'])
                                ->where('week_end_date', '<=', $periodDates['end']);
                          })
                          // Reports where period start falls within the report week
                          ->orWhere(function($q) use ($periodDates) {
                              $q->where('week_start_date', '<=', $periodDates['start'])
                                ->where('week_end_date', '>=', $periodDates['start']);
                          });
                })
                ->get();
            
            foreach ($mileageReports as $report) {
                // IMPORTANT: Mileage is stored in miles, penalty is calculated per mile
                // Example: Weekly limit 800 miles, driver drove 1200 miles = 400 extra miles
                // Penalty: 400 miles × £0.25 = £100
                $extraMiles = max(0, $report->weekly_mileage - $booking->weekly_mileage_limit);
                if ($extraMiles > 0) {
                    $charge = $extraMiles * 0.25; // £0.25 per mile
                    $extraMileageCharges += $charge;
                    if ($mileagePenaltyReason) {
                        $mileagePenaltyReason .= '; ';
                    }
                    $mileagePenaltyReason .= 'Extra Mileage (' . number_format($extraMiles, 0) . ' miles × £0.25) for week ' . $report->week_start_date->format('d M') . ' - ' . $report->week_end_date->format('d M');
                }
            }
        }

        // Create invoice
        $invoice = DriverInvoice::create([
            'driver_id' => $driver->id,
            'booking_id' => $booking->id,
            'invoice_number' => DriverInvoice::generateInvoiceNumber(),
            'invoice_date' => now(),
            'period_type' => $chargeType,
            'period_start_date' => $periodDates['start'],
            'period_end_date' => $periodDates['end'],
            'subtotal' => $chargeAmount,
            'tax' => 0,
            'penalty_amount' => $extraMileageCharges,
            'daily_penalty_rate' => 15, // 15$ per day
            'total_amount' => $chargeAmount + $extraMileageCharges,
            'status' => 'sent',
            'due_date' => $dueDate,
            'notes' => "Auto-generated invoice for {$chargeType} period" . ($mileagePenaltyReason ? '. ' . $mileagePenaltyReason : ''),
        ]);

        // Create penalty record for extra mileage charges if applicable
        if ($extraMileageCharges > 0 && $mileagePenaltyReason) {
            \App\Models\InvoicePenalty::create([
                'invoice_id' => $invoice->id,
                'amount' => $extraMileageCharges,
                'reason' => $mileagePenaltyReason,
            ]);
        }

        // Sync consolidated ledger entry for auto-generated invoice
        $ledgerService = new \App\Services\LedgerService();
        $booking = $invoice->booking;
        if ($booking) {
            $ledgerService->syncBookingLedger($booking);
        }

        // Log activity
        \App\Models\ActivityLog::log('created', "Auto-generated invoice {$invoice->invoice_number} for driver: {$driver->name}", $invoice);

        return $invoice;
    }

    /**
     * Calculate period dates based on charge type
     */
    private function calculatePeriodDates(string $chargeType, Booking $booking): ?array
    {
        $now = now();
        $bookingStartDate = Carbon::parse($booking->start_date);

        // Get the last invoice for this driver and booking
        $lastInvoice = DriverInvoice::where('driver_id', $booking->driver_id)
            ->where('booking_id', $booking->id)
            ->where('period_type', $chargeType)
            ->orderBy('period_end_date', 'desc')
            ->first();

        if ($chargeType === 'weekly') {
            if ($lastInvoice) {
                // Start from the day after last invoice end date
                $periodStart = Carbon::parse($lastInvoice->period_end_date)->copy()->addDay();
            } else {
                // First invoice - start from booking start date
                $periodStart = $bookingStartDate->copy();
            }
            
            $periodEnd = $periodStart->copy()->addWeek()->subDay();

            // Allow invoice generation even for future dates (since weekly reports can have future dates)
            // Only prevent if period start is more than 1 year in the future (likely a calculation error)
            if ($periodStart->gt($now->copy()->addYear())) {
                return null; // Period start is too far in the future
            }

            return [
                'start' => $periodStart,
                'end' => $periodEnd,
            ];
        } else {
            // Monthly
            if ($lastInvoice) {
                // Start from the day after last invoice end date
                $periodStart = Carbon::parse($lastInvoice->period_end_date)->copy()->addDay();
            } else {
                // First invoice - start from booking start date
                $periodStart = $bookingStartDate->copy();
            }
            
            $periodEnd = $periodStart->copy()->addMonth()->subDay();

            // Allow invoice generation even for future dates
            // Only prevent if period start is more than 1 year in the future (likely a calculation error)
            if ($periodStart->gt($now->copy()->addYear())) {
                return null; // Period start is too far in the future
            }

            return [
                'start' => $periodStart,
                'end' => $periodEnd,
            ];
        }
    }

    /**
     * Generate invoices for a specific driver manually
     */
    public function generateInvoiceForDriverManually(string $driverId): ?DriverInvoice
    {
        $driver = Driver::with('activeBooking')->findOrFail($driverId);
        return $this->generateInvoiceForDriver($driver);
    }

}

