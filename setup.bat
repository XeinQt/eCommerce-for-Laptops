@echo off
echo Setting up Laravel project...
echo.

echo Creating bootstrap/cache directory if needed...
if not exist "bootstrap\cache" mkdir "bootstrap\cache"

echo Creating storage directories...
if not exist "storage\framework\cache" mkdir "storage\framework\cache"
if not exist "storage\framework\sessions" mkdir "storage\framework\sessions"
if not exist "storage\framework\views" mkdir "storage\framework\views"
if not exist "storage\logs" mkdir "storage\logs"

echo Setting permissions...
icacls "bootstrap\cache" /grant Users:F /T >nul 2>&1
icacls "storage" /grant Users:F /T >nul 2>&1

echo.
echo Running migrations...
php artisan migrate --force

echo.
echo Seeding database...
php artisan db:seed

echo.
echo Creating storage link...
php artisan storage:link

echo.
echo Setup complete!
echo.
echo You can now run: php artisan serve
pause

