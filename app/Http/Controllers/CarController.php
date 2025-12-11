<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Services\CarService;
use Illuminate\Http\Request;

class CarController extends Controller
{
    protected $carService;

    public function __construct(CarService $carService)
    {
        $this->carService = $carService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Car::with(['images', 'activeBooking.driver']);
        
        // Filter by status if provided
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter by expiry type if provided (mot, phv, road_tax)
        // Show cars expiring within next 1 month (e.g., if MOT expires on 15 Jan, show from 15 Dec)
        if ($request->has('expiry_type') && $request->expiry_type) {
            $oneMonthFromNow = now()->addMonth()->endOfDay();
            $today = now()->startOfDay();
            
            switch ($request->expiry_type) {
                case 'mot':
                    $query->whereNotNull('mot')
                          ->where('mot', '>=', $today)
                          ->where('mot', '<=', $oneMonthFromNow);
                    break;
                case 'phv':
                    $query->whereNotNull('phv')
                          ->where('phv', '>=', $today)
                          ->where('phv', '<=', $oneMonthFromNow);
                    break;
                case 'road_tax':
                    $query->whereNotNull('road_tax')
                          ->where('road_tax', '>=', $today)
                          ->where('road_tax', '<=', $oneMonthFromNow);
                    break;
            }
        }
        
        $cars = $query->latest()->paginate(15);
        return view('admin.cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCarRequest $request)
    {
        $validated = $request->validated();
        
        $images = $request->hasFile('images') ? $request->file('images') : null;
        $video = $request->hasFile('video') ? $request->file('video') : null;

        $this->carService->createCar($validated, $images, $video);

        $redirectRoute = $this->carService->getRedirectRoute();
        
        return redirect()->route($redirectRoute)
            ->with('success', 'Car added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = Car::with(['images', 'activeBooking.driver', 'bookings.driver'])->findOrFail($id);
        return view('admin.cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $car = Car::with('images')->findOrFail($id);
        return view('admin.cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest $request, string $id)
    {
        $car = Car::findOrFail($id);
        
        $validated = $request->validated();
        
        $images = $request->hasFile('images') ? $request->file('images') : null;
        $video = $request->hasFile('video') ? $request->file('video') : null;
        $deleteImages = $request->has('delete_images') ? $request->delete_images : null;

        $this->carService->updateCar($car, $validated, $images, $video, $deleteImages);

        $redirectRoute = $this->carService->getRedirectRoute();
        
        return redirect()->route($redirectRoute)
            ->with('success', 'Car updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = Car::findOrFail($id);
        
        $this->carService->deleteCar($car);

        $redirectRoute = $this->carService->getRedirectRoute();
        
        return redirect()->route($redirectRoute)
            ->with('success', 'Car deleted successfully!');
    }

    /**
     * Update car status via AJAX request.
     */
    public function updateStatus(Request $request, string $id)
    {
        $car = Car::findOrFail($id);
        
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:available,rented,repair,sold,rent_to_buy'],
            'status_reason' => ['nullable', 'string', 'max:1000'],
        ]);
        
        $car->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
            'status' => $car->status,
            'status_reason' => $car->status_reason,
        ]);
    }
}
