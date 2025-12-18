<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Driver;
use App\Models\Booking;
use App\Models\DriverInvoice;
use App\Models\User;
use App\Models\DriverLedger;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Global search across all entities
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 2) {
            return response()->json(['results' => []]);
        }

        $results = [];
        $limit = 5; // Limit results per category

        // Search Cars
        $cars = Car::where('make_model', 'like', "%{$query}%")
            ->orWhere('registration_number', 'like', "%{$query}%")
            ->orWhere('color', 'like', "%{$query}%")
            ->limit($limit)
            ->get();

        foreach ($cars as $car) {
            $results[] = [
                'type' => 'car',
                'icon' => 'bi-car-front',
                'title' => $car->make_model,
                'subtitle' => $car->registration_number,
                'badge' => ucfirst($car->status ?? 'Available'),
                'badge_class' => $this->getCarStatusBadgeClass($car->status),
                'url' => $this->getCarUrl($car->id),
            ];
        }

        // Search Drivers
        $drivers = Driver::where('name', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('insurance_number', 'like', "%{$query}%")
            ->limit($limit)
            ->get();

        foreach ($drivers as $driver) {
            $results[] = [
                'type' => 'driver',
                'icon' => 'bi-person',
                'title' => $driver->name,
                'subtitle' => $driver->phone,
                'badge' => $driver->activeBooking ? 'Has Booking' : 'Available',
                'badge_class' => $driver->activeBooking ? 'bg-info' : 'bg-success',
                'url' => $this->getDriverUrl($driver->id),
            ];
        }

        // Search Bookings
        $bookings = Booking::where('booking_number', 'like', "%{$query}%")
            ->orWhereHas('driver', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->orWhereHas('car', function($q) use ($query) {
                $q->where('make_model', 'like', "%{$query}%")
                  ->orWhere('registration_number', 'like', "%{$query}%");
            })
            ->with(['driver', 'car'])
            ->limit($limit)
            ->get();

        foreach ($bookings as $booking) {
            $results[] = [
                'type' => 'booking',
                'icon' => 'bi-calendar-check',
                'title' => $booking->booking_number ?? 'Booking #' . $booking->id,
                'subtitle' => ($booking->driver->name ?? 'N/A') . ' - ' . ($booking->car->make_model ?? 'N/A'),
                'badge' => ucfirst($booking->status ?? 'Active'),
                'badge_class' => $this->getBookingStatusBadgeClass($booking->status),
                'url' => $this->getBookingUrl($booking->id),
            ];
        }

        // Search Invoices
        $invoices = DriverInvoice::where('invoice_number', 'like', "%{$query}%")
            ->orWhereHas('driver', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->with(['driver'])
            ->limit($limit)
            ->get();

        foreach ($invoices as $invoice) {
            $results[] = [
                'type' => 'invoice',
                'icon' => 'bi-file-earmark-text',
                'title' => $invoice->invoice_number,
                'subtitle' => ($invoice->driver->name ?? 'N/A') . ' - £' . number_format($invoice->total_amount, 2),
                'badge' => ucfirst($invoice->status ?? 'Pending'),
                'badge_class' => $this->getInvoiceStatusBadgeClass($invoice->status),
                'url' => $this->getInvoiceUrl($invoice->driver_id, $invoice->id),
            ];
        }

        // Search Users (admin only)
        if (auth()->user() && auth()->user()->isAdmin()) {
            $users = User::where('name', 'like', "%{$query}%")
                ->orWhere('email', 'like', "%{$query}%")
                ->limit($limit)
                ->get();

            foreach ($users as $user) {
                $results[] = [
                    'type' => 'user',
                    'icon' => 'bi-person-circle',
                    'title' => $user->name,
                    'subtitle' => $user->email,
                    'badge' => ucfirst($user->getPrimaryRole()?->name ?? 'User'),
                    'badge_class' => 'bg-secondary',
                    'url' => $this->getUserUrl($user->id),
                ];
            }
        }

        // Search Ledger Entries
        $ledgers = DriverLedger::where('description', 'like', "%{$query}%")
            ->orWhere('reference_number', 'like', "%{$query}%")
            ->orWhere('category', 'like', "%{$query}%")
            ->orWhereHas('driver', function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->with(['driver', 'booking'])
            ->limit($limit)
            ->get();

        foreach ($ledgers as $ledger) {
            $results[] = [
                'type' => 'ledger',
                'icon' => 'bi-journal-text',
                'title' => $ledger->driver->name ?? 'Ledger Entry',
                'subtitle' => $ledger->description . ' - £' . number_format(abs($ledger->debit - $ledger->credit), 2),
                'badge' => ucfirst($ledger->category ?? 'Entry'),
                'badge_class' => $ledger->debit > 0 ? 'bg-danger' : 'bg-success',
                'url' => $this->getLedgerUrl($ledger->driver_id, $ledger->id),
            ];
        }

        return response()->json([
            'results' => $results,
            'query' => $query,
            'total' => count($results)
        ]);
    }

    private function getCarStatusBadgeClass($status)
    {
        return match(strtolower($status ?? '')) {
            'available' => 'bg-success',
            'rented' => 'bg-primary',
            'repair' => 'bg-warning',
            'sold' => 'bg-secondary',
            default => 'bg-info',
        };
    }

    private function getBookingStatusBadgeClass($status)
    {
        return match(strtolower($status ?? '')) {
            'active' => 'bg-success',
            'completed' => 'bg-secondary',
            'cancelled' => 'bg-danger',
            default => 'bg-info',
        };
    }

    private function getInvoiceStatusBadgeClass($status)
    {
        return match(strtolower($status ?? '')) {
            'paid' => 'bg-success',
            'pending', 'sent' => 'bg-warning',
            'overdue' => 'bg-danger',
            'draft' => 'bg-secondary',
            default => 'bg-info',
        };
    }

    private function getCarUrl($id)
    {
        $user = auth()->user();
        if ($user->isAdmin()) return route('admin.cars.show', $id);
        if ($user->isManager()) return route('manager.cars.show', $id);
        return route('employee.cars.show', $id);
    }

    private function getDriverUrl($id)
    {
        $user = auth()->user();
        if ($user->isAdmin()) return route('admin.drivers.show', $id);
        if ($user->isManager()) return route('manager.drivers.show', $id);
        return route('employee.drivers.show', $id);
    }

    private function getBookingUrl($id)
    {
        $user = auth()->user();
        if ($user->isAdmin()) return route('admin.bookings.show', $id);
        if ($user->isManager()) return route('manager.bookings.show', $id);
        return route('employee.bookings.show', $id);
    }

    private function getInvoiceUrl($driverId, $id)
    {
        $user = auth()->user();
        if ($user->isAdmin()) return route('admin.drivers.invoices.show', [$driverId, $id]);
        if ($user->isManager()) return route('manager.drivers.invoices.show', [$driverId, $id]);
        return route('employee.drivers.invoices.show', [$driverId, $id]);
    }

    private function getUserUrl($id)
    {
        $user = auth()->user();
        if ($user->isAdmin()) return route('admin.users.edit', $id);
        return route('manager.users.edit', $id);
    }

    private function getLedgerUrl($driverId, $id)
    {
        $user = auth()->user();
        if ($user->isAdmin()) return route('admin.drivers.ledger.show', [$driverId, $id]);
        if ($user->isManager()) return route('manager.drivers.ledger.show', [$driverId, $id]);
        return route('employee.drivers.ledger.show', [$driverId, $id]);
    }
}
