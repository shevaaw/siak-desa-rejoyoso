<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuratTerbitController;

Route::prefix('surat-terbit')->group(function () {
    Route::post('/umum', [SuratTerbitController::class, 'storeUmum']);
    Route::post('/usaha', [SuratTerbitController::class, 'storeUsaha']);
    Route::post('/kehilangan', [SuratTerbitController::class, 'storeKehilangan']);
    Route::post('/kenal-lahir', [SuratTerbitController::class, 'storeKenalLahir']);
    Route::post('/kematian', [SuratTerbitController::class, 'storeKematian']);
    Route::post('/biodata', [SuratTerbitController::class, 'storeBiodata']);
    Route::patch('/{suratTerbit}/status', [SuratTerbitController::class, 'updateStatus']);
});