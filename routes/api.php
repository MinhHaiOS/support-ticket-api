<?php

use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

/* | API Routes */

/*
 |--------------------------------------------------------------------------
 | API Version 1
 |--------------------------------------------------------------------------
 |
 | All versioned API endpoints are prefixed with /v1
 | This allows for future API versions without breaking existing clients
 |
 */
Route::prefix('v1')->middleware('throttle:api')->group(function () {
    Route::post('/tickets', [TicketController::class, 'store']);
    Route::get('/tickets/{id}', [TicketController::class, 'show'])->whereNumber('id');
});

/*
 |--------------------------------------------------------------------------
 | Health Check (Unversioned)
 |--------------------------------------------------------------------------
 |
 | Health check endpoint is not versioned as it's for system monitoring
 |
 */
Route::get('/health', HealthController::class);
