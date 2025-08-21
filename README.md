# E2E Logs API

A Laravel-based REST API for storing and managing application log screenshots.

## Quick Setup

1. **Install dependencies:**
   ```bash
   composer install
   ```

2. **Configure environment:**
   ```bash
   cp .env.example .env
   # Edit .env with your database credentials
   ```

3. **Generate application key:**
   ```bash
   php artisan key:generate
   ```

4. **Configure database in .env:**
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=e2elogs
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

5. **Create database:**
   ```sql
   CREATE DATABASE e2elogs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

6. **Run migrations:**
   ```bash
   php artisan migrate
   ```

7. **Start the server:**
   ```bash
   php artisan serve
   ```

## API Usage

### Create Log Entry

**Endpoint:** `POST /api/logs`

**Request:**
```json
{
    "name": "Login Error Screenshot",
    "image_url": "https://example.com/screenshots/login-error.png"
}
```

**Response:**
```json
{
    "message": "Log created successfully",
    "data": {
        "id": 1,
        "name": "Login Error Screenshot",
        "image_url": "https://example.com/screenshots/login-error.png",
        "created_at": "2024-01-01T12:00:00.000000Z",
        "updated_at": "2024-01-01T12:00:00.000000Z"
    }
}
```

## Validation Rules

- **name**: Required string, max 255 characters
- **image_url**: Required valid URL, must be an image with allowed extensions (jpg, jpeg, png, gif, webp)

## Adding New Routes

To add new API endpoints, edit `routes/api.php`:

```php
Route::get('/logs', [LogController::class, 'index']);
Route::get('/logs/{id}', [LogController::class, 'show']);
Route::put('/logs/{id}', [LogController::class, 'update']);
Route::delete('/logs/{id}', [LogController::class, 'destroy']);
```

## Testing

Test the API with curl:

```bash
curl -X POST http://localhost:8000/api/logs \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test Screenshot",
    "image_url": "https://example.com/test.png"
  }'
```

## Features

- ✅ Laravel 12 with all modern features
- ✅ MySQL database support
- ✅ RESTful API endpoints
- ✅ Request validation with custom rules
- ✅ Image URL validation
- ✅ Easy to extend and add new features
- ✅ Built-in error handling
- ✅ Clean, maintainable code structure
