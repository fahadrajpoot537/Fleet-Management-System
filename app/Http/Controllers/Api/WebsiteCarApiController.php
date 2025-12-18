<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WebsiteCar;
use Illuminate\Http\Request;

class WebsiteCarApiController extends Controller
{
    /**
     * Get all cars for a specific website
     * 
     * @param Request $request
     * @param string $website - 'arrowcarhire' or 'mottocars'
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request, $website)
    {
        // Validate website parameter
        if (!in_array($website, ['arrowcarhire', 'mottocars'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid website. Use "arrowcarhire" or "mottocars".'
            ], 400);
        }

        $query = WebsiteCar::active()->forWebsite($website);

        // Optional filters
        if ($request->has('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        if ($request->has('seating_capacity')) {
            $query->where('seating_capacity', $request->seating_capacity);
        }

        if ($request->has('min_price')) {
            $query->where('weekly_price', '>=', $request->min_price);
        }

        if ($request->has('max_price')) {
            $query->where('weekly_price', '<=', $request->max_price);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        $query->orderBy($sortBy, $sortOrder);

        $cars = $query->get()->map(function ($car) {
            return [
                'id' => $car->id,
                'name' => $car->name,
                'make_model' => $car->make_model,
                'years' => $car->years,
                'color' => $car->color,
                'seating_capacity' => $car->seating_capacity,
                'fuel_type' => $car->fuel_type,
                'weekly_price' => $car->weekly_price,
                'description' => $car->description,
                'features' => $car->features ? explode(',', $car->features) : [],
                'image' => $car->image ? asset('storage/' . $car->image) : null,
                'gallery' => $car->gallery ? array_map(function($img) {
                    return asset('storage/' . $img);
                }, $car->gallery) : [],
            ];
        });

        return response()->json([
            'success' => true,
            'website' => $website,
            'count' => $cars->count(),
            'cars' => $cars
        ]);
    }

    /**
     * Get a single car by ID
     * 
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $car = WebsiteCar::active()->find($id);

        if (!$car) {
            return response()->json([
                'success' => false,
                'message' => 'Car not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'car' => [
                'id' => $car->id,
                'name' => $car->name,
                'make_model' => $car->make_model,
                'years' => $car->years,
                'color' => $car->color,
                'seating_capacity' => $car->seating_capacity,
                'fuel_type' => $car->fuel_type,
                'weekly_price' => $car->weekly_price,
                'description' => $car->description,
                'features' => $car->features ? explode(',', $car->features) : [],
                'websites' => $car->websites,
                'image' => $car->image ? asset('storage/' . $car->image) : null,
                'gallery' => $car->gallery ? array_map(function($img) {
                    return asset('storage/' . $img);
                }, $car->gallery) : [],
            ]
        ]);
    }

    /**
     * Get all cars for both websites
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function all(Request $request)
    {
        $query = WebsiteCar::active();

        // Optional website filter
        if ($request->has('website')) {
            $query->forWebsite($request->website);
        }

        $cars = $query->orderBy('sort_order')->get()->map(function ($car) {
            return [
                'id' => $car->id,
                'name' => $car->name,
                'make_model' => $car->make_model,
                'years' => $car->years,
                'color' => $car->color,
                'seating_capacity' => $car->seating_capacity,
                'fuel_type' => $car->fuel_type,
                'weekly_price' => $car->weekly_price,
                'websites' => $car->websites,
                'description' => $car->description,
                'features' => $car->features ? explode(',', $car->features) : [],
                'image' => $car->image ? asset('storage/' . $car->image) : null,
                'gallery' => $car->gallery ? array_map(function($img) {
                    return asset('storage/' . $img);
                }, $car->gallery) : [],
            ];
        });

        return response()->json([
            'success' => true,
            'count' => $cars->count(),
            'cars' => $cars
        ]);
    }
}
