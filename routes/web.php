<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('page.dashboard');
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

Route::get('/report-peminjaman', [DashboardController::class, 'report_peminjaman'])->name('page.report-peminjaman');
Route::get('/report-kalibrasi', [DashboardController::class, 'report_kalibrasi'])->name('page.report-kalibrasi');
Route::get('/report-maintenance', [DashboardController::class, 'report_maintenance'])->name('page.report-maintenance');
Route::get('/report-instrument', [DashboardController::class, 'report_instrument'])->name('page.report-instrument');
Route::get('/report-alat-lapangan', [DashboardController::class, 'report_alat_lapangan'])->name('page.report-alat-lapangan');
Route::get('/report-alat-umum', [DashboardController::class, 'report_alat_umum'])->name('page.report-alat-umum');
Route::get('/report-coba', [DashboardController::class, 'report_coba'])->name('page.report-coba');
