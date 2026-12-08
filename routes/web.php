<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SAWController;
use App\Http\Controllers\TOPSISController;
use App\Http\Controllers\PerbandinganController;
use App\Http\Controllers\SensitivitasController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/varietas', [DashboardController::class, 'varietas'])
    ->name('varietas.index');

Route::get('/varietas/{id}', [DashboardController::class, 'detail'])
    ->name('varietas.detail'); 

Route::get('/kriteria', [DashboardController::class, 'kriteria'])
    ->name('kriteria.index'); 

Route::get('/saw', [SAWController::class, 'index'])
    ->name('saw.index');

Route::get('/topsis', [TOPSISController::class, 'index'])
    ->name('topsis.index');

Route::get('/perbandingan', [PerbandinganController::class, 'index'])
    ->name('perbandingan.index');

Route::get('/sensitivitas', [SensitivitasController::class, 'index'])
    ->name('sensitivitas.index');