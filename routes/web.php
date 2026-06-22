<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MagangController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Magang routes
    Route::get('/magang/export', [MagangController::class, 'exportCsv'])->name('magang.export');
    Route::post('/magang/{magang}/verify', [MagangController::class, 'verify'])->name('magang.verify');
    Route::post('/magang/{magang}/update-lokasi', [MagangController::class, 'updateLokasi'])->name('magang.update-lokasi');
    Route::resource('magang', MagangController::class);
});

require __DIR__.'/auth.php';
