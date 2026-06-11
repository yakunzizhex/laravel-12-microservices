<?php

use Illuminate\Support\Facades\Route;

Route::prefix('api/v1')->group(function () {
    // Health check endpoint
    Route::get('/health', function () {
        return response()->json([
            'status' => 'ok',
            'message' => 'Service is running',
            'timestamp' => now(),
        ]);
    });

    // Service routes will be added here
    // Route::apiResource('users', 'UserController');
    // Route::apiResource('products', 'ProductController');
});
