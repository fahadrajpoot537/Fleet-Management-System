<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use Illuminate\Support\Facades\Log;

class BookingService
{
    /**
     * Create a new booking.
     */
    public function createBooking(array $data): Booking
    {
        // Check if car is already assigned
        $car = Car::findOrFail($data['car_id']);
        if ($car->activeBooking) {
            throw new \Exception('This car is already assigned to a driver.');
        }

        // Check if driver already has an active booking
        $driver = Driver::findOrFail($data['driver_id']);
        if ($driver->activeBooking) {
            throw new \Exception('This driver already has an active booking.');
        }

        // Create booking
        $booking = Booking::create([
            'booking_number' => Booking::generateBookingNumber(),
            'car_id' => $data['car_id'],
            'driver_id' => $data['driver_id'],
            'assigned_mileage' => $data['assigned_mileage'],
            'weekly_mileage_limit' => $data['weekly_mileage_limit'] ?? null,
            'charge_type' => $data['charge_type'],
            'charge_amount' => $data['charge_amount'],
            'security_deposit' => $data['security_deposit'],
            'status' => 'active',
            'start_date' => $data['start_date'],
            'notes' => $data['notes'] ?? null,
        ]);

        // Update car status to rented
        $car->update(['status' => 'rented']);

        // Create consolidated ledger entry with security deposit
        $ledgerService = new \App\Services\LedgerService();
        $ledgerService->syncBookingLedger($booking);

        // Log activity
        \App\Models\ActivityLog::log('created', "Created booking {$booking->booking_number}: Assigned {$car->make_model} to {$driver->name}", $booking);

        // Send notification to all users
        $this->notifyBookingCreated($booking, $car, $driver);

        return $booking;
    }

    /**
     * Update an existing booking.
     */
    public function updateBooking(Booking $booking, array $data): Booking
    {
        $oldData = $booking->toArray();

        // If car is being changed
        if ($data['car_id'] != $booking->car_id) {
            // Check if new car is available
            $newCar = Car::findOrFail($data['car_id']);
            if ($newCar->activeBooking && $newCar->activeBooking->id != $booking->id) {
                throw new \Exception('This car is already assigned to another driver.');
            }

            // Update old car status to available
            $oldCar = $booking->car;
            $oldCar->update(['status' => 'available']);

            // Update new car status to rented
            $newCar->update(['status' => 'rented']);
        }

        $booking->update($data);

        // Log activity
        $changes = array_diff_assoc($booking->fresh()->toArray(), $oldData);
        \App\Models\ActivityLog::log('updated', "Updated booking {$booking->booking_number}", $booking, $changes);

        return $booking->fresh();
    }

    /**
     * Complete a booking.
     */
    public function completeBooking(Booking $booking, array $data): Booking
    {
        $booking->update([
            'status' => 'completed',
            'end_date' => $data['end_date'],
            'notes' => $data['notes'] ?? $booking->notes,
        ]);

        // Update car status to available
        $booking->car->update(['status' => 'available']);

        // Log activity
        \App\Models\ActivityLog::log('updated', "Completed booking {$booking->booking_number}", $booking);

        return $booking->fresh();
    }

    /**
     * Cancel a booking.
     */
    public function cancelBooking(Booking $booking): Booking
    {
        $booking->update([
            'status' => 'cancelled',
            'end_date' => now(),
        ]);

        // Update car status to available
        $booking->car->update(['status' => 'available']);

        // Log activity
        \App\Models\ActivityLog::log('updated', "Cancelled booking {$booking->booking_number}", $booking);

        return $booking->fresh();
    }

    /**
     * Notify all users about new booking.
     */
    private function notifyBookingCreated(Booking $booking, Car $car, Driver $driver): void
    {
        try {
            $user = auth()->user();
            $bookingLink = $user->isAdmin() 
                ? route('admin.bookings.show', $booking->id)
                : ($user->isManager() ? route('manager.bookings.show', $booking->id) : route('employee.bookings.show', $booking->id));
            
            \App\Models\Notification::notifyAll(
                'booking_created',
                'New Booking Created',
                "A new booking {$booking->booking_number} has been created. Car: {$car->make_model} assigned to Driver: {$driver->name}",
                $bookingLink,
                ['booking_id' => $booking->id, 'car_id' => $car->id, 'driver_id' => $driver->id]
            );
        } catch (\Exception $e) {
            Log::error('Failed to send booking notification: ' . $e->getMessage());
        }
    }

