<?php

use App\Http\Controllers\BpjsSepCheckController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/sjp/cek-sjp');
Route::redirect('/sjp', '/sjp/cek-sjp');

Route::prefix('sjp')->name('bpjs.')->group(function () {
    Route::get('/cek-sjp', [BpjsSepCheckController::class, 'index'])->name('cek-sjp');
    Route::post('/cek-sjp', [BpjsSepCheckController::class, 'check'])->name('cek-sjp.check');
    Route::post('/cek-sjp/export-excel', [BpjsSepCheckController::class, 'exportExcel'])->name('cek-sjp.export-excel');

});

