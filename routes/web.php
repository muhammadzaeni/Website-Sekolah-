<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExtracurricularController;
use App\Http\Controllers\Admin\SchoolSettingController;
use App\Http\Controllers\Admin\TentangController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisiMisiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RaportController;
use Illuminate\Support\Facades\Route;

// Website Publik SMAS MANBAUL HUDA
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/kegiatan/{slug}', [PublicController::class, 'showActivity'])->name('kegiatan.show');
Route::get('/raport', [RaportController::class, 'index'])->name('raport');

// Autentikasi Back Office
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Back Office CMS (Kelola Semua Konten Website Tanpa Coding)
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Identitas, Logo & Gambar Hero Sekolah
        Route::get('/sekolah', [SchoolSettingController::class, 'edit'])->name('sekolah.edit');
        Route::put('/sekolah', [SchoolSettingController::class, 'update'])->name('sekolah.update');

        // Visi & Misi Sekolah
        Route::get('/visi-misi', [VisiMisiController::class, 'index'])->name('visi-misi.index');
        Route::put('/visi-misi/utama', [VisiMisiController::class, 'updateUtama'])->name('visi-misi.utama');
        Route::post('/visi-misi', [VisiMisiController::class, 'store'])->name('visi-misi.store');
        Route::put('/visi-misi/{visiMisi}', [VisiMisiController::class, 'update'])->name('visi-misi.update');
        Route::patch('/visi-misi/{visiMisi}/toggle', [VisiMisiController::class, 'toggle'])->name('visi-misi.toggle');
        Route::delete('/visi-misi/{visiMisi}', [VisiMisiController::class, 'destroy'])->name('visi-misi.destroy');

        // Tentang Sekolah & Keunggulan/Statistik
        Route::get('/tentang', [TentangController::class, 'index'])->name('tentang.index');
        Route::put('/tentang', [TentangController::class, 'update'])->name('tentang.update');
        Route::post('/tentang/highlights', [TentangController::class, 'storeHighlight'])->name('tentang.highlights.store');
        Route::put('/tentang/highlights/{highlight}', [TentangController::class, 'updateHighlight'])->name('tentang.highlights.update');
        Route::delete('/tentang/highlights/{highlight}', [TentangController::class, 'destroyHighlight'])->name('tentang.highlights.destroy');

        // Eskul Sekolah
        Route::get('/eskul', [ExtracurricularController::class, 'index'])->name('eskul.index');
        Route::post('/eskul', [ExtracurricularController::class, 'store'])->name('eskul.store');
        Route::put('/eskul/{extracurricular}', [ExtracurricularController::class, 'update'])->name('eskul.update');
        Route::patch('/eskul/{extracurricular}/toggle', [ExtracurricularController::class, 'toggle'])->name('eskul.toggle');
        Route::delete('/eskul/{extracurricular}', [ExtracurricularController::class, 'destroy'])->name('eskul.destroy');

        // Kegiatan Sekolah & Galeri Foto Kegiatan
        Route::get('/kegiatan', [ActivityController::class, 'index'])->name('kegiatan.index');
        Route::get('/kegiatan/create', [ActivityController::class, 'create'])->name('kegiatan.create');
        Route::post('/kegiatan', [ActivityController::class, 'store'])->name('kegiatan.store');
        Route::get('/kegiatan/{activity}/edit', [ActivityController::class, 'edit'])->name('kegiatan.edit');
        Route::put('/kegiatan/{activity}', [ActivityController::class, 'update'])->name('kegiatan.update');
        Route::patch('/kegiatan/{activity}/toggle', [ActivityController::class, 'toggle'])->name('kegiatan.toggle');
        Route::delete('/kegiatan/{activity}', [ActivityController::class, 'destroy'])->name('kegiatan.destroy');
        Route::patch('/kegiatan/foto/{photo}', [ActivityController::class, 'updatePhoto'])->name('kegiatan.photo.update');
        Route::delete('/kegiatan/foto/{photo}', [ActivityController::class, 'destroyPhoto'])->name('kegiatan.photo.destroy');

        // Manajemen Akun Admin
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
