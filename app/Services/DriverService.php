<?php

namespace App\Services;

use App\Models\Driver;
use App\Models\DriverImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class DriverService
{
    /**
     * Create a new driver with images.
     */
    public function createDriver(array $data, ?array $images = null): Driver
    {
        $driver = Driver::create($data);

        // Handle multiple images upload
        if ($images) {
            foreach ($images as $index => $image) {
                $imagePath = $image->store('drivers/documents', 'public');
                DriverImage::create([
                    'driver_id' => $driver->id,
                    'image_path' => $imagePath,
                    'sort_order' => $index,
                ]);
            }
        }

        // Log activity
        \App\Models\ActivityLog::log('created', "Created driver: {$driver->name} ({$driver->phone})", $driver);

        // Send notification to all users
        $this->notifyDriverAdded($driver);

        return $driver;
    }

    /**
     * Update an existing driver.
     */
    public function updateDriver(Driver $driver, array $data, ?array $images = null, ?array $deleteImages = null): Driver
    {
        $oldData = $driver->toArray();

        // Delete selected images
        if ($deleteImages) {
            $this->deleteDriverImages($driver, $deleteImages);
        }

        // Update driver
        $driver->update($data);

        // Handle new images upload
        if ($images) {
            $existingImagesCount = $driver->images()->count();
            foreach ($images as $index => $image) {
                $imagePath = $image->store('drivers/documents', 'public');
                DriverImage::create([
                    'driver_id' => $driver->id,
                    'image_path' => $imagePath,
                    'sort_order' => $existingImagesCount + $index,
                ]);
            }
        }

        // Log activity
        $changes = array_diff_assoc($driver->fresh()->toArray(), $oldData);
        \App\Models\ActivityLog::log('updated', "Updated driver: {$driver->name} ({$driver->phone})", $driver, $changes);

        return $driver->fresh();
    }

    /**
     * Delete a driver and all associated files.
     */
    public function deleteDriver(Driver $driver): void
    {
        // Delete all driver images
        foreach ($driver->images as $driverImage) {
            if (Storage::disk('public')->exists($driverImage->image_path)) {
                Storage::disk('public')->delete($driverImage->image_path);
            }
        }

        $driverData = $driver->toArray();
        $driver->delete();

        // Log activity
        \App\Models\ActivityLog::log('deleted', "Deleted driver: {$driverData['name']} ({$driverData['phone']})", null, $driverData);
    }

    /**
     * Delete specific driver images.
     */
    private function deleteDriverImages(Driver $driver, array $imageIds): void
    {
        foreach ($imageIds as $imageId) {
            $driverImage = DriverImage::find($imageId);
            if ($driverImage && $driverImage->driver_id == $driver->id) {
                if (Storage::disk('public')->exists($driverImage->image_path)) {
                    Storage::disk('public')->delete($driverImage->image_path);
                }
                $driverImage->delete();
            }
        }
    }

    /**
     * Notify all users about new driver.
     */
    private function notifyDriverAdded(Driver $driver): void
    {
        try {
            $user = auth()->user();
            $driverLink = $user->isAdmin() 
                ? route('admin.drivers.show', $driver->id)
                : ($user->isManager() ? route('manager.drivers.show', $driver->id) : route('employee.drivers.show', $driver->id));
            
            \App\Models\Notification::notifyAll(
                'driver_added',
                'New Driver Added',
                "A new driver {$driver->name} has been added to the system. Phone: {$driver->phone}",
                $driverLink,
                ['driver_id' => $driver->id]
            );
        } catch (\Exception $e) {
            Log::error('Failed to send driver notification: ' . $e->getMessage());
        }
    }

    /**
     * Get redirect route based on user role.
     */
    public function getRedirectRoute(): string
    {
        $user = auth()->user();
        return $user->isAdmin() ? 'admin.drivers.index' : ($user->isManager() ? 'manager.drivers.index' : 'employee.drivers.index');
    }
}

