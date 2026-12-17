@echo off
echo ============================================================
echo   Upload Project ke GitHub: Website-Sekolah-Raport
echo ============================================================

cd /d "%~dp0"

where git >nul 2>&1
if errorlevel 1 (
    echo [ERROR] Git belum terpasang atau tidak ditemukan di PATH.
    echo Silakan instal Git terlebih dahulu: https://git-scm.com/download/win
    pause
    exit /b 1
)

if not exist ".git" (
    echo [1/5] Inisialisasi repository Git...
    git init
)

git branch -M main

echo [2/5] Menyiapkan file untuk commit...
git add .
git diff --cached --quiet
if not errorlevel 1 (
    echo Tidak ada perubahan baru untuk di-commit.
) else (
    git commit -m "Website Sekolah SMAS MANBAUL HUDA + Back Office CMS & Link Raport"
)

echo [3/5] Menghubungkan remote GitHub...
git remote remove origin >nul 2>&1
git remote add origin https://github.com/muhammadzaeni/Website-Sekolah-Raport.git

echo [4/5] Sinkronisasi jika repository GitHub sudah memiliki commit awal...
git fetch origin >nul 2>&1
git show-ref --verify --quiet refs/remotes/origin/main
if not errorlevel 1 (
    git pull --rebase -X ours origin main --allow-unrelated-histories
)

echo [5/5] Upload (push) ke GitHub...
git push -u origin main
if errorlevel 1 (
    echo.
    echo [GAGAL] Push ke GitHub gagal. Pastikan Anda sudah login Git / memiliki akses ke repository.
    pause
    exit /b 1
)

echo.
echo [SELESAI] Project berhasil di-upload ke:
echo https://github.com/muhammadzaeni/Website-Sekolah-Raport
pause
