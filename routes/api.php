<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * API Routes
 *
 * This file provides a simple JSON API for Cars used by external developers.
 */

Route::get('/cars', [\App\Http\Controllers\Api\CarController::class, 'index']);

/**
 * Website Cars API
 * 
 * Endpoints for external websites (ArrowCarHire, MottoCars)
 * 
 * GET /api/website-cars - Get all website cars
 * GET /api/website-cars/{website} - Get cars for specific website (arrowcarhire or mottocars)
 * GET /api/website-cars/car/{id} - Get single car details
 */
Route::prefix('website-cars')->group(function () {
    // Get all cars (with optional website filter via query param)
    Route::get('/', [\App\Http\Controllers\Api\WebsiteCarApiController::class, 'all']);
    
    // Get cars for specific website
    Route::get('/{website}', [\App\Http\Controllers\Api\WebsiteCarApiController::class, 'index'])
        ->where('website', 'arrowcarhire|mottocars');
    
    // Get single car details
    Route::get('/car/{id}', [\App\Http\Controllers\Api\WebsiteCarApiController::class, 'show']);
});
