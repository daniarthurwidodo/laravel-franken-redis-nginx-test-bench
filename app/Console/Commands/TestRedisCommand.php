<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class TestRedisCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'redis:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Redis connection and caching';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Redis connection and caching...');
        
        // Test direct Redis connection
        try {
            $redis = app()->make('redis');
            $redis->ping();
            $this->info('✓ Direct Redis connection successful');
        } catch (\Exception $e) {
            $this->error('✗ Direct Redis connection failed: ' . $e->getMessage());
            return 1;
        }
        
        // Test cache facade
        try {
            Cache::put('test_key', 'Hello from Laravel Cache!', 60);
            $value = Cache::get('test_key');
            $this->info('✓ Cache facade working: ' . $value);
        } catch (\Exception $e) {
            $this->error('✗ Cache facade failed: ' . $e->getMessage());
            return 1;
        }
        
        // Test retrieving all keys
        try {
            $keys = Redis::keys('*');
            $this->info('✓ Redis keys retrieved: ' . count($keys) . ' keys found');
        } catch (\Exception $e) {
            $this->error('✗ Redis keys retrieval failed: ' . $e->getMessage());
            return 1;
        }
        
        $this->info('All Redis tests passed!');
        return 0;
    }
}