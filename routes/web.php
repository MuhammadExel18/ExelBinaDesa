<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\KategoriPengaduanController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\TindakLanjutController;
use App\Http\Controllers\PenilaianLayananController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('warga', WargaController::class);
Route::resource('kategori-pengaduan', KategoriPengaduanController::class);
Route::resource('pengaduan', PengaduanController::class);
Route::resource('tindak-lanjut', TindakLanjutController::class);
Route::resource('penilaian-layanan', PenilaianLayananController::class);
