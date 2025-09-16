<?php
echo "Testing Redis connection...\n";

// Test if Redis extension is loaded
if (extension_loaded('redis')) {
    echo "Redis extension is loaded.\n";
    
    // Try to connect to Redis
    $redis = new Redis();
    try {
        // Connect to Redis server (using the Docker service name)
        $redis->connect('redis', 6379);
        echo "Connected to Redis successfully.\n";
        
        // Test setting and getting a value
        $redis->set('test_key', 'Hello from Redis!');
        $value = $redis->get('test_key');
        echo "Retrieved value: " . $value . "\n";
        
        echo "Redis is working correctly!\n";
    } catch (Exception $e) {
        echo "Failed to connect to Redis: " . $e->getMessage() . "\n";
    }
} else {
    echo "Redis extension is not loaded.\n";
}
?>