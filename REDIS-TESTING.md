# Laravel FrankenPHP Redis Test Bench

This project demonstrates how to set up Redis as a caching layer in a Laravel application using FrankenPHP in Docker containers.

## Setup

1. Make sure Docker is running properly on your system.

2. (Optional) Run the environment diagnostic script to check your system:
   - Windows: Run `docker-diag.bat`
   - PowerShell: Run `docker-diag.ps1`

3. Build and start the containers:
   ```bash
   docker-compose up -d --build
   ```

## Testing Redis

Once the containers are running, you can test the Redis implementation in several ways:

### 1. API Endpoints

The application includes several API endpoints to test Redis caching:

- `GET /api/hello` - Tests basic caching with the Hello World controller
- `GET /api/cache-test` - Tests storing and retrieving values from cache
- `GET /api/redis-status` - Checks Redis connection status

### 2. Laravel Command

Run the custom Redis test command:
```bash
docker-compose exec app php artisan redis:test
```

### 3. Direct PHP Script

Run the test script:
```bash
docker-compose exec app php test-redis.php
```

## Configuration

The Redis configuration is set up in the following files:

- `.env` - Sets `CACHE_DRIVER=redis` and `REDIS_HOST=redis`
- `config/database.php` - Configures Redis connections
- `config/cache.php` - Sets up Redis as a cache store
- `docker-compose.yml` - Defines the Redis service
- `Dockerfile` - Installs the Redis PHP extension

## Expected Results

When everything is working correctly, you should see:

1. Redis extension loaded in PHP
2. Successful connection to Redis server
3. Cache operations working properly
4. API endpoints returning cached data with cache indicators

## Troubleshooting

If you encounter issues:

1. Make sure all containers are running:
   ```bash
   docker-compose ps
   ```

2. Check the logs for any errors:
   ```bash
   docker-compose logs app
   docker-compose logs redis
   ```

3. Verify Redis connection from within the app container:
   ```bash
   docker-compose exec app redis-cli -h redis ping
   ```

4. Ensure ports are not being used by other processes:
   ```bash
   netstat -ano | findstr :8000
   ```

5. If you encounter Docker-related issues, try running the troubleshooting scripts:
   - Windows: Run `docker-troubleshoot.bat`
   - PowerShell: Run `docker-troubleshoot.ps1`

6. For the specific error you encountered:
   ```
   unable to get image 'redis:alpine': error during connect: Get "http://%2F%2F.%2Fpipe%2FdockerDesktopLinuxEngine/v1.48/images/redis:alpine/json": open //./pipe/dockerDesktopLinuxEngine: The system cannot find the file specified.
   ```
   This typically means Docker Desktop's Linux container engine isn't running properly:
   - Close Docker Desktop completely
   - Restart Docker Desktop as an administrator
   - Ensure it's set to use Linux containers (not Windows containers)
   - If the issue persists, try resetting Docker to factory defaults