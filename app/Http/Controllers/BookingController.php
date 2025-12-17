<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use App\Http\Requests\StoreBookingRequest;
use App\Http\Requests\UpdateBookingRequest;
use App\Http\Requests\CompleteBookingRequest;
use App\Services\BookingService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $bookingService;

    public function __construct(BookingService $bookingService)
    {
        $this->bookingService = $bookingService;
    }

    /**
     * Show the form for assigning a car to a driver.
     */
    public function create(Request $request)
    {
        $carId = $request->get('car_id');
        $driverId = $request->get('driver_id');
        
        $car = null;
        $driver = null;
        
        if ($carId) {
            $car = Car::findOrFail($carId);
        }
        
        if ($driverId) {
            $driver = Driver::findOrFail($driverId);
        }
        
        // Get available cars (not currently assigned) - includes rent_to_buy status
        $availableCars = Car::whereIn('status', ['available', 'rent_to_buy'])
            ->whereDoesntHave('activeBooking')
            ->get();
        
        // Get available drivers (not currently assigned)
        $availableDrivers = Driver::whereDoesntHave('activeBooking')->get();
        
        return view('admin.bookings.create', compact('car', 'driver', 'availableCars', 'availableDrivers'));
    }

    /**
     * Store a new booking (assign car to driver).
     */
    public function store(StoreBookingRequest $request)
    {
        try {
            $validated = $request->validated();
            $this->bookingService->createBooking($validated);

            $redirectRoute = $this->bookingService->getRedirectRoute();
            
            return redirect()->route($redirectRoute)
                ->with('success', 'Car assigned to driver successfully!');
        } catch (\Exception $e) {
            return back()->withErrors([$e->getMessage()])->withInput();
        }
    }

    /**
     * Display a listing of bookings.
     */
    public function index()
    {
        $bookings = Booking::with(['car', 'driver'])->latest()->paginate(15);
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit(string $id)
    {
        $booking = Booking::with(['car', 'driver'])->findOrFail($id);
        
        // Get available cars (not currently assigned or the current car) - includes rent_to_buy status
        $availableCars = Car::where(function($query) use ($booking) {
            $query->where(function($q) {
                $q->whereIn('status', ['available', 'rent_to_buy'])
                  ->whereDoesntHave('activeBooking');
            })->orWhere('id', $booking->car_id);
        })->get();
        
        return view('admin.bookings.edit', compact('booking', 'availableCars'));
    }

    /**
     * Update the specified booking.
     */
    public function update(UpdateBookingRequest $request, string $id)
    {
        try {
            $booking = Booking::findOrFail($id);
            $validated = $request->validated();
            
            $this->bookingService->updateBooking($booking, $validated);

            $redirectRoute = $this->bookingService->getRedirectRoute();
            
            return redirect()->route($redirectRoute)
                ->with('success', 'Booking updated successfully!');
        } catch (\Exception $e) {
            return back()->withErrors([$e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified booking.
     */
    public function show(string $id)
    {
        $booking = Booking::with(['car', 'driver'])->findOrFail($id);
        return view('admin.bookings.show', compact('booking'));
    }

    /**
     * Complete a booking.
     */
    public function complete(CompleteBookingRequest $request, string $id)
    {
        $booking = Booking::findOrFail($id);
        $validated = $request->validated();
        
        $this->bookingService->completeBooking($booking, $validated);

        $redirectRoute = $this->bookingService->getRedirectRoute();
        
        return redirect()->route($redirectRoute)
            ->with('success', 'Booking completed successfully!');
    }

    /**
     * Cancel a booking.
     */
    public function cancel(string $id)
    {
        $booking = Booking::findOrFail($id);
        
        $this->bookingService->cancelBooking($booking);

        $redirectRoute = $this->bookingService->getRedirectRoute();
        
        return redirect()->route($redirectRoute)
            ->with('success', 'Booking cancelled successfully!');
    }

    /**
     * Show form to swap car for repair and assign new car.
     */
    public function showSwapForRepair(string $id)
    {
        $booking = Booking::with(['car', 'driver'])->findOrFail($id);
        
        if ($booking->status !== 'active') {
            return back()->withErrors(['error' => 'Only active bookings can be swapped.']);
        }
        
        // Get available cars (not currently assigned, excluding current car) - includes rent_to_buy status
        $availableCars = Car::where(function($query) use ($booking) {
            $query->whereIn('status', ['available', 'rent_to_buy'])
                  ->whereDoesntHave('activeBooking')
                  ->where('id', '!=', $booking->car_id);
        })->get();
        
        return view('admin.bookings.swap-for-repair', compact('booking', 'availableCars'));
    }

    /**
     * Swap car for repair and assign new car to driver.
     */
    public function swapForRepair(StoreBookingRequest $request, string $id)
    {
        try {
            $currentBooking = Booking::findOrFail($id);
            
            if ($currentBooking->status !== 'active') {
                return back()->withErrors(['error' => 'Only active bookings can be swapped.']);
            }
            
            $validated = $request->validated();
            // Validate repair reason (required when swapping for repair)
            $request->validate([
                'repair_reason' => ['required', 'string', 'max:1000'],
            ]);
            $validated['repair_reason'] = $request->input('repair_reason');
            
            // Ensure driver is the same
            $validated['driver_id'] = $currentBooking->driver_id;
            
            $newBooking = $this->bookingService->swapCarForRepair($currentBooking, $validated);

            $redirectRoute = $this->bookingService->getRedirectRoute();
            
            return redirect()->route($redirectRoute)
                ->with('success', 'Car swapped for repair and new car assigned successfully!');
        } catch (\Exception $e) {
            return back()->withErrors([$e->getMessage()])->withInput();
        }
    }
}
