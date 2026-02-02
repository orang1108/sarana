<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AspirasiController as AdminAspirasiController;

// ========================================
// ROUTE UMUM
// ========================================
Route::get('/', function () {
    return redirect('login');
});

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);

// ========================================
// ROUTE ADMIN
// ========================================
Route::middleware(['auth','role:admin'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    // Aspirasi
    Route::get('/admin/aspirasi', [AdminAspirasiController::class, 'index'])
        ->name('admin.aspirasi.index');

    Route::get('/admin/aspirasi/{id}/edit', [AdminAspirasiController::class, 'edit'])
        ->name('admin.aspirasi.edit');

    Route::post('/admin/aspirasi/{id}/feedback', [AdminAspirasiController::class, 'storeFeedback'])
        ->name('admin.aspirasi.storeFeedback');

    // ⚠️ PENTING: Route DELETE harus menggunakan method DELETE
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
    Route::get('/siswa/dashboard', function () {
        return view('siswa.dashboard');
    })->name('siswa.dashboard');

    // Aspirasi
    Route::get('/siswa/aspirasi/create', [AspirasiController::class, 'create'])
        ->name('siswa.aspirasi.create');
    Route::post('/siswa/aspirasi', [AspirasiController::class, 'store'])
        ->name('siswa.aspirasi.store');

    // Histori
    Route::get('/siswa/aspirasi/history', [AspirasiController::class, 'history'])
        ->name('siswa.aspirasi.history');
});
