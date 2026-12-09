@echo off
title DeraNexa - Development Environment
color 0A

echo.
echo ============================================
echo   DeraNexa Development Environment Starter
echo ============================================
echo.
echo This will start:
echo   1. Redis Server (if not running)
echo   2. Queue Workers (5 separate windows)
echo   3. Laravel Octane Server
echo.
echo ============================================
echo.

REM Check if Redis is running
echo Checking Redis server...
redis-cli ping >nul 2>&1
if %errorlevel% neq 0 (
    echo [!] Redis is not running. Please start Redis first.
    echo.
    echo To start Redis:
    echo   - If installed as service: net start Redis
    echo   - If manual: redis-server
    echo.
    pause
    exit /b 1
)
echo [✓] Redis is running
echo.

REM Start Queue Workers
echo Starting queue workers...
call start-queue-workers.bat
timeout /t 2 /nobreak >nul

REM Clear and optimize
echo.
echo Optimizing application...
php artisan config:clear >nul 2>&1
php artisan cache:clear >nul 2>&1
php artisan config:cache >nul 2>&1
php artisan route:cache >nul 2>&1
php artisan view:cache >nul 2>&1
echo [✓] Application optimized
echo.

REM Start Octane
echo Starting Octane server...
echo.
php artisan octane:start --server=roadrunner --host=127.0.0.1 --port=8000 --workers=4 --watch

pause
