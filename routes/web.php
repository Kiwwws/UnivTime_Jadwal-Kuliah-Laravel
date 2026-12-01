<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\TugasController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::resource('jadwal', JadwalController::class)->except(['show']);
    Route::resource('tugas', TugasController::class)
        ->parameters(['tugas' => 'tugas'])
        ->except(['show']);
});