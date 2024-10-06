<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

// Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('page.dashboard');
// Route::get('/report', [DashboardController::class, 'report'])->name('page.report');

Route::get('/login', [DashboardController::class, 'login'])->name('page.login');

Route::get('/instrument', [DashboardController::class, 'instrument'])->name('page.instrument');
Route::get('/alat-lapangan', [DashboardController::class, 'alat_lapangan'])->name('page.alat-lapangan');
Route::get('/alat-umum', [DashboardController::class, 'alat_umum'])->name('page.alat-umum');

Route::get('/peminjaman', [DashboardController::class, 'peminjaman'])->name('page.peminjaman');
Route::get('/kalibrasi', [DashboardController::class, 'kalibrasi'])->name('page.kalibrasi');
Route::get('/maintenance', [DashboardController::class, 'maintenance'])->name('page.maintenance');

Route::get('/lab', [DashboardController::class, 'lab'])->name('page.lab');
Route::get('/supplier', [DashboardController::class, 'supplier'])->name('page.supplier');
Route::get('/user', [DashboardController::class, 'user'])->name('page.user');
Route::get('/lokasi', [DashboardController::class, 'lokasi'])->name('page.lokasi');

Route::get('/reportpeminjaman', [DashboardController::class, 'reportpeminjaman'])->name('page.reportpeminjaman');
Route::get('/reportkalibrasi', [DashboardController::class, 'reportkalibrasi'])->name('page.reportkalibrasi');
Route::get('/reportmaintenance', [DashboardController::class, 'reportmaintenance'])->name('page.reportmaintenance');