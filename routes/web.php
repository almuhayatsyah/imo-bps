<?php

use App\Http\Controllers\ImoPrototypeController;
use Illuminate\Support\Facades\Route;

// 1. Landing Page Publik & Login (Demo / Menunggu Integrasi SSO BPS)
Route::get('/', [ImoPrototypeController::class, 'landing'])->name('home');
Route::get('/login', [ImoPrototypeController::class, 'login'])->name('login');

// 2 & 3. Sisi Admin Keuangan
Route::get('/dashboard', [ImoPrototypeController::class, 'dashboard'])->name('dashboard');

Route::get('/anggaran', [ImoPrototypeController::class, 'anggaran'])->name('anggaran.index');
Route::get('/anggaran/mapping', [ImoPrototypeController::class, 'anggaranMappingPage'])->name('anggaran.mapping.index');
Route::post('/anggaran/mapping', [ImoPrototypeController::class, 'anggaranMapping'])->name('anggaran.mapping');
Route::post('/anggaran/mapping/group', [ImoPrototypeController::class, 'anggaranMappingGroup'])->name('anggaran.mapping.group');
Route::patch('/anggaran/{anggaran}/toggle-blokir', [ImoPrototypeController::class, 'anggaranToggleBlokir'])->name('anggaran.toggle-blokir');

Route::get('/realisasi', [ImoPrototypeController::class, 'realisasi'])->name('realisasi.index');
Route::post('/realisasi/{pengajuan}/setujui', [ImoPrototypeController::class, 'realisasiSetujui'])->name('realisasi.setujui');
Route::post('/realisasi/{pengajuan}/revisi', [ImoPrototypeController::class, 'realisasiRevisi'])->name('realisasi.revisi');
Route::post('/realisasi/{pengajuan}/kembalikan-antrian', [ImoPrototypeController::class, 'realisasiKembalikanAntrian'])->name('realisasi.kembalikan');
Route::post('/realisasi/{pengajuan}/cairkan', [ImoPrototypeController::class, 'realisasiCairkan'])->name('realisasi.cairkan');

Route::get('/spj', [ImoPrototypeController::class, 'spj'])->name('spj.index');
Route::post('/spj/{pengajuan}/verifikasi', [ImoPrototypeController::class, 'spjVerifikasi'])->name('spj.verifikasi');

// 4. Sisi Pegawai / Portal Tim Teknis
Route::prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/dashboard', [ImoPrototypeController::class, 'pegawaiDashboard'])->name('dashboard');
    Route::get('/ajukan', [ImoPrototypeController::class, 'pegawaiAjukan'])->name('ajukan');
    Route::post('/ajukan', [ImoPrototypeController::class, 'pegawaiStoreAjukan'])->name('ajukan.store');
    Route::post('/pengajuan/{pengajuan}/perbaiki', [ImoPrototypeController::class, 'pegawaiKirimPerbaikan'])->name('pengajuan.perbaiki');
    Route::post('/spj', [ImoPrototypeController::class, 'pegawaiUploadSpj'])->name('spj.store');
});
