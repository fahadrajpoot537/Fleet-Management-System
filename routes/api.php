<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * API Routes
 *
 * This file provides a simple JSON API for Cars used by external developers.
 */

Route::get('/cars', [\App\Http\Controllers\Api\CarController::class, 'index']);
