<?php

use App\Http\Controllers\DashboardController;

Route::get('/dashboard', [DashboardController::class, 'index']);

Route::post('/siswa', [DashboardController::class, 'storeSiswa'])->name('siswa.store');
Route::delete('/siswa/{id}', [DashboardController::class, 'deleteSiswa'])->name('siswa.destroy');

Route::post('/pengajar', [DashboardController::class, 'storePengajar'])->name('pengajar.store');
Route::delete('/pengajar/{id}', [DashboardController::class, 'deletePengajar'])->name('pengajar.destroy');

Route::post('/kelas', [DashboardController::class, 'storeKelas'])->name('kelas.store');
Route::delete('/kelas/{id}', [DashboardController::class, 'deleteKelas'])->name('kelas.destroy');

Route::post('/transaksi', [DashboardController::class, 'storeTransaksi'])->name('transaksi.store');
Route::delete('/transaksi/{id}', [DashboardController::class, 'deleteTransaksi'])->name('transaksi.destroy');

Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::get('/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');

Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');

Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');
use App\Http\Controllers\SiswaController;

Route::resource('siswa', SiswaController::class);

use Illuminate\Support\Facades\Route;
// 1. PASTIKAN BARIS DI BAWAH INI ADA DI PALING ATAS FILE WEB.PHP ANDA

Route::get('/', function () {
    return view('welcome');
});

// 2. KELOMPOK RUTE SISWA (Pastikan formatnya menggunakan ::class seperti ini)
Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
Route::get('/siswa/{id}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
Route::put('/siswa/{id}', [SiswaController::class, 'update'])->name('siswa.update');
Route::delete('/siswa/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');