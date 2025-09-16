<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HelloWorldController;

Route::get('/hello', [HelloWorldController::class, 'index']);

// Add a specific route for testing Redis caching
Route::get('/cache-test', function () {
    // Store a value in cache
    \Illuminate\Support\Facades\Cache::put('test_key', 'Hello from Redis!', 60);
    
    // Retrieve the value from cache
    $value = \Illuminate\Support\Facades\Cache::get('test_key');
    
    return response()->json([
        'cached_value' => $value,
        'timestamp' => now()->toISOString()
    ]);
});

// Add a route to check Redis connection
Route::get('/redis-status', function () {
    try {
        $redis = app()->make('redis');
        $pong = $redis->ping();
        return response()->json([
            'status' => 'connected',
            'pong' => $pong,
            'driver' => config('cache.default'),
            'redis_host' => config('database.redis.default.host'),
            'redis_port' => config('database.redis.default.port')
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'driver' => config('cache.default')
        ], 500);
    }
});