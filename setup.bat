@echo off
echo Setting up E2E Logs API...
echo.

echo 1. Installing dependencies...
composer install

echo.
echo 2. Copying environment file...
copy .env.example .env

echo.
echo 3. Generating application key...
php artisan key:generate

echo.
echo 4. Please edit .env file with your database credentials:
echo    - Set DB_DATABASE=e2elogs
echo    - Set DB_USERNAME=root  
echo    - Set DB_PASSWORD=your_password
echo.
echo 5. Create MySQL database 'e2elogs' in your database
echo.
echo 6. Run: php artisan migrate
echo.
echo 7. Start server: php artisan serve
echo.
echo Setup complete! Edit .env and run migrations next.
pause
