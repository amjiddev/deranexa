@echo off
title DeraNexa - Queue Workers Manager
color 0A

echo.
echo ========================================
echo   DeraNexa Queue Workers Manager
echo ========================================
echo.
echo Starting queue workers in separate windows...
echo.

REM Start High Priority Queue Worker
echo [1/5] Starting HIGH priority queue worker...
start "Queue-HIGH" cmd /k "color 0C && title Queue Worker - HIGH && php artisan queue:work redis --queue=high --tries=3 --timeout=60 --sleep=3 --max-jobs=100"
timeout /t 1 /nobreak >nul

REM Start Emails Queue Worker
echo [2/5] Starting EMAILS queue worker...
start "Queue-EMAILS" cmd /k "color 0E && title Queue Worker - EMAILS && php artisan queue:work redis --queue=emails --tries=3 --timeout=120 --sleep=3 --max-jobs=50"
timeout /t 1 /nobreak >nul

REM Start Notifications Queue Worker
echo [3/5] Starting NOTIFICATIONS queue worker...
start "Queue-NOTIFICATIONS" cmd /k "color 0B && title Queue Worker - NOTIFICATIONS && php artisan queue:work redis --queue=notifications --tries=3 --timeout=90 --sleep=3 --max-jobs=100"
timeout /t 1 /nobreak >nul

REM Start Images Queue Worker
echo [4/5] Starting IMAGES queue worker...
start "Queue-IMAGES" cmd /k "color 0D && title Queue Worker - IMAGES && php artisan queue:work redis --queue=images --tries=2 --timeout=180 --sleep=5 --max-jobs=20"
timeout /t 1 /nobreak >nul

REM Start Default Queue Worker
echo [5/5] Starting DEFAULT queue worker...
start "Queue-DEFAULT" cmd /k "color 0A && title Queue Worker - DEFAULT && php artisan queue:work redis --queue=default,listeners --tries=3 --timeout=90 --sleep=3 --max-jobs=100"
timeout /t 1 /nobreak >nul

echo.
echo ========================================
echo   All Queue Workers Started!
echo ========================================
echo.
echo Workers running in separate windows:
echo   - HIGH Priority (Red)
echo   - EMAILS (Yellow)
echo   - NOTIFICATIONS (Cyan)
echo   - IMAGES (Purple)
echo   - DEFAULT + LISTENERS (Green)
echo.
echo To stop workers: Close each window or press Ctrl+C
echo.
echo Queue Management Commands:
echo   php artisan queue:failed      - View failed jobs
echo   php artisan queue:retry all   - Retry failed jobs
echo   php artisan queue:flush       - Clear failed jobs
echo   php artisan queue:restart     - Restart all workers
echo.
pause
