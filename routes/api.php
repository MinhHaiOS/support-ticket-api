<?php

use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\HealthController;
use Illuminate\Support\Facades\Route;

/* | API Routes */

Route::middleware('throttle:api')->group(function () {
    Route::post('/tickets', [TicketController::class , 'store']);
    Route::get('/tickets/{id}', [TicketController::class , 'show'])->whereNumber('id');
});

Route::get('/health', HealthController::class);
