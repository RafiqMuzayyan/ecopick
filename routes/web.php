<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::post('/upload', [LaporanController::class, 'store'])
        ->name('upload');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/dashboard/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/dashboard/laporan/{laporan}',[LaporanController::class, 'show'])
        ->name('detail-laporan');
    Route::delete('/dashboard/laporan/{laporan}', [LaporanController::class, 'destroy'])
        ->name('laporan.destroy');
    Route::patch('/dashboard/laporan/{laporan}/status', [LaporanController::class, 'updateStatus'])
        ->name('laporan.status');
});

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'index'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');