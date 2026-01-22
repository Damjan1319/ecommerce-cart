@echo off
title E-Commerce Cart - Pokretanje
color 0A
echo ========================================
echo   POKRETANJE E-COMMERCE PROJEKTA
echo ========================================
echo.

cd /d "%~dp0"

echo [1/3] Pokretanje XAMPP Control Panel...
start "" "C:\xampp\xampp-control.exe"
echo.
echo Molimo proverite da li je Apache pokrenut u XAMPP Control Panel-u.
echo Ako nije, kliknite "Start" pored Apache.
echo.
timeout /t 3 /nobreak >nul
echo.

echo [2/3] Pokretanje Queue Worker...
start "Queue Worker" cmd /k "cd /d %CD% && title Queue Worker && echo Queue Worker pokrenut... && php artisan queue:work"
timeout /t 2 /nobreak >nul
echo.

echo [3/3] Pokretanje Vite Dev Server...
start "Vite Dev Server" cmd /k "cd /d %CD% && title Vite Dev Server && echo Vite Dev Server pokrenut... && npm run dev"
timeout /t 2 /nobreak >nul
echo.

echo ========================================
echo   PROJEKAT POKRENUT!
echo ========================================
echo.
echo Otvorite browser i idite na:
echo.
echo   http://localhost
echo   ili
echo   http://127.0.0.1
echo.
echo Za prijavu koristite:
echo   Email: admin@example.com
echo   Password: password
echo.
echo ========================================
echo.
echo Napomena:
echo   - Apache mora biti pokrenut u XAMPP Control Panel-u
echo   - Queue Worker i Vite su pokrenuti u zasebnim prozorima
echo   - Za zaustavljanje, zatvorite prozore ili zaustavite Apache
echo.
pause
