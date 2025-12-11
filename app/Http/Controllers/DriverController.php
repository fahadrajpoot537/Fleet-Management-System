<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Http\Requests\StoreDriverRequest;
use App\Http\Requests\UpdateDriverRequest;
use App\Services\DriverService;

class DriverController extends Controller
{
    protected $driverService;

    public function __construct(DriverService $driverService)
    {
        $this->driverService = $driverService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $drivers = Driver::with(['images', 'activeBooking.car'])->latest()->paginate(15);
        return view('admin.drivers.index', compact('drivers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.drivers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreDriverRequest $request)
    {
        $validated = $request->validated();
        $images = $request->hasFile('images') ? $request->file('images') : null;

        $this->driverService->createDriver($validated, $images);

        $redirectRoute = $this->driverService->getRedirectRoute();
        
        return redirect()->route($redirectRoute)
            ->with('success', 'Driver added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $driver = Driver::with(['images', 'activeBooking.car', 'bookings.car'])->findOrFail($id);
        return view('admin.drivers.show', compact('driver'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $driver = Driver::with('images')->findOrFail($id);
        return view('admin.drivers.edit', compact('driver'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateDriverRequest $request, string $id)
    {
        $driver = Driver::findOrFail($id);
        
        $validated = $request->validated();
        $images = $request->hasFile('images') ? $request->file('images') : null;
        $deleteImages = $request->has('delete_images') ? $request->delete_images : null;

        $this->driverService->updateDriver($driver, $validated, $images, $deleteImages);

        $redirectRoute = $this->driverService->getRedirectRoute();
        
        return redirect()->route($redirectRoute)
            ->with('success', 'Driver updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $driver = Driver::findOrFail($id);
        
        $this->driverService->deleteDriver($driver);

        $redirectRoute = $this->driverService->getRedirectRoute();
        
        return redirect()->route($redirectRoute)
            ->with('success', 'Driver deleted successfully!');
    }
}
