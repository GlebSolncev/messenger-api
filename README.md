# Messenger Microservice API

Messenger API built with **Laravel 12**, **PHP 8.3**, and **Laravel Reverb** for real-time communication.

![PHP](https://img.shields.io/badge/php-8.3-blue.svg)
![ECS](https://img.shields.io/badge/style-ECS-orange.svg)

---

## Infrastructure & Containers

The project is fully containerized using a multi-container Docker architecture. Below is the list of services and their responsibilities:

| Service | Image / Stack | Description |
| :--- | :--- | :--- |
| **app** | PHP 8.3-FPM | Main API service (Domain, Business Logic, Eloquent). |
| **nginx** | Nginx Alpine | Web server serving as a reverse proxy for PHP-FPM. |
| **db** | MySQL 8.0 | Primary production-grade relational database. |
| **redis** | Redis Alpine | Key-value store for Caching, Sessions, and Queue management. |
| **reverb** | PHP 8.3 | Laravel Reverb WebSocket server for real-time events. |
| **worker** | PHP 8.3 | Background Job processor (Queue Worker). |
| **db-test** | MySQL 8.0 | Isolated database for automated testing (PHPUnit). |
| **redis-test** | Redis Alpine | Isolated Redis for testing environment. |

---

## Getting Started

### 1. Installation

Clone the repository and prepare the environment configuration:

```bash
cp .env.example .env
```

Note: Ensure DB_HOST=db and REDIS_HOST=redis are set in your .env file for Docker networking.

### 2. Build and Launch

Build the images and start all services in detached mode:

```bash
docker compose up -d --build
```

### 3. Application Initialization

Run these commands to prepare the application runtime:

```bash
# migrate
docker compose exec app php artisan migrate

# key generate
docker compose exec app php artisan key:generate
```

## Testing & Quality Control

### Automated Tests
The project uses a dedicated db-test container to prevent data pollution in the local database.
# Messenger API

```bash 
docker compose exec app php artisan test
```

### Static Analysis
We maintain Senior-level code quality using PHPStan (Level 6+).

```bash 
docker compose exec app ./vendor/bin/phpstan analyse
```

### Code Style (ECS)
Check and fix code style issues using Easy Coding Standard:

```bash 
docker compose exec app ./vendor/bin/ecs check
```


### Real-time & Queues

- WebSockets: Handled by the reverb container on port 8080.
- Queues: The worker container processes background jobs automatically.
- Logs: To monitor real-time event broadcasting or job processing:

```bash 
docker compose logs -f worker
docker compose logs -f reverb
```

### Fast-Troubleshooting

Permission Denied: If you encounter storage or cache errors:
```bash 
docker compose exec app chown -R www-data:www-data storage bootstrap/cache
```

Fatal Errors: If you see Class not found for dev packages (e.g., Pail), manually clear the bootstrap cache:
```bash
rm -f bootstrap/cache/*.php
```
