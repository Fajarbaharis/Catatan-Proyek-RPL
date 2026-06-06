<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProyekController;
use App\Http\Controllers\LaporanController;

// --- Route Tamu (Belum Login) ---
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/', [AuthController::class, 'processLogin'])->name('login.process');

// --- Route User Login (Dilindungi Middleware 'auth') ---
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // CRUD Proyek
    Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek.index');
    Route::get('/proyek/create', [ProyekController::class, 'create'])->name('proyek.create');
    Route::post('/proyek', [ProyekController::class, 'store'])->name('proyek.store');
    
    // TAHAP 5: Edit, Update, dan Delete
    Route::get('/proyek/{id}/edit', [ProyekController::class, 'edit'])->name('proyek.edit');
    Route::put('/proyek/{id}', [ProyekController::class, 'update'])->name('proyek.update');
    Route::delete('/proyek/{id}', [ProyekController::class, 'destroy'])->name('proyek.destroy');
});
// --- Route CRUD Proyek & Laporan (Wajib Login) ---
Route::middleware('auth')->group(function () {
    // ... (route dashboard, proyek index, create, store, edit, update, destroy tetap ada di sini) ...
    
    // TAMBAHAN BARU UNTUK LAPORAN:
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});