<?php

use App\Http\Controllers\ImoPrototypeController;
use Illuminate\Support\Facades\Route;

// 1. Landing Page Publik & Login (Dummy Frontend Prototype)
Route::get('/', [ImoPrototypeController::class, 'landing'])->name('home');
Route::get('/login', [ImoPrototypeController::class, 'login'])->name('login');

// 2 & 3. Sisi Admin Keuangan
Route::get('/dashboard', [ImoPrototypeController::class, 'dashboard'])->name('dashboard');
Route::get('/anggaran', [ImoPrototypeController::class, 'anggaran'])->name('anggaran.index');
Route::get('/realisasi', [ImoPrototypeController::class, 'realisasi'])->name('realisasi.index');
Route::get('/spj', [ImoPrototypeController::class, 'spj'])->name('spj.index');

// 4. Sisi Pegawai / Portal Tim Teknis
Route::prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/dashboard', [ImoPrototypeController::class, 'pegawaiDashboard'])->name('dashboard');
    Route::get('/ajukan', [ImoPrototypeController::class, 'pegawaiAjukan'])->name('ajukan');
});
