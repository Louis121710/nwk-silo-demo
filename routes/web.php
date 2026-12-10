<?php

use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\SiloController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/silos');

Route::get('/silos', [SiloController::class, 'index'])->name('silos.index');
Route::get('/silos/create', [SiloController::class, 'create'])->name('silos.create');
Route::post('/silos', [SiloController::class, 'store'])->name('silos.store');
Route::get('/silos/{silo}', [SiloController::class, 'show'])->name('silos.show');
Route::delete('/silos/{silo}', [SiloController::class, 'destroy'])->name('silos.destroy');

Route::post('/silos/{silo}/deliveries', [DeliveryController::class, 'store'])
    ->name('silos.deliveries.store');
