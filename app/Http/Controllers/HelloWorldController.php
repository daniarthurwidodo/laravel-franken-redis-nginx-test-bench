<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;

class HelloWorldController extends Controller
{
    public function index()
    {
        // Try to get the response from cache
        $cachedResponse = Cache::get('hello_world_response');
        
        if ($cachedResponse) {
            return response()->json([
                'message' => $cachedResponse['message'],
                'cached' => true,
                'timestamp' => now()->toISOString()
            ]);
        }
        
        // If not in cache, generate the response
        $response = [
            'message' => 'Hello World',
            'cached' => false,
            'timestamp' => now()->toISOString()
        ];
        
        // Store in cache for 1 minute
        Cache::put('hello_world_response', $response, 60);
        
        return response()->json($response);
    }
}