@echo off
title DeraNexa - Laravel Octane Server
color 0A

echo.
echo ========================================
echo   DeraNexa Laravel Octane Server
echo ========================================
echo.
echo Starting Octane server with RoadRunner...
echo.
echo Configuration:
echo   - Server: RoadRunner
echo   - Host: 127.0.0.1
echo   - Port: 8000
echo   - Workers: 4
echo   - Max Requests per Worker: 500
echo.
echo Server will be available at: http://127.0.0.1:8000
echo.
echo ========================================
echo.

php artisan octane:start --server=roadrunner --host=127.0.0.1 --port=8000 --workers=4 --max-requests=500

pause
