<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    /**
     * Return a list of cars.
     * Supports optional query parameters:
     *  - group_by=type  => groups results by `fuel_type`
     *  - fuel_type=petrol|diesel|...  => filter by fuel type
     *  - status=available|rented|repair|sold|rent_to_buy => filter by status
     *  - website=mottocars|arrowcarhire => filter by website
     *  - paginate=1 and per_page=15 => paginated response
     */
    public function index(Request $request)
    {
        $query = Car::query();

        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->query('fuel_type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('website')) {
            $website = trim($request->query('website'));
            // Simple LIKE query - works on all MySQL versions
            $query->where('websites', 'LIKE', '%"' . $website . '"%');
        }

        // eager load images
        $cars = $query->with('images')->get();

        // Map to arrays and include image URLs
        $data = $cars->map(function (Car $car) {
    $arr = $car->toArray();

    // ensure websites field is included
    $arr['websites'] = $car->websites;

    // add images array of URLs
    $arr['images'] = $car->images->map(function ($img) {
        return Storage::url($img->image_path);
    })->values();

    // primary image
    if (!empty($car->image)) {
        $arr['primary_image_url'] = Storage::url($car->image);
    } else {
        $arr['primary_image_url'] = $arr['images'][0] ?? null;
    }

    return $arr;
});


        // grouping
        $groupBy = $request->query('group_by');
        if ($groupBy === 'type' || $groupBy === 'fuel_type') {
            $grouped = $data->groupBy('fuel_type')->map(function ($items) {
                return $items->values();
            });

            return response()->json([
                'success' => true,
                'grouped_by' => 'fuel_type',
                'total_groups' => $grouped->count(),
                'data' => $grouped,
            ]);
        }

        return response()->json([
            'success' => true,
            'total' => $data->count(),
            'data' => $data,
        ]);
    }
}
