<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfilAdminController;
use App\Http\Controllers\Auth\AuthController as AuthAuthController;
use App\Http\Controllers\Siswa\AspirasiController as SiswaAspirasiController;
use App\Http\Controllers\Siswa\ProfilController as SiswaProfilController;
use App\Http\Controllers\Admin\AspirasiController as AdminAspirasiController;




// ========================================
// ROUTE UMUM
// ========================================
Route::get('/', function () {
    return redirect('login');
});

Route::get('/login', [AuthAuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthAuthController::class, 'login']);
Route::get('/logout', [AuthAuthController::class, 'logout']);

// ========================================
// ROUTE ADMIN
// ========================================
Route::middleware(['auth','role:admin'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Profil Admin
Route::get('/admin/profil', [ProfilAdminController::class, 'index'])
    ->name('admin.profil');

Route::put('/admin/profil', [ProfilAdminController::class, 'update'])
    ->name('admin.profil.update');


    // Aspirasi
    Route::get('/admin/aspirasi', [AdminAspirasiController::class, 'index'])
        ->name('admin.aspirasi.index');
    Route::get('/admin/aspirasi/{id}/edit', [AdminAspirasiController::class, 'edit'])
        ->name('admin.aspirasi.edit');
    Route::post('/admin/aspirasi/{id}/feedback', [AdminAspirasiController::class, 'storeFeedback'])
        ->name('admin.aspirasi.storeFeedback');
    Route::delete('/admin/aspirasi/{id}', [AdminAspirasiController::class, 'destroy'])
        ->name('admin.aspirasi.destroy');

    // Histori
    Route::get('/admin/histori-aspirasi', [AdminAspirasiController::class, 'histori'])
        ->name('admin.aspirasi.histori');

    // Kategori
    Route::get('/admin/kategori', [KategoriController::class, 'index'])
        ->name('admin.kategori.index');
    Route::post('/admin/kategori', [KategoriController::class, 'store'])
        ->name('admin.kategori.store');
    Route::delete('/admin/kategori/{id}', [KategoriController::class, 'destroy'])
        ->name('admin.kategori.destroy');
});

// ========================================
// ROUTE SISWA
// ========================================
Route::middleware(['auth','role:siswa'])->group(function () {

    // Dashboard
    Route::get('/siswa/dashboard', function () { return view('siswa.dashboard');
    })->name('siswa.dashboard');

    // Profil Siswa
    Route::get('/siswa/profil', [SiswaProfilController::class, 'index'])
        ->name('siswa.profil');
    Route::put('/siswa/profil', [SiswaProfilController::class, 'update'])
        ->name('siswa.profil.update');

    // Aspirasi
    Route::get('/siswa/aspirasi/create', [SiswaAspirasiController::class, 'create'])
        ->name('siswa.aspirasi.create');
    Route::post('/siswa/aspirasi', [SiswaAspirasiController::class, 'store'])
        ->name('siswa.aspirasi.store');

    // Histori
    Route::get('/siswa/aspirasi/history', [SiswaAspirasiController::class, 'history'])
        ->name('siswa.aspirasi.history');
});