    /**
     * Swap car for repair and assign new car to driver in one action.
     */
    public function swapCarForRepair(Booking $currentBooking, array $newBookingData): Booking
    {
        $oldCar = $currentBooking->car;
        $driver = $currentBooking->driver;
        
        // Check if new car is available
        $newCar = Car::findOrFail($newBookingData['car_id']);
        if ($newCar->activeBooking && $newCar->activeBooking->id != $currentBooking->id) {
            throw new \Exception('This car is already assigned to another driver.');
        }
        
        // Complete current booking
        $currentBooking->update([
            'status' => 'completed',
            'end_date' => now(),
            'notes' => ($currentBooking->notes ?? '') . "\n\n[Car sent to repair and swapped with " . $newCar->make_model . " - " . $newCar->registration_number . "]",
        ]);
        
        // Update old car status to repair
        $oldCar->update(['status' => 'repair']);

        // Create a repair expense record linking this car to the repair reason (if provided)
        try {
            $repairReason = $newBookingData['repair_reason'] ?? null;
            if ($repairReason) {
                \App\Models\CarExpense::create([
                    'car_id' => $oldCar->id,
                    'expense_type' => 'repair',
                    'amount' => 0.00,
                    'expense_date' => now()->toDateString(),
                    'description' => $repairReason,
                    'notes' => 'Created via swap-for-repair. Related booking: ' . $currentBooking->booking_number,
                    'month_year' => now()->format('Y-m'),
                ]);
            }
        } catch (\Exception $e) {
            // Log but don't break the swap process
            Log::error('Failed to create repair expense during swap: ' . $e->getMessage());
        }
        
        // Create new booking with new car
        $newBooking = Booking::create([
            'booking_number' => Booking::generateBookingNumber(),
            'car_id' => $newBookingData['car_id'],
            'driver_id' => $driver->id,
            'assigned_mileage' => $newBookingData['assigned_mileage'],
            'weekly_mileage_limit' => $newBookingData['weekly_mileage_limit'] ?? null,
            'charge_type' => $newBookingData['charge_type'],
            'charge_amount' => $newBookingData['charge_amount'],
            'security_deposit' => $newBookingData['security_deposit'],
            'status' => 'active',
            'start_date' => $newBookingData['start_date'],
            'notes' => ($newBookingData['notes'] ?? '') . "\n\n[Previous car: " . $oldCar->make_model . " - " . $oldCar->registration_number . " sent to repair]",
        ]);
        
        // Update new car status to rented
        $newCar->update(['status' => 'rented']);
        
        // Create consolidated ledger entry with security deposit for new booking
        $ledgerService = new \App\Services\LedgerService();
        $ledgerService->syncBookingLedger($newBooking);
        
        // Log activity
        \App\Models\ActivityLog::log('updated', "Swapped car for repair: {$oldCar->make_model} → {$newCar->make_model} for {$driver->name}", $newBooking);
        
        // Send notification
        try {
            $user = auth()->user();
            $bookingLink = $user->isAdmin() 
                ? route('admin.bookings.show', $newBooking->id)
                : ($user->isManager() ? route('manager.bookings.show', $newBooking->id) : route('employee.bookings.show', $newBooking->id));
            
            \App\Models\Notification::notifyAll(
                'booking_created',
                'Car Swapped for Repair',
                "Car swapped for {$driver->name}: {$oldCar->make_model} sent to repair, {$newCar->make_model} assigned",
                $bookingLink,
                ['booking_id' => $newBooking->id, 'car_id' => $newCar->id, 'driver_id' => $driver->id]
            );
        } catch (\Exception $e) {
            Log::error('Failed to send swap notification: ' . $e->getMessage());
        }
        
        return $newBooking;
    }

    /**
     * Get redirect route based on user role.
     */
    public function getRedirectRoute(): string
    {
        $user = auth()->user();
        return $user->isAdmin() ? 'admin.bookings.index' : ($user->isManager() ? 'manager.bookings.index' : 'employee.bookings.index');
    }

}

