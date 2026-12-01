<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\TugasController;
use Illuminate\Support\Facades\Route;

// --- ROUTE ANGGOTA 1 ---
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('mata-kuliah', MataKuliahController::class)->except(['show']);

    // --- ROUTE ANGGOTA 2 ---
    Route::resource('jadwal', JadwalController::class)->except(['show']);
    Route::resource('tugas', TugasController::class)
        ->parameters(['tugas' => 'tugas'])
        ->except(['show']);
});