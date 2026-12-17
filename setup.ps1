$ErrorActionPreference = "Stop"

Write-Host "=== Setup Website SMAS MANBAUL HUDA ===" -ForegroundColor Cyan

New-Item -ItemType Directory -Force -Path "public\images", "public\uploads" | Out-Null

$eraporImages = "c:\Users\muham\.gemini\antigravity\scratch\erapor-sma\public\images"
Copy-Item -Force "$eraporImages\logo-sekolah.jpg" "public\images\logo-sekolah.jpg"
Copy-Item -Force "$eraporImages\halaman-sekolah.jpeg" "public\images\halaman-sekolah.jpeg"

if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
}

if ((Test-Path "database\database.sqlite") -and ((Get-Item "database\database.sqlite").Length -lt 100)) {
    Remove-Item -Force "database\database.sqlite"
}
if (-not (Test-Path "database\database.sqlite")) {
    [System.IO.File]::WriteAllBytes((Join-Path $PWD "database\database.sqlite"), [byte[]]@())
}

composer install --no-interaction
php artisan key:generate --force
php artisan migrate --seed --force

Write-Host "Selesai! Jalankan: php artisan serve" -ForegroundColor Green
Write-Host "Back Office: http://127.0.0.1:8000/login (admin / admin123)" -ForegroundColor Yellow
