@echo off
echo ====================================================
echo   Setup Website Resmi SMAS MANBAUL HUDA (Laravel)
echo ====================================================

if not exist "public\images" mkdir "public\images"
if not exist "public\uploads" mkdir "public\uploads"

echo [1/5] Menyalin logo dan gambar halaman sekolah dari e-Rapor...
copy /Y "c:\Users\muham\.gemini\antigravity\scratch\erapor-sma\public\images\logo-sekolah.jpg" "public\images\logo-sekolah.jpg"
copy /Y "c:\Users\muham\.gemini\antigravity\scratch\erapor-sma\public\images\halaman-sekolah.jpeg" "public\images\halaman-sekolah.jpeg"

if not exist ".env" (
    copy ".env.example" ".env"
)

echo [2/5] Menginstal dependency Laravel via Composer...
call composer install --no-interaction
if errorlevel 1 (
    echo Gagal menjalankan composer install. Pastikan PHP dan Composer sudah terpasang.
    pause
    exit /b 1
)

echo [3/5] Membuat APP_KEY...
php artisan key:generate --force
if errorlevel 1 (
    echo Gagal membuat APP_KEY.
    pause
    exit /b 1
)

echo [4/5] Menjalankan migrasi database dan seeder data awal...
if exist "database\database.sqlite" (
    for %%A in ("database\database.sqlite") do if %%~zA LSS 100 del /f /q "database\database.sqlite"
)
if not exist "database\database.sqlite" type nul > "database\database.sqlite"
php artisan migrate --seed --force
if errorlevel 1 (
    echo Gagal menjalankan migrasi database. Periksa konfigurasi database atau ekstensi PHP di .env.
    pause
    exit /b 1
)

echo [5/5] Menjalankan Website Sekolah (8000) dan e-Rapor (8001)...
echo Login Back Office: http://127.0.0.1:8000/login (username: admin, password: admin123)
if exist "C:\Users\muham\.gemini\antigravity\scratch\erapor-sma\artisan" (
    start "e-Rapor SMAS Manbaul Huda (Port 8001)" "%~dp0start-erapor-8001.bat"
)
php artisan serve --host=127.0.0.1 --port=8000
