#!/bin/bash

# Test script for FrankenPHP Laravel setup

echo "Testing FrankenPHP Laravel setup..."

# Check if docker-compose is available
if ! command -v docker-compose &> /dev/null
then
    echo "docker-compose could not be found"
    exit 1
fi

# Check if containers are running
if ! docker-compose ps | grep -q "laravel_frankenphp.*Up"
then
    echo "FrankenPHP container is not running"
    exit 1
fi

echo "Container is running, testing API endpoint..."

# Test the API endpoint
response=$(curl -s -o /dev/null -w "%{http_code}" http://localhost:8000/api/hello)

if [ "$response" = "200" ]; then
    echo "✅ API endpoint is working correctly"
    echo "Response: $(curl -s http://localhost:8000/api/hello | grep -o '{.*}')"
else
    echo "❌ API endpoint is not working. HTTP status: $response"
    exit 1
fi

echo "FrankenPHP Laravel setup is working correctly!"