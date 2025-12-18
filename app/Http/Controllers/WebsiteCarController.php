<?php

namespace App\Http\Controllers;

use App\Models\WebsiteCar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteCarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = WebsiteCar::query();

        // Filter by website
        if ($request->has('website') && $request->website) {
            $query->forWebsite($request->website);
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $websiteCars = $query->orderBy('sort_order')->orderBy('created_at', 'desc')->get();

        return view('admin.website-cars.index', compact('websiteCars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.website-cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'make_model' => 'required|string|max:255',
            'years' => 'nullable|array',
            'years.*' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'nullable|string|max:100',
            'seating_capacity' => 'nullable|integer|min:1|max:50',
            'fuel_type' => 'nullable|string|in:petrol,diesel,electric,hybrid',
            'weekly_price' => 'nullable|numeric|min:0',
            'websites' => 'required|array|min:1',
            'websites.*' => 'string|in:arrowcarhire,mottocars',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description' => 'nullable|string|max:2000',
            'features' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Handle main image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('website-cars', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery')) {
            $galleryPaths = [];
            foreach ($request->file('gallery') as $image) {
                $galleryPaths[] = $image->store('website-cars/gallery', 'public');
            }
            $validated['gallery'] = $galleryPaths;
        }

        // Filter out empty years
        if (isset($validated['years'])) {
            $validated['years'] = array_filter($validated['years'], fn($y) => !empty($y));
            $validated['years'] = array_values($validated['years']);
        }

        $validated['is_active'] = $request->has('is_active');

        WebsiteCar::create($validated);

        return redirect()->route('admin.website-cars.index')
            ->with('success', 'Website car added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(WebsiteCar $websiteCar)
    {
        return view('admin.website-cars.show', compact('websiteCar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(WebsiteCar $websiteCar)
    {
        return view('admin.website-cars.edit', compact('websiteCar'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, WebsiteCar $websiteCar)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'make_model' => 'required|string|max:255',
            'years' => 'nullable|array',
            'years.*' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'color' => 'nullable|string|max:100',
            'seating_capacity' => 'nullable|integer|min:1|max:50',
            'fuel_type' => 'nullable|string|in:petrol,diesel,electric,hybrid',
            'weekly_price' => 'nullable|numeric|min:0',
            'websites' => 'required|array|min:1',
            'websites.*' => 'string|in:arrowcarhire,mottocars',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'gallery.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'description' => 'nullable|string|max:2000',
            'features' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Handle main image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($websiteCar->image) {
                Storage::disk('public')->delete($websiteCar->image);
            }
            $validated['image'] = $request->file('image')->store('website-cars', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery')) {
            $galleryPaths = $websiteCar->gallery ?? [];
            foreach ($request->file('gallery') as $image) {
                $galleryPaths[] = $image->store('website-cars/gallery', 'public');
            }
            $validated['gallery'] = $galleryPaths;
        }

        // Filter out empty years
        if (isset($validated['years'])) {
            $validated['years'] = array_filter($validated['years'], fn($y) => !empty($y));
            $validated['years'] = array_values($validated['years']);
        }

        $validated['is_active'] = $request->has('is_active');

        $websiteCar->update($validated);

        return redirect()->route('admin.website-cars.index')
            ->with('success', 'Website car updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(WebsiteCar $websiteCar)
    {
        // Delete images
        if ($websiteCar->image) {
            Storage::disk('public')->delete($websiteCar->image);
        }
        if ($websiteCar->gallery) {
            foreach ($websiteCar->gallery as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $websiteCar->delete();

        return redirect()->route('admin.website-cars.index')
            ->with('success', 'Website car deleted successfully.');
    }

    /**
     * Toggle active status
     */
    public function toggleStatus(WebsiteCar $websiteCar)
    {
        $websiteCar->update(['is_active' => !$websiteCar->is_active]);

        return response()->json([
            'success' => true,
            'is_active' => $websiteCar->is_active,
            'message' => $websiteCar->is_active ? 'Car activated' : 'Car deactivated'
        ]);
    }

    /**
     * Delete gallery image
     */
    public function deleteGalleryImage(Request $request, WebsiteCar $websiteCar)
    {
        $imagePath = $request->input('image');
        $gallery = $websiteCar->gallery ?? [];

        if (($key = array_search($imagePath, $gallery)) !== false) {
            Storage::disk('public')->delete($imagePath);
            unset($gallery[$key]);
            $websiteCar->update(['gallery' => array_values($gallery)]);
        }

        return response()->json(['success' => true]);
    }
}
