<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PermintaanOutboundController;

Route::middleware('api.key')->group(function () {

    // Mengambil daftar lokasi
    Route::get('/lokasi', [PermintaanOutboundController::class, 'getLokasi']);

    // Menyimpan permintaan HIT Form
    Route::post('/permintaan-outbound', [PermintaanOutboundController::class, 'store']);

});