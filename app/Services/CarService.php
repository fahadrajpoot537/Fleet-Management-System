<?php

namespace App\Services;

use App\Models\Car;
use App\Models\CarImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class CarService
{
    /**
     * Create a new car with images and video.
     */
    public function createCar(array $data, ?array $images = null, ?UploadedFile $video = null): Car
    {
        // Handle first image for backward compatibility
        if ($images && count($images) > 0) {
            $firstImagePath = $images[0]->store('cars/images', 'public');
            $data['image'] = $firstImagePath;
        }

        // Handle video upload
        if ($video) {
            $data['video'] = $video->store('cars/videos', 'public');
        }

        // Create car
        $car = Car::create($data);

        // Handle multiple images upload
        if ($images) {
            foreach ($images as $index => $image) {
                $imagePath = $image->store('cars/images', 'public');
                CarImage::create([
                    'car_id' => $car->id,
                    'image_path' => $imagePath,
                    'sort_order' => $index,
                ]);
            }
        }

        // Log activity
        \App\Models\ActivityLog::log('created', "Created car: {$car->make_model} ({$car->registration_number})", $car);

        return $car;
    }

    /**
     * Update an existing car.
     */
    public function updateCar(Car $car, array $data, ?array $images = null, ?UploadedFile $video = null, ?array $deleteImages = null): Car
    {
        $oldData = $car->toArray();
        $oldStatus = $car->status;

        // Handle first image for backward compatibility
        if ($images && count($images) > 0) {
            $firstImagePath = $images[0]->store('cars/images', 'public');
            $data['image'] = $firstImagePath;
        } else {
            unset($data['image']);
        }

        // Delete selected images
        if ($deleteImages) {
            $this->deleteCarImages($car, $deleteImages);
        }

        // Handle video upload
        if ($video) {
            // Delete old video if exists
            if ($car->video && Storage::disk('public')->exists($car->video)) {
                Storage::disk('public')->delete($car->video);
            }
            $data['video'] = $video->store('cars/videos', 'public');
        } else {
            unset($data['video']);
        }

        // Update car
        $car->update($data);

        // Handle new images upload
        if ($images) {
            $existingImagesCount = $car->images()->count();
            foreach ($images as $index => $image) {
                $imagePath = $image->store('cars/images', 'public');
                CarImage::create([
                    'car_id' => $car->id,
                    'image_path' => $imagePath,
                    'sort_order' => $existingImagesCount + $index,
                ]);
            }
        }

        // Log activity - filter out array values that cause issues with array_diff_assoc
        $newData = $car->fresh()->toArray();
        $changes = [];
        foreach ($newData as $key => $value) {
            if (!isset($oldData[$key])) {
                $changes[$key] = $value;
            } elseif (is_array($value) || is_array($oldData[$key])) {
                // Handle array fields like 'websites' by comparing JSON encoded values
                if (json_encode($value) !== json_encode($oldData[$key])) {
                    $changes[$key] = $value;
                }
            } elseif ($value !== $oldData[$key]) {
                $changes[$key] = $value;
            }
        }
        \App\Models\ActivityLog::log('updated', "Updated car: {$car->make_model} ({$car->registration_number})", $car, $changes);

        // Send notification if car status changed
        if (isset($data['status']) && $oldStatus !== $data['status']) {
            $this->notifyStatusChange($car, $oldStatus, $data['status']);
        }

        return $car->fresh();
    }

    /**
     * Delete a car and all associated files.
     */
    public function deleteCar(Car $car): void
    {
        // Delete all car images
        foreach ($car->images as $carImage) {
            if (Storage::disk('public')->exists($carImage->image_path)) {
                Storage::disk('public')->delete($carImage->image_path);
            }
        }

        // Delete old image if exists (backward compatibility)
        if ($car->image && Storage::disk('public')->exists($car->image)) {
            Storage::disk('public')->delete($car->image);
        }

        // Delete video if exists
        if ($car->video && Storage::disk('public')->exists($car->video)) {
            Storage::disk('public')->delete($car->video);
        }

        $carData = $car->toArray();
        $car->delete();

        // Log activity
        \App\Models\ActivityLog::log('deleted', "Deleted car: {$carData['make_model']} ({$carData['registration_number']})", null, $carData);
    }

    /**
     * Delete specific car images.
     */
    private function deleteCarImages(Car $car, array $imageIds): void
    {
        foreach ($imageIds as $imageId) {
            $carImage = CarImage::find($imageId);
            if ($carImage && $carImage->car_id == $car->id) {
                if (Storage::disk('public')->exists($carImage->image_path)) {
                    Storage::disk('public')->delete($carImage->image_path);
                }
                $carImage->delete();
            }
        }
    }

    /**
     * Notify all users about car status change.
     */
    private function notifyStatusChange(Car $car, string $oldStatus, string $newStatus): void
    {
        try {
            $user = auth()->user();
            $carLink = $user->isAdmin() 
                ? route('admin.cars.show', $car->id)
                : ($user->isManager() ? route('manager.cars.show', $car->id) : route('employee.cars.show', $car->id));
            
            \App\Models\Notification::notifyAll(
                'car_status_changed',
                'Car Status Changed',
                "Car {$car->make_model} ({$car->registration_number}) status has been changed from " . ucfirst($oldStatus) . " to " . ucfirst($newStatus),
                $carLink,
                ['car_id' => $car->id, 'old_status' => $oldStatus, 'new_status' => $newStatus]
            );
        } catch (\Exception $e) {
            Log::error('Failed to send car status notification: ' . $e->getMessage());
        }
    }

    /**
     * Get redirect route based on user role.
     */
    public function getRedirectRoute(): string
    {
        $user = auth()->user();
        return $user->isAdmin() ? 'admin.cars.index' : ($user->isManager() ? 'manager.cars.index' : 'employee.cars.index');
    }
}

