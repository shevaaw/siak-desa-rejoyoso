<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KartuKeluargaController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuratWebController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:admin,operator,kepala_desa')
        ->name('admin.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/penduduk', [PendudukController::class, 'index'])->middleware('role:admin,operator')->name('penduduk.index');
    Route::get('/penduduk/create', [PendudukController::class, 'create'])->middleware('role:admin,operator')->name('penduduk.create');
    Route::post('/penduduk', [PendudukController::class, 'store'])->middleware('role:admin,operator')->name('penduduk.store');
    Route::get('/penduduk/{penduduk}', [PendudukController::class, 'show'])->middleware('role:admin,operator')->name('penduduk.show');
    Route::get('/penduduk/{penduduk}/edit', [PendudukController::class, 'edit'])->middleware('role:admin,operator')->name('penduduk.edit');
    Route::put('/penduduk/{penduduk}', [PendudukController::class, 'update'])->middleware('role:admin,operator')->name('penduduk.update');
    Route::delete('/penduduk/{penduduk}', [PendudukController::class, 'destroy'])->middleware('role:admin,operator')->name('penduduk.destroy');
    Route::get('/penduduk/template/excel', [\App\Http\Controllers\PendudukController::class, 'downloadTemplate'])->name('penduduk.template.excel');
    Route::post('/penduduk/import/excel', [\App\Http\Controllers\PendudukController::class, 'importExcel'])->name('penduduk.import.excel');
    
    Route::resource('kartu-keluarga', KartuKeluargaController::class)
        ->middleware('role:admin,operator');
    Route::get('/kartu-keluarga/template/excel', [\App\Http\Controllers\KartuKeluargaController::class, 'downloadTemplate'])->name('kartu_keluarga.template.excel');
    Route::post('/kartu-keluarga/import/excel', [\App\Http\Controllers\KartuKeluargaController::class, 'importExcel'])->name('kartu_keluarga.import.excel');

    Route::get('/surat', [SuratWebController::class, 'index'])
        ->middleware('role:admin,operator')
        ->name('surat.index');

    Route::get('/surat/create', [SuratWebController::class, 'create'])
        ->middleware('role:admin,operator')
        ->name('surat.create');
    
    Route::get('/surat/create/{type}', [SuratWebController::class, 'form'])
        ->middleware('role:admin,operator')
        ->name('surat.form');
    
   // Letakkan di bawah rute-rute /surat lainnya
    Route::get('/surat/{id}', [\App\Http\Controllers\SuratWebController::class, 'show'])
        ->middleware('role:admin,operator')
        ->name('surat.show')
        ->where('id', '[0-9]+');

    // --- Modul Mutasi Penduduk ---
    Route::get('/mutasi', [\App\Http\Controllers\MutasiController::class, 'index'])
        ->middleware('role:admin,operator')
        ->name('mutasi.index');
        
    Route::get('/mutasi/create', [\App\Http\Controllers\MutasiController::class, 'create'])
        ->middleware('role:admin,operator')
        ->name('mutasi.create');
        
    Route::post('/mutasi', [\App\Http\Controllers\MutasiController::class, 'store'])
        ->middleware('role:admin,operator')
        ->name('mutasi.store');
    
    Route::get('/mutasi/{mutasi}', [\App\Http\Controllers\MutasiController::class, 'show'])->name('mutasi.show');
    Route::get('/mutasi/export/excel', [\App\Http\Controllers\MutasiController::class, 'exportExcel'])->name('mutasi.export.excel');
    Route::get('/mutasi/{mutasi}/pdf', [\App\Http\Controllers\MutasiController::class, 'exportPdf'])->name('mutasi.export.pdf');
    Route::get('/penduduk/export/excel', [\App\Http\Controllers\PendudukController::class, 'exportExcel'])->name('penduduk.export.excel');
    Route::get('/kartu-keluarga/export/excel', [\App\Http\Controllers\KartuKeluargaController::class, 'exportExcel'])->name('kartu_keluarga.export.excel');
    Route::resource('users', \App\Http\Controllers\UserController::class);
    Route::get('/search', [\App\Http\Controllers\DashboardController::class, 'globalSearch'])->name('global.search');
    Route::get('/surat-terbit/{id}/cetak-pdf', [\App\Http\Controllers\SuratTerbitController::class, 'cetakPdf'])->name('surat.cetak.pdf');
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->middleware('role:admin,operator,kepala_desa')
        ->name('laporan.index');
    Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])
        ->middleware('role:admin,operator,kepala_desa')
        ->name('laporan.export.excel');

    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])
        ->middleware('role:admin,operator,kepala_desa')
        ->name('laporan.export.pdf');
});

require __DIR__.'/auth.php';