@echo off
echo ============================================================
echo   Menjalankan Website Sekolah + e-Rapor SMAS MANBAUL HUDA
echo ============================================================

echo Membersihkan proses PHP server lama di port 8000 dan 8001...
if exist "%SystemRoot%\System32\WindowsPowerShell\v1.0\powershell.exe" (
    "%SystemRoot%\System32\WindowsPowerShell\v1.0\powershell.exe" -NoProfile -Command "Get-CimInstance Win32_Process -Filter \"Name='php.exe'\" | Where-Object { $_.CommandLine -like '*artisan serve*' -or $_.CommandLine -like '*127.0.0.1:8000*' -or $_.CommandLine -like '*127.0.0.1:8001*' } | ForEach-Object { Stop-Process -Id $_.ProcessId -Force -ErrorAction SilentlyContinue }" >nul 2>&1
)

netstat -ano | findstr ":8001 " | findstr "LISTENING" >nul 2>&1
if not errorlevel 1 (
    taskkill /F /IM php.exe >nul 2>&1
)
netstat -ano | findstr ":8000 " | findstr "LISTENING" >nul 2>&1
if not errorlevel 1 (
    taskkill /F /IM php.exe >nul 2>&1
)

timeout /t 1 /nobreak >nul

echo [1/2] Menyalakan Server e-Rapor di http://127.0.0.1:8001 ...
start "e-Rapor SMAS Manbaul Huda (Port 8001)" "%~dp0start-erapor-8001.bat"

timeout /t 2 /nobreak >nul

echo [2/2] Menyalakan Website Sekolah di http://127.0.0.1:8000 ...
echo Menu Raport pada website otomatis terhubung ke e-Rapor!
cd /d "%~dp0"
php artisan serve --host=127.0.0.1 --port=8000 --tries=1
